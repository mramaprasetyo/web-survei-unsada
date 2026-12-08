
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if ($isTemplateBuilder ?? false)
            Susun Kerangka Template
        @elseif (isset($template) && $template)
            Gunakan Template
        @else
            Buat Survei Baru
        @endif
        - UNSADA
    </title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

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
            left: 0;
            top: 0;
            background: #004680;
            color: white;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.18);
            margin-bottom: 15px;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .brand-subtitle {
            font-size: 12px;
            opacity: .8;
            margin-top: 3px;
        }

        .menu-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            opacity: .7;
            padding: 22px 12px 9px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: rgba(255,255,255,.85);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255,255,255,.17);
            color: white;
        }

        .nav-link .material-symbols-outlined {
            font-size: 23px;
        }

        .logout {
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,.18);
            padding-top: 15px;
        }

        .main {
            margin-left: 260px;
            padding: 28px 35px 50px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .breadcrumb {
            font-size: 16px;
            color: #64748B;
        }

        .breadcrumb strong {
            color: #004680;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #E8F1FA;
            color: #004680;
            display: grid;
            place-items: center;
        }

        .admin-name {
            font-size: 15px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 14px;
            color: #64748B;
            margin-top: 3px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: #004680;
            color: white;
        }

        .btn-primary:hover {
            background: #00365F;
        }

        .btn-light {
            background: white;
            color: #475569;
            border: 1px solid #E1E7F0;
        }

        .btn-light:hover {
            background: #F8FAFC;
        }

        .btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 260px;
            gap: 22px;
            align-items: start;
        }

        .content-grid.template-page {
            grid-template-columns: minmax(0, 1fr);
        }

        .content-grid.template-page .main-column {
            width: 100%;
        }

        .card {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 19px;
        }

        .card-title {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .card-description {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 23px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DCE3EC;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #172B4D;
            background: white;
            outline: none;
        }

        .form-control:focus {
            border-color: #004680;
            box-shadow: 0 0 0 3px rgba(0,70,128,.08);
        }

        .form-control::placeholder {
            color: #94A3B8;
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-hint {
            font-size: 13px;
            color: #64748B;
            margin-top: 8px;
            line-height: 1.6;
        }

        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .category-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 14px;
            border: 1px solid #E1E7F0;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
        }

        .category-option input {
            accent-color: #004680;
            width: 16px;
            height: 16px;
        }

        .switch-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #475569;
            margin-top: 13px;
            line-height: 1.5;
        }

        .switch-row input {
            accent-color: #004680;
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-size: 19px;
        }

        .section-heading p {
            font-size: 13px;
            color: #64748B;
            margin-top: 6px;
            line-height: 1.6;
        }

        .element-card {
            border: 1px solid #DCE3EC;
            border-radius: 10px;
            margin-bottom: 14px;
            overflow: hidden;
            background: white;
        }

        .element-top {
            background: #F8FAFC;
            border-bottom: 1px solid #E8EDF3;
            padding: 13px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .element-type {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 14px;
            font-weight: 700;
            color: #004680;
        }

        .element-type .material-symbols-outlined {
            font-size: 22px;
        }

        .element-actions {
            display: flex;
            gap: 5px;
        }

        .icon-button {
            border: none;
            background: transparent;
            color: #64748B;
            cursor: pointer;
            padding: 6px;
            border-radius: 5px;
        }

        .icon-button:hover {
            background: #E8F1FA;
            color: #004680;
        }

        .icon-button .material-symbols-outlined {
            font-size: 21px;
        }

        .element-body {
            padding: 18px;
        }

        .element-body .form-group {
            margin-bottom: 15px;
        }

        .element-body .form-group:last-child {
            margin-bottom: 0;
        }

        .rating-preview {
            display: flex;
            gap: 10px;
            margin-top: 13px;
            flex-wrap: wrap;
        }

        .rating-number {
            width: 42px;
            height: 42px;
            border: 1px solid #DCE3EC;
            border-radius: 7px;
            display: grid;
            place-items: center;
            font-size: 15px;
            font-weight: 600;
            color: #004680;
        }

        .upload-preview {
            border: 1px dashed #A9BBD0;
            border-radius: 9px;
            padding: 24px;
            text-align: center;
            color: #64748B;
            font-size: 14px;
            background: #FAFCFF;
            line-height: 1.6;
            margin-top: 12px;
        }

        .upload-preview .material-symbols-outlined {
            font-size: 34px;
            color: #004680;
            margin-bottom: 9px;
        }

        .upload-preview img {
            max-width: 100%;
            max-height: 250px;
            border-radius: 8px;
            object-fit: contain;
        }

        .add-element {
            border: 1px dashed #A9BBD0;
            background: #F8FBFF;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            margin-top: 16px;
        }

        .add-element p {
            font-size: 14px;
            color: #64748B;
            margin-bottom: 14px;
        }

        .add-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .add-buttons button {
            background: white;
            border: 1px solid #DCE3EC;
            color: #004680;
            padding: 10px 13px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .add-buttons button:hover {
            background: #E8F1FA;
        }

        .add-buttons .material-symbols-outlined {
            font-size: 19px;
        }

        .final-section {
            border: 1px solid #F3D6A0;
            background: #FFFCF5;
            border-radius: 10px;
            padding: 19px;
        }

        .final-section h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .final-section p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .side-card {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 17px;
        }

        .side-card h3 {
            font-size: 17px;
            margin-bottom: 15px;
        }

        .side-card p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.8;
        }

        .guide-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            line-height: 1.7;
            color: #475569;
        }

        .guide-item:last-child {
            margin-bottom: 0;
        }

        .guide-item .material-symbols-outlined {
            font-size: 21px;
            color: #004680;
            flex-shrink: 0;
        }

        .bottom-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 21px;
        }

        .empty-elements {
            text-align: center;
            padding: 38px 15px;
            color: #64748B;
            border: 1px dashed #DCE3EC;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.8;
        }

        .empty-elements .material-symbols-outlined {
            display: block;
            font-size: 38px;
            margin-bottom: 10px;
        }

        .validation-errors {
            background: #FFF1F2;
            border: 1px solid #FECACA;
            color: #B91C1C;
            border-radius: 9px;
            padding: 15px 18px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.7;
        }

        .validation-errors ul {
            padding-left: 20px;
        }

        .required-mark {
            color: #D9363E;
        }

        @media(max-width: 1050px) {
            .content-grid:not(.template-page) {
                grid-template-columns: 1fr;
            }

            .side-column {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 20px;
            }

            .brand img {
                width: 40px;
            }

            .brand-text,
            .menu-label,
            .nav-link span:not(.material-symbols-outlined) {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
            }

            .admin-info {
                display: none;
            }

            .breadcrumb {
                font-size: 14px;
            }
        }

        @media(max-width: 550px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .page-heading p {
                font-size: 14px;
            }

            .two-column,
            .side-column {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 18px;
            }

            .card-title {
                font-size: 18px;
            }

            .card-description {
                font-size: 13px;
            }

            .form-group label,
            .form-control {
                font-size: 14px;
            }

            .side-card h3 {
                font-size: 16px;
            }

            .guide-item,
            .side-card p {
                font-size: 13px;
            }

            .bottom-actions {
                flex-direction: column;
            }

            .bottom-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $template = $template ?? null;

    $isTemplateBuilder = $isTemplateBuilder ?? false;

    $isTemplateMode = $template !== null && !$isTemplateBuilder;

    $isTemplatePage = $isTemplateBuilder || $isTemplateMode;

    $hasTemplate = $template !== null;

    /*
     * Target hanya diwariskan dari template lama
     * yang berasal dari survei sebelumnya.
     *
     * Template kerangka baru tidak menentukan target responden.
     */
    $templateTargets = (
        $isTemplateMode && !empty($template->source_survey_id)
    )
        ? $template->targets->pluck('category')->all()
        : [];

    $initialElements = [];

    /*
     * Mengambil pertanyaan dan elemen dari template.
     */
    if ($hasTemplate) {
        foreach ($template->questions as $question) {
            $initialElements[] = [
                'type' => $question->question_type === 'rating' ? 'rating' : 'essay',
                'question_text' => $question->question_text,
                'is_required' => (bool) $question->is_required,
                'order_number' => (int) $question->order_number,
            ];
        }

        foreach ($template->elements as $element) {
            if (!in_array($element->element_type, ['image', 'description'], true)) {
                continue;
            }

            $initialElements[] = [
                'type' => $element->element_type,
                'content' => $element->content,
                'image_path' => $element->image_path,
                'image_url' => $element->image_path
                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($element->image_path)
                    : null,
                'image_caption' => $element->image_caption,
                'is_required' => (bool) $element->is_required,
                'order_number' => (int) $element->order_number,
            ];
        }

        usort(
            $initialElements,
            fn ($a, $b) => $a['order_number'] <=> $b['order_number']
        );
    }
@endphp

{{-- SIDEBAR --}}
@if ($isTemplatePage)
    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

            <div class="brand-text">
                <div class="brand-name">Universitas Darma Persada</div>
            </div>
        </div>

        <a href="{{ route('admin.bank-survei') }}" class="nav-link">
            <span class="material-symbols-outlined">arrow_back</span>
            <span>Kembali ke Bank Survei</span>
        </a>
    </aside>
@else
    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

            <div class="brand-text">
                <div class="brand-name">Universitas Darma Persada</div>
            </div>
        </div>

        <a href="{{ route('admin.survei') }}" class="nav-link">
            <span class="material-symbols-outlined">arrow_back</span>
            <span>Kembali ke Kelola Survei</span>
        </a>
    </aside>
@endif

<main class="main">

    {{-- TOPBAR --}}
    <header class="topbar">
        <div class="breadcrumb">
            @if ($isTemplateBuilder)
                UNSADA / Bank Survei / <strong>Susun Kerangka Template</strong>
            @elseif ($isTemplateMode)
                UNSADA / Bank Survei / <strong>Gunakan Template</strong>
            @else
                UNSADA / Administrasi / Kelola Survei / <strong>Buat Survei Baru</strong>
            @endif
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                <span class="material-symbols-outlined">person</span>
            </div>

            <div>
                <div class="admin-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
    </header>

    {{-- JUDUL HALAMAN --}}
    <div class="page-heading">
        <div>
            @if ($isTemplateBuilder)
                <h1>Susun Kerangka Template</h1>
                <p>
                    Tambahkan pertanyaan, gambar, atau teks penjelasan
                    sebagai kerangka yang dapat digunakan kembali.
                </p>
            @elseif ($isTemplateMode)
                <h1>Buat Survei dari Template</h1>
                <p>
                    Gunakan template "{{ $template->name }}" sebagai dasar survei baru.
                    Anda dapat mengubah seluruh isinya sebelum menyimpan.
                </p>
            @else
                <h1>Buat Survei Baru</h1>
                <p>
                    Buat dan susun survei kepuasan digital sesuai kebutuhan kampus.
                </p>
            @endif
        </div>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="validation-errors">
            <strong>Periksa kembali data:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#047857;border-radius:9px;padding:14px 18px;margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="content-grid {{ $isTemplatePage ? 'template-page' : '' }}">

        
{{-- FORM UTAMA --}}
<form
    id="surveyForm"
    class="main-column"
    method="POST"
    action="{{ ($isTemplateBuilder ?? false)
        ? (($isTemplateDraft ?? false)
            ? route('admin.bank-survei.draft.save')
            : route('admin.bank-survei.update', $template))
        : route('admin.survei.store') }}"
    enctype="multipart/form-data"
