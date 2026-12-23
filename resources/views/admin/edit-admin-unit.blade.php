<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin Unit - UNSADA</title>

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
            --red: #D9363E;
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

        .sidebar .back-link {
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

        .sidebar .back-link:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        button, input {
            font-family: inherit;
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
            padding: 0 32px;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark-blue);
        }

        .content {
            padding: 30px 32px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 23px;
            color: var(--dark-blue);
            margin-bottom: 7px;
        }

        .page-heading p {
            font-size: 13px;
            color: var(--muted);
        }

        .form-card {
            max-width: 700px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px;
        }

        .form-card h3 {
            font-size: 16px;
            color: var(--dark-blue);
            margin-bottom: 7px;
        }

        .form-description {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .field {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            color: var(--text);
            background: white;
        }

        .field:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(0, 70, 128, 0.08);
        }

        .field:disabled {
            background: var(--background);
            color: var(--muted);
            cursor: not-allowed;
        }

        .help-text {
            display: block;
            margin-top: 7px;
            font-size: 11px;
            color: var(--muted);
        }

        .error-text {
            color: var(--red);
            font-size: 12px;
            margin-top: 6px;
        }

        .alert-error {
            background: #FDEBEC;
            color: var(--red);
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .alert-error ul {
            padding-left: 18px;
            margin-top: 7px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 17px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--blue);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
        }

        .btn-secondary {
            background: var(--pale-blue);
            color: var(--blue);
        }

        .btn-secondary:hover {
            background: #D6E7F6;
        }

        .material-symbols-outlined {
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 22px 16px;
            }

            .form-card {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA" class="brand-logo">
        <div class="brand-name">
            Universitas Darma Persada
        </div>
    </div>

    <a href="{{ route('admin.manajemen-admin') }}" class="back-link">
        <span class="material-symbols-outlined">arrow_back</span>
        Kembali ke Manajemen Admin
    </a>
</div>

<div class="main">

    <header class="topbar">
        <div class="topbar-title">Manajemen Admin</div>
    </header>

    <main class="content">

        <div class="page-heading">
            <h1>Edit Admin Unit</h1>
            <p>Perbarui informasi akun Admin Unit.</p>
        </div>

        <div class="form-card">

            <h3>Informasi Akun</h3>
            <p class="form-description">
                Ubah nama dan alamat email akun Admin Unit.
            </p>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Data belum dapat disimpan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.manajemen-admin.update', $adminUnit->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Admin Unit</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="field @error('name') is-invalid @enderror"
                        value="{{ old('name', $adminUnit->name) }}"
                        placeholder="Masukkan nama Admin Unit"
                        maxlength="255"
                        required
                    >
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Admin Unit</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="field"
                        value="{{ old('email', $adminUnit->email) }}"
                        placeholder="Masukkan alamat email"
                        maxlength="255"
                        required
                    >
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Unit</label>
                    <input
                        type="text"
                        class="field"
                        value="{{ $adminUnit->unit?->name ?? 'Belum memiliki unit' }}"
                        disabled
                    >
                    <small class="help-text">
                        Unit tidak dapat diubah melalui halaman ini.
                    </small>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.manajemen-admin') }}" class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary"
                        onclick="return confirm('Yakin ingin menyimpan perubahan data Admin Unit?')">
                        <span class="material-symbols-outlined">save</span>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

    </main>
</div>

</body>
</html>
