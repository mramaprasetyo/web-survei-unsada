<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - UNSADA</title>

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
        }

        .brand p {
            margin-top: 3px;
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

        .nav-link:hover {
            background: rgba(255,255,255,.1);
        }

        .nav-link.active {
            background: white;
            color: #004680;
            font-weight: 700;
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

        .profile-card {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            max-width: 850px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .section-description {
            color: #64748B;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 23px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #D5DDE8;
            border-radius: 8px;
            font-size: 14px;
            color: #172B4D;
            outline: none;
        }

        .form-group input:focus {
            border-color: #004680;
        }

        .readonly-field {
            background: #F1F5F9;
            color: #64748B !important;
            cursor: not-allowed;
        }

        .form-hint {
            display: block;
            color: #64748B;
            font-size: 11px;
            margin-top: 7px;
        }

        .error-message {
            color: #D9363E;
            font-size: 12px;
            margin-top: 6px;
        }

        .success-message {
            background: #E8F5E9;
            border: 1px solid #A5D6A7;
            color: #256029;
            padding: 14px 18px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            max-width: 850px;
        }

        .button-primary {
            background: #004680;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .button-primary:hover {
            background: #00365F;
        }

        /* HAPUS AKUN */
        .danger-card {
            background: white;
            border: 1px solid #F0CACA;
            border-radius: 12px;
            padding: 25px;
            max-width: 850px;
        }

        .danger-card .section-title {
            color: #B4232C;
        }

        .danger-card .section-description {
            margin-bottom: 18px;
        }

        .button-danger {
            background: #D9363E;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .button-danger:hover {
            background: #B4232C;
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

        <a href="{{ route('responden.riwayat') }}" class="nav-link">
            <span class="material-symbols-outlined">history</span>
            Riwayat Pengisian
        </a>

        <a href="{{ route('responden.profil.edit') }}" class="nav-link active">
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
        <h1>Profil Saya</h1>
        <p>Kelola informasi akun responden kamu.</p>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
    <div class="error-message" role="alert">
        {{ session('error') }}
    </div>
    @endif

    <!-- FORM EDIT PROFIL -->
    <section class="profile-card">

        <h2 class="section-title">Informasi Akun</h2>

        <p class="section-description">
            Perbarui nama dan alamat email yang digunakan pada akun UNSADA kamu.
        </p>

        <form action="{{ route('responden.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Lengkap</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >

                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >

                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Kategori Responden</label>

                <input
                    type="text"
                    id="status"
                    value="{{ ucfirst($user->status) }}"
                    class="readonly-field"
                    readonly
                >

                <span class="form-hint">
                    Kategori responden tidak dapat diubah melalui halaman profil.
                </span>
            </div>

            <button type="submit" class="button-primary">
                Simpan Perubahan
            </button>

        </form>

    </section>

    <!-- HAPUS AKUN -->
    <section class="danger-card">

        <h2 class="section-title">Hapus Akun</h2>

        <p class="section-description">
            Jika akun dihapus, kamu tidak dapat masuk kembali menggunakan akun ini.
            Riwayat dan jawaban survei yang sudah dikirim tetap disimpan untuk
            keperluan statistik UNSADA, tetapi tidak lagi terhubung dengan akunmu.
        </p>

        
@if ($user->google_id)

    {{-- Penghapusan akun yang terhubung dengan Google --}}
    <div class="form-group">
        <p>
            Akun kamu terhubung dengan Google.
            Untuk keamanan, konfirmasikan identitas melalui akun Google.
        </p>
    </div>

    <a
        href="{{ route('google.delete.redirect') }}"
        class="button-danger"
        onclick="return confirm('Apakah kamu yakin ingin menghapus akun ini? Jawaban survei yang sudah dikirim tetap tersimpan.');"
    >
        Konfirmasi dengan Google
    </a>

@else

    {{-- Penghapusan akun biasa --}}
    <form
        action="{{ route('responden.profil.destroy') }}"
        method="POST"
        onsubmit="return confirm('Apakah kamu yakin ingin menghapus akun ini? Tindakan ini tidak dapat dibatalkan.');"
    >
        @csrf
        @method('DELETE')

        <div class="form-group">
            <label for="password">Masukkan Password Saat Ini</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password akun UNSADA"
                required
            >

            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="button-danger">
            Hapus Akun Saya
        </button>
    </form>

@endif


    </section>

</main>

</body>
</html>
