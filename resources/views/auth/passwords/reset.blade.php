```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    {{-- Mengatur tampilan agar responsif di berbagai ukuran layar. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password - UNSADA</title>

    <style>
        /* Mengatur tampilan dasar seluruh elemen. */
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

        /* Mengatur identitas kampus. */
        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        /* Mengatur ukuran logo UNSADA. */
        .brand img {
            width: 76px;
            height: 76px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        /* Mengatur nama universitas. */
        .brand h2 {
            font-size: 20px;
            color: #004680;
            margin-bottom: 6px;
        }

        /* Mengatur subtitle aplikasi. */
        .brand p {
            font-size: 14px;
            color: #64748B;
        }

        /* Mengatur judul halaman. */
        .page-title {
            font-size: 25px;
            margin-bottom: 10px;
            color: #172B4D;
        }

        /* Mengatur deskripsi halaman. */
        .description {
            font-size: 15px;
            line-height: 1.6;
            color: #64748B;
            margin-bottom: 25px;
        }

        /* Mengatur label formulir. */
        label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        /* Mengatur input formulir. */
        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #E1E7F0;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            margin-bottom: 18px;
        }

        /* Memberikan efek ketika input dipilih. */
        input:focus {
            border-color: #004680;
            box-shadow: 0 0 0 3px rgba(0, 70, 128, 0.10);
        }

        /* Membuat wadah input password dan tombol intip. */
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        /* Memberikan ruang untuk ikon mata di dalam input. */
        .password-wrapper input {
            padding-right: 50px;
        }

        /* Mengatur tombol intip password. */
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 0;
            width: 40px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            color: #64748B;
            border: none;
            padding: 0;
            cursor: pointer;
        }

        /* Mengatur ukuran ikon mata. */
        .toggle-password svg {
            width: 21px;
            height: 21px;
        }

        /* Memberikan efek ketika ikon mata diarahkan kursor. */
        .toggle-password:hover {
            background: transparent;
            color: #004680;
        }

        /* Mengatur tombol simpan password. */
        .submit-button {
            width: 100%;
            padding: 14px;
            background: #004680;
            color: #FFFFFF;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        /* Mengubah warna tombol ketika diarahkan kursor. */
        .submit-button:hover {
            background: #00365F;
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

        /* Memberikan efek ketika tautan diarahkan kursor. */
        .back-link:hover {
            text-decoration: underline;
        }

        /* Menyesuaikan ukuran kartu pada layar kecil. */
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

            <img
                src="{{ asset('images/logo-unsada.png') }}"
                alt="Logo UNSADA"
            >

            <h2>Universitas Darma Persada</h2>

            <p>Sistem Survei Kepuasan Digital</p>

        </div>

        {{-- Menampilkan judul halaman reset password. --}}
        <h1 class="page-title">Buat Password Baru</h1>

        {{-- Memberikan petunjuk kepada pengguna. --}}
        <p class="description">
            Silakan buat password baru untuk akun Anda.
            Gunakan minimal 8 karakter dan pastikan konfirmasinya sesuai.
        </p>

        {{-- Mengirim data password baru ke controller Laravel. --}}
        <form method="POST" action="{{ route('password.update') }}">

            {{-- Melindungi formulir dari serangan CSRF. --}}
            @csrf

            {{-- Menyimpan token reset dari tautan yang diterima. --}}
            <input type="hidden" name="token" value="{{ $token }}">

            {{-- Mengatur label alamat email. --}}
            <label for="email">Alamat Email</label>

            {{-- Menampilkan email yang menerima tautan reset. --}}
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $email) }}"
                placeholder="Masukkan email terdaftar"
                required
            >

            {{-- Menampilkan pesan kesalahan email atau token. --}}
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror

            {{-- Mengatur label password baru. --}}
            <label for="password">Password Baru</label>

            {{-- Membuat input password dengan tombol intip. --}}
            <div class="password-wrapper">

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >

                {{-- Menampilkan tombol untuk melihat password baru. --}}
                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password', this)"
                    aria-label="Tampilkan password"
                >

                    {{-- Menampilkan ikon mata terbuka. --}}
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>

                    </svg>

                </button>

            </div>

            {{-- Menampilkan pesan kesalahan password baru. --}}
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror

            {{-- Mengatur label konfirmasi password. --}}
            <label for="password_confirmation">
                Konfirmasi Password Baru
            </label>

            {{-- Membuat input konfirmasi password dengan tombol intip. --}}
            <div class="password-wrapper">

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan kembali password baru"
                    minlength="8"
                    required
                >

                {{-- Menampilkan tombol untuk melihat konfirmasi password. --}}
                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password_confirmation', this)"
                    aria-label="Tampilkan password"
                >

                    {{-- Menampilkan ikon mata terbuka. --}}
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>

                    </svg>

                </button>

            </div>

            {{-- Menampilkan tombol untuk menyimpan password baru. --}}
            <button type="submit" class="submit-button">
                Simpan Password Baru
            </button>

        </form>

        {{-- Menyediakan tautan kembali ke halaman login. --}}
        <a href="{{ route('login') }}" class="back-link">
            Kembali ke halaman Login
        </a>

    </div>

    <script>
        // Membuat fungsi untuk menampilkan dan menyembunyikan password.
        function togglePassword(inputId, button) {

            // Mengambil elemen input berdasarkan ID.
            const input = document.getElementById(inputId);

            // Memeriksa apakah password sedang disembunyikan.
            const isHidden = input.type === 'password';

            // Mengubah tipe input menjadi teks atau password.
            input.type = isHidden ? 'text' : 'password';

            // Memperbarui keterangan tombol untuk aksesibilitas.
            button.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            // Mengubah ikon mata sesuai kondisi password.
            button.innerHTML = isHidden
                ? `
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.2 4.2"/>
                        <path d="M6.2 6.2A15 15 0 0 0 2 12s3.5 7 10 7c1 0 2-.2 2.9-.5"/>

                    </svg>
                `
                : `
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>

                    </svg>
                `;
        }
    </script>

</body>
</html>
```