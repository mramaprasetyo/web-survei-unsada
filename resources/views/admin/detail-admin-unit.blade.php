<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Admin Unit - UNSADA</title>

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

        .breadcrumb {
            font-size: 13px;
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
            padding: 30px 32px;
            max-width: 1200px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .page-heading p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--blue);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
        }

        .panel-description {
            font-size: 13px;
            color: var(--muted);
            margin-top: 6px;
            line-height: 1.5;
        }

        .panel-body {
            padding: 22px;
        }

        .profile-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--pale-blue);
            color: var(--blue);
            font-size: 22px;
            font-weight: 700;
        }

        .profile-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .profile-email {
            font-size: 13px;
            color: var(--muted);
        }

        .role-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #E8F5EC;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .detail-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .alert.success {
            background: #E8F7EE;
            color: #187443;
        }

        .alert.error {
            background: #FDECEC;
            color: #B4232D;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .field {
            width: 100%;
            height: 44px;
            border: 1px solid var(--border);
            background: #FAFBFD;
            border-radius: 8px;
            padding: 0 12px;
            font-size: 13px;
            color: var(--text);
            outline: none;
        }

        .field:focus {
            border-color: var(--blue);
        }

        .field.is-invalid {
            border-color: var(--red);
        }

        .error-text {
            color: var(--red);
            font-size: 12px;
            margin-top: 6px;
        }

        .help-text {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            margin-top: 7px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 5px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border: 0;
            border-radius: 8px;
            font-size: 13px;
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

        .security-note {
            padding: 13px 15px;
            background: #F8FAFD;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 20px;
        }

    @media (max-width: 700px) {
    .sidebar {
        width: 75px;
        padding: 20px 12px;
    }

    .brand-text,
    .sidebar .back-link span:not(.material-symbols-outlined) {
        display: none;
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
            .detail-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .content {
                padding: 20px 12px;
            }

            .admin-details {
                display: none;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .panel-body {
                padding: 17px;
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
        <span>Kembali ke Manajemen Admin</span>
    </a>
</aside>

<div class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">UNSADA / Administrasi / Manajemen Admin / Detail</div>
            <div class="topbar-title">Detail Admin Unit</div>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="admin-details">
                <div class="admin-name">{{ auth()->user()->name }}</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
    </header>

    <main class="content">

        <a href="{{ route('admin.manajemen-admin', ['tab' => 'admin']) }}"
           class="back-link">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali ke Manajemen Admin
        </a>

        <section class="page-heading">
            <h1>Detail Admin Unit</h1>
            <p>Informasi akun administrator unit di lingkungan Universitas Darma Persada.</p>
        </section>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('temporary_password'))
    <div class="alert success">
        <strong>Password sementara Admin Unit:</strong>

        <div style="font-size: 20px; font-weight: 700; margin: 12px 0;">
            {{ session('temporary_password') }}
        </div>

        <p>
            Silakan salin dan berikan password ini kepada Admin Unit.
            Password hanya ditampilkan satu kali dan wajib diganti saat login pertama.
        </p>

        <button
            type="button"
            onclick="navigator.clipboard.writeText(@js(session('temporary_password'))).then(() => alert('Password berhasil disalin.'))"
        >
            Salin Password
        </button>
    </div>
@endif

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="panel">
            <div class="panel-header">
                <div class="panel-title">Informasi Akun</div>
                <div class="panel-description">Informasi dasar akun Admin Unit.</div>
            </div>

            <div class="panel-body">

                <div class="profile-heading">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($adminUnit->name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="profile-name">{{ $adminUnit->name }}</div>
                        <div class="profile-email">{{ $adminUnit->email }}</div>
                    </div>
                </div>

                <div class="detail-grid">
                    <div>
                        <div class="detail-label">Nama Lengkap</div>
                        <div class="detail-value">{{ $adminUnit->name }}</div>
                    </div>

                    <div>
                        <div class="detail-label">Alamat Email</div>
                        <div class="detail-value">{{ $adminUnit->email }}</div>
                    </div>

                    <div>
                        <div class="detail-label">Jenis Akun</div>
                        <div class="detail-value">Admin Unit</div>
                    </div>

                    <div>
                        <div class="detail-label">Unit yang Dikelola</div>
                        <div class="detail-value">{{ $adminUnit->unit?->name ?? 'Belum ditentukan' }}</div>
                    </div>

                    <div>
                        <div class="detail-label">Status Akun</div>
                        <div>
    @if ($adminUnit->is_active)
        <span class="role-badge">Aktif</span>
    @else
        <span class="role-badge" style="background:#FEE2E2; color:#B91C1C;">
            Nonaktif
        </span>
    @endif
</div>

                    <div>
                        <div class="detail-label">Tanggal Dibuat</div>
                        <div class="detail-value">
                            {{ $adminUnit->created_at?->format('d F Y, H:i') ?? '—' }}
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div class="panel-title">Reset Password Admin Unit</div>
                <div class="panel-description">
                    Atur password baru apabila Admin Unit mengalami kendala saat masuk.
                </div>
            </div>

            <div class="panel-body">

                <div class="security-note">
                    <strong>Informasi keamanan:</strong>
                    Password lama tidak dapat dilihat karena disimpan dalam bentuk hash.
                    Untuk membantu Admin Unit, Admin Utama dapat mengatur password baru.
                    Masukkan password Admin Utama sebagai konfirmasi tindakan ini.
                </div>

                <form action="{{ route('admin.manajemen-admin.reset-password', $adminUnit->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        <div class="form-group full">
                            <label>Password Admin Utama Saat Ini</label>
                            <input
                                type="password"
                                name="current_password"
                                class="field @error('current_password') is-invalid @enderror"
                                placeholder="Masukkan password akun Admin Utama"
                                required
                                autocomplete="current-password"
                            >
                            @error('current_password')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Password Baru Admin Unit</label>
                            <input
                                type="password"
                                name="password"
                                class="field @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                required
                                minlength="8"
                                autocomplete="new-password"
                            >
                            @error('password')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="field"
                                placeholder="Ulangi password baru"
                                required
                                minlength="8"
                                autocomplete="new-password"
                            >
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit"
                                class="btn btn-primary"
                                onclick="return confirm('Yakin ingin mengubah password akun Admin Unit ini?')">
                            <span class="material-symbols-outlined">lock_reset</span>
                            Simpan Password Baru
                        </button>
                    </div>

                </form>

            </div>
        </section>

    </main>
</div>

</body>
</html>
