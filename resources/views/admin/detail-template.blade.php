
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau Template - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        :root {
            --blue: #004680;
            --dark-blue: #00365F;
            --pale-blue: #E8F1FA;
            --background: #F5F7FF;
            --white: #FFFFFF;
            --text: #172B4D;
            --muted: #64748B;
            --border: #E1E7F0;
            --green: #16834A;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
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

.nav-link:hover {
    background: rgba(255,255,255,.17);
    color: white;
}

.nav-link .material-symbols-outlined {
    font-size: 23px;
    flex-shrink: 0;
}

        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 32px;
        }

        .breadcrumb {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 600;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 39px;
            height: 39px;
            background: var(--pale-blue);
            color: var(--blue);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .admin-name {
            font-size: 14px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }

        .content {
            padding: 30px 40px;
            max-width: 2000px;
            width: 100%;
            margin: 0;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--blue);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            margin: 0 0 9px;
            font-size: 27px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .template-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .template-header h2 {
            font-size: 22px;
            margin: 0 0 10px;
        }

        .template-description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .type-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: var(--pale-blue);
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .type-badge.custom {
            background: #E8F5ED;
            color: var(--green);
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 18px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .info-item {
            padding: 15px;
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .info-label {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.6;
        }

        .target-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .target-badge {
            padding: 7px 12px;
            border-radius: 20px;
            background: var(--pale-blue);
            color: var(--blue);
            font-size: 12px;
            font-weight: 600;
        }

        .question-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 19px;
            margin-bottom: 14px;
        }

        .question-card:last-child {
            margin-bottom: 0;
        }

        .question-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .question-number {
            width: 29px;
            height: 29px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: var(--pale-blue);
            color: var(--blue);
            font-size: 13px;
            font-weight: 700;
        }

        .question-type {
            font-size: 12px;
            color: var(--muted);
        }

        .question-text {
            font-size: 15px;
            font-weight: 600;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .required-label {
            color: #D9363E;
            font-size: 12px;
            font-weight: 600;
        }

        .rating-options {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .rating-option {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .answer-placeholder {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px;
            color: #94A3B8;
            font-size: 13px;
            min-height: 65px;
        }

        .element-image {
            width: 100%;
            max-height: 420px;
            object-fit: contain;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #F8FAFC;
        }

        .image-caption {
            color: var(--muted);
            font-size: 13px;
            margin-top: 9px;
            line-height: 1.6;
        }

        .description-content {
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .feedback-box {
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 17px;
        }

        .feedback-box p {
            font-size: 14px;
            line-height: 1.7;
            margin: 0 0 15px;
            color: var(--muted);
        }

        .feedback-box textarea {
            width: 100%;
            min-height: 100px;
            resize: vertical;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px;
            font-family: inherit;
            font-size: 13px;
            background: white;
        }

        .feedback-note {
            margin-top: 10px;
            font-size: 12px;
            color: var(--muted);
        }

        .empty-note {
            color: var(--muted);
            font-size: 14px;
            text-align: center;
            padding: 25px;
        }

        .bottom-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
        }

        .action-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
        }

        .back-button {
            background: white;
            border: 1px solid var(--border);
            color: var(--text);
        }

        .use-button {
            background: var(--blue);
            color: white;
        }

        .use-button:hover {
            background: var(--dark-blue);
        }

        @media (max-width: 800px) {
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
.nav-link span:not(.material-symbols-outlined) {
    display: none;
}

.nav-link {
    justify-content: center;
    padding: 13px 5px;
}

.main {
    margin-left: 70px;
}

            .content {
                padding: 22px 16px;
            }
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .template-header {
                flex-direction: column;
            }

            .topbar {
                padding: 0 16px;
            }

            .bottom-actions {
                flex-direction: column;
            }

            .action-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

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

<div class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">Pengelolaan / Bank Survei / Pratinjau</div>
            <div class="topbar-title">Pratinjau Template</div>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <div class="admin-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
    </header>

    <main class="content">

        <div class="page-heading">
            <h1>Pratinjau Template</h1>
            <p>Periksa isi dan pengaturan template sebelum menggunakannya.</p>
        </div>

        {{-- INFORMASI TEMPLATE --}}
        <section class="panel">
            <div class="template-header">
                <div>
                    <h2>{{ $template->name }}</h2>

                    <div style="margin-top: 12px; font-size: 13px; color: var(--muted);">
                     Dibuat oleh:
                    <strong>{{ $template->admin->name ?? 'Admin sebelumnya' }}</strong>
                    
                </div>

                <span class="type-badge {{ $template->template_type === 'custom' ? 'custom' : '' }}">
                    {{ $template->template_type === 'system' ? 'Template Sistem' : 'Template Kustom' }}
                </span>
            </div>
        </section>

        {{-- INFORMASI DAN TARGET --}}
        <section class="panel">
            <h3 class="section-title">Informasi Survei</h3>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Tanggal Mulai</div>
                    <div class="info-value">
                        {{ $template->start_date ? $template->start_date->format('d M Y H:i') : 'Tidak ditentukan' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Berakhir</div>
                    <div class="info-value">
                        {{ $template->no_deadline ? 'Tanpa batas waktu' : ($template->end_date ? $template->end_date->format('d M Y H:i') : 'Belum ditentukan') }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jumlah Pertanyaan</div>
                    <div class="info-value">{{ $template->questions->count() }} pertanyaan</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Pengaturan Kritik & Saran</div>
                    <div class="info-value">
                        {{ $template->allow_image_feedback ? 'Mendukung lampiran gambar' : 'Tanpa lampiran gambar' }}
                    </div>
                </div>
            </div>

            <div style="margin-top:22px;">
                <div class="info-label" style="margin-bottom:10px;">Target Responden</div>

                <div class="target-list">
                    @forelse($template->targets as $target)
                        <span class="target-badge">
                            {{ ucfirst($target->category) }}
                        </span>
                    @empty
                        <span class="info-value">Belum ada target responden yang ditentukan.</span>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ISI SURVEI --}}
        <section class="panel">
            <h3 class="section-title">Isi Template Survei</h3>

            @php
                $allElements = collect();

                foreach ($template->questions as $question) {
                    $allElements->push([
                        'type' => 'question',
                        'order' => $question->order_number,
                        'data' => $question,
                    ]);
                }

                foreach ($template->elements as $element) {
                    $allElements->push([
                        'type' => $element->element_type,
                        'order' => $element->order_number,
                        'data' => $element,
                    ]);
                }

                $allElements = $allElements->sortBy('order')->values();
            @endphp

            @forelse($allElements as $index => $item)

                <div class="question-card">

                    @if($item['type'] === 'question')

                        @php $question = $item['data']; @endphp

                        <div class="question-top">
                            <div class="question-number">{{ $index + 1 }}</div>
                            <div class="question-type">
                                {{ $question->question_type === 'rating' ? 'Penilaian (Skala 1–5)' : 'Jawaban Teks' }}
                            </div>
                            @if($question->is_required)
                                <span class="required-label">Wajib diisi</span>
                            @endif
                        </div>

                        <div class="question-text">
                            {{ $question->question_text }}
                        </div>

                        @if($question->question_type === 'rating')
                            <div class="rating-options">
                                @foreach(range(1, 5) as $rating)
                                    <div class="rating-option">{{ $rating }}</div>
                                @endforeach
                            </div>
                        @else
                            <div class="answer-placeholder">
                                Jawaban responden akan ditulis di sini...
                            </div>
                        @endif

                    @elseif($item['type'] === 'image')

                        @php $element = $item['data']; @endphp

                        <div class="question-top">
                            <div class="question-number">{{ $index + 1 }}</div>
                            <div class="question-type">Gambar</div>
                        </div>

                        @if($element->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($element->image_path))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($element->image_path) }}"
                                alt="{{ $element->image_caption ?: 'Gambar template survei' }}"
                                class="element-image"
                            >
                        @else
                            <div class="empty-note">Gambar tidak tersedia.</div>
                        @endif

                        @if($element->image_caption)
                            <div class="image-caption">{{ $element->image_caption }}</div>
                        @endif

                    @elseif($item['type'] === 'description')

                        @php $element = $item['data']; @endphp

                        <div class="question-top">
                            <div class="question-number">{{ $index + 1 }}</div>
                            <div class="question-type">Deskripsi</div>
                        </div>

                        <div class="description-content">
                            {{ $element->content }}
                        </div>

                    @endif

                </div>

            @empty
                <div class="empty-note">
                    Belum ada isi survei pada template ini.
                </div>
            @endforelse

            {{-- KRITIK DAN SARAN --}}
            <div class="question-card">
                <div class="question-top">
                    <div class="question-number">+</div>
                    <div class="question-type">Kritik & Saran</div>
                </div>

                <div class="question-text">Kritik dan saran responden</div>

                <div class="feedback-box">
                    <p>
                        {{ $template->feedback_prompt ?: 'Silakan sampaikan kritik dan saran Anda.' }}
                    </p>

                    <textarea
                        placeholder="Tuliskan kritik dan saran Anda..."
                        disabled
                    ></textarea>

                    <div class="feedback-note">
                        {{ $template->allow_image_feedback
                            ? 'Responden dapat melampirkan gambar sebagai pendukung kritik dan saran.'
                            : 'Lampiran gambar tidak tersedia untuk kritik dan saran.' }}
                    </div>
                </div>
            </div>

        </section>

        <div class="bottom-actions">
            <a href="{{ route('admin.bank-survei') }}" class="action-button back-button">
                Kembali
            </a>

            <a href="{{ route('admin.bank-survei.use', $template->id) }}" class="action-button use-button">
                <span class="material-symbols-outlined">add</span>
                Gunakan Template
            </a>
        </div>

    </main>
</div>

</body>
</html>
