<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Survei Kepuasan Digital UNSADA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(10, 32, 59, .65), rgba(10, 32, 59, .75)),
                url('/images/unsada-bg.jpg') center / cover no-repeat fixed;
        }

        .container {
            width: 100%;
            max-width: 440px;
            padding: 36px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
        }

        .logo {
            display: block;
            width: 82px;
            height: auto;
            margin: 0 auto 18px;
        }

        h1 {
            margin: 0;
            color: #004680;
            text-align: center;
            font-size: 25px;
        }

        .description {
            margin: 12px 0 28px;
            color: #64748B;
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
        }

        .alert {
            padding: 12px 14px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #FEE2E2;
            color: #B91C1C;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #172B4D;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #E1E7F0;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #004680;
            box-shadow: 0 0 0 3px rgba(0, 70, 128, .1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 70px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #004680;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .hint {
            margin-top: 6px;
            color: #64748B;
            font-size: 12px;
        }

        .submit-button {
            width: 100%;
            margin-top: 8px;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #004680;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #00365F;
        }

        .footer {
            margin-top: 22px;
            text-align: center;
            color: #64748B;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 26px 22px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <img
            src="{{ asset('images/logo-unsada.png') }}"
            alt="Logo Universitas Darma Persada"
            class="logo"
        >

        <h1>Ganti Password</h1>

        <p class="description">
            Demi keamanan akun, silakan ganti password sementara
            sebelum melanjutkan ke halaman Admin Unit.
        </p>

        @if ($errors->any())
            <div class="alert">
                <strong>Password gagal diperbarui:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin-unit.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Password Sementara</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password sementara"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('current_password', this)"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                        minlength="8"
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

                <p class="hint">Minimal 8 karakter.</p>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        minlength="8"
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

            <button type="submit" class="submit-button">
                Simpan Password Baru
            </button>
        </form>

        <div class="footer">
            Universitas Darma Persada<br>
            Sistem Survei Kepuasan Digital
        </div>

    </div>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);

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
