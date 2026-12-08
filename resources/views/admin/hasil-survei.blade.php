<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Survei - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: var(--blue);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 28px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 3px;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.5;
        }

        .menu-label {
            color: #B9D0E5;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 15px 12px 8px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            text-decoration: none;
            color: #E5EFF8;
            font-size: 15px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link .material-symbols-outlined {
            font-size: 22px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: white;
            color: var(--blue);
        }

        .logout-link {
            border-top: 1px solid rgba(255,255,255,.2);
            padding-top: 18px;
        }

        .logout-link button {
            width: 100%;
            border: 0;
            background: transparent;
            color: #FFE1E1;
            cursor: pointer;
            text-align: left;
        }

        /* MAIN */
        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* TOPBAR */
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
            font-weight: 500;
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
            font-size: 15px;
        }

        .admin-name {
            font-size: 15px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 14px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* CONTENT */
        .content {
            padding: 30px 32px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-heading h1 {
            font-size: 27px;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 12px 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-outline {
            background: white;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: var(--pale-blue);
            color: var(--blue);
        }

        /* SURVEY INFORMATION */
        .survey-info {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .survey-info h2 {
            font-size: 18px;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .survey-info p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .survey-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .meta-item {
            background: var(--pale-blue);
            color: var(--blue);
            border-radius: 7px;
            padding: 8px 11px;
            font-size: 13px;
            font-weight: 600;
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-label {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .summary-number {
            font-size: 28px;
            font-weight: 700;
            color: var(--text);
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: var(--blue);
            background: var(--pale-blue);
        }

        .summary-icon .material-symbols-outlined {
            font-size: 25px;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .panel-heading {
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
        }

        .panel-heading h2 {
            font-size: 18px;
            margin-bottom: 6px;
        }

        .panel-heading p {
            font-size: 14px;
            color: var(--muted);
        }

        .panel-body {
            padding: 22px;
        }

        /* QUESTION STATISTICS */
        .question-result {
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
        }

        .question-result:first-child {
            padding-top: 0;
        }

        .question-result:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .question-title {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .rating-average {
            font-size: 27px;
            color: var(--blue);
            font-weight: 700;
            margin-bottom: 5px;
        }

        .rating-description {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 17px;
        }

        .rating-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 11px 0;
            font-size: 13px;
        }

        .rating-label {
            width: 65px;
            color: var(--muted);
            white-space: nowrap;
        }

        .rating-track {
            flex: 1;
            height: 11px;
            background: #E8F1FA;
            border-radius: 20px;
            overflow: hidden;
        }

        .rating-fill {
            height: 100%;
            background: var(--blue);
            border-radius: 20px;
        }

        .rating-count {
            width: 30px;
            text-align: right;
            color: var(--muted);
        }

        .non-rating-info {
            color: var(--muted);
            font-size: 14px;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .result-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .result-table th {
            background: #F7F9FC;
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: left;
            padding: 16px 15px;
            white-space: nowrap;
        }

        .result-table td {
            padding: 16px 15px;
            border-top: 1px solid #EDF0F5;
            font-size: 14px;
            vertical-align: top;
            line-height: 1.7;
        }

        .result-table tbody tr:hover {
            background: #FAFCFF;
        }

        .category {
            display: inline-block;
            background: var(--pale-blue);
            color: var(--blue);
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .answer-list {
            margin: 0;
            padding-left: 20px;
        }

        .answer-list li {
            margin-bottom: 10px;
            padding-left: 3px;
        }

        .answer-text {
            color: var(--text);
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .answer-rating {
            color: var(--blue);
            font-weight: 700;
        }

        .attachment-link {
            display: inline-block;
            margin-top: 5px;
            color: var(--blue);
            font-size: 13px;
            font-weight: 600;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 35px 20px;
            color: var(--muted);
            background: #F7F9FC;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.8;
        }

        .empty-state .material-symbols-outlined {
            display: block;
            font-size: 38px;
            margin-bottom: 10px;
            color: #94A3B8;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 18px 9px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 25px;
            }

            .brand-text,
            .nav-link span:not(.material-symbols-outlined),
            .menu-label {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 75px;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 24px 18px;
            }
        }

        @media (max-width: 550px) {
            .summary-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .admin-details {
                display: none;
            }

            .content {
                padding: 20px 12px;
            }

            .topbar {
                padding: 0 12px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .panel-body {
                padding: 16px;
            }
        }
    </style>
</head>

<body>


<!-- SIDEBAR -->
<aside class="sidebar">
    <div>
        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}"
                 alt="Logo Universitas Darma Persada"
                 class="brand-logo">

            <div class="brand-name">
                Universitas Darma Persada
            </div>
        </div>

    
        <a href="{{ route('admin.survei') }}"
           class="nav-link">
            <span class="material-symbols-outlined">arrow_back</span>
            <span>Kembali ke Kelola Survei</span>
        </a>
    </div>
</aside>



<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
        <div>
            <div class="breadcrumb">
                UNSADA / Administrasi / Hasil Survei
            </div>

            <div class="topbar-title">
                Hasil & Statistik Survei
            </div>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">A</div>

            <div class="admin-details">
                <div class="admin-name">Admin UNSADA</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="content">

        <!-- PAGE HEADING -->
        <section class="page-heading">
            <div>
                <h1>Hasil & Statistik Survei</h1>
                <p>
                    Lihat ringkasan, statistik, dan jawaban responden
                    dari survei yang telah dibuat.
                </p>
            </div>

            
        </section>

        <!-- INFORMASI SURVEI -->
        <section class="survey-info">
            <h2>{{ $survey->title }}</h2>

            <p>
                {{ $survey->description ?: 'Tidak ada deskripsi survei.' }}
            </p>

            <div class="survey-meta">
                <span class="meta-item">
                    Kode: SRV-{{ str_pad($survey->id, 4, '0', STR_PAD_LEFT) }}
                </span>

                <span class="meta-item">
                    {{ $totalResponses }} Responden
                </span>
            </div>
        </section>

        <!-- RINGKASAN -->
        <section class="summary-grid">

            <div class="summary-card">
                <div>
                    <div class="summary-label">Total Responden</div>
                    <div class="summary-number">
                        {{ number_format($totalResponses, 0, ',', '.') }}
                    </div>
                </div>

                <div class="summary-icon">
                    <span class="material-symbols-outlined">groups</span>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Jumlah Pertanyaan</div>
                    <div class="summary-number">
                        {{ $survey->questions->count() }}
                    </div>
                </div>

                <div class="summary-icon">
                    <span class="material-symbols-outlined">quiz</span>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Jawaban Tersimpan</div>
                    <div class="summary-number">
                        {{ $responses->sum(function ($response) {
                            return $response->answers->count();
                        }) }}
                    </div>
                </div>

                <div class="summary-icon">
                    <span class="material-symbols-outlined">forum</span>
                </div>
            </div>

        </section>

        <!-- STATISTIK JAWABAN -->
        <section class="panel">

            <div class="panel-heading">
                <h2>Statistik Jawaban</h2>
                <p>
                    Ringkasan hasil jawaban untuk setiap pertanyaan survei.
                </p>
            </div>

            <div class="panel-body">

                @forelse ($questionResults as $result)

                    @php
                        $question = $result['question'];

                        $questionText = $question->question_text
                            ?? $question->question
                            ?? 'Pertanyaan';

                        $averageRating = $result['average_rating'] ?? null;
                        $totalAnswers = $result['total_answers'] ?? 0;
                    @endphp

                    <div class="question-result">

                        <div class="question-title">
                            {{ $loop->iteration }}. {{ $questionText }}
                        </div>

                        @if ($averageRating !== null)

                            <div class="rating-average">
                                {{ number_format($averageRating, 2) }} / 5
                            </div>

                            <div class="rating-description">
                                Rata-rata nilai dari {{ $totalAnswers }} jawaban rating.
                            </div>

                            @foreach (($result['rating_distribution'] ?? []) as $rating => $count)

                                @php
                                    $percentage = $totalAnswers > 0
                                        ? ($count / $totalAnswers) * 100
                                        : 0;
                                @endphp

                                <div class="rating-row">

                                    <span class="rating-label">
                                        {{ $rating }} bintang
                                    </span>

                                    <div class="rating-track">
                                        <div class="rating-fill"
                                             style="width: {{ $percentage }}%;">
                                        </div>
                                    </div>

                                    <span class="rating-count">
                                        {{ $count }}
                                    </span>

                                </div>

                            @endforeach

                        @else

                            <div class="non-rating-info">
                                Total jawaban: {{ $totalAnswers }}
                            </div>

                        @endif

                    </div>

                @empty

                    <div class="empty-state">
                        <span class="material-symbols-outlined">bar_chart</span>
                        Belum ada data statistik untuk ditampilkan.
                    </div>

                @endforelse

            </div>
        </section>

        <!-- DAFTAR JAWABAN -->
        <section class="panel">

            <div class="panel-heading">
                <h2>Daftar Jawaban Responden</h2>
                <p>
                    Data jawaban yang telah dikirimkan oleh responden.
                </p>
            </div>

            @if ($responses->isEmpty())

                <div class="panel-body">
                    <div class="empty-state">
                        <span class="material-symbols-outlined">inbox</span>
                        Belum ada responden yang mengisi survei ini.
                    </div>
                </div>

            @else

                <div class="table-wrap">

                    <table class="result-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Waktu Pengisian</th>
                                <th>Kategori Responden</th>
                                <th>Jenis Responden</th>
                                <th>Jawaban</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($responses as $response)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $response->submitted_at
                                            ? $response->submitted_at->format('d-m-Y H:i')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @if ($response->is_anonymous)
                                            <span class="category">Anonim</span>
                                        @else
                                            <span class="category">
                                                {{ $response->respondent_category ?? 'Tidak diketahui' }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $response->is_anonymous
                                            ? 'Anonim'
                                            : 'Terdaftar' }}
                                    </td>

                                    <td>
                                        @if ($response->answers->isNotEmpty())

                                            <ol class="answer-list">

                                                @foreach ($response->answers as $answer)

                                                    <li>
                                                        @if ($answer->rating_value !== null)

                                                            <span class="answer-rating">
                                                                Rating: {{ $answer->rating_value }} / 5
                                                            </span>

                                                        @elseif ($answer->answer_text)

                                                            <div class="answer-text">
                                                                {{ $answer->answer_text }}
                                                            </div>

                                                        @else

                                                            <span class="non-rating-info">
                                                                Tidak ada jawaban teks.
                                                            </span>

                                                        @endif

                                                        @if ($answer->attachment_path)
                                                            <a href="{{ asset('storage/' . $answer->attachment_path) }}"
                                                               target="_blank"
                                                               class="attachment-link">
                                                                Lihat lampiran
                                                            </a>
                                                        @endif
                                                    </li>

                                                @endforeach

                                            </ol>

                                        @else

                                            <span class="non-rating-info">
                                                Tidak ada jawaban.
                                            </span>

                                        @endif
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>

            @endif

        </section>

    </main>
</div>

</body>
</html>
