<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survei Tersedia - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F5F7FF;
            color: #172B4D;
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

        /* KONTEN UTAMA */
        .main {
            margin-left: 260px;
            padding: 38px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
        }

        /* SAPAAN */
        .welcome {
            background: #004680;
            color: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 20px;
            margin-bottom: 9px;
        }

        .welcome p {
            font-size: 14px;
            line-height: 1.6;
            opacity: .9;
        }

        /* DAFTAR SURVEI */
        .section-title {
            font-size: 19px;
            margin-bottom: 18px;
        }

        .survey-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            align-items: stretch;
        }

        .survey-card {
            min-width: 0;
            min-height: 240px;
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
            font-size: 16px;
            line-height: 1.5;
            color: #172B4D;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .survey-description {
            flex: 1;
            font-size: 12px;
            line-height: 1.7;
            color: #64748B;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .survey-info {
            font-size: 11px;
            line-height: 1.6;
            color: #64748B;
            margin-bottom: 7px;
        }

        .survey-button {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            background: #004680;
            color: white;
            padding: 11px;
            border-radius: 8px;
            margin-top: auto;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .survey-button:hover {
            background: #00365F;
        }

        /* PESAN BERHASIL */
        .success-message {
            background: #E8F5E9;
            border: 1px solid #A5D6A7;
            color: #256029;
            padding: 14px 18px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* JIKA SURVEI KOSONG */
        .empty {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 45px 20px;
            text-align: center;
            color: #64748B;
        }

        .empty h3 {
            margin-bottom: 10px;
            color: #172B4D;
        }

        .empty p {
            font-size: 13px;
        }

        /* TABLET */
        @media (max-width: 1100px) {
            .survey-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 30px;
            }
        }

        /* HP */
        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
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

            .main {
                margin-left: 0;
                padding: 23px 16px;
            }

            .header h1 {
                font-size: 22px;
            }

            .welcome {
                padding: 20px;
            }

            .survey-list {
                grid-template-columns: 1fr;
            }

            .survey-card {
                min-height: 220px;
            }
        }
    </style>
</head>

<body>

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

            <a href="{{ route('dashboard') }}" class="nav-link">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>

            <a href="{{ route('responden.survei.index') }}" class="nav-link active">
                <span class="material-symbols-outlined">assignment</span>
                Survei Tersedia
            </a>

            <a href="{{ route('responden.riwayat') }}"
               class="nav-link {{ request()->routeIs('responden.riwayat') ? 'active' : '' }}">
                <span class="material-symbols-outlined">history</span>
                Riwayat Pengisian
            </a>

            <a href="{{ route('responden.profil.edit') }}"
               class="nav-link {{ request()->routeIs('responden.profil.*') ? 'active' : '' }}">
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

    <main class="main">

        <div class="header">
            <div>
                <h1>Survei Tersedia</h1>
                <p>Daftar survei yang dapat kamu isi saat ini.</p>
            </div>
        </div>

        <section class="welcome">
            <h2>Halo, {{ $user->name }}!</h2>
            <p>
                Silakan pilih survei yang tersedia sesuai kategori respondenmu.
                Pendapatmu membantu UNSADA meningkatkan kualitas layanan.
            </p>
        </section>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="section-title">Daftar Survei</h2>

        @if($surveys->count() > 0)

            <div class="survey-list">

                @foreach($surveys as $survey)

                    <div class="survey-card">

                        <h3>{{ $survey->title }}</h3>

                        <p class="survey-description">
                            {{ $survey->description ?: 'Tidak ada deskripsi survei.' }}
                        </p>

                        <p class="survey-info">
                            Dibuat oleh:
                            {{ $survey->admin->name ?? 'Admin UNSADA' }}
                        </p>

                        
<p class="survey-info">
    Periode survei:<br>

    Mulai:
    {{ $survey->start_date
        ? \Carbon\Carbon::parse($survey->start_date)->format('d M Y, H.i') . ' WIB'
        : 'Tidak ditentukan' }}

    <br>

    Berakhir:
    @if($survey->no_deadline)
        Tanpa batas waktu
    @else
        {{ $survey->end_date
            ? \Carbon\Carbon::parse($survey->end_date)->format('d M Y, H.i') . ' WIB'
            : 'Tidak ditentukan' }}
    @endif
</p>


                        <a href="{{ route('responden.survei.show', $survey->id) }}"
                           class="survey-button">
                            Isi Survei
                        </a>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                <h3>Belum Ada Survei Tersedia</h3>
                <p>Saat ini belum ada survei yang dapat kamu isi.</p>
            </div>

        @endif

    </main>

</body>
</html>
