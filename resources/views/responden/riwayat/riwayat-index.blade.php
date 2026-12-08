<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengisian - UNSADA</title>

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

        /* KONTEN */
        .main {
            margin-left: 260px;
            padding: 38px;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
        }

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

        .section-title {
            font-size: 19px;
            margin-bottom: 18px;
        }

        .history-container {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            overflow-x: auto;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .history-table th {
            background: #E8F1FA;
            color: #00365F;
            text-align: left;
            padding: 16px;
            font-size: 13px;
        }

        .history-table td {
            padding: 16px;
            border-top: 1px solid #E1E7F0;
            font-size: 13px;
            color: #172B4D;
        }

        .status {
            display: inline-block;
            background: #E8F5E9;
            color: #256029;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 45px 20px;
            text-align: center;
            color: #64748B;
        }

        .empty h3 {
            color: #172B4D;
            margin-bottom: 10px;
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

            .main {
                margin-left: 0;
                padding: 23px 16px;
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

        <a href="{{ route('responden.survei.index') }}" class="nav-link">
            <span class="material-symbols-outlined">assignment</span>
            Survei Tersedia
        </a>

        <a href="{{ route('responden.riwayat') }}" class="nav-link active">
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

<main class="main">

    <div class="header">
        <h1>Riwayat Pengisian</h1>
        <p>Daftar survei yang pernah kamu isi.</p>
    </div>

    <section class="welcome">
        <h2>Halo, {{ $user->name }}!</h2>
        <p>
            Berikut adalah riwayat survei yang sudah kamu kirimkan.
            Terima kasih telah berpartisipasi dalam meningkatkan kualitas layanan UNSADA.
        </p>
    </section>

    <h2 class="section-title">Daftar Riwayat Survei</h2>

    @if($responses->count() > 0)

        <div class="history-container">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Survei</th>
                        <th>Tanggal Pengisian</th>
                        <th>Kategori Responden</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($responses as $response)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $response->survey->title ?? 'Survei tidak tersedia' }}
                            </td>

                            <td>
                                {{ $response->submitted_at
                                    ? $response->submitted_at->format('d M Y, H:i')
                                    : '-' }}
                            </td>

                            <td>
                                {{ ucfirst($response->respondent_category ?? '-') }}
                            </td>

                            <td>
                                <span class="status">Selesai</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else

        <div class="empty">
            <h3>Belum Ada Riwayat Pengisian</h3>
            <p>
                Kamu belum pernah mengisi survei.
                Survei yang sudah dikirim nantinya akan muncul di halaman ini.
            </p>
        </div>

    @endif

</main>

</body>
</html>
