<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem - UNSADA</title>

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

        button, input {
            font-family: inherit;
        }


/* SIDEBAR - SAMA DENGAN KELOLA SURVEI */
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
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 6px;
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
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--pale-blue);
            color: var(--blue);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .content {
            padding: 30px 32px 45px;
            max-width: 1100px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            background: #EAF7EF;
            color: #176B3A;
            border: 1px solid #C8E8D2;
        }

        .alert-error {
            background: #FFF1F1;
            color: #B4232D;
            border: 1px solid #F3CCCC;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .settings-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--pale-blue);
            color: var(--blue);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .card-icon .material-symbols-outlined {
            font-size: 23px;
        }

        .card-header h2 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .card-header p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5;
        }

        .card-body {
            padding: 23px;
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

        .form-control {
            width: 100%;
            height: 44px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0 12px;
            color: var(--text);
            font-size: 13px;
            outline: none;
            background: white;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(0,70,128,.08);
        }

        .form-control.is-invalid {
            border-color: var(--red);
        }

        .field-error {
            color: var(--red);
            font-size: 12px;
            margin-top: 6px;
        }

        .form-hint {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
            margin-top: 7px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 43px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            display: grid;
            place-items: center;
        }

        .btn-primary {
            min-height: 43px;
            padding: 0 18px;
            border: none;
            border-radius: 8px;
            background: var(--blue);
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
        }

        .card-footer {
            padding: 16px 23px;
            border-top: 1px solid var(--border);
            background: #FCFDFF;
        }

        .security-note {
            display: flex;
            gap: 10px;
            padding: 13px;
            background: var(--pale-blue);
            border-radius: 8px;
            color: var(--blue);
            font-size: 12px;
            line-height: 1.6;
        }

        .security-note .material-symbols-outlined {
            font-size: 19px;
            flex-shrink: 0;
        }

        .account-info {
            margin-top: 22px;
            padding: 19px 21px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: white;
        }

        .account-info h3 {
            font-size: 14px;
            margin-bottom: 13px;
        }

        .account-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }

        .account-row:last-child {
            border-bottom: none;
        }

        .account-row span:first-child {
            color: var(--muted);
        }

        .account-row span:last-child {
            font-weight: 600;
            text-align: right;
        }

        @media (max-width: 1050px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 23px 16px 35px;
            }

            .admin-info > div:last-child {
                display: none;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .card-header,
            .card-body {
                padding: 18px;
            }

            .card-footer {
                padding: 15px 18px;
            }
        }
    </style>
</head>
<body>

    @include('admin.partials.sidebar')

    <main class="main">

        <header class="topbar">
            <div>
                <div class="breadcrumb">Administrasi / Pengaturan Sistem</div>
                <div class="topbar-title">Pengaturan Sistem</div>
            </div>

            <div class="admin-info">
                <div class="admin-avatar">
                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                </div>
                <div>
                    <div class="admin-name">{{ $admin->name }}</div>
                    <div class="admin-role">Administrator Utama</div>
                </div>
            </div>
        </header>

        <div class="content">

            <div class="page-heading">
                <h1>Pengaturan Sistem</h1>
                <p>Kelola informasi akun administrator dan keamanan akun Web Survei Kepuasan Digital UNSADA.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    Terdapat kesalahan pada pengisian formulir. Silakan periksa kembali bagian yang ditandai.
                </div>
            @endif

            <div class="settings-grid">

                <!-- PROFIL ADMIN -->
                <section class="settings-card">

                    <div class="card-header">
                        <div class="card-icon">
                            <span class="material-symbols-outlined">manage_accounts</span>
                        </div>
                        <div>
                            <h2>Profil Admin</h2>
                            <p>Perbarui informasi akun administrator.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.pengaturan-sistem.profil') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            <div class="form-group">
                                <label for="name">Nama Admin</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $admin->name) }}"
                                    required
                                    maxlength="255"
                                >
                                @error('name')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Alamat Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $admin->email) }}"
                                    required
                                    maxlength="255"
                                >
                                @error('email')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                                <div class="form-hint">
                                    Email digunakan sebagai identitas untuk masuk ke akun administrator.
                                </div>
                            </div>

                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn-primary">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>

                </section>

                <!-- KEAMANAN AKUN -->
                <section class="settings-card">

                    <div class="card-header">
                        <div class="card-icon">
                            <span class="material-symbols-outlined">lock</span>
                        </div>
                        <div>
                            <h2>Keamanan Akun</h2>
                            <p>Ubah password untuk menjaga keamanan akun.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.pengaturan-sistem.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            <div class="form-group">
                                <label for="current_password">Password Lama</label>
                                <div class="password-wrapper">
                                    <input
                                        type="password"
                                        id="current_password"
                                        name="current_password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <button type="button" class="toggle-password" onclick="togglePassword('current_password', this)">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                </div>
                                @error('current_password')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">Password Baru</label>
                                <div class="password-wrapper">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        autocomplete="new-password"
                                        required
                                    >
                                    <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                                <div class="form-hint">Gunakan minimal 8 karakter untuk password baru.</div>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi Password Baru</label>
                                <div class="password-wrapper">
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="form-control"
                                        autocomplete="new-password"
                                        required
                                    >
                                    <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', this)">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                </div>
                            </div>

                            <div class="security-note">
                                <span class="material-symbols-outlined">info</span>
                                <span>Password lama harus benar sebelum perubahan password dapat disimpan.</span>
                            </div>

                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn-primary">
                                Perbarui Password
                            </button>
                        </div>
                    </form>

                </section>

            </div>

            <section class="account-info">
                <h3>Informasi Akun</h3>

                <div class="account-row">
                    <span>Nama Akun</span>
                    <span>{{ $admin->name }}</span>
                </div>

                <div class="account-row">
                    <span>Email</span>
                    <span>{{ $admin->email }}</span>
                </div>

                <div class="account-row">
                    <span>Hak Akses</span>
                    <span>Admin Utama</span>
                </div>

                <div class="account-row">
                    <span>Status Akun</span>
                    <span style="color: #16834A;">Aktif</span>
                </div>
            </section>

        </div>
    </main>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const icon = button.querySelector('.material-symbols-outlined');

            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>

</body>
</html>
