<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Akun - Survei Kepuasan Digital UNSADA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 15px;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(0, 54, 95, .65), rgba(0, 54, 95, .65)),
                url('/images/unsada-bg.jpg') center/cover no-repeat;
        }

        .container {
            width: 100%;
            max-width: 440px;
            padding: 35px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .18);
        }

        .logo {
            display: block;
            width: 85px;
            margin: 0 auto 15px;
        }

        h2 {
            margin: 0 0 8px;
            color: #004680;
            text-align: center;
        }

        .subtitle {
            margin: 0 0 25px;
            color: #64748B;
            text-align: center;
            font-size: 14px;
            line-height: 1.5;
        }

        .info {
            padding: 13px;
            margin-bottom: 20px;
            background: #E8F1FA;
            border-radius: 8px;
            font-size: 14px;
            color: #172B4D;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #172B4D;
            font-size: 14px;
            font-weight: 600;
        }

        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #E1E7F0;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #004680;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #00365F;
        }

        .error {
            margin: 0 0 15px;
            color: #D9363E;
            font-size: 13px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #64748B;
        }

        .footer a {
            color: #004680;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA" class="logo">

    <h2>Lengkapi Akun</h2>

    <p class="subtitle">
        Satu langkah lagi untuk menyelesaikan pendaftaran
        Survei Kepuasan Digital UNSADA.
    </p>

    <div class="info">
        <strong>Nama:</strong>
        {{ session('google_registration.name') }}

        <br>

        <strong>Email:</strong>
        {{ session('google_registration.email') }}
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('google.register.store') }}" method="POST">
        @csrf

        <label for="status">Status Responden</label>

        <select name="status" id="status" required>
            <option value="">-- Pilih Status --</option>
            <option value="mahasiswa" {{ old('status') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
            <option value="dosen" {{ old('status') == 'dosen' ? 'selected' : '' }}>Dosen</option>
            <option value="karyawan" {{ old('status') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
            <option value="alumni" {{ old('status') == 'alumni' ? 'selected' : '' }}>Alumni</option>
            <option value="lainnya" {{ old('status') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>

        <button type="submit">Buat Akun</button>
    </form>

    <div class="footer">
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login</a>
    </div>

</div>

</body>
</html>