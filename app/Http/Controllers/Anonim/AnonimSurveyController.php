<?php

namespace App\Http\Controllers\Anonim;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Response as SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AnonimSurveyController extends Controller
{
    /**
     * Memeriksa apakah survei sedang tersedia.
     */
    private function availableSurveys()
    {
        $now = now();

        return Survey::with('admin')
            ->where('status', 'active')
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->where('no_deadline', true)
                    ->orWhereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            });
    }

    /**
     * Menampilkan seluruh survei aktif untuk pengunjung anonim.
     */
    public function index()
{
    $surveys = $this->availableSurveys()
        ->latest()
        ->get();

    return view('anonim.survei.anonim-index', compact('surveys'));
}

    /**
     * Menampilkan formulir survei anonim.
     */
    public function show($surveyId)
    {
        $survey = $this->availableSurveys()
            ->with(['questions', 'elements'])
            ->where('id', $surveyId)
            ->firstOrFail();

        return view('anonim.survei.show', compact('survey'));
    }

    /**
     * Memvalidasi dan menyimpan jawaban anonim.
     */
    public function store(Request $request, $surveyId)
    {
        $survey = $this->availableSurveys()
            ->with(['questions', 'elements'])
            ->where('id', $surveyId)
            ->firstOrFail();

        // Aturan validasi dasar.
        $rules = [
            'answers' => ['nullable', 'array'],
            'feedback' => ['nullable', 'string', 'max:10000'],
        ];

        // Validasi pertanyaan berdasarkan jenisnya.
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

        // Upload gambar hanya jika diizinkan Admin.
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

        // Pastikan ID pertanyaan benar-benar milik survei.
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
                $request,
                $imagePath
            ) {
                // Kunci survei selama proses penyimpanan.
                $lockedSurvey = Survey::whereKey($survey->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa kembali status dan periode survei.
                $now = now();

                $isAvailable = $lockedSurvey->status === 'active'
                    && (
                        $lockedSurvey->start_date === null
                        || $lockedSurvey->start_date <= $now
                    )
                    && (
                        $lockedSurvey->no_deadline
                        || $lockedSurvey->end_date === null
                        || $lockedSurvey->end_date >= $now
                    );

                if (!$isAvailable) {
                    abort(403, 'Survei ini sudah tidak tersedia.');
                }

                // Simpan respons anonim tanpa identitas.
                $response = SurveyResponse::create([
                    'survey_id' => $survey->id,
                    'user_id' => null,
                    'respondent_category' => null,
                    'is_anonymous' => true,
                    'submitted_at' => now(),
                ]);

                // Simpan jawaban setiap pertanyaan.
                foreach ($survey->questions as $question) {
                    $value = $request->input(
                        'answers.' . $question->id
                    );

                    // Pertanyaan opsional yang kosong dilewati.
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

                // Simpan Kritik & Saran jika diisi.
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
            // Hapus gambar jika penyimpanan gagal.
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('survei.anonim')
            ->with('success', 'Terima kasih! Jawaban anonim berhasil dikirim.');
    }
}
