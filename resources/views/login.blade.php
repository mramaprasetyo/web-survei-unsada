<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Survei Kepuasan Digital UNSADA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            background:
                linear-gradient(
                    rgba(10, 32, 59, 0.60),
                    rgba(10, 32, 59, 0.70)
                ),
                url('/images/unsada-bg.jpg') center / cover no-repeat fixed;
            color: #202938;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            padding: 34px;
            background: rgba(255, 255, 255, 0.97);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 18px;
            box-shadow: 0 18px 55px rgba(0, 0, 0, 0.25);
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 82px;
            height: 82px;
            object-fit: contain;
            margin: 0 auto 15px;
            display: block;
        }

        .brand h1 {
            margin: 0 0 10px;
            color: #173f78;
            font-size: 23px;
            line-height: 1.35;
        }

        .brand p {
            margin: 0;
            color: #687386;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input,
        .form-group > input {
            width: 100%;
            min-height: 46px;
            padding: 12px 14px;
            border: 1px solid #d0d7e2;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: #fff;
        }

        .input-wrap input:focus,
        .form-group > input:focus {
            border-color: #245da8;
            box-shadow: 0 0 0 3px rgba(36, 93, 168, 0.12);
        }

        .password-input {
            padding-right: 48px !important;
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

        .forgot-password {
            display: flex;
            justify-content: flex-end;
            margin-top: 9px;
        }

        .forgot-password a {
            color: #245da8;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-password a:hover {
            color: #102f5c;
            text-decoration: underline;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: -3px 0 18px;
        }

        .remember-row input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #173f78;
            cursor: pointer;
        }

        .remember-row label {
            margin: 0;
            color: #5c6676;
            font-size: 13px;
            font-weight: normal;
            cursor: pointer;
        }

        .login-button,
        .anonymous-button,
        .google-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            min-height: 46px;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s, box-shadow 0.2s;
        }

        .login-button {
            margin-top: 5px;
            border: none;
            background: #173f78;
            color: white;
            font-size: 15px;
        }

        .login-button:hover {
            background: #102f5c;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
            color: #929aaa;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e0e5ec;
        }

        .google-button {
            margin-bottom: 12px;
            border: 1px solid #d0d7e2;
            background: #fff;
            color: #202938;
        }

        .google-button:hover {
            background: #f8fafc;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .google-button img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }

        .anonymous-button {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #173f78;
        }

        .anonymous-button:hover {
            background: #f3f6fb;
        }

        .anonymous-description {
            margin: 10px 0 0;
            text-align: center;
            color: #727c8c;
            font-size: 12px;
            line-height: 1.6;
        }

        .register-link {
            margin-top: 22px;
            text-align: center;
            font-size: 13px;
            color: #687386;
        }

        .register-link a {
            color: #173f78;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            margin: 0 0 18px;
            padding: 11px 13px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 13px;
            line-height: 1.6;
        }

        .success-message {
            margin: 0 0 18px;
            padding: 11px 13px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #166534;
            font-size: 13px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 27px;
            text-align: center;
            color: #929aaa;
            font-size: 11px;
            line-height: 1.7;
        }

        @media (max-width: 480px) {
            body {
                padding: 20px 12px;
                background-attachment: scroll;
            }

            .login-container {
                padding: 27px 22px;
            }

            .brand h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>
    <main class="login-container">

        <header class="brand">
            <img
                src="{{ asset('images/logo-unsada.png') }}"
                alt="Logo Universitas Darma Persada"
                class="brand-logo"
            >

            <h1>Survei Kepuasan Digital</h1>

            <p>
                Universitas Darma Persada<br>
                Silakan masuk ke akun Anda
            </p>
        </header>

        @if (session('status'))
            <div class="success-message" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('success'))
    <div class="success-message" role="status">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="error-message" role="alert">
        {{ session('error') }}
    </div>
@endif

        @if ($errors->any())
            <div class="error-message" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            id="login-form"
            action="{{ route('login.process') }}"
            method="POST"
        >
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email terdaftar"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="toggle-password"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        <svg
                            id="eye-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                </div>
            </div>

            <div class="remember-row">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    value="1"
                >

                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="login-button">
                Masuk
            </button>
        </form>

        <div class="divider">atau</div>

        <a href="/auth/google" class="google-button">
            <img
                src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                alt=""
            >
            Lanjutkan dengan Google
        </a>

        <a href="/survei/anonim" class="anonymous-button">
            Lanjutkan sebagai Anonim
        </a>

        <p class="anonymous-description">
            Isi survei tanpa masuk ke akun.
            Identitas Anda tidak dicantumkan pada jawaban anonim.
        </p>

        <div class="register-link">
            Belum memiliki akun?
            <a href="{{ route('register') }}">Daftar di sini</a>
        </div>

        <footer class="footer">
            © 2026 Universitas Darma Persada<br>
            Web Survei Kepuasan Digital
        </footer>

    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('toggle-password');
        const eyeIcon = document.getElementById('eye-icon');

        toggleButton.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            toggleButton.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            toggleButton.setAttribute('aria-pressed', String(isHidden));

            eyeIcon.innerHTML = isHidden
                ? '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9"/><path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>'
                : '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>';
        });
    </script>
</body>
</html>
