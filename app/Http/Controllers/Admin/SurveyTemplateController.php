<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SurveyTemplateController extends Controller
{
        private function pastikanAdmin()
    {
        $user = auth()->user();

        if (
            !$user ||
            !in_array($user->role, ['admin', 'admin_unit'], true)
        ) {
            abort(403, 'Kamu tidak memiliki akses ke Bank Survei.');
        }
    }

    /**
     * Menampilkan halaman Bank Survei.
     * Semua admin dapat melihat template dari seluruh admin.
     */
    public function index(Request $request)
    {
        $this->pastikanAdmin();
        $query = SurveyTemplate::with(['admin', 'questions']);

        if ($request->filled('type')) {
            if ($request->type === 'system') {
                $query->where('template_type', 'system');
            } elseif ($request->type === 'custom') {
                $query->where('template_type', 'custom');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $templates = $query->latest()->paginate(9)->withQueryString();

        $totalSystem = SurveyTemplate::where('template_type', 'system')->count();
        $totalCustom = SurveyTemplate::where('template_type', 'custom')->count();

        return view('admin.bank-survei', compact(
            'templates',
            'totalSystem',
            'totalCustom'
        ));
    }

    /**
     * Menampilkan formulir identitas template baru.
     */
    public function create()
    {
        $this->pastikanAdmin();
        return view('admin.buat-template');
    }

    /**
     * Menyimpan identitas template sementara di session.
     * Belum ada data yang dibuat di database pada tahap ini.
     */
    public function store(Request $request)
    {
        $this->pastikanAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama template wajib diisi.',
            'name.max' => 'Nama template maksimal 255 karakter.',
        ]);

        $request->session()->put('survey_template_draft', [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.bank-survei.draft.edit')
            ->with('success', 'Identitas template siap. Silakan susun kerangkanya.');
    }

    /**
     * Menampilkan halaman penyusunan kerangka template sementara.
     */
    public function editDraft(Request $request)
    {
        $this->pastikanAdmin();
        $templateDraft = $request->session()->get('survey_template_draft');

        if (!$templateDraft) {
            return redirect()
                ->route('admin.bank-survei')
                ->with('error', 'Tidak ada pembuatan template yang sedang berlangsung.');
        }

        return view('admin.buat-survei', [
            'template' => null,
            'templateDraft' => $templateDraft,
            'isTemplateBuilder' => true,
            'isTemplateDraft' => true,
        ]);
    }

    /**
     * Menyimpan template baru beserta kerangkanya ke database.
     * Proses ini baru dijalankan ketika tombol Simpan Template ditekan.
     */
    public function saveDraft(Request $request)
    {
        $this->pastikanAdmin();
        $templateDraft = $request->session()->get('survey_template_draft');

        if (!$templateDraft) {
            return redirect()
                ->route('admin.bank-survei')
                ->with('error', 'Sesi pembuatan template tidak ditemukan. Silakan mulai kembali.');
        }

        $validated = $request->validate([
            'questions' => 'nullable|array',
            'questions.*.question_text' => 'nullable|string',
            'questions.*.question_type' => 'required|in:rating,text',
            'questions.*.order_number' => 'required|integer|min:1',
            'questions.*.is_required' => 'nullable|boolean',

            'elements' => 'nullable|array',
            'elements.*.type' => 'required|in:image,description',
            'elements.*.order_number' => 'required|integer|min:1',
            'elements.*.content' => 'nullable|string',
            'elements.*.image' => 'nullable|image|max:5120',
            'elements.*.image_caption' => 'nullable|string|max:255',
        ], [
            'questions.*.question_type.required' => 'Jenis pertanyaan tidak valid.',
            'elements.*.type.required' => 'Jenis elemen tidak valid.',
            'elements.*.image.image' => 'File yang diunggah harus berupa gambar.',
            'elements.*.image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $newImagePaths = [];

        try {
            DB::transaction(function () use (
                $templateDraft,
                $validated,
                &$newImagePaths
            ) {
                // Buat identitas template di database.
                $template = SurveyTemplate::create([
                    'admin_id' => auth()->id(),
                    'name' => $templateDraft['name'],
                    'description' => $templateDraft['description'] ?? null,
                    'template_type' => 'custom',
                    'is_public' => true,
                ]);

                /*
                 * SIMPAN SEMUA KARTU PERTANYAAN
                 *
                 * question_text boleh kosong.
                 * Kartu tetap disimpan agar bisa dilengkapi
                 * ketika template digunakan untuk membuat survei.
                 */
                foreach ($validated['questions'] ?? [] as $question) {
                    $template->questions()->create([
                        'question_text' => trim($question['question_text'] ?? ''),
                        'question_type' => $question['question_type'],
                        'order_number' => $question['order_number'],
                        'is_required' => (bool) ($question['is_required'] ?? false),
                    ]);
                }

                /*
                 * SIMPAN ELEMEN GAMBAR DAN DESKRIPSI
                 */
                foreach ($validated['elements'] ?? [] as $element) {
                    $imagePath = null;

                    if (
                        $element['type'] === 'image' &&
                        !empty($element['image'])
                    ) {
                        $imagePath = $element['image']->store(
                            'survey-templates/' . $template->id,
                            'public'
                        );

                        if (!$imagePath) {
                            throw new \RuntimeException(
                                'Gagal menyimpan gambar template.'
                            );
                        }

                        $newImagePaths[] = $imagePath;
                    }

                    $template->elements()->create([
                        'element_type' => $element['type'],

                        'content' => $element['type'] === 'description'
                            ? ($element['content'] ?? null)
                            : null,

                        'image_path' => $imagePath,

                        'image_caption' => $element['type'] === 'image'
                            ? ($element['image_caption'] ?? null)
                            : null,

                        'order_number' => $element['order_number'],
                        'is_required' => false,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Bersihkan gambar jika penyimpanan database gagal.
            foreach ($newImagePaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        // Hapus identitas sementara setelah template berhasil disimpan.
        $request->session()->forget('survey_template_draft');

        return redirect()
            ->route('admin.bank-survei')
            ->with('success', 'Template berhasil disimpan ke Bank Survei.');
    }

    /**
     * Membatalkan pembuatan template sementara.
     */
    public function cancelDraft(Request $request)
    {
        $this->pastikanAdmin();
        $request->session()->forget('survey_template_draft');

        return redirect()
            ->route('admin.bank-survei')
            ->with('success', 'Pembuatan template dibatalkan.');
    }

    /**
     * Menampilkan penyusunan kerangka template yang sudah tersimpan.
     * Hanya pembuat template yang dapat mengedit kerangkanya.
     */
    public function edit(SurveyTemplate $template)
    {
        $this->pastikanAdmin();
        if (
            $template->template_type !== 'custom' ||
            (int) $template->admin_id !== (int) auth()->id()
        ) {
            abort(403);
        }

        $template->load([
            'questions',
            'elements',
        ]);

        return view('admin.buat-survei', [
            'template' => $template,
            'isTemplateBuilder' => true,
            'isTemplateDraft' => false,
        ]);
    }

    /**
     * Memperbarui kerangka template yang sudah tersimpan.
     */
    public function update(Request $request, SurveyTemplate $template)
    {
        $this->pastikanAdmin();
        if (
            $template->template_type !== 'custom' ||
            (int) $template->admin_id !== (int) auth()->id()
        ) {
            abort(403);
        }

        $validated = $request->validate([
            'questions' => 'nullable|array',
            'questions.*.question_text' => 'nullable|string',
            'questions.*.question_type' => 'required|in:rating,text',
            'questions.*.order_number' => 'required|integer|min:1',
            'questions.*.is_required' => 'nullable|boolean',

            'elements' => 'nullable|array',
            'elements.*.type' => 'required|in:image,description',
            'elements.*.order_number' => 'required|integer|min:1',
            'elements.*.content' => 'nullable|string',
            'elements.*.image' => 'nullable|image|max:5120',
            'elements.*.image_caption' => 'nullable|string|max:255',
            'elements.*.existing_image_path' => 'nullable|string|max:2048',
        ], [
            'questions.*.question_type.required' => 'Jenis pertanyaan tidak valid.',
            'elements.*.type.required' => 'Jenis elemen tidak valid.',
            'elements.*.image.image' => 'File yang diunggah harus berupa gambar.',
            'elements.*.image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $oldImagePaths = $template->elements()
            ->whereNotNull('image_path')
            ->pluck('image_path')
            ->all();

        $newImagePaths = [];
        $keptImagePaths = [];

        try {
            DB::transaction(function () use (
                $template,
                $validated,
                $oldImagePaths,
                &$newImagePaths,
                &$keptImagePaths
            ) {
                $template->questions()->delete();
                $template->elements()->delete();

                // Simpan pertanyaan, termasuk yang teksnya masih kosong.
                foreach ($validated['questions'] ?? [] as $question) {
                    $template->questions()->create([
                        'question_text' => trim($question['question_text'] ?? ''),
                        'question_type' => $question['question_type'],
                        'order_number' => $question['order_number'],
                        'is_required' => (bool) ($question['is_required'] ?? false),
                    ]);
                }

                // Simpan elemen gambar dan deskripsi.
                foreach ($validated['elements'] ?? [] as $element) {
                    $imagePath = null;

                    if ($element['type'] === 'image') {
                        if (!empty($element['image'])) {
                            $imagePath = $element['image']->store(
                                'survey-templates/' . $template->id,
                                'public'
                            );

                            if (!$imagePath) {
                                throw new \RuntimeException(
                                    'Gagal menyimpan gambar template.'
                                );
                            }

                            $newImagePaths[] = $imagePath;
                        } else {
                            $existingPath = $element['existing_image_path'] ?? null;

                            if (
                                $existingPath &&
                                in_array($existingPath, $oldImagePaths, true)
                            ) {
                                $imagePath = $existingPath;
                                $keptImagePaths[] = $existingPath;
                            }
                        }
                    }

                    $template->elements()->create([
                        'element_type' => $element['type'],

                        'content' => $element['type'] === 'description'
                            ? ($element['content'] ?? null)
                            : null,

                        'image_path' => $imagePath,

                        'image_caption' => $element['type'] === 'image'
                            ? ($element['image_caption'] ?? null)
                            : null,

                        'order_number' => $element['order_number'],
                        'is_required' => false,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($newImagePaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        // Hapus gambar lama yang sudah tidak digunakan.
        $imagesToDelete = array_diff(
            $oldImagePaths,
            $keptImagePaths
        );

        foreach ($imagesToDelete as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.bank-survei')
            ->with('success', 'Kerangka template berhasil diperbarui.');
    }

    /**
     * Menampilkan detail template.
     * Semua admin dapat melihat detail template.
     */
    public function show(SurveyTemplate $template)
    {
        $this->pastikanAdmin();
        $template->load([
            'admin',
            'questions',
            'targets',
            'elements',
        ]);

        return view('admin.detail-template', compact('template'));
    }

    /**
     * Menghapus template.
     * Hanya pembuat template kustom yang boleh menghapusnya.
     */
    
public function destroy(SurveyTemplate $template)
{
    $this->pastikanAdmin();

    // Template bawaan sistem tidak boleh dihapus.
    if ($template->template_type !== 'custom') {
        abort(403, 'Template bawaan sistem tidak dapat dihapus.');
    }

    $user = auth()->user();

    // Admin Unit hanya boleh menghapus template miliknya sendiri.
    // Admin utama boleh menghapus semua template custom.
    if (
        $user->role === 'admin_unit' &&
        (int) $template->admin_id !== (int) $user->id
    ) {
        abort(403, 'Kamu hanya dapat menghapus template milikmu sendiri.');
    }

    $imagePaths = $template->elements()
        ->whereNotNull('image_path')
        ->pluck('image_path')
        ->all();

    DB::transaction(function () use ($template) {
        $template->delete();
    });

    foreach ($imagePaths as $path) {
        Storage::disk('public')->delete($path);
    }

    return redirect()
        ->route('admin.bank-survei', ['type' => 'custom'])
        ->with('success', 'Template berhasil dihapus dari Bank Survei.');
}


    /**
     * Menampilkan halaman riwayat pengisian survei untuk responden.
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

    return view('responden.riwayat.index', compact('user', 'responses'));
}
}
