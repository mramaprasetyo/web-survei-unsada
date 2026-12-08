<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Survei - UNSADA</title>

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

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #004680;
    padding: 25px 18px;
    color: #FFFFFF;
    border-right: none;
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
    transition: .2s;
}

.menu a .material-symbols-outlined {
    font-size: 21px;
}

.menu a.active {
    background: #FFFFFF;
    color: #004680;
    font-weight: 700;
}

.menu a:hover {
    background: rgba(255,255,255,.15);
    color: #FFFFFF;
}

/* MAIN CONTENT */
.main {
    margin-left: 260px;
    padding: 38px 45px;
    min-height: 100vh;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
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

.topbar h1 {
    font-size: 28px;
    font-weight: 800;
}

.top-actions {
    display: flex;
    gap: 12px;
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

.btn-edit {
    background: #004680;
    color: #FFFFFF;
}

.btn:hover {
    opacity: .88;
}

/* CARD */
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

.survey-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}

.survey-heading h2 {
    font-size: 23px;
    line-height: 1.5;
    margin-bottom: 10px;
}

.survey-description {
    color: #64748B;
    font-size: 14px;
    line-height: 1.9;
}

.status {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.status.active {
    background: #DCFCE7;
    color: #15803D;
}

.status.draft {
    background: #FEF3C7;
    color: #92400E;
}

.status.closed {
    background: #FEE2E2;
    color: #B91C1C;
}

.section-title {
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 22px;
    color: #172B4D;
}

/* INFORMATION */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 25px;
}

.info-item label {
    display: block;
    font-size: 13px;
    color: #64748B;
    margin-bottom: 9px;
}

.info-item p {
    font-size: 15px;
    font-weight: 600;
    line-height: 1.7;
}

.targets {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.target {
    background: #E8F1FA;
    color: #004680;
    border-radius: 20px;
    padding: 8px 13px;
    font-size: 12px;
    font-weight: 700;
}

/* SURVEY ELEMENTS */
.element {
    border: 1px solid #E1E7F0;
    border-radius: 10px;
    padding: 21px;
    margin-bottom: 15px;
}

.element:last-child {
    margin-bottom: 0;
}

.element-top {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 14px;
}

.element-number {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #E8F1FA;
    color: #004680;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 800;
}

.element-type {
    font-size: 12px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.element-content {
    font-size: 15px;
    line-height: 1.9;
    font-weight: 600;
}

.element-note {
    font-size: 13px;
    color: #64748B;
    margin-top: 10px;
}

.survey-image {
    display: block;
    max-width: 100%;
    max-height: 350px;
    object-fit: contain;
    border-radius: 8px;
    margin-top: 14px;
    border: 1px solid #E1E7F0;
}

.empty {
    color: #94A3B8;
    font-size: 14px;
    font-style: italic;
}

.required {
    color: #D9363E;
    font-size: 12px;
    font-weight: 700;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .sidebar {
        display: none;
    }

    .main {
        margin-left: 0;
        padding: 25px 18px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    .survey-heading {
        flex-direction: column;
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
            Kembali ke kelola Survei
        </a>
    </nav>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin.survei') }}">Kelola Survei</a>
                / Detail Survei
            </div>
            <h1>Detail Survei</h1>
        </div>


            <a href="{{ route('admin.survei.edit', $survey->id) }}" class="btn btn-edit">
                <span class="material-symbols-outlined">edit</span>
                Edit Survei
            </a>
        </div>
    </div>

    <div class="content">

        {{-- INFORMASI UTAMA --}}
        <section class="card">
            <div class="survey-heading">
                <div>
                    <h2>{{ $survey->title }}</h2>

                    <p class="survey-description">
                        {{ $survey->description ?: 'Tidak ada deskripsi survei.' }}
                    </p>
                </div>

                <span class="status {{ $survey->status }}">
                    @if ($survey->status === 'active')
                        Aktif
                    @elseif ($survey->status === 'draft')
                        Draft
                    @else
                        Ditutup
                    @endif
                </span>
            </div>
        </section>

        {{-- INFORMASI SURVEI --}}
        <section class="card">
            <h3 class="section-title">Informasi Survei</h3>

            <div class="info-grid">
                <div class="info-item">
                    <label>Dibuat Oleh</label>
                    <p>{{ $survey->admin->name ?? 'Admin' }}</p>
                </div>

                <div class="info-item">
                    <label>Tanggal Dibuat</label>
                    <p>
                        {{ $survey->created_at ? $survey->created_at->format('d F Y, H:i') : '-' }}
                    </p>
                </div>

                <div class="info-item">
                    <label>Periode Mulai</label>
                    <p>
                        {{ $survey->start_date ? $survey->start_date->format('d F Y, H:i') : 'Tidak ditentukan' }}
                    </p>
                </div>

                <div class="info-item">
                    <label>Periode Berakhir</label>
                    <p>
                        @if ($survey->no_deadline)
                            Tidak memiliki batas waktu
                        @else
                            {{ $survey->end_date ? $survey->end_date->format('d F Y, H:i') : 'Tidak ditentukan' }}
                        @endif
                    </p>
                </div>

                <div class="info-item">
                    <label>Target Responden</label>
                    <div class="targets">
                        @forelse ($survey->targets as $target)
                            <span class="target">
                                {{ ucfirst($target->category) }}
                            </span>
                        @empty
                            <span class="empty">Belum ada target responden.</span>
                        @endforelse
                    </div>
                </div>

                <div class="info-item">
                    <label>Unggah Gambar Kritik & Saran</label>
                    <p>
                        {{ $survey->allow_image_feedback ? 'Diizinkan' : 'Tidak diizinkan' }}
                    </p>
                </div>
            </div>
        </section>

        {{-- DAFTAR PERTANYAAN --}}
        <section class="card">
            <h3 class="section-title">Pertanyaan Survei</h3>

            @php
                $questions = $survey->questions->sortBy('order_number');
            @endphp

            @forelse ($questions->values() as $index => $question)
                <div class="element">
                    <div class="element-top">
                        <div class="element-number">{{ $index + 1 }}</div>

                        <span class="element-type">
                            {{ $question->question_type === 'rating' ? 'Penilaian 1–5' : 'Pertanyaan Esai' }}
                        </span>
                    </div>

                    <p class="element-content">
                        {{ $question->question_text }}
                    </p>

                    <p class="element-note">
                        {{ $question->is_required ? 'Wajib diisi' : 'Tidak wajib diisi' }}
                    </p>
                </div>
            @empty
                <p class="empty">Belum ada pertanyaan pada survei ini.</p>
            @endforelse
        </section>

        {{-- ELEMEN TAMBAHAN --}}
        <section class="card">
            <h3 class="section-title">Konten Tambahan Survei</h3>

            @php
                $contentElements = $survey->elements
                    ->whereIn('element_type', ['description', 'image'])
                    ->sortBy('order_number');
            @endphp

            @forelse ($contentElements as $index => $element)
                <div class="element">
                    <div class="element-top">
                        <div class="element-number">{{ $index + 1 }}</div>

                        <span class="element-type">
                            {{ $element->element_type === 'image' ? 'Gambar' : 'Deskripsi' }}
                        </span>
                    </div>

                    @if ($element->element_type === 'description')
                        <p class="element-content">
                            {{ $element->content }}
                        </p>
                    @elseif ($element->element_type === 'image')
                        @if ($element->image_path)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($element->image_path) }}"
                                alt="{{ $element->image_caption ?: 'Gambar survei' }}"
                                class="survey-image"
                            >
                        @else
                            <p class="empty">Tidak ada gambar yang tersimpan.</p>
                        @endif

                        @if ($element->image_caption)
                            <p class="element-note">
                                {{ $element->image_caption }}
                            </p>
                        @endif
                    @endif
                </div>
            @empty
                <p class="empty">Tidak ada konten tambahan pada survei ini.</p>
            @endforelse
        </section>

        {{-- KRITIK DAN SARAN --}}
        <section class="card">
            <h3 class="section-title">Bagian Kritik & Saran</h3>

            @php
                $feedbackElement = $survey->elements
                    ->firstWhere('element_type', 'feedback');
            @endphp

            <div class="element">
                <div class="element-top">
                    <div class="element-number">
                        <span class="material-symbols-outlined" style="font-size:16px;">
                            rate_review
                        </span>
                    </div>

                    <span class="element-type">Kritik & Saran</span>
                </div>

                <p class="element-content">
                    {{ $feedbackElement->content ?? 'Kritik dan saran untuk survei ini.' }}
                </p>

                <p class="element-note">
                    Unggah gambar:
                    {{ $survey->allow_image_feedback ? 'Diperbolehkan' : 'Tidak diperbolehkan' }}
                </p>
            </div>
        </section>

    </div>
</main>

</body>
</html>
