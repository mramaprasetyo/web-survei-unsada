<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin Unit - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        :root {
            --blue: #004680;
            --blue-dark: #00365F;
            --bg: #F5F7FF;
            --text: #172B4D;
            --muted: #64748B;
            --border: #E1E7F0;
            --danger: #D9363E;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

.sidebar {
    width: 260px;
    min-height: 100vh;
    background: #004680;
    border-right: 1px solid #00365F;
    position: fixed;
    top: 0;
    left: 0;
    padding: 24px 20px;
    z-index: 100;
}

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 700;
            color: white;
            line-height: 1.4;
        }

.back-link {
    display: flex;
    align-items: center;
    gap: 9px;
    text-decoration: none;
    color: white;
    font-size: 13px;
    font-weight: 600;
    padding: 12px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.12);
}

.back-link:hover {
    background: rgba(255, 255, 255, 0.22);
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
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 5px;
        }

        .topbar-title {
            font-size: 17px;
            font-weight: 700;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 600;
        }

        .content {
            padding: 35px;
            max-width: 1050px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 25px;
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .panel-description {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            color: var(--text);
            outline: none;
            background: white;
        }

        .form-control:focus {
            border-color: var(--blue);
        }

.password-wrapper {
    position: relative;
}

.password-wrapper .form-control {
    padding-right: 45px;
}

.toggle-password {
    position: absolute;
    right: 13px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    cursor: pointer;
    color: var(--muted);
    font-size: 12px;
    padding: 5px;
}

        .hint {
            color: var(--muted);
            font-size: 11px;
            margin-top: 7px;
        }

        .error-text {
            color: var(--danger);
            font-size: 12px;
            margin-top: 7px;
        }

        .alert-error {
            background: #FDECEC;
            color: #B4232D;
            border-radius: 8px;
            padding: 13px 15px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-cancel {
            background: #F1F5F9;
            color: var(--text);
        }

        .btn-submit {
            background: var(--blue);
            color: white;
        }

        .btn-submit:hover {
            background: var(--blue-dark);
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 75px;
                padding: 20px 12px;
            }

            .brand-text,
            .back-text {
                display: none;
            }

            .main {
                margin-left: 75px;
            }

            .content {
                padding: 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-unsada.png') }}"
             alt="Logo UNSADA"
             class="brand-logo">

        <div class="brand-text">
            <div class="brand-name">Universitas Darma Persada</div>
        </div>
    </div>

    <a href="{{ route('admin.manajemen-admin', ['tab' => 'admin']) }}"
       class="back-link">
        <span class="material-symbols-outlined">arrow_back</span>
        <span class="back-text">Kembali ke Manajemen Admin</span>
    </a>
</aside>

<div class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">UNSADA / Administrasi / Manajemen Admin / Tambah Admin</div>
            <div class="topbar-title">Tambah Admin Unit</div>
        </div>

        <div class="admin-name">{{ auth()->user()->name }}</div>
    </header>

    <main class="content">

        <section class="page-heading">
            <h1>Tambah Admin Unit</h1>
            <p>Buat akun administrator untuk mengelola survei pada unit kampus.</p>
        </section>

        <section class="panel">

            <div class="panel-title">Informasi Akun Admin</div>
            <div class="panel-description">
                Lengkapi data akun dan tentukan unit yang akan dikelola.
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if ($unitTersedia->isEmpty())
                <div class="alert-error">
                    Semua unit sudah memiliki Admin Unit atau belum ada unit yang tersedia.
                </div>
            @else

                <form action="{{ route('admin.manajemen-admin.store') }}"
                      method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap admin"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="unit_id">Unit Kampus</label>
                        <select
                            id="unit_id"
                            name="unit_id"
                            class="form-control"
                            required
                        >
                            <option value="">Pilih Unit Kampus</option>

                            @foreach ($unitTersedia as $unit)
                                <option value="{{ $unit->id }}"
                                    {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="hint">
                            Satu unit hanya dapat memiliki satu akun Admin Unit.
                        </div>
                    </div>

<div class="form-group">
    <label for="password">Password</label>

    <div class="password-wrapper">
        <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="Minimal 8 karakter"
            required
        >

        <button
            type="button"
            class="toggle-password"
            onclick="togglePassword('password', this)"
        >
            Lihat
        </button>
    </div>
</div>

<div class="form-group">
    <label for="password_confirmation">Konfirmasi Password</label>

    <div class="password-wrapper">
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            class="form-control"
            placeholder="Masukkan ulang password"
            required
        >

        <button
            type="button"
            class="toggle-password"
            onclick="togglePassword('password_confirmation', this)"
        >
            Lihat
        </button>
    </div>
</div>

                    <div class="form-actions">
                        <a href="{{ route('admin.manajemen-admin', ['tab' => 'admin']) }}"
                           class="btn btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-submit">
                            Simpan Admin Unit
                        </button>
                    </div>

                </form>
            @endif

        </section>

    </main>
</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Sembunyi';
        } else {
            input.type = 'password';
            button.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