>
    @csrf

    @if (($isTemplateBuilder ?? false) && !($isTemplateDraft ?? false))
        @method('PUT')
    @endif

    @if (!($isTemplateBuilder ?? false))
        <input type="hidden" name="action" id="surveyAction" value="draft">
    @endif



            {{-- INFORMASI SURVEI --}}
            <section class="card" style="{{ $isTemplateBuilder ? 'display:none;' : '' }}">
                <h2 class="card-title">Informasi Survei</h2>

                <p class="card-description">
                    Masukkan informasi dasar mengenai survei yang akan dibuat.
                </p>

                <div class="form-group">
                    <label for="surveyTitle">
                        Judul Survei <span class="required-mark">*</span>
                    </label>

                    <input
                        type="text"
                        id="surveyTitle"
                        name="title"
                        class="form-control"
                        placeholder="Contoh: Survei Kepuasan Layanan Akademik"
                        maxlength="255"
                        value="{{ old('title', '') }}"
                    >
                </div>

                <div class="form-group">
                    <label for="surveyDescription">Deskripsi Survei</label>

                    <textarea
                        id="surveyDescription"
                        name="description"
                        class="form-control"
                        placeholder="Jelaskan tujuan dan informasi mengenai survei ini..."
                    >{{ old('description', $isTemplateMode && $template->source_survey_id ? $template->description : '') }}</textarea>
                </div>
            </section>

            {{-- TARGET RESPONDEN --}}
            <section class="card" style="{{ $isTemplateBuilder ? 'display:none;' : '' }}">
                <h2 class="card-title">Target Responden</h2>

                <p class="card-description">
                    Pilih kategori responden yang diperbolehkan mengisi survei ini.
                </p>

                <div class="category-list">
                    <label class="category-option">
                        <input
                            type="checkbox"
                            name="targets[]"
                            value="mahasiswa"
                            class="target-category"
                            @checked(in_array('mahasiswa', old('targets', $templateTargets)))
                        >
                        Mahasiswa
                    </label>

                    <label class="category-option">
                        <input
                            type="checkbox"
                            name="targets[]"
                            value="dosen"
                            class="target-category"
                            @checked(in_array('dosen', old('targets', $templateTargets)))
                        >
                        Dosen
                    </label>

                    <label class="category-option">
                        <input
                            type="checkbox"
                            name="targets[]"
                            value="karyawan"
                            class="target-category"
                            @checked(in_array('karyawan', old('targets', $templateTargets)))
                        >
                        Karyawan
                    </label>

                    <label class="category-option">
                        <input
                            type="checkbox"
                            name="targets[]"
                            value="alumni"
                            class="target-category"
                            @checked(in_array('alumni', old('targets', $templateTargets)))
                        >
                        Alumni
                    </label>

                    <label class="category-option">
                        <input
                            type="checkbox"
                            name="targets[]"
                            value="lainnya"
                            class="target-category"
                            @checked(in_array('lainnya', old('targets', $templateTargets)))
                        >
                        Lainnya
                    </label>

                    <label class="category-option">
                        <input
                            type="checkbox"
                            name="target_undecided"
                            value="1"
                            id="targetUndecided"
                            @checked(old('target_undecided', $isTemplateMode && empty($templateTargets)))
                        >
                        Belum Ditentukan
                    </label>
                </div>

                <div class="form-hint">
                    Pilih kategori responden yang diperbolehkan mengisi survei.
                    Pilih Belum Ditentukan jika target responden belum ditetapkan.
                </div>
            </section>

            {{-- PERIODE SURVEI --}}
            <section class="card" style="{{ $isTemplateBuilder ? 'display:none;' : '' }}">
                <h2 class="card-title">Periode Survei</h2>

                <p class="card-description">
                    Tentukan kapan survei mulai dibuka dan kapan berakhir.
                </p>

                <div class="two-column">
                    <div class="form-group">
                        <label for="startDate">Tanggal Mulai</label>

                        <input
                            type="datetime-local"
                            id="startDate"
                            name="start_date"
                            class="form-control"
                            value="{{ old('start_date', $isTemplateMode && $template->source_survey_id ? $template->start_date?->format('Y-m-d\TH:i') : '') }}"
                        >
                    </div>

                    <div class="form-group" id="endDateGroup">
                        <label for="endDate">Tanggal Berakhir</label>

                        <input
                            type="datetime-local"
                            id="endDate"
                            name="end_date"
                            class="form-control"
                            value="{{ old('end_date', $isTemplateMode && $template->source_survey_id ? $template->end_date?->format('Y-m-d\TH:i') : '') }}"
                        >
                    </div>
                </div>

                <label class="switch-row">
                    <input
                        type="checkbox"
                        id="noDeadline"
                        name="no_deadline"
                        value="1"
                        @checked(old('no_deadline', $isTemplateMode && $template->source_survey_id ? $template->no_deadline : false))
                    >
                    Survei tidak memiliki batas waktu
                </label>
            </section>

            {{-- SUSUNAN SURVEI / KERANGKA TEMPLATE --}}
            <section class="card">
                <div class="section-heading">
                    <div>
                        <h2>
                            {{ $isTemplateBuilder ? 'Susunan Kerangka Template' : 'Susunan Survei' }}
                        </h2>

                        <p>
                            {{ $isTemplateBuilder
                                ? 'Tambahkan pertanyaan, gambar, atau teks penjelasan untuk kerangka template.'
                                : 'Tambahkan pertanyaan, gambar, atau teks penjelasan.' }}
                        </p>
                    </div>
                </div>

                <div id="elementsContainer">
                    <div class="empty-elements" id="emptyMessage">
                        <span class="material-symbols-outlined">post_add</span>

                        Belum ada pertanyaan atau konten.
                        <br>
                        Gunakan tombol di bawah untuk mulai menyusun.
                    </div>
                </div>

                <div class="add-element">
                    <p>Tambahkan elemen</p>

                    <div class="add-buttons">
                        <button type="button" onclick="addElement('rating')">
                            <span class="material-symbols-outlined">star</span>
                            Rating 1–5
                        </button>

                        <button type="button" onclick="addElement('essay')">
                            <span class="material-symbols-outlined">edit_note</span>
                            Pertanyaan Esai
                        </button>

                        <button type="button" onclick="addElement('image')">
                            <span class="material-symbols-outlined">image</span>
                            Tambah Gambar
                        </button>

                        <button type="button" onclick="addElement('description')">
                            <span class="material-symbols-outlined">notes</span>
                            Teks Penjelasan
                        </button>
                    </div>
                </div>
            </section>

            {{-- KRITIK DAN SARAN --}}
            <section class="card" style="{{ $isTemplateBuilder ? 'display:none;' : '' }}">
                <div class="section-heading">
                    <div>
                        <h2>Kritik & Saran</h2>
                        <p>Bagian ini disediakan di akhir setiap survei.</p>
                    </div>

                    <span class="material-symbols-outlined" style="color:#C28A2C;">
                        comment
                    </span>
                </div>

                <div class="final-section">
                    <h3>Kritik dan Saran</h3>

                    <p>
                        Silakan sampaikan kritik, saran, atau pengalaman Anda.
                        Responden juga dapat melampirkan foto sebagai penjelasan tambahan.
                    </p>

                    <textarea
                        class="form-control"
                        id="feedbackPrompt"
                        name="feedback_prompt"
                        rows="5"
                        placeholder="Tuliskan petunjuk atau pertanyaan untuk bagian Kritik & Saran..."
                    >{{ old('feedback_prompt', $template->feedback_prompt ?? 'Silakan sampaikan kritik dan saran Anda.') }}</textarea>

                    <label class="switch-row">
                        <input
                            type="checkbox"
                            id="allowImage"
                            name="allow_image_feedback"
                            value="1"
                            @checked(old('allow_image_feedback', $template->allow_image_feedback ?? true))
                        >
                        Izinkan responden mengunggah gambar
                    </label>

                    <div class="form-hint">
                        Lampiran foto bersifat opsional bagi responden.
                    </div>
                </div>
            </section>

            {{-- TOMBOL AKSI --}}
            <div class="bottom-actions">

                @if ($isTemplateBuilder)

                    @if ($isTemplateDraft ?? false)
    <button
        type="button"
        class="btn btn-light"
        onclick="cancelTemplateDraft()"
    >
        Batal
    </button>
