<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SurveysExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\SurveyTemplate;
use App\Models\SurveyTemplateQuestion;

class SurveyController extends Controller
{
    /**
     * Memastikan pengguna adalah Admin utama atau Admin Unit.
     */
    private function pastikanAdmin()
    {
        $user = auth()->user();

        if (
            !$user ||
            !in_array($user->role, ['admin', 'admin_unit'], true)
        ) {
            abort(403, 'Kamu tidak memiliki akses ke halaman administrator.');
        }

        // Admin Unit wajib memiliki unit.
        if ($user->role === 'admin_unit' && !$user->unit_id) {
            abort(403, 'Akun Admin Unit belum terhubung dengan unit.');
        }
    }

    /**
     * Memastikan survei merupakan milik unit pengguna.
     */
    private function pastikanAksesSurvei(Survey $survey)
    {
        $this->pastikanAdmin();

        $user = auth()->user();

        // Admin utama dapat mengakses seluruh survei.
        if ($user->role === 'admin') {
            return;
        }

        // Admin Unit hanya dapat mengakses survei unitnya.
        if ((int) $survey->unit_id !== (int) $user->unit_id) {
            abort(403, 'Kamu tidak memiliki akses ke survei unit lain.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN DAFTAR SURVEI
    |--------------------------------------------------------------------------
    */
    
public function index(Request $request)
{
    $this->pastikanAdmin();

    $user = auth()->user();
    $now = now();

    // Batasi data berdasarkan unit jika pengguna adalah Admin Unit.
    $scope = Survey::query();

    if ($user->role === 'admin_unit') {
        $scope->where('unit_id', $user->unit_id);
    }

    $query = (clone $scope)
        ->with(['admin', 'targets'])
        ->withCount('responses')
        ->latest();

    if ($request->filled('search')) {
        $keyword = $request->search;

        $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%")
                ->orWhere('id', $keyword);
        });
    }

    if ($request->status === 'draft') {
        $query->where('status', 'draft');

    } elseif ($request->status === 'aktif') {
        $query->where('status', 'active')
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')
                    ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->where('no_deadline', true)
                    ->orWhereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            });

    } elseif ($request->status === 'dijadwalkan') {
        $query->where('status', 'active')
            ->whereNotNull('start_date')
            ->where('start_date', '>', $now);

    } elseif ($request->status === 'selesai') {
        $query->where(function ($q) use ($now) {
            $q->where('status', 'closed')
                ->orWhere(function ($sub) use ($now) {
                    $sub->where('status', 'active')
                        ->where('no_deadline', false)
                        ->whereNotNull('end_date')
                        ->where('end_date', '<', $now);
                });
        });
    }

    $allowedCategories = [
        'mahasiswa',
        'dosen',
        'karyawan',
        'alumni',
        'lainnya',
    ];

    if (in_array($request->category, $allowedCategories, true)) {
        $query->whereHas('targets', function ($q) use ($request) {
            $q->where('category', $request->category);
        });
    }

    $surveys = $query->paginate(10)->withQueryString();

    // Semua angka statistik mengikuti batasan unit.
    $totalSurveys = (clone $scope)->count();

    $totalDraft = (clone $scope)
        ->where('status', 'draft')
        ->count();

    $totalActive = (clone $scope)
        ->where('status', 'active')
        ->where(function ($q) use ($now) {
            $q->whereNull('start_date')
                ->orWhere('start_date', '<=', $now);
        })
        ->where(function ($q) use ($now) {
            $q->where('no_deadline', true)
                ->orWhereNull('end_date')
                ->orWhere('end_date', '>=', $now);
        })
        ->count();

    $totalClosed = (clone $scope)
        ->where('status', 'closed')
        ->count();

    return view('admin.kelola-survei', compact(
        'surveys',
        'totalSurveys',
        'totalActive',
        'totalDraft',
        'totalClosed'
    ));
}



    /*
    |--------------------------------------------------------------------------
    | FORMULIR BUAT SURVEI
    |--------------------------------------------------------------------------
    */
    public function create()
{
    $this->pastikanAdmin();

    return view('admin.buat-survei', [
        'template' => null,
    ]);
}


