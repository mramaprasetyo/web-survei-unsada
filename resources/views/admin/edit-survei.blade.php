<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Survei - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F5F7FF;
            color: #172B4D;
            font-size: 15px;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #004680;
            padding: 25px 18px;
            color: #FFFFFF;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            background: #FFFFFF;
            border-radius: 8px;
            padding: 3px;
        }

        .brand-info h3 {
            font-size: 15px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.5;
        }

        .brand-info p {
            font-size: 11px;
            color: #D6E8F7;
            margin-top: 4px;
        }

        .menu-title {
            font-size: 11px;
            font-weight: 700;
            color: #B8D2E8;
            margin: 30px 10px 13px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            margin-bottom: 6px;
            border-radius: 8px;
            color: #E5EFF8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .menu a .material-symbols-outlined {
            font-size: 21px;
        }

        .menu a.active {
            background: #FFFFFF;
            color: #004680;
            font-weight: 700;
        }

        .menu a:hover:not(.active) {
            background: rgba(255,255,255,.15);
            color: #FFFFFF;
        }

        .main {
            margin-left: 260px;
            padding: 38px 45px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .breadcrumb {
            font-size: 13px;
            color: #64748B;
            margin-bottom: 10px;
        }

        .breadcrumb a {
            color: #004680;
            text-decoration: none;
            font-weight: 600;
        }

        h1 {
            font-size: 28px;
            font-weight: 800;
        }

        .top-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            background: #FFFFFF;
            color: #475569;
            border: 1px solid #E1E7F0;
        }

        .btn-primary {
            background: #004680;
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background: #00365F;
        }

        .btn-light {
            background: #E8F1FA;
            color: #004680;
        }

        .btn-danger {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .btn:hover {
            opacity: .88;
        }

        .content {
            max-width: 1100px;
        }

        .card {
            background: #FFFFFF;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 28px;
            margin-bottom: 22px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .required {
            color: #D9363E;
        }

        .hint {
            font-size: 12px;
            color: #64748B;
            line-height: 1.7;
            margin-top: 7px;
        }

        input[type="text"],
        input[type="datetime-local"],
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #172B4D;
            background: #FFFFFF;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #004680;
            box-shadow: 0 0 0 3px rgba(0,70,128,.1);
        }

        textarea {
            min-height: 105px;
            resize: vertical;
            line-height: 1.7;
        }

        .target-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .target-option {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 13px;
            border: 1px solid #E1E7F0;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .target-option input,
        .check-option input {
            width: 17px;
            height: 17px;
            accent-color: #004680;
        }

        .date-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .check-option {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .element-card {
            border: 1px solid #DCE4EF;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            background: #FFFFFF;
        }

        .element-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .element-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 800;
        }

        .element-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #E8F1FA;
            color: #004680;
        }

        .element-actions {
            display: flex;
            gap: 6px;
        }

        .icon-btn {
            width: 33px;
            height: 33px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 7px;
            background: #F1F5F9;
            color: #475569;
            cursor: pointer;
        }

        .icon-btn:hover {
            background: #E2E8F0;
        }

        .icon-btn.delete {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .image-preview {
            max-width: 100%;
            max-height: 220px;
            display: block;
            object-fit: contain;
            border-radius: 8px;
            margin: 12px 0;
            border: 1px solid #E1E7F0;
        }

        .element-divider {
            border: none;
            border-top: 1px solid #E1E7F0;
            margin: 18px 0;
        }

        .add-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .feedback-box {
            background: #F8FAFC;
            border: 1px solid #E1E7F0;
            padding: 20px;
            border-radius: 10px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
        }

        .error-text {
            color: #B91C1C;
            font-size: 12px;
            margin-top: 6px;
        }

        .bottom-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 35px;
        }

        @media (max-width: 900px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }

            .target-list,
            .date-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">
        <div class="brand-info">
            <h3>Universitas Darma Persada</h3>
            
        </div>
    </div>

    <nav class="menu">
        <a href="{{ route('admin.survei') }}">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali ke Kelola Survei
        </a>
    </nav>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin.survei') }}">Kelola Survei</a>
                / Edit Survei
            </div>
            <h1>Edit Survei</h1>
        </div>
    </div>

    <div class="content">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul style="margin:8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            id="editSurveyForm"
            action="{{ route('admin.survei.update', $survey->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- INFORMASI DASAR --}}
            <section class="card">
                <h2 class="card-title">Informasi Survei</h2>

                <div class="form-group">
                    <label for="title">Judul Survei <span class="required">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $survey->title) }}"
                        placeholder="Masukkan judul survei"
                        required
                    >
                    @error('title')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Survei</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Jelaskan tujuan survei ini..."
                    >{{ old('description', $survey->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="status">Status Survei</label>
                    <select name="status" id="status">
                        <option value="draft" {{ old('status', $survey->status) === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="active" {{ old('status', $survey->status) === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="closed" {{ old('status', $survey->status) === 'closed' ? 'selected' : '' }}>
                            Ditutup
                        </option>
                    </select>
                    <p class="hint">Pilih status sesuai kondisi survei yang ingin diterapkan.</p>
                </div>
            </section>

            {{-- TARGET RESPONDEN --}}
            
<section class="card">
    <h2 class="card-title">Target Responden</h2>

    @php
        $selectedTargets = old(
            'targets',
            $survey->targets->pluck('category')->toArray()
        );

        $targetUndecided = old(
            'target_undecided',
            $survey->targets->isEmpty()
        );
    @endphp

    <div class="target-list">
        @foreach ([
            'mahasiswa' => 'Mahasiswa',
            'dosen' => 'Dosen',
            'karyawan' => 'Karyawan',
            'alumni' => 'Alumni',
            'lainnya' => 'Lainnya'
        ] as $value => $label)

            <label class="target-option">
                <input
                    type="checkbox"
                    name="targets[]"
                    value="{{ $value }}"
                    class="target-category"
                    {{ in_array($value, $selectedTargets) ? 'checked' : '' }}
                >
                {{ $label }}
            </label>

        @endforeach

        <label class="target-option">
            <input
                type="checkbox"
                name="target_undecided"
                id="targetUndecided"
                value="1"
                {{ $targetUndecided ? 'checked' : '' }}
            >
            Belum Ditentukan
        </label>
    </div>

    <p class="hint">
        Pilih kategori responden yang diperbolehkan mengisi survei ini.
        Pilih Belum Ditentukan jika target responden belum ditetapkan.
    </p>
</section>


            {{-- PERIODE --}}
            <section class="card">
                <h2 class="card-title">Periode Survei</h2>

                <div class="date-grid">
                    <div class="form-group">
                        <label for="start_date">Tanggal Mulai</label>
                        <input
                            type="datetime-local"
                            id="start_date"
                            name="start_date"
                            value="{{ old('start_date', $survey->start_date ? $survey->start_date->format('Y-m-d\TH:i') : '') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="end_date">Tanggal Berakhir</label>
                        <input
                            type="datetime-local"
                            id="end_date"
                            name="end_date"
                            value="{{ old('end_date', $survey->end_date ? $survey->end_date->format('Y-m-d\TH:i') : '') }}"
                        >
                    </div>
                </div>

                <label class="check-option">
                    <input
                        type="checkbox"
                        name="no_deadline"
                        id="no_deadline"
                        value="1"
                        {{ old('no_deadline', $survey->no_deadline) ? 'checked' : '' }}
                    >
                    Survei tidak memiliki batas waktu
                </label>
            </section>

            {{-- PERTANYAAN DAN ELEMEN --}}
            <section class="card">
                <h2 class="card-title">Pertanyaan dan Konten Survei</h2>

                <div id="surveyElements">

                    @php
                        $allItems = collect();

                        foreach ($survey->questions as $question) {
                            $allItems->push([
                                'kind' => 'question',
                                'order' => $question->order_number,
                                'data' => $question
                            ]);
                        }

                        foreach ($survey->elements as $element) {
                            if ($element->element_type !== 'feedback') {
                                $allItems->push([
                                    'kind' => 'element',
                                    'order' => $element->order_number,
                                    'data' => $element
                                ]);
                            }
                        }

                        $allItems = $allItems->sortBy('order')->values();
                    @endphp

                    @foreach ($allItems as $index => $entry)
                        @php
                            $item = $entry['data'];
                            $key = $item->id;
                        @endphp

                        @if ($entry['kind'] === 'question')
                            <div class="element-card survey-item" data-kind="question">
                                <input type="hidden" name="questions[{{ $key }}][id]" value="{{ $item->id }}">
                                <input type="hidden" name="questions[{{ $key }}][order_number]" class="order-input" value="{{ $item->order_number }}">

                                <div class="element-header">
                                    <div class="element-label">
                                        <span class="element-icon material-symbols-outlined">quiz</span>
                                        Pertanyaan
                                    </div>

                                    <div class="element-actions">
                                        <button type="button" class="icon-btn move-up" title="Naikkan">
                                            <span class="material-symbols-outlined">arrow_upward</span>
                                        </button>
                                        <button type="button" class="icon-btn move-down" title="Turunkan">
                                            <span class="material-symbols-outlined">arrow_downward</span>
                                        </button>
                                        <button type="button" class="icon-btn delete remove-item" title="Hapus">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Pertanyaan <span class="required">*</span></label>
                                    <textarea
                                        name="questions[{{ $key }}][question_text]"
                                        required
                                    >{{ $item->question_text }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Jenis Pertanyaan</label>
                                    <select name="questions[{{ $key }}][question_type]">
                                        <option value="rating" {{ $item->question_type === 'rating' ? 'selected' : '' }}>
                                            Penilaian 1–5
                                        </option>
                                        <option value="text" {{ $item->question_type === 'text' ? 'selected' : '' }}>
                                            Pertanyaan Esai
                                        </option>
                                    </select>
                                </div>

                                <label class="check-option">
                                    <input
                                        type="checkbox"
                                        name="questions[{{ $key }}][is_required]"
                                        value="1"
                                        {{ $item->is_required ? 'checked' : '' }}
                                    >
                                    Pertanyaan wajib diisi
                                </label>
                            </div>
                        @else
                            @if ($item->element_type === 'description')
                                <div class="element-card survey-item" data-kind="description">
                                    <input type="hidden" name="elements[{{ $key }}][id]" value="{{ $item->id }}">
                                    <input type="hidden" name="elements[{{ $key }}][type]" value="description">
                                    <input type="hidden" name="elements[{{ $key }}][order_number]" class="order-input" value="{{ $item->order_number }}">

                                    <div class="element-header">
                                        <div class="element-label">
                                            <span class="element-icon material-symbols-outlined">notes</span>
                                            Deskripsi Tambahan
                                        </div>

                                        <div class="element-actions">
                                            <button type="button" class="icon-btn move-up" title="Naikkan">
                                                <span class="material-symbols-outlined">arrow_upward</span>
                                            </button>
                                            <button type="button" class="icon-btn move-down" title="Turunkan">
                                                <span class="material-symbols-outlined">arrow_downward</span>
                                            </button>
                                            <button type="button" class="icon-btn delete remove-item" title="Hapus">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Isi Deskripsi</label>
                                        <textarea name="elements[{{ $key }}][content]">{{ $item->content }}</textarea>
                                    </div>
                                </div>
                            @elseif ($item->element_type === 'image')
                                <div class="element-card survey-item" data-kind="image">
                                    <input type="hidden" name="elements[{{ $key }}][id]" value="{{ $item->id }}">
                                    <input type="hidden" name="elements[{{ $key }}][type]" value="image">
                                    <input type="hidden" name="elements[{{ $key }}][order_number]" class="order-input" value="{{ $item->order_number }}">
                                    <input type="hidden" name="elements[{{ $key }}][existing_image_path]" value="{{ $item->image_path }}">

                                    <div class="element-header">
                                        <div class="element-label">
                                            <span class="element-icon material-symbols-outlined">image</span>
                                            Gambar
                                        </div>

                                        <div class="element-actions">
                                            <button type="button" class="icon-btn move-up" title="Naikkan">
                                                <span class="material-symbols-outlined">arrow_upward</span>
                                            </button>
                                            <button type="button" class="icon-btn move-down" title="Turunkan">
                                                <span class="material-symbols-outlined">arrow_downward</span>
                                            </button>
                                            <button type="button" class="icon-btn delete remove-item" title="Hapus">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </div>
                                    </div>

                                    @if ($item->image_path)
                                        <p class="hint">Gambar saat ini:</p>
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->image_path) }}"
                                            class="image-preview"
                                            alt="Gambar survei"
                                        >
                                    @endif

                                    <div class="form-group">
                                        <label>Ganti Gambar (Opsional)</label>
                                        <input
                                            type="file"
                                            name="elements[{{ $key }}][image]"
                                            accept="image/*"
                                        >
                                        <p class="hint">Kosongkan jika ingin tetap menggunakan gambar saat ini.</p>
                                    </div>

                                    <div class="form-group">
                                        <label>Keterangan Gambar</label>
                                        <input
                                            type="text"
                                            name="elements[{{ $key }}][image_caption]"
                                            value="{{ $item->image_caption }}"
                                            placeholder="Masukkan keterangan gambar"
                                        >
                                    </div>
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>

                <div class="add-buttons">
                    <button type="button" class="btn btn-light" id="addRating">
                        <span class="material-symbols-outlined">star</span>
                        Tambah Penilaian
                    </button>

                    <button type="button" class="btn btn-light" id="addEssay">
                        <span class="material-symbols-outlined">edit_note</span>
                        Tambah Esai
                    </button>

                    <button type="button" class="btn btn-light" id="addDescription">
                        <span class="material-symbols-outlined">notes</span>
                        Tambah Deskripsi
                    </button>

                    <button type="button" class="btn btn-light" id="addImage">
                        <span class="material-symbols-outlined">image</span>
                        Tambah Gambar
                    </button>
                </div>
            </section>

            {{-- KRITIK DAN SARAN --}}
            @php
                $feedbackElement = $survey->elements->firstWhere('element_type', 'feedback');
            @endphp

            <section class="card">
                <h2 class="card-title">Bagian Kritik & Saran</h2>

                <div class="feedback-box">
                    <div class="form-group">
                        <label for="feedback_prompt">Pertanyaan Kritik & Saran</label>
                        <textarea
                            name="feedback_prompt"
                            id="feedback_prompt"
                            placeholder="Contoh: Tuliskan kritik dan saran Anda untuk meningkatkan kualitas layanan Universitas Darma Persada."
                        >{{ old('feedback_prompt', $feedbackElement->content ?? 'Tuliskan kritik dan saran Anda.') }}</textarea>
                    </div>

                    <label class="check-option">
                        <input
                            type="checkbox"
                            name="allow_image_feedback"
                            value="1"
                            {{ old('allow_image_feedback', $survey->allow_image_feedback) ? 'checked' : '' }}
                        >
                        Izinkan responden mengunggah gambar pada bagian Kritik & Saran
                    </label>
                </div>
            </section>

            <div class="bottom-actions">
                <a href="{{ route('admin.survei') }}" class="btn btn-back">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <span class="material-symbols-outlined">save</span>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</main>

<script>
    const container = document.getElementById('surveyElements');
    let newItemCounter = 0;


// Pengaturan pilihan target responden
const targetCategories = document.querySelectorAll('.target-category');
const targetUndecided = document.getElementById('targetUndecided');

// Jika Belum Ditentukan dipilih,
// lepaskan semua pilihan kategori lainnya.
targetUndecided.addEventListener('change', function () {
    if (this.checked) {
        targetCategories.forEach(category => {
            category.checked = false;
        });
    }
});

// Jika salah satu kategori dipilih,
// lepaskan pilihan Belum Ditentukan.
targetCategories.forEach(category => {
    category.addEventListener('change', function () {
        if (this.checked) {
            targetUndecided.checked = false;
        }
    });
});


    function newKey() {
        newItemCounter++;
        return 'new_' + Date.now() + '_' + newItemCounter;
    }

    function createQuestion(type) {
        const key = newKey();
        const label = type === 'rating' ? 'Penilaian 1–5' : 'Pertanyaan Esai';
        const icon = type === 'rating' ? 'star' : 'edit_note';

        return `
            <div class="element-card survey-item" data-kind="question">
                <input type="hidden" name="questions[${key}][order_number]" class="order-input">

                <div class="element-header">
                    <div class="element-label">
                        <span class="element-icon material-symbols-outlined">${icon}</span>
                        ${label}
                    </div>
                    <div class="element-actions">
                        <button type="button" class="icon-btn move-up">
                            <span class="material-symbols-outlined">arrow_upward</span>
                        </button>
                        <button type="button" class="icon-btn move-down">
                            <span class="material-symbols-outlined">arrow_downward</span>
                        </button>
                        <button type="button" class="icon-btn delete remove-item">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Pertanyaan <span class="required">*</span></label>
                    <textarea name="questions[${key}][question_text]" required
                        placeholder="Tuliskan pertanyaan survei..."></textarea>
                </div>

                <div class="form-group">
                    <label>Jenis Pertanyaan</label>
                    <select name="questions[${key}][question_type]">
                        <option value="rating" ${type === 'rating' ? 'selected' : ''}>Penilaian 1–5</option>
                        <option value="text" ${type === 'text' ? 'selected' : ''}>Pertanyaan Esai</option>
                    </select>
                </div>

                <label class="check-option">
                    <input type="checkbox" name="questions[${key}][is_required]" value="1" checked>
                    Pertanyaan wajib diisi
                </label>
            </div>
        `;
    }

    function createDescription() {
        const key = newKey();

        return `
            <div class="element-card survey-item" data-kind="description">
                <input type="hidden" name="elements[${key}][type]" value="description">
                <input type="hidden" name="elements[${key}][order_number]" class="order-input">

                <div class="element-header">
                    <div class="element-label">
                        <span class="element-icon material-symbols-outlined">notes</span>
                        Deskripsi Tambahan
                    </div>
                    <div class="element-actions">
                        <button type="button" class="icon-btn move-up">
                            <span class="material-symbols-outlined">arrow_upward</span>
                        </button>
                        <button type="button" class="icon-btn move-down">
                            <span class="material-symbols-outlined">arrow_downward</span>
                        </button>
                        <button type="button" class="icon-btn delete remove-item">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Isi Deskripsi</label>
                    <textarea name="elements[${key}][content]"
                        placeholder="Tuliskan informasi tambahan..."></textarea>
                </div>
            </div>
        `;
    }

    function createImage() {
        const key = newKey();

        return `
            <div class="element-card survey-item" data-kind="image">
                <input type="hidden" name="elements[${key}][type]" value="image">
                <input type="hidden" name="elements[${key}][order_number]" class="order-input">

                <div class="element-header">
                    <div class="element-label">
                        <span class="element-icon material-symbols-outlined">image</span>
                        Gambar
                    </div>
                    <div class="element-actions">
                        <button type="button" class="icon-btn move-up">
                            <span class="material-symbols-outlined">arrow_upward</span>
                        </button>
                        <button type="button" class="icon-btn move-down">
                            <span class="material-symbols-outlined">arrow_downward</span>
                        </button>
                        <button type="button" class="icon-btn delete remove-item">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Unggah Gambar</label>
                    <input type="file" name="elements[${key}][image]" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Keterangan Gambar</label>
                    <input type="text" name="elements[${key}][image_caption]"
                        placeholder="Masukkan keterangan gambar">
                </div>
            </div>
        `;
    }

    function appendItem(html) {
        container.insertAdjacentHTML('beforeend', html);
        updateOrder();
    }

    function updateOrder() {
        const items = container.querySelectorAll('.survey-item');

        items.forEach((item, index) => {
            const orderInput = item.querySelector('.order-input');
            if (orderInput) {
                orderInput.value = index + 1;
            }
        });
    }

    document.getElementById('addRating').addEventListener('click', () => {
        appendItem(createQuestion('rating'));
    });

    document.getElementById('addEssay').addEventListener('click', () => {
        appendItem(createQuestion('text'));
    });

    document.getElementById('addDescription').addEventListener('click', () => {
        appendItem(createDescription());
    });

    document.getElementById('addImage').addEventListener('click', () => {
        appendItem(createImage());
    });

    container.addEventListener('click', function(event) {
        const removeButton = event.target.closest('.remove-item');
        const upButton = event.target.closest('.move-up');
        const downButton = event.target.closest('.move-down');

        if (removeButton) {
            const item = removeButton.closest('.survey-item');

            if (confirm('Apakah kamu yakin ingin menghapus elemen ini?')) {
                item.remove();
                updateOrder();
            }
        }

        if (upButton) {
            const item = upButton.closest('.survey-item');
            const previous = item.previousElementSibling;

            if (previous) {
                container.insertBefore(item, previous);
                updateOrder();
            }
        }

        if (downButton) {
            const item = downButton.closest('.survey-item');
            const next = item.nextElementSibling;

            if (next) {
                container.insertBefore(next, item);
                updateOrder();
            }
        }
    });

    // Pengaturan periode tanpa batas waktu
    const noDeadline = document.getElementById('no_deadline');
    const endDate = document.getElementById('end_date');

    function updateDeadline() {
        endDate.disabled = noDeadline.checked;

        if (noDeadline.checked) {
            endDate.value = '';
        }
    }

    noDeadline.addEventListener('change', updateDeadline);
    updateDeadline();

    // Validasi ukuran gambar
    document.getElementById('editSurveyForm').addEventListener('submit', function(event) {
        const imageInputs = this.querySelectorAll('input[type="file"]');

        for (const input of imageInputs) {
            if (input.files.length > 0 && input.files[0].size > 5 * 1024 * 1024) {
                event.preventDefault();
                alert('Ukuran gambar maksimal 5 MB.');
                input.focus();
                return;
            }
        }

        updateOrder();
    });

    updateOrder();
</script>

</body>
</html>