@else
    <a
        href="{{ route('admin.bank-survei') }}"
        class="btn btn-light"
    >
        Batal
    </a>
@endif

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="saveTemplateButton"
                        onclick="submitTemplate()"
                    >
                        <span class="material-symbols-outlined">save</span>
                        Simpan Template
                    </button>

                @else

                    <a
                        href="{{ $isTemplateMode ? route('admin.bank-survei') : route('admin.survei') }}"
                        class="btn btn-light"
                    >
                        Batal
                    </a>

                    <button
                        type="button"
                        class="btn btn-light"
                        id="draftButton"
                        onclick="submitSurvey('draft')"
                    >
                        <span class="material-symbols-outlined">save</span>
                        Simpan sebagai Draft
                    </button>

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="publishButton"
                        onclick="submitSurvey('publish')"
                    >
                        <span class="material-symbols-outlined">check_circle</span>
                        Publikasikan Survei
                    </button>

                @endif

            </div>
        </form>

        {{-- PANDUAN --}}
        @if (!$isTemplatePage)
            <aside class="side-column">

                <div class="side-card">
                    <h3>
                        <span class="material-symbols-outlined" style="vertical-align:middle; color:#004680; margin-right:5px;">
                            lightbulb
                        </span>
                        Panduan Membuat Survei
                    </h3>

                    <div class="guide-item">
                        <span class="material-symbols-outlined">edit_document</span>

                        <div>
                            <strong>1. Informasi Survei</strong><br>
                            Isi judul dan deskripsi survei dengan jelas agar responden memahami tujuan survei.
                        </div>
                    </div>

                    <div class="guide-item">
                        <span class="material-symbols-outlined">groups</span>

                        <div>
                            <strong>2. Target Responden</strong><br>
                            Pilih kategori responden yang sesuai dengan tujuan survei.
                        </div>
                    </div>

                    <div class="guide-item">
                        <span class="material-symbols-outlined">calendar_month</span>

                        <div>
                            <strong>3. Periode Survei</strong><br>
                            Tentukan tanggal mulai dan berakhirnya survei, atau aktifkan tanpa batas waktu.
                        </div>
                    </div>

                    <div class="guide-item">
                        <span class="material-symbols-outlined">quiz</span>

                        <div>
                            <strong>4. Susunan Survei</strong><br>
                            Tambahkan pertanyaan rating 1–5, pertanyaan esai, gambar, atau teks penjelasan.
                        </div>
                    </div>

                    <div class="guide-item">
                        <span class="material-symbols-outlined">rate_review</span>

                        <div>
                            <strong>5. Kritik & Saran</strong><br>
                            Atur petunjuk untuk responden dan tentukan apakah lampiran gambar diperbolehkan.
                        </div>
                    </div>

                    <div class="guide-item">
                        <span class="material-symbols-outlined">publish</span>

                        <div>
                            <strong>6. Simpan atau Publikasikan</strong><br>
                            Simpan sebagai draft jika belum siap, atau publikasikan jika semua informasi sudah lengkap.
                        </div>
                    </div>
                </div>

                <div class="side-card">
                    <h3>
                        <span class="material-symbols-outlined" style="vertical-align:middle; color:#004680; margin-right:5px;">
                            info
                        </span>
                        Informasi Penting
                    </h3>

                    <p>
                        Pastikan survei memiliki judul, minimal satu pertanyaan,
                        target responden, dan periode yang sesuai sebelum dipublikasikan.
                    </p>
                </div>

            </aside>
        @endif

    </div>
