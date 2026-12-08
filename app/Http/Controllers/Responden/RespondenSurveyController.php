<?php

namespace App\Http\Controllers\Responden;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Response as SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RespondenSurveyController extends Controller
{
    /**
     * Menampilkan survei yang tersedia untuk responden.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'responden') {
            return redirect()->route('admin.dashboard');
        }

        $now = now();

        $surveys = Survey::with('admin')
            ->where('status', 'active')
            ->whereHas('targets', function ($query) use ($user) {
                $query->where('category', $user->status);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->where('no_deadline', true)
                    ->orWhereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->whereDoesntHave('responses', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('is_anonymous', false)
                    ->whereNotNull('submitted_at');
            })
            ->latest()
            ->get();

        return view('responden.survei.index', compact(
            'user',
            'surveys'
        ));
    }

    /**
     * Menampilkan formulir pengisian survei.
     */
    public function show($surveyId)
    {
        $user = Auth::user();

        if ($user->role !== 'responden') {
            return redirect()->route('admin.dashboard');
        }

        $now = now();

        $survey = Survey::with([
            'admin',
            'questions',
            'elements'
        ])
            ->where('id', $surveyId)
            ->where('status', 'active')
            ->whereHas('targets', function ($query) use ($user) {
                $query->where('category', $user->status);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->where('no_deadline', true)
                    ->orWhereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->firstOrFail();

        $alreadySubmitted = $survey->responses()
            ->where('user_id', $user->id)
            ->where('is_anonymous', false)
            ->whereNotNull('submitted_at')
            ->exists();

        if ($alreadySubmitted) {
            return redirect()
                ->route('responden.survei.index')
                ->with('error', 'Survei ini sudah pernah kamu isi.');
        }

        return view('responden.survei.show', compact(
            'user',
            'survey'
        ));
    }

    /**
     * Memvalidasi dan menyimpan jawaban responden.
     */
    public function store(Request $request, $surveyId)
    {
        $user = Auth::user();

        if ($user->role !== 'responden') {
            return redirect()->route('admin.dashboard');
        }

        $now = now();

        // Pastikan survei masih aktif dan sesuai kategori responden.
        $survey = Survey::with(['questions', 'elements'])
            ->where('id', $surveyId)
            ->where('status', 'active')
            ->whereHas('targets', function ($query) use ($user) {
                $query->where('category', $user->status);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->where('no_deadline', true)
                    ->orWhereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->firstOrFail();

        // Cegah pengisian ganda.
        $alreadySubmitted = $survey->responses()
            ->where('user_id', $user->id)
            ->where('is_anonymous', false)
            ->whereNotNull('submitted_at')
            ->exists();

        if ($alreadySubmitted) {
            return redirect()
                ->route('responden.survei.index')
                ->with('error', 'Survei ini sudah pernah kamu isi.');
        }

        // Aturan validasi dasar.
        $rules = [
            'answers' => ['nullable', 'array'],
            'feedback' => ['nullable', 'string', 'max:10000'],
        ];

        // Validasi setiap pertanyaan berdasarkan jenisnya.
        foreach ($survey->questions as $question) {
            $field = 'answers.' . $question->id;

            if ($question->question_type === 'rating') {
                $rules[$field] = $question->is_required
                    ? ['required', 'integer', 'between:1,5']
                    : ['nullable', 'integer', 'between:1,5'];
            } else {
                $rules[$field] = $question->is_required
                    ? ['required', 'string', 'max:10000']
                    : ['nullable', 'string', 'max:10000'];
            }
        }

        // Gambar hanya boleh diunggah jika diaktifkan oleh Admin.
        $rules['feedback_image'] = $survey->allow_image_feedback
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
            : ['prohibited'];

        $messages = [
            'answers.*.required' => 'Masih ada pertanyaan wajib yang belum dijawab.',
            'answers.*.integer' => 'Jawaban rating harus berupa angka.',
            'answers.*.between' => 'Rating harus berada di antara 1 sampai 5.',
            'answers.*.string' => 'Jawaban esai harus berupa teks.',
            'feedback_image.image' => 'File yang diunggah harus berupa gambar.',
            'feedback_image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'feedback_image.max' => 'Ukuran gambar maksimal 5 MB.',
            'feedback_image.prohibited' => 'Survei ini tidak mengizinkan upload gambar.',
        ];

        $validator = Validator::make(
            $request->all(),
            $rules,
            $messages
        );

        // Pastikan ID pertanyaan yang dikirim benar-benar milik survei ini.
        $validator->after(function ($validator) use ($request, $survey) {
            $submittedAnswers = $request->input('answers', []);

            if (!is_array($submittedAnswers)) {
                return;
            }

            $allowedIds = $survey->questions
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();

            foreach (array_keys($submittedAnswers) as $questionId) {
                if (!in_array((string) $questionId, $allowedIds, true)) {
                    $validator->errors()->add(
                        'answers',
                        'Terdapat pertanyaan yang tidak valid.'
                    );

                    break;
                }
            }
        });

        $validator->validate();

        $imagePath = null;

        try {
            // Simpan gambar Kritik & Saran jika ada.
            if ($request->hasFile('feedback_image')) {
                $imagePath = $request->file('feedback_image')
                    ->store('surveys/feedback', 'public');
            }

            DB::transaction(function () use (
                $survey,
                $user,
                $request,
                $imagePath
            ) {
                // Kunci data survei selama proses penyimpanan.
                Survey::whereKey($survey->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa kembali agar tidak terjadi pengisian ganda.
                $alreadySubmitted = $survey->responses()
                    ->where('user_id', $user->id)
                    ->where('is_anonymous', false)
                    ->whereNotNull('submitted_at')
                    ->exists();

                if ($alreadySubmitted) {
                    abort(403, 'Survei ini sudah pernah kamu isi.');
                }

                // Buat data pengisian survei.
                $response = SurveyResponse::create([
                    'survey_id' => $survey->id,
                    'user_id' => $user->id,
                    'respondent_category' => $user->status,
                    'is_anonymous' => false,
                    'submitted_at' => now(),
                ]);

                // Simpan setiap jawaban pertanyaan.
                foreach ($survey->questions as $question) {
                    $value = $request->input(
                        'answers.' . $question->id
                    );

                    // Pertanyaan opsional yang kosong tidak disimpan.
                    if ($value === null || $value === '') {
                        continue;
                    }

                    if ($question->question_type === 'rating') {
                        $response->answers()->create([
                            'question_id' => $question->id,
                            'answer_type' => 'rating',
                            'rating_value' => (int) $value,
                            'answer_text' => null,
                        ]);
                    } else {
                        $response->answers()->create([
                            'question_id' => $question->id,
                            'answer_type' => 'text',
                            'answer_text' => $value,
                            'rating_value' => null,
                        ]);
                    }
                }

                // Simpan Kritik & Saran jika diisi atau ada gambar.
                $feedback = $request->input('feedback');

                if (
                    ($feedback !== null && trim($feedback) !== '')
                    || $imagePath !== null
                ) {
                    $response->answers()->create([
                        'question_id' => null,
                        'answer_type' => 'feedback',
                        'answer_text' => $feedback,
                        'rating_value' => null,
                        'attachment_path' => $imagePath,
                    ]);
                }
            });

        } catch (\Throwable $e) {
            // Hapus file jika penyimpanan database gagal.
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('responden.survei.index')
            ->with('success', 'Terima kasih! Jawaban survei berhasil dikirim.');
    }

    /**
     * Menampilkan riwayat pengisian survei responden.
     */
    public function history()
    {
        $user = Auth::user();

        if ($user->role !== 'responden') {
            return redirect()->route('admin.dashboard');
        }

        $responses = SurveyResponse::with('survey')
            ->where('user_id', $user->id)
            ->where('is_anonymous', false)
            ->whereNotNull('submitted_at')
            ->latest('submitted_at')
            ->get();

        return view('responden.riwayat.riwayat-index', compact(
            'user',
            'responses'
        ));
    }
}
