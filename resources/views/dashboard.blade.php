<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Responden - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #F5F7FF;
            color: #172B4D;
        }

        .layout {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #004680;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 7px 28px;
            border-bottom: 1px solid rgba(255,255,255,.17);
        }

        .brand img {
            width: 43px;
            height: 43px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 3px;
        }

        .brand h2 {
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
            font-weight: 700;
        }

        .brand p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #D5E5F5;
        }

        .menu-title {
            margin: 28px 10px 12px;
            color: #B8D0E6;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            color: #E3EDF7;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link .material-symbols-outlined {
            font-size: 21px;
        }

        .nav-link.active {
            background: white;
            color: #004680;
            font-weight: 700;
        }

        .nav-link.disabled {
            opacity: .55;
            cursor: default;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.17);
            padding-top: 17px;
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #FFE0E0;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.1);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            padding: 32px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 20px;
        }

        .page-heading h1 {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
            color: #172B4D;
        }

        .page-heading p {
            margin: 7px 0 0;
            font-size: 13px;
            color: #64748B;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 9px 15px;
            border: 1px solid #E1E7F0;
            border-radius: 10px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #E8F1FA;
            color: #004680;
            font-weight: 700;
            font-size: 15px;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
        }

        .user-info span {
            display: block;
            margin-top: 4px;
            color: #64748B;
            font-size: 11px;
            text-transform: capitalize;
        }

        /* WELCOME */
        .welcome-card {
            padding: 27px 30px;
            border-radius: 13px;
            background: linear-gradient(110deg, #004680, #176BA5);
            color: white;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card h2 {
            margin: 0 0 10px;
            font-size: 22px;
        }

        .welcome-card p {
            max-width: 650px;
            margin: 0;
            color: #E3EDF7;
            font-size: 13px;
            line-height: 1.8;
        }

        .welcome-label {
            display: inline-block;
            margin-top: 17px;
            padding: 7px 12px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 20px;
            font-size: 11px;
        }

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 17px;
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 22px;
        }

        .stat-icon {
            width: 51px;
            height: 51px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #E8F1FA;
            color: #004680;
        }

        .stat-icon .material-symbols-outlined {
            font-size: 27px;
        }

        .stat-card p {
            margin: 0 0 7px;
            color: #64748B;
            font-size: 12px;
        }

        .stat-card h3 {
            margin: 0;
            color: #172B4D;
            font-size: 25px;
        }

        /* SURVEY SECTION */
        .section {
            margin-bottom: 25px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 18px;
            color: #172B4D;
        }

        .section-heading p {
            margin: 6px 0 0;
            color: #64748B;
            font-size: 12px;
        }

        .survey-list {
           display: grid;
           grid-template-columns: repeat(3, minmax(0, 1fr));
           gap: 20px;
           align-items: stretch;
       }

        .survey-card {
    min-width: 0;
    min-height: 220px;
    display: flex;
    flex-direction: column;
    background: white;
    border: 1px solid #E1E7F0;
    border-radius: 12px;
    padding: 20px;
    transition: .2s;
}

.survey-card:hover {
    border-color: #A8C6E2;
    box-shadow: 0 5px 16px rgba(22, 47, 82, .06);
}

.survey-card h3 {
    margin: 0 0 9px;
    font-size: 15px;
    line-height: 1.5;
    color: #172B4D;
}

.survey-description {
    flex: 1;
    margin: 0 0 16px;
    color: #64748B;
    font-size: 12px;
    line-height: 1.7;
}

        .survey-card:hover {
            border-color: #A8C6E2;
            box-shadow: 0 5px 16px rgba(22, 47, 82, .06);
        }

        .survey-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .survey-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E8F1FA;
            color: #004680;
            border-radius: 9px;
        }

        .status-badge {
            padding: 6px 10px;
            border-radius: 20px;
            background: #E8F7EE;
            color: #23834B;
            font-size: 10px;
            font-weight: 700;
        }

        .survey-card h3 {
            margin: 0 0 9px;
            font-size: 15px;
            line-height: 1.5;
            color: #172B4D;
        }

        .survey-description {
            min-height: 38px;
            margin: 0 0 16px;
            color: #64748B;
            font-size: 12px;
            line-height: 1.7;
        }

        .survey-meta {
            padding-top: 13px;
            border-top: 1px solid #EDF0F5;
            color: #64748B;
            font-size: 11px;
        }

        .survey-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .empty-state {
            padding: 45px 20px;
            background: white;
            border: 1px dashed #CBD5E1;
            border-radius: 12px;
            text-align: center;
        }

        .empty-state .material-symbols-outlined {
            font-size: 43px;
            color: #94A3B8;
        }

        .empty-state h3 {
            margin: 13px 0 7px;
            font-size: 15px;
        }

        .empty-state p {
            margin: 0;
            color: #64748B;
            font-size: 12px;
            line-height: 1.7;
        }

        .footer {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #E1E7F0;
            text-align: center;
            color: #94A3B8;
            font-size: 11px;
        }

        @media (max-width: 1100px) {
    .survey-list {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .survey-list {
        grid-template-columns: 1fr;
    }
}

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu-title {
                margin-top: 15px;
            }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sidebar-bottom {
                margin-top: 12px;
            }

            .main-content {
                margin-left: 0;
                padding: 23px 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .welcome-card {
                padding: 23px 20px;
            }

            .welcome-card h2 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

@php
    $categoryLabels = [
        'mahasiswa' => 'Mahasiswa',
        'dosen' => 'Dosen',
        'karyawan' => 'Karyawan',
        'alumni' => 'Alumni',
        'lainnya' => 'Lainnya',
    ];

    $categoryName = $categoryLabels[$user->status] ?? ucfirst($user->status ?? 'Responden');
    $initial = strtoupper(substr($user->name, 0, 1));
@endphp

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

            <div>
                <h2>Universitas Darma Persada</h2>
                <p>Sistem Survei Kepuasan Digital</p>
            </div>
        </div>

        <div class="menu-title">Menu Utama</div>

        <nav class="nav-menu">

            <a href="{{ route('dashboard') }}" class="nav-link active">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>

            <a href="{{ route('responden.survei.index') }}" class="nav-link">
               <span class="material-symbols-outlined">assignment</span>
               Survei Tersedia
            </a>

            <a href="{{ route('responden.riwayat') }}" class="nav-link {{ request()->routeIs('responden.riwayat') ? 'active' : '' }}">
               <span class="material-symbols-outlined">history</span>
               Riwayat Pengisian
            </a>

            <a href="{{ route('responden.profil.edit') }}" class="nav-link {{ request()->routeIs('responden.profil.*') ? 'active' : '' }}">
               <span class="material-symbols-outlined">person</span>
               Profil Saya
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <span class="material-symbols-outlined">logout</span>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">

            <div class="page-heading">
                <h1>Dashboard</h1>
                <p>Ringkasan aktivitas survei kepuasan digital UNSADA.</p>
            </div>

            <div class="user-info">
                <div class="user-avatar">{{ $initial }}</div>

                <div>
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $categoryName }}</span>
                </div>
            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome-card">

            <h2>Selamat datang, {{ $user->name }}!</h2>

            <p>
                Selamat datang di Sistem Survei Kepuasan Digital Universitas
                Darma Persada. Partisipasi Anda sangat berarti untuk membantu
                meningkatkan kualitas layanan kampus.
            </p>

            <span class="welcome-label">
                Responden {{ $categoryName }}
            </span>

        </section>

        <!-- STATISTICS -->
        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon">
                    <span class="material-symbols-outlined">assignment</span>
                </div>

                <div>
                    <p>Survei Tersedia</p>
                    <h3>{{ $totalAvailable }}</h3>
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon">
                    <span class="material-symbols-outlined">task_alt</span>
                </div>

                <div>
                    <p>Survei Selesai</p>
                    <h3>{{ $completedSurveys }}</h3>
                </div>

            </div>

        </section>

        <!-- AVAILABLE SURVEYS -->
        <section class="section">

            <div class="section-heading">
                <div>
                    <h2>Survei untuk Anda</h2>
                    <p>Daftar survei yang sesuai dengan kategori responden Anda.</p>
                </div>
            </div>
            
            <div class="survey-list">

            @forelse ($availableSurveys as $survey)

                <div class="survey-card">

                    <div class="survey-card-top">

                        <div class="survey-icon">
                            <span class="material-symbols-outlined">description</span>
                        </div>

                        <span class="status-badge">Tersedia</span>

                    </div>

                    <h3>{{ $survey->title }}</h3>

                    <p class="survey-description">
                        {{ $survey->description ?: 'Silakan berpartisipasi dalam survei ini untuk membantu peningkatan kualitas layanan UNSADA.' }}
                    </p>

                    
<div class="survey-meta">

    <span>
        <span class="material-symbols-outlined" style="font-size:16px;">event</span>

        Periode survei:
        {{ $survey->start_date
            ? $survey->start_date->format('d/m/Y H.i') . ' WIB'
            : 'Belum ditentukan' }}

        <br>

        <span class="material-symbols-outlined" style="font-size:16px;">schedule</span>

        Berakhir:
        @if ($survey->no_deadline || !$survey->end_date)
            Tanpa batas waktu
        @else
            {{ $survey->end_date->format('d/m/Y H.i') }} WIB
        @endif
    </span>

</div>


                </div>

            @empty

                <div class="empty-state">

                    <span class="material-symbols-outlined">assignment_turned_in</span>

                    <h3>Belum Ada Survei Tersedia</h3>

                    <p>
                        Saat ini belum ada survei yang sesuai dengan kategori akun Anda.
                        Silakan periksa kembali nanti.
                    </p>

                </div>

            @endforelse
        </div>
        </section>

        <footer class="footer">
            &copy; {{ date('Y') }} Universitas Darma Persada
            <br>
            Sistem Survei Kepuasan Digital
        </footer>

    </main>

</div>

</body>
</html>