/*
|--------------------------------------------------------------------------
| Membuat Survei dari Template
|--------------------------------------------------------------------------
*/

public function createFromTemplate(SurveyTemplate $template)
{
    $this->pastikanAdmin();
    // Semua admin dapat menggunakan template dari admin lain.
    $template->load([
        'questions',
        'targets',
        'elements',
    ]);

    // Buka halaman Buat Survei dengan data template.
    return view('admin.buat-survei', [
        'template' => $template,
    ]);
}



    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN SURVEI BARU
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
{
    $this->pastikanAdmin();
    $action = $request->input('action', 'draft');

    if (!in_array($action, ['draft', 'publish'], true)) {
        $action = 'draft';
    }

    $rules = [
        'title' => 'nullable|string|max:255',
        'description' => 'nullable|string',

        'targets' => 'nullable|array',
        'targets.*' => 'in:mahasiswa,dosen,karyawan,alumni,lainnya',
        'target_undecided' => 'nullable|boolean',

        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',

        'no_deadline' => 'nullable|boolean',
        'allow_image_feedback' => 'nullable|boolean',

        'questions' => 'nullable|array',
        'questions.*.question_text' => 'nullable|string',
        'questions.*.question_type' => 'required_with:questions.*.question_text|in:rating,text',
        'questions.*.is_required' => 'nullable|boolean',
        'questions.*.order_number' => 'nullable|integer|min:1',

        'elements' => 'nullable|array',
        'elements.*.type' => 'required|in:image,description',
        'elements.*.content' => 'nullable|string',
        'elements.*.image_caption' => 'nullable|string|max:255',
        'elements.*.image' => 'nullable|image|max:5120',
        'elements.*.is_required' => 'nullable|boolean',
        'elements.*.order_number' => 'nullable|integer|min:1',

        'feedback_prompt' => 'nullable|string',
    ];

    if ($action === 'publish') {
        $rules['title'] = 'required|string|max:255';
        $rules['targets'] = 'required|array|min:1';
        $rules['questions'] = 'required|array|min:1';
        $rules['questions.*.question_text'] = 'required|string';
    }

    
$validated = $request->validate($rules);

$targetUndecided = $request->boolean('target_undecided');

// Periksa apakah terdapat minimal satu pertanyaan yang terisi.
$hasValidQuestion = collect($request->input('questions', []))
    ->contains(function ($question) {
        return trim($question['question_text'] ?? '') !== '';
    });

// Jika Admin memilih publikasi tetapi belum ada pertanyaan,
// otomatis simpan survei sebagai Draft.
if ($action === 'publish' && !$hasValidQuestion) {
    $action = 'draft';
    $autoDrafted = true;
} else {
    $autoDrafted = false;
}

// Survei yang dipublikasikan wajib memiliki target responden.
if ($action === 'publish' && $targetUndecided) {
    throw ValidationException::withMessages([
        'targets' => 'Tentukan minimal satu kategori responden sebelum mempublikasikan survei.',
    ]);
}

$noDeadline = $request->boolean('no_deadline');

if ($action === 'publish' && !$noDeadline && !$request->filled('end_date')) {
    throw ValidationException::withMessages([
        'end_date' => 'Tanggal akhir wajib diisi jika survei memiliki batas waktu.',
    ]);
}

$uploadedFiles = [];

try {
    $survey = DB::transaction(function () use (
        $request,
        $validated,
        $action,
        $noDeadline,
        $targetUndecided,
        &$uploadedFiles
    ) {
        $survey = Survey::create([
            'admin_id' => auth()->id(),
            'unit_id' => auth()->user()->role === 'admin_unit'
             ? auth()->user()->unit_id
             : null,
            'title' => $validated['title'] ?? 'Draft tanpa judul',
            'description' => $validated['description'] ?? null,
            'status' => $action === 'publish' ? 'active' : 'draft',

            'start_date' => $request->filled('start_date')
                ? $request->input('start_date')
                : null,

            'end_date' => $noDeadline
                ? null
                : ($request->filled('end_date')
                    ? $request->input('end_date')
                    : null),

            'no_deadline' => $noDeadline,

            'allow_image_feedback' => $request->boolean(
                'allow_image_feedback'
            ),
        ]);

        // Target kosong berarti Belum Ditentukan.
        $targets = $targetUndecided
            ? []
            : ($validated['targets'] ?? []);

        foreach (array_unique($targets) as $category) {
            $survey->targets()->create([
                'category' => $category,
            ]);
        }

        foreach ($request->input('questions', []) as $question) {
            $questionText = trim($question['question_text'] ?? '');

            if ($questionText === '') {
                continue;
            }

            $survey->questions()->create([
                'question_text' => $questionText,
                'question_type' => $question['question_type'] ?? 'rating',
                'order_number' => (int) ($question['order_number'] ?? 1),
                'is_required' => isset($question['is_required'])
                    ? (bool) $question['is_required']
                    : false,
            ]);
        }

        foreach ($request->input('elements', []) as $key => $element) {
            $type = $element['type'] ?? '';

            if (!in_array($type, ['image', 'description'], true)) {
                continue;
            }

            $imagePath = null;

            if (
                $type === 'image' &&
                $request->hasFile("elements.$key.image")
            ) {
                $file = $request->file("elements.$key.image");

                $imagePath = $file->store(
                    'surveys/elements',
                    'public'
                );

                $uploadedFiles[] = $imagePath;
            }

            $survey->elements()->create([
                'element_type' => $type,
                'content' => $element['content'] ?? null,
                'image_path' => $imagePath,
                'image_caption' => $element['image_caption'] ?? null,
                'order_number' => (int) ($element['order_number'] ?? 1),
                'is_required' => isset($element['is_required'])
                    ? (bool) $element['is_required']
                    : false,
            ]);
        }

        $feedbackPrompt = trim(
            $request->input('feedback_prompt', 'Kritik & Saran')
        );

        if ($feedbackPrompt !== '') {
            $lastQuestionOrder =
                $survey->questions()->max('order_number') ?? 0;

            $lastElementOrder =
                $survey->elements()->max('order_number') ?? 0;

            $survey->elements()->create([
                'element_type' => 'feedback',
                'content' => $feedbackPrompt,
                'image_path' => null,
                'image_caption' => null,
                'order_number' => max(
                    $lastQuestionOrder,
                    $lastElementOrder
                ) + 1,
                'is_required' => false,
            ]);
        }

        return $survey;
    });

} catch (\Throwable $exception) {
    foreach ($uploadedFiles as $path) {
        Storage::disk('public')->delete($path);
    }

    throw $exception;
}

// Pesan setelah survei berhasil disimpan.
if ($autoDrafted) {
    $message = 'Survei berhasil disimpan sebagai Draft karena belum memiliki pertanyaan.';
} elseif ($action === 'publish') {
    $message = 'Survei berhasil dibuat dan dipublikasikan.';
} else {
    $message = 'Survei berhasil disimpan sebagai Draft.';
}

return redirect()
    ->route('admin.survei')
    ->with('success', $message);
}

    
/*
|--------------------------------------------------------------------------
| MENAMPILKAN DETAIL SURVEI
|--------------------------------------------------------------------------
*/
public function show(Survey $survey)
{
    $this->pastikanAksesSurvei($survey);
    $survey->load([
        'admin',
        'targets',
        'questions',
        'elements',
    ]);

    $survey->loadCount('responses');

    return view('admin.detail-survei', compact('survey'));
}


    /*
    |--------------------------------------------------------------------------
    | FORMULIR EDIT SURVEI
    |--------------------------------------------------------------------------
    */
    public function edit(Survey $survey)
    {
        $this->pastikanAksesSurvei($survey);
        $survey->load([
            'admin',
            'targets',
            'questions',
            'elements',
        ]);

        return view('admin.edit-survei', compact('survey'));
    }

