{{-- Halaman permintaan tautan reset password UNSADA --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    {{-- Mengatur tampilan agar responsif di HP dan laptop. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - UNSADA</title>

    <style>
        /* Mengatur tampilan dasar halaman. */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Mengatur latar belakang halaman. */
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #F5F7FF;
            color: #172B4D;
        }

        /* Membuat kartu formulir di tengah halaman. */
        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #FFFFFF;
            padding: 38px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 54, 95, 0.10);
        }

        /* Mengatur logo dan identitas kampus. */
        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand img {
            width: 76px;
            height: 76px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .brand h2 {
            font-size: 20px;
            color: #004680;
            margin-bottom: 6px;
        }

        .brand p {
            font-size: 14px;
            color: #64748B;
        }

        /* Mengatur judul formulir. */
        .page-title {
            font-size: 25px;
            margin-bottom: 10px;
            color: #172B4D;
        }

        .description {
            font-size: 15px;
            line-height: 1.6;
            color: #64748B;
            margin-bottom: 25px;
        }

        /* Mengatur label input email. */
        label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        /* Mengatur kotak input email. */
        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #E1E7F0;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            margin-bottom: 18px;
        }

        input:focus {
            border-color: #004680;
            box-shadow: 0 0 0 3px rgba(0, 70, 128, 0.10);
        }

        /* Mengatur tombol kirim tautan. */
        button {
            width: 100%;
            padding: 14px;
            background: #004680;
            color: #FFFFFF;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #00365F;
        }

        /* Mengatur pesan keberhasilan. */
        .success-message {
            background: #E8F7EE;
            color: #187A42;
            padding: 13px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        /* Mengatur pesan kesalahan validasi. */
        .error-message {
            color: #D9363E;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 15px;
        }

        /* Mengatur tautan kembali ke halaman login. */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #004680;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* Menyesuaikan ukuran kartu untuk layar kecil. */
        @media (max-width: 480px) {
            .auth-card {
                padding: 27px 22px;
            }

            .page-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-card">

        {{-- Menampilkan identitas Universitas Darma Persada. --}}
        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

            <h2>Universitas Darma Persada</h2>

            <p>Sistem Survei Kepuasan Digital</p>
        </div>

        <h1 class="page-title">Lupa Password?</h1>

        <p class="description">
            Jangan khawatir. Masukkan alamat email yang terdaftar pada akun Anda.
            Kami akan membuat tautan untuk mengatur ulang password.
        </p>

        {{-- Menampilkan pesan jika proses permintaan reset berhasil. --}}
        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}

                {{-- Menampilkan tautan reset lokal untuk pengujian tanpa SMTP. --}}
                @if (session('reset_url'))
                    <p style="margin-top: 12px;">
                        Tautan reset untuk pengujian:
                    </p>

                    <a href="{{ session('reset_url') }}"
                       style="display:block; margin-top:8px; color:#004680; word-break:break-all;">
                        Buka halaman reset password
                    </a>
                @endif
            </div>
        @endif

        {{-- Mengirim email pengguna ke route permintaan reset password. --}}
        <form method="POST" action="{{ route('password.email') }}">

            {{-- Melindungi formulir dari serangan CSRF. --}}
            @csrf

            <label for="email">Alamat Email</label>

            {{-- Mengisi kembali email jika validasi gagal. --}}
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email terdaftar"
                required
                autofocus
            >

            {{-- Menampilkan kesalahan validasi email. --}}
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror

            <button type="submit">
                Kirim Tautan Reset Password
            </button>
        </form>

        {{-- Mengarahkan pengguna kembali ke halaman login. --}}
        <a href="{{ route('login') }}" class="back-link">
            Kembali ke halaman Login
        </a>

    </div>

</body>
</html>