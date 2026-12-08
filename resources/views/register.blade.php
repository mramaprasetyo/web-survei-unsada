
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Survei Kepuasan Digital UNSADA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(9, 35, 75, 0.82), rgba(9, 35, 75, 0.88)),
                url('/images/unsada-bg.jpg') center/cover fixed;
        }

        .register-card {
            width: 100%;
            max-width: 440px;
            padding: 35px 32px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.22);
        }

        .logo {
            display: block;
            width: 78px;
            height: 78px;
            object-fit: contain;
            margin: 0 auto 15px;
        }

        h1 {
            margin: 0;
            text-align: center;
            color: #173d75;
            font-size: 25px;
        }

        .subtitle {
            margin: 9px 0 27px;
            text-align: center;
            color: #68758a;
            font-size: 14px;
            line-height: 1.5;
        }

        .field {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #29364a;
            font-size: 14px;
            font-weight: bold;
        }

        input,
select {
    width: 100%;
    min-height: 44px;
    padding: 12px 13px;
    border: 1px solid #d5dce7;
    border-radius: 9px;
    font-size: 14px;
    outline: none;
    background: #fff;
    color: #29364a;
}

input:focus,
select:focus {
    border-color: #2459a6;
    box-shadow: 0 0 0 3px rgba(36, 89, 166, 0.12);
}

select {
    cursor: pointer;
}

.field-hint {
    margin: 7px 0 0;
    color: #7b8492;
    font-size: 12px;
    line-height: 1.5;
}

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            color: #5c6676;
            cursor: pointer;
            display: grid;
            place-items: center;
            border-radius: 6px;
        }

        .toggle-password:hover {
            background: #f0f3f8;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        .error {
            margin-top: 6px;
            color: #c62828;
            font-size: 13px;
            line-height: 1.4;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px;
            color: #a32121;
            background: #fff0f0;
            border: 1px solid #ffd1d1;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
        }

        .register-button {
            width: 100%;
            margin-top: 5px;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: #204f91;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .register-button:hover {
            background: #173d75;
        }

        .login-link {
            margin: 23px 0 0;
            text-align: center;
            color: #68758a;
            font-size: 14px;
        }

        a {
            color: #204f91;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .footnote {
            margin-top: 20px;
            text-align: center;
            color: #7b8492;
            font-size: 12px;
            line-height: 1.5;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 28px 22px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>
<body>
    <main class="register-card">
        <img
            class="logo"
            src="{{ asset('images/logo-unsada.png') }}"
            alt="Logo Universitas Darma Persada"
        >

        <h1>Buat Akun</h1>
        <p class="subtitle">
            Survei Kepuasan Digital<br>
            Universitas Darma Persada
        </p>

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data kamu:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="field">
                <label for="name">Nama lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    autocomplete="name"
                    maxlength="255"
                    required
                >
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    maxlength="255"
                    required
                >
            </div>
            
            <div class="field">
    <label for="status">Status di UNSADA</label>

    <select id="status" name="status" required>
        <option value="" disabled {{ old('status') ? '' : 'selected' }}>
            Pilih status Anda
        </option>

        <option value="mahasiswa" {{ old('status') == 'mahasiswa' ? 'selected' : '' }}>
            Mahasiswa
        </option>

        <option value="dosen" {{ old('status') == 'dosen' ? 'selected' : '' }}>
            Dosen
        </option>

        <option value="karyawan" {{ old('status') == 'karyawan' ? 'selected' : '' }}>
            Karyawan
        </option>

        <option value="alumni" {{ old('status') == 'alumni' ? 'selected' : '' }}>
            Alumni
        </option>

        <option value="lainnya" {{ old('status') == 'lainnya' ? 'selected' : '' }}>
            Lainnya
        </option>
    </select>

    <p class="field-hint">
        Pilih status Anda di lingkungan Universitas Darma Persada.
    </p>
</div>

            <div class="field">
                <label for="password">Password</label>

                <div class="input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi password</label>

                <div class="input-wrap">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password_confirmation"
                        aria-label="Tampilkan konfirmasi password"
                        aria-pressed="false"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button class="register-button" type="submit">
                Daftar Sekarang
            </button>
        </form>

        <p class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </p>

        <p class="footnote">
            Akun digunakan untuk mengakses fitur survei
            sesuai hak akses yang diberikan.
        </p>
    </main>

    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';

                this.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan password' : 'Tampilkan password'
                );

                this.setAttribute('aria-pressed', String(isHidden));

                this.innerHTML = isHidden
                    ? `<svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9"/>
                        <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>`
                    : `<svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>`;
            });
        });
    </script>
</body>
</html>