/*
|--------------------------------------------------------------------------
| SIMPAN SURVEI SEBAGAI TEMPLATE
|--------------------------------------------------------------------------
*/


public function saveAsTemplate(Survey $survey)
{
    $this->pastikanAksesSurvei($survey);
    $survey->load([
        'questions',
        'targets',
        'elements',
    ]);

    if ($survey->questions->isEmpty()) {
        return redirect()->route('admin.survei')
            ->with('error', 'Survei belum memiliki pertanyaan sehingga tidak dapat disimpan sebagai template.');
    }

    $template = SurveyTemplate::where(
        'source_survey_id',
        $survey->id
    )->first();

    if ($template && $template->admin_id !== auth()->id()) {
        abort(403);
    }

    $newImagePaths = [];
    $oldImagePaths = [];

    try {
        DB::transaction(function () use (
            $survey,
            &$template,
            &$newImagePaths,
            &$oldImagePaths
        ) {
            $feedbackElement = $survey->elements
                ->firstWhere('element_type', 'feedback');

            // Buat template baru jika belum tersedia.
            if (!$template) {
                $template = SurveyTemplate::create([
                    'admin_id' => auth()->id(),
                    'source_survey_id' => $survey->id,
                    'template_type' => 'custom',
                    'is_public' => false,
                ]);
            }

            // Perbarui informasi utama template.
            $template->update([
                'name' => $survey->title,
                'description' => $survey->description,
                'start_date' => $survey->start_date,
                'end_date' => $survey->end_date,
                'no_deadline' => $survey->no_deadline,
                'allow_image_feedback' => $survey->allow_image_feedback,
                'feedback_prompt' => $feedbackElement?->content,
            ]);

            // Catat gambar lama agar dapat dibersihkan
            // setelah transaksi berhasil.
            foreach ($template->elements as $oldElement) {
                if ($oldElement->image_path) {
                    $oldImagePaths[] = $oldElement->image_path;
                }
            }

            // Hapus data turunan lama.
            $template->questions()->delete();
            $template->targets()->delete();
            $template->elements()->delete();

            // Salin seluruh target responden.
            foreach ($survey->targets as $target) {
                $template->targets()->create([
                    'category' => $target->category,
                ]);
            }

            // Salin seluruh pertanyaan.
            foreach ($survey->questions as $question) {
                $template->questions()->create([
                    'question_text' => $question->question_text,
                    'question_type' => $question->question_type,
                    'order_number' => $question->order_number,
                    'is_required' => $question->is_required,
                ]);
            }

            // Salin elemen gambar dan deskripsi.
            foreach ($survey->elements as $element) {
                if (!in_array(
                    $element->element_type,
                    ['image', 'description'],
                    true
                )) {
                    continue;
                }

                $newImagePath = null;

                if ($element->image_path) {
                    $disk = Storage::disk('public');

                    if (!$disk->exists($element->image_path)) {
                        throw new \RuntimeException(
                            'File gambar survei tidak ditemukan: '
                            . $element->image_path
                        );
                    }

                    $extension = pathinfo(
                        $element->image_path,
                        PATHINFO_EXTENSION
                    );

                    $fileName = 'element-' . $element->id;

                    if ($extension) {
                        $fileName .= '.' . $extension;
                    }

                    $newImagePath = 'survey-templates/'
                        . $template->id . '/'
                        . uniqid('', true) . '-' . $fileName;

                    $disk->makeDirectory(
                        'survey-templates/' . $template->id
                    );

                    if (!$disk->copy(
                        $element->image_path,
                        $newImagePath
                    )) {
                        throw new \RuntimeException(
                            'Gagal menyalin gambar ke Bank Survei.'
                        );
                    }

                    $newImagePaths[] = $newImagePath;
                }

                $template->elements()->create([
                    'element_type' => $element->element_type,
                    'content' => $element->content,
                    'image_path' => $newImagePath,
                    'image_caption' => $element->image_caption,
                    'order_number' => $element->order_number,
                    'is_required' => $element->is_required,
                ]);
            }
        });

        // Hapus gambar lama hanya setelah transaksi berhasil.
        foreach (array_unique($oldImagePaths) as $path) {
            Storage::disk('public')->delete($path);
        }

    } catch (\Throwable $exception) {
        // Bersihkan gambar baru jika proses gagal.
        foreach ($newImagePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        report($exception);

        return redirect()->route('admin.survei')
            ->with('error', 'Gagal menyimpan atau memperbarui template. Silakan periksa data dan file gambar survei.');
    }

    return redirect()->route('admin.survei')
        ->with(
            'success',
            'Template berhasil disimpan atau diperbarui di Bank Survei.'
        );
}


    /*
    |--------------------------------------------------------------------------
    | MEMPERBARUI SURVEI
    |--------------------------------------------------------------------------
    */
    
public function update(Request $request, Survey $survey)
{
    $this->pastikanAksesSurvei($survey);
    $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',

        'status' => 'required|in:draft,active,closed',

        'targets' => 'nullable|array',
        'targets.*' => 'in:mahasiswa,dosen,karyawan,alumni,lainnya',
        'target_undecided' => 'nullable|boolean',

        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',

        'no_deadline' => 'nullable|boolean',
        'allow_image_feedback' => 'nullable|boolean',

        'questions' => 'nullable|array',
        'questions.*.question_text' => 'nullable|string',
        'questions.*.question_type' => 'required_with:questions.*.question_text|in:rating,text',
        'questions.*.is_required' => 'nullable|boolean',
        'questions.*.order_number' => 'nullable|integer|min:1',

        'elements' => 'nullable|array',
        'elements.*.type' => 'required|in:image,description',
        'elements.*.content' => 'nullable|string',
        'elements.*.image_caption' => 'nullable|string|max:255',
        'elements.*.image' => 'nullable|image|max:5120',
        'elements.*.existing_image_path' => 'nullable|string',
        'elements.*.order_number' => 'nullable|integer|min:1',

        'feedback_prompt' => 'nullable|string',
    ];

    $validated = $request->validate($rules);

    // Periksa apakah minimal satu pertanyaan sudah diisi.
    $hasValidQuestion = collect(
        $request->input('questions', [])
    )->contains(function ($question) {
        return trim($question['question_text'] ?? '') !== '';
    });

    // Ambil status yang dipilih Admin.
    $status = $validated['status'];

    // Jika tidak ada pertanyaan, status Aktif otomatis menjadi Draft.
    $autoDrafted = false;

    if ($status === 'active' && !$hasValidQuestion) {
        $status = 'draft';
        $autoDrafted = true;
    }

    $targetUndecided = $request->boolean('target_undecided');

    $targets = $targetUndecided
        ? []
        : ($validated['targets'] ?? []);

    // Survei aktif wajib memiliki target responden.
    if (
        $status === 'active' &&
        (empty($targets) || $targetUndecided)
    ) {
        throw ValidationException::withMessages([
            'targets' => 'Survei aktif wajib memiliki minimal satu target responden.',
        ]);
    }

    $noDeadline = $request->boolean('no_deadline');

    // Survei aktif wajib memiliki tanggal akhir jika menggunakan batas waktu.
    if (
        $status === 'active' &&
        !$noDeadline &&
        !$request->filled('end_date')
    ) {
        throw ValidationException::withMessages([
            'end_date' => 'Tanggal akhir wajib diisi jika survei aktif memiliki batas waktu.',
        ]);
    }

    $uploadedFiles = [];
    $oldFiles = [];

    try {
        DB::transaction(function () use (
            $request,
            $survey,
            $validated,
            $status,
            $noDeadline,
            $targets,
            &$uploadedFiles,
            &$oldFiles
        ) {
            $oldFiles = $survey->elements()
                ->whereNotNull('image_path')
                ->pluck('image_path')
                ->filter()
                ->all();

            $survey->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => $status,

                'start_date' => $request->filled('start_date')
                    ? $request->input('start_date')
                    : null,

                'end_date' => $noDeadline
                    ? null
                    : ($request->filled('end_date')
                        ? $request->input('end_date')
                        : null),

                'no_deadline' => $noDeadline,

                'allow_image_feedback' => $request->boolean(
                    'allow_image_feedback'
                ),
            ]);

            // Perbarui target responden.
            $survey->targets()->delete();

            foreach (array_unique($targets) as $category) {
                $survey->targets()->create([
                    'category' => $category,
                ]);
            }

            // Perbarui pertanyaan.
            $survey->questions()->delete();

            foreach ($request->input('questions', []) as $question) {
                $questionText = trim($question['question_text'] ?? '');

                if ($questionText === '') {
                    continue;
                }

                $survey->questions()->create([
                    'question_text' => $questionText,
                    'question_type' => $question['question_type'] ?? 'rating',
                    'order_number' => (int) ($question['order_number'] ?? 1),
                    'is_required' => isset($question['is_required'])
                        ? (bool) $question['is_required']
                        : false,
                ]);
            }

            // Perbarui elemen survei.
            $survey->elements()->delete();

            foreach ($request->input('elements', []) as $key => $element) {
    $type = $element['type'] ?? '';

    if (!in_array($type, ['image', 'description'], true)) {
        continue;
    }

    $imagePath = null;

    if ($type === 'image') {
        // Jika admin mengunggah gambar baru.
        if ($request->hasFile("elements.$key.image")) {
            $file = $request->file("elements.$key.image");

            $imagePath = $file->store(
                'surveys/elements',
                'public'
            );

            $uploadedFiles[] = $imagePath;
        }

        // Jika gambar berasal dari template.
        
elseif (!empty($element['existing_image_path'])) {
    $sourcePath = $element['existing_image_path'];
    $disk = Storage::disk('public');

    // Pastikan file sumber benar-benar tersedia.
    if (!$disk->exists($sourcePath)) {
        throw new \RuntimeException(
            'Gambar yang digunakan tidak ditemukan.'
        );
    }

    // Jika gambar merupakan gambar lama milik survei ini,
    // gunakan kembali file yang sama tanpa menyalinnya.
    if (
        str_starts_with($sourcePath, 'surveys/elements/') &&
        in_array($sourcePath, $oldFiles, true)
    ) {
        $imagePath = $sourcePath;
    }

    // Jika gambar berasal dari Bank Survei/template,
    // salin ke folder elemen survei.
    elseif (str_starts_with($sourcePath, 'survey-templates/')) {
        $extension = pathinfo(
            $sourcePath,
            PATHINFO_EXTENSION
        );

        $fileName = bin2hex(random_bytes(16));

        if ($extension) {
            $fileName .= '.' . $extension;
        }

        $imagePath = 'surveys/elements/' . $fileName;

        if (!$disk->copy($sourcePath, $imagePath)) {
            throw new \RuntimeException(
                'Gagal menyalin gambar dari template.'
            );
        }

        $uploadedFiles[] = $imagePath;
    }

    // Tolak path lain yang bukan milik survei atau template.
    else {
        throw new \RuntimeException(
            'Lokasi gambar tidak valid.'
        );
    }
}

    }

    $survey->elements()->create([
        'element_type' => $type,
        'content' => $element['content'] ?? null,
        'image_path' => $imagePath,
        'image_caption' => $element['image_caption'] ?? null,
        'order_number' => (int) ($element['order_number'] ?? 1),
        'is_required' => isset($element['is_required'])
            ? (bool) $element['is_required']
            : false,
    ]);
}

            // Simpan kembali bagian Kritik & Saran.
            $feedbackPrompt = trim(
                $request->input('feedback_prompt', 'Kritik & Saran')
            );

            if ($feedbackPrompt !== '') {
                $lastQuestionOrder =
                    $survey->questions()->max('order_number') ?? 0;

                $lastElementOrder =
                    $survey->elements()->max('order_number') ?? 0;

                $survey->elements()->create([
                    'element_type' => 'feedback',
                    'content' => $feedbackPrompt,
                    'image_path' => null,
                    'image_caption' => null,
                    'order_number' => max(
                        $lastQuestionOrder,
                        $lastElementOrder
                    ) + 1,
                    'is_required' => false,
                ]);
            }
        });

    } catch (\Throwable $exception) {
        foreach ($uploadedFiles as $path) {
            Storage::disk('public')->delete($path);
        }

        throw $exception;
    }

    // Hapus gambar lama hanya jika tidak lagi digunakan.
    $currentFiles = $survey->elements()
        ->whereNotNull('image_path')
        ->pluck('image_path')
        ->filter()
        ->all();

    foreach ($oldFiles as $path) {
        if (!in_array($path, $currentFiles, true)) {
            Storage::disk('public')->delete($path);
        }
    }

    // Pesan sesuai hasil penyimpanan.
    if ($autoDrafted) {
        $message = 'Survei berhasil diperbarui sebagai Draft karena belum memiliki pertanyaan.';
    } else {
        $message = 'Survei berhasil diperbarui.';
    }

    return redirect()
        ->route('admin.survei')
        ->with('success', $message);
}


    
/*
|--------------------------------------------------------------------------
| HASIL SURVEI
|--------------------------------------------------------------------------
*/
public function hasil(Survey $survey)
{
    $this->pastikanAksesSurvei($survey);
    $survey->load([
        'admin',
        'targets',
        'questions',
        'elements',
    ]);

    $responses = \App\Models\Response::with('answers')
        ->where('survey_id', $survey->id)
        ->latest()
        ->get();

    $totalResponses = $responses->count();

    $questionResults = [];

    foreach ($survey->questions as $question) {
        $answers = \App\Models\Answer::where(
            'question_id',
            $question->id
        )->get();

        $ratings = $answers
            ->whereNotNull('rating_value')
            ->pluck('rating_value');

        $questionResults[] = [
            'question' => $question,
            'total_answers' => $answers->count(),
            'average_rating' => $ratings->isNotEmpty()
                ? round($ratings->avg(), 2)
                : null,
            'rating_distribution' => [
                1 => $ratings->filter(fn ($value) => $value == 1)->count(),
                2 => $ratings->filter(fn ($value) => $value == 2)->count(),
                3 => $ratings->filter(fn ($value) => $value == 3)->count(),
                4 => $ratings->filter(fn ($value) => $value == 4)->count(),
                5 => $ratings->filter(fn ($value) => $value == 5)->count(),
            ],
        ];
    }

    return view('admin.hasil-survei', compact(
        'survey',
        'responses',
        'totalResponses',
        'questionResults'
    ));
}


    /*
    |--------------------------------------------------------------------------
    | EKSPOR DATA SURVEI
    |--------------------------------------------------------------------------
    */
    