</main>

<script>
    let elementCounter = 0;

    const container = document.getElementById('elementsContainer');
    const emptyMessage = document.getElementById('emptyMessage');

    const isTemplateBuilder = @json($isTemplateBuilder);
    const initialElements = @json($initialElements);

    /*
     * TARGET RESPONDEN
     *
     * Belum Ditentukan tidak dapat dipilih
     * bersamaan dengan kategori lainnya.
     */
    const targetCategories = document.querySelectorAll('.target-category');
    const targetUndecided = document.getElementById('targetUndecided');

    if (targetUndecided) {
        targetUndecided.addEventListener('change', function () {
            if (this.checked) {
                targetCategories.forEach(category => {
                    category.checked = false;
                });
            }
        });
    }

    targetCategories.forEach(category => {
        category.addEventListener('change', function () {
            if (this.checked && targetUndecided) {
                targetUndecided.checked = false;
            }
        });
    });

    /*
     * MENCEGAH HTML DARI INPUT PENGGUNA
     * DITAMPILKAN SEBAGAI KODE HTML.
     */
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    /*
     * MEMBUAT ELEMEN SURVEI.
     *
     * Parameter data digunakan untuk mengisi
     * elemen dari template yang dipilih.
     */
    function addElement(type, data = null) {
        elementCounter++;

        const id = elementCounter;
        data = data || {};

        let title = '';
        let icon = '';
        let content = '';

        /*
         * PERTANYAAN RATING DAN ESAI
         */
        if (type === 'rating' || type === 'essay') {
            const isRating = type === 'rating';

            title = isRating
                ? 'Pertanyaan Rating 1–5'
                : 'Pertanyaan Esai';

            icon = isRating ? 'star' : 'edit_note';

            content = `
                <div class="form-group">
                    <label>
                        Teks Pertanyaan
                        <span class="required-mark">*</span>
                    </label>

                    <textarea
                        class="form-control question-text"
                        name="questions[${id}][question_text]"
                        placeholder="${isRating
                            ? 'Tuliskan pertanyaan rating...'
                            : 'Tuliskan pertanyaan esai...'}"
                    >${escapeHtml(data.question_text || '')}</textarea>

                    <input
                        type="hidden"
                        name="questions[${id}][question_type]"
                        value="${isRating ? 'rating' : 'text'}"
                    >

                    <input
                        type="hidden"
                        class="order-number"
                        name="questions[${id}][order_number]"
                        value="${id}"
                    >
                </div>

                ${isRating ? `
                    <div class="form-group">
                        <label>Skala Penilaian</label>

                        <div class="rating-preview">
                            <div class="rating-number">1</div>
                            <div class="rating-number">2</div>
                            <div class="rating-number">3</div>
                            <div class="rating-number">4</div>
                            <div class="rating-number">5</div>
                        </div>

                        <div class="form-hint">
                            1 = Sangat Tidak Puas, 5 = Sangat Puas.
                        </div>
                    </div>
                ` : ''}

                <label class="switch-row">
                    <input
                        type="checkbox"
                        name="questions[${id}][is_required]"
                        value="1"
                        ${data.is_required !== false ? 'checked' : ''}
                    >
                    Pertanyaan wajib diisi
                </label>
            `;

        /*
         * ELEMEN GAMBAR
         */
        } else if (type === 'image') {
            title = 'Gambar';
            icon = 'image';

            const existingPath = data.image_path || '';
            const imageUrl = data.image_url || '';

            content = `
                <div class="form-group">
                    <label>Pilih Gambar</label>

                    <input
                        type="hidden"
                        name="elements[${id}][type]"
                        value="image"
                    >

                    <input
                        type="hidden"
                        class="order-number"
                        name="elements[${id}][order_number]"
                        value="${id}"
                    >

                    <input
                        type="hidden"
                        class="existing-image-path"
                        name="elements[${id}][existing_image_path]"
                        value="${escapeHtml(existingPath)}"
                    >

                    <input
                        type="file"
                        class="form-control image-input"
                        name="elements[${id}][image]"
                        accept="image/*"
                        onchange="previewImage(this, ${id})"
                    >

                    <div class="form-hint">
                        Format gambar JPG, JPEG, PNG, atau format gambar lainnya.
                        Maksimal 5 MB.
                        Jika memilih gambar baru, gambar tersebut akan menggantikan gambar template.
                    </div>
                </div>

                <div id="imagePreview${id}" class="upload-preview">
                    ${imageUrl
                        ? `
                            <img
                                src="${escapeHtml(imageUrl)}"
                                alt="Pratinjau gambar template"
                            >
                            <div>Gambar dari template</div>
                        `
                        : `
                            <span class="material-symbols-outlined">
                                add_photo_alternate
                            </span>
                            <div>Pratinjau gambar akan muncul di sini.</div>
                        `
                    }
                </div>

                <div class="form-group" style="margin-top:15px;">
                    <label>Keterangan Gambar (Opsional)</label>

                    <input
                        type="text"
                        class="form-control"
                        name="elements[${id}][image_caption]"
                        placeholder="Tuliskan keterangan gambar..."
                        value="${escapeHtml(data.image_caption || '')}"
                    >
                </div>
            `;

        /*
         * ELEMEN TEKS PENJELASAN
         */
        } else if (type === 'description') {
            title = 'Teks Penjelasan';
            icon = 'notes';

            content = `
                <div class="form-group">
                    <label>Isi Penjelasan</label>

                    <input
                        type="hidden"
                        name="elements[${id}][type]"
                        value="description"
                    >

                    <input
                        type="hidden"
                        class="order-number"
                        name="elements[${id}][order_number]"
                        value="${id}"
                    >

                    <textarea
                        class="form-control"
                        name="elements[${id}][content]"
                        placeholder="Tuliskan informasi atau petunjuk untuk responden..."
                    >${escapeHtml(data.content || '')}</textarea>

                    <div class="form-hint">
                        Teks ini hanya berupa informasi, bukan pertanyaan.
                    </div>
                </div>
            `;

        } else {
            return;
        }

        const element = document.createElement('div');

        element.className = 'element-card';
        element.dataset.id = id;
        element.dataset.type = type;

        element.innerHTML = `
            <div class="element-top">
                <div class="element-type">
                    <span class="material-symbols-outlined">${icon}</span>
                    ${title}
                </div>

                <div class="element-actions">
                    <button
                        type="button"
                        class="icon-button"
                        title="Naik"
                        onclick="moveElement(this, -1)"
                    >
                        <span class="material-symbols-outlined">
                            arrow_upward
                        </span>
                    </button>

                    <button
                        type="button"
                        class="icon-button"
                        title="Turun"
                        onclick="moveElement(this, 1)"
                    >
                        <span class="material-symbols-outlined">
                            arrow_downward
                        </span>
                    </button>

                    <button
                        type="button"
                        class="icon-button"
                        title="Hapus"
                        onclick="removeElement(this)"
                    >
                        <span class="material-symbols-outlined">
                            delete
                        </span>
                    </button>
                </div>
            </div>

            <div class="element-body">
                ${content}
            </div>
        `;

        container.appendChild(element);

        updateEmptyMessage();
        updateElementOrder();
    }

    /*
     * MEMUAT ELEMEN DARI TEMPLATE.
     */
    initialElements.forEach(item => {
        addElement(item.type, item);
    });

    /*
     * MENGHAPUS ELEMEN.
     */
    function removeElement(button) {
        const element = button.closest('.element-card');

        if (element) {
            element.remove();
        }

        updateEmptyMessage();
        updateElementOrder();
    }

    /*
     * MEMINDAHKAN POSISI ELEMEN.
     */
    function moveElement(button, direction) {
        const element = button.closest('.element-card');

        if (direction === -1 && element.previousElementSibling) {
            container.insertBefore(
                element,
                element.previousElementSibling
            );
        }

        if (direction === 1 && element.nextElementSibling) {
            container.insertBefore(
                element.nextElementSibling,
                element
            );
        }

        updateElementOrder();
    }

    /*
     * MEMPERBARUI URUTAN ELEMEN.
     */
    function updateElementOrder() {
        const elements = container.querySelectorAll('.element-card');

        elements.forEach((element, index) => {
            const orderInput = element.querySelector('.order-number');

            if (orderInput) {
                orderInput.value = index + 1;
            }
        });
    }

    /*
     * MENAMPILKAN PESAN JIKA BELUM ADA ELEMEN.
     */
    function updateEmptyMessage() {
        const elements = container.querySelectorAll('.element-card');

        emptyMessage.style.display =
            elements.length === 0 ? 'block' : 'none';
    }

    /*
     * PRATINJAU GAMBAR.
     */
    function previewImage(input, id) {
        const preview = document.getElementById('imagePreview' + id);

        if (!input.files || !input.files[0]) {
            return;
        }

        const file = input.files[0];

        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar.');
            input.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 5 MB.');
            input.value = '';
            return;
        }

        /*
         * Jika memilih gambar baru,
         * hapus path gambar lama dari template.
         */
        const existingPathInput = input
            .closest('.element-body')
            .querySelector('.existing-image-path');

        if (existingPathInput) {
            existingPathInput.value = '';
        }

        const reader = new FileReader();

        reader.onload = function(event) {
            preview.innerHTML = `
                <img
                    src="${event.target.result}"
                    alt="Pratinjau gambar"
                >
            `;
        };

        reader.readAsDataURL(file);
    }

    /*
     * PENGATURAN TANPA BATAS WAKTU.
     */
    const noDeadlineInput = document.getElementById('noDeadline');

    function updateDeadlineDisplay() {
        if (!noDeadlineInput) {
            return;
        }

        const endDate = document.getElementById('endDate');
        const endDateGroup = document.getElementById('endDateGroup');

        endDate.disabled = noDeadlineInput.checked;

        if (noDeadlineInput.checked) {
            endDate.value = '';
        }

        endDateGroup.style.opacity =
            noDeadlineInput.checked ? '.45' : '1';
    }

    if (noDeadlineInput) {
        noDeadlineInput.addEventListener(
            'change',
            updateDeadlineDisplay
        );

        updateDeadlineDisplay();
    }

    /*
     * VALIDASI GAMBAR.
     */
    function validateImages(form) {
        const imageInputs = form.querySelectorAll('input[type="file"]');

        for (const input of imageInputs) {
            if (input.files.length > 0) {
                const file = input.files[0];

                if (!file.type.startsWith('image/')) {
                    alert('Salah satu file yang dipilih bukan gambar.');
                    input.focus();
                    return false;
                }

                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran setiap gambar maksimal 5 MB.');
                    input.focus();
                    return false;
                }
            }
        }

        return true;
    }

    /*
     * VALIDASI TEKS PERTANYAAN.
     */
    function validateQuestions() {
        const questions = container.querySelectorAll(
            '.element-card[data-type="rating"], .element-card[data-type="essay"]'
        );

        for (const question of questions) {
            const questionInput = question.querySelector('.question-text');

            if (!questionInput || !questionInput.value.trim()) {
                alert('Semua pertanyaan rating dan esai harus memiliki teks pertanyaan.');

                if (questionInput) {
                    questionInput.focus();
                }

                return false;
            }
        }

        return true;
    }

    /*
     * MENYIMPAN KERANGKA TEMPLATE.
     */
    function submitTemplate() {
        const form = document.getElementById('surveyForm');

        updateElementOrder();

        if (!validateImages(form)) {
            return;
        }

        if (!confirm('Simpan kerangka template ini ke Bank Survei?')) {
            return;
        }

        const button = document.getElementById('saveTemplateButton');

        button.disabled = true;

        button.innerHTML = `
            <span class="material-symbols-outlined">
                hourglass_top
            </span>
            Menyimpan...
        `;

        form.submit();
    }

    /*
     * VALIDASI DAN PENGIRIMAN SURVEI.
     */
    function submitSurvey(action) {
        const form = document.getElementById('surveyForm');
        const actionInput = document.getElementById('surveyAction');

        const title = document.getElementById('surveyTitle').value.trim();

        const targets = document.querySelectorAll(
            'input[name="targets[]"]:checked'
        );

        const targetNotDecided = document.getElementById('targetUndecided').checked;

        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        const noDeadline = document.getElementById('noDeadline').checked;

        updateElementOrder();

        if (!validateImages(form)) {
            return;
        }

        if (action === 'publish') {

            if (!title) {
                alert('Judul survei wajib diisi.');
                document.getElementById('surveyTitle').focus();
                return;
            }

            if (targets.length === 0) {
                alert(
                    targetNotDecided
                        ? 'Target responden masih Belum Ditentukan. Lengkapi target sebelum mempublikasikan survei.'
                        : 'Pilih minimal satu kategori target responden.'
                );

                return;
            }

            if (!noDeadline && !endDate) {
                alert('Tanggal akhir survei wajib diisi jika menggunakan batas waktu.');
                document.getElementById('endDate').focus();
                return;
            }

            if (
                startDate &&
                endDate &&
                new Date(endDate) < new Date(startDate)
            ) {
                alert('Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.');
                document.getElementById('endDate').focus();
                return;
            }

            const questions = container.querySelectorAll(
                '.element-card[data-type="rating"], .element-card[data-type="essay"]'
            );

            if (questions.length === 0) {
                alert('Tambahkan minimal satu pertanyaan rating atau esai sebelum membuat survei.');
                return;
            }

            if (!validateQuestions()) {
                return;
            }

            if (!confirm('Apakah kamu yakin ingin membuat dan mengaktifkan survei ini?')) {
                return;
            }

        } else {

            if (!confirm('Simpan survei ini sebagai draft?')) {
                return;
            }
        }

        actionInput.value = action;

        document.getElementById('draftButton').disabled = true;
        document.getElementById('publishButton').disabled = true;

        form.submit();
    }

    /*
     * MEMBACA FILE SEBAGAI DATA URL
     * UNTUK EKSPOR JSON.
     */
    function readFileAsDataURL(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();

            reader.onload = () => resolve(reader.result);

            reader.onerror = () => reject(
                new Error('Gagal membaca file: ' + file.name)
            );

            reader.readAsDataURL(file);
        });
    }

    /*
     * EKSPOR RANCANGAN SURVEI KE FORMAT JSON.
     */
    async function exportSurveyData() {
        try {
            updateElementOrder();

            const data = {
                application: 'Web Survei Kepuasan Digital UNSADA',

                export_date: new Date().toISOString(),

                survey: {
                    title: document.getElementById('surveyTitle')?.value || '',

                    description: document.getElementById('surveyDescription')?.value || '',

                    targets: Array.from(
                        document.querySelectorAll('input[name="targets[]"]:checked')
                    ).map(input => input.value),

                    start_date: document.getElementById('startDate')?.value || '',

                    end_date: document.getElementById('endDate')?.value || '',

                    no_deadline: document.getElementById('noDeadline')?.checked || false,

                    allow_image_feedback: document.getElementById('allowImage')?.checked || false,

                    feedback_prompt: document.getElementById('feedbackPrompt')?.value || '',

                    elements: []
                },

                images: []
            };

            const elements = container.querySelectorAll('.element-card');

            for (const element of elements) {
                const type = element.dataset.type;

                const order =
                    element.querySelector('.order-number')?.value || 1;

                if (type === 'rating' || type === 'essay') {
                    const questionText =
                        element.querySelector('.question-text')?.value || '';

                    const requiredInput =
                        element.querySelector('input[type="checkbox"]');

                    data.survey.elements.push({
                        type: type,

                        question_text: questionText,

                        question_type: type === 'rating' ? 'rating' : 'text',

                        is_required: requiredInput
                            ? requiredInput.checked
                            : false,

                        order_number: Number(order)
                    });

                } else if (type === 'description') {

                    data.survey.elements.push({
                        type: 'description',

                        content:
                            element.querySelector('textarea')?.value || '',

                        order_number: Number(order)
                    });

                } else if (type === 'image') {

                    const fileInput =
                        element.querySelector('input[type="file"]');

                    const captionInput =
                        element.querySelector('input[type="text"]');

                    let imageData = null;

                    if (fileInput && fileInput.files.length > 0) {
                        const file = fileInput.files[0];

                        imageData = await readFileAsDataURL(file);

                        data.images.push({
                            filename: file.name,
                            mime_type: file.type,
                            data: imageData
                        });
                    }

                    data.survey.elements.push({
                        type: 'image',

                        image_filename:
                            fileInput && fileInput.files.length > 0
                                ? fileInput.files[0].name
                                : null,

                        image_caption:
                            captionInput ? captionInput.value : '',

                        order_number: Number(order)
                    });
                }
            }

            data.survey.elements.push({
                type: 'feedback',

                content: data.survey.feedback_prompt,

                allow_image: data.survey.allow_image_feedback
            });

            const json = JSON.stringify(data, null, 4);

            const blob = new Blob(
                [json],
                { type: 'application/json' }
            );

            const url = URL.createObjectURL(blob);

            const link = document.createElement('a');

            link.href = url;

            link.download =
                'survei-unsada-' +
                new Date().toISOString().slice(0, 10) +
                '.json';

            document.body.appendChild(link);

            link.click();

            document.body.removeChild(link);

            URL.revokeObjectURL(url);

        } catch (error) {
            console.error(error);

            alert(
                'Terjadi kesalahan saat mengekspor data survei. Silakan coba kembali.'
            );
        }
    }
    function cancelTemplateDraft() {
    const form = document.createElement('form');

    form.method = 'POST';
    form.action = @json(route('admin.bank-survei.draft.cancel'));

    const token = document.querySelector(
        '#surveyForm input[name="_token"]'
    ).value;

    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = token;

    form.appendChild(csrf);
    document.body.appendChild(form);

    form.submit();
}
</script>

</body>
</html>