public function export(Request $request)
{
    $this->pastikanAdmin();

    $user = auth()->user();

    // Query dasar ekspor.
    $query = Survey::query();

    // Admin Unit hanya dapat mengekspor survei unitnya.
    if ($user->role === 'admin_unit') {
        $query->where('unit_id', $user->unit_id);
    }

    // Ekspor semua survei yang memiliki respons.
    if ($request->boolean('all')) {
        $surveys = $query
            ->whereHas('responses')
            ->orderBy('id')
            ->get();
    } else {
        $validated = $request->validate([
            'survey_ids' => 'required|array|min:1',
            'survey_ids.*' => 'required|integer|distinct|exists:surveys,id',
        ]);

        $surveys = $query
            ->whereIn('id', $validated['survey_ids'])
            ->whereHas('responses')
            ->orderBy('id')
            ->get();
    }

    if ($surveys->isEmpty()) {
        return redirect()->back()->with(
            'error',
            'Tidak ada survei yang memiliki respons untuk diekspor.'
        );
    }

    $filename = 'data-survei-unsada-' . now()->format('Ymd-His') . '.xlsx';

    return Excel::download(
        new SurveysExport($surveys),
        $filename
    );
}



/*
|--------------------------------------------------------------------------
| MEMPUBLIKASIKAN SURVEI
|--------------------------------------------------------------------------
*/
public function publish(Survey $survey)
{
    $this->pastikanAksesSurvei($survey);
    // Hanya survei Draft yang dapat dipublikasikan.
    if ($survey->status !== 'draft') {
        return redirect()
            ->route('admin.survei')
            ->with('error', 'Survei ini bukan berstatus Draft.');
    }

    // Periksa kelengkapan survei.
    if (empty($survey->title) || $survey->title === 'Draft tanpa judul') {
        return back()->with('error', 'Judul survei belum diisi.');
    }

    if (!$survey->targets()->exists()) {
        return back()->with('error', 'Tentukan target responden terlebih dahulu.');
    }

    if (!$survey->questions()->exists()) {
        return back()->with('error', 'Tambahkan minimal satu pertanyaan.');
    }

    if (!$survey->no_deadline && !$survey->end_date) {
        return back()->with('error', 'Tanggal akhir survei belum ditentukan.');
    }

    // Publikasikan survei.
    $survey->update([
        'status' => 'active',
    ]);

    return redirect()
        ->route('admin.survei')
        ->with('success', 'Survei berhasil dipublikasikan.');
}


    
    /*
    |--------------------------------------------------------------------------
    | TEMPAT SAMPAH SURVEI
    |--------------------------------------------------------------------------
    */

    // Menampilkan daftar survei yang sudah dihapus.
    public function trashed()
    {
        $this->pastikanAdmin();

        $user = auth()->user();

        $query = Survey::onlyTrashed()
            ->with(['admin', 'unit'])
            ->latest('deleted_at');

        // Admin Unit hanya melihat survei milik unitnya.
        if ($user->role === 'admin_unit') {
            $query->where('unit_id', $user->unit_id);
        }

        $surveys = $query->paginate(10);

        return view('admin.tempat-sampah-survei', compact('surveys'));
    }

    /*
    |--------------------------------------------------------------------------
    | MEMULIHKAN SURVEI
    |--------------------------------------------------------------------------
    */

    public function restore($id)
    {
        $this->pastikanAdmin();

        $survey = Survey::onlyTrashed()->findOrFail($id);

        $this->pastikanAksesSurvei($survey);

        $survey->restore();

        return redirect()
            ->route('admin.survei.trashed')
            ->with('success', 'Survei berhasil dipulihkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | MENGHAPUS SURVEI PERMANEN
    |--------------------------------------------------------------------------
    */

    public function forceDelete($id)
    {
        $this->pastikanAdmin();

        $survey = Survey::onlyTrashed()->findOrFail($id);

        $this->pastikanAksesSurvei($survey);

        // Ambil lokasi gambar elemen survei.
        $imagePaths = $survey->elements()
            ->whereNotNull('image_path')
            ->pluck('image_path')
            ->filter()
            ->all();

        // Ambil lokasi lampiran jawaban responden.
        $attachmentPaths = $survey->responses()
            ->with('answers')
            ->get()
            ->flatMap(function ($response) {
                return $response->answers->pluck('attachment_path');
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        // Hapus data survei dan seluruh relasinya.
        // Foreign key cascade menangani data terkait.
        DB::transaction(function () use ($survey) {
            $survey->forceDelete();
        });

        // File baru dihapus setelah penghapusan database berhasil.
        $allPaths = array_unique(array_merge(
            $imagePaths,
            $attachmentPaths
        ));

        foreach ($allPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.survei.trashed')
            ->with('success', 'Survei dan seluruh data terkait berhasil dihapus permanen.');
    }

    /*
    |--------------------------------------------------------------------------
    | MEMINDAHKAN SURVEI KE TEMPAT SAMPAH
    |--------------------------------------------------------------------------
    */

    public function destroy(Survey $survey)
    {
        $this->pastikanAksesSurvei($survey);

        $survey->delete();

        return redirect()
            ->route('admin.survei')
            ->with('success', 'Survei berhasil dipindahkan ke Tempat Sampah.');
    }
}
 