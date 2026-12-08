<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Template Baru - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        :root {
            --blue: #004680;
            --dark: #00365F;
            --light: #E8F1FA;
            --background: #F5F7FF;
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
            background: var(--background);
            color: var(--text);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-width: 260px;
            background: var(--blue);
            padding: 25px 20px;
            color: white;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.5;
            color: white;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 13px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, .13);
            color: white;
        }

        /* KONTEN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 35px 40px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 9px;
            font-size: 25px;
            font-weight: 700;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .form-card {
            max-width: 850px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px;
        }

        .form-section-title {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .form-section-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .required {
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 13px;
            font-family: inherit;
            font-size: 13px;
            color: var(--text);
            background: white;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(0, 70, 128, .08);
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
            line-height: 1.6;
        }

        .field-help {
            color: var(--muted);
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .error-message {
            color: var(--danger);
            font-size: 12px;
            margin-top: 7px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid var(--border);
            padding-top: 22px;
            margin-top: 28px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border-radius: 8px;
            padding: 11px 17px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .cancel-button {
            color: var(--text);
            background: white;
            border: 1px solid var(--border);
        }

        .cancel-button:hover {
            background: var(--background);
        }

        .save-button {
            color: white;
            background: var(--blue);
            border: 1px solid var(--blue);
        }

        .save-button:hover {
            background: var(--dark);
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 70px;
                min-width: 70px;
                padding: 20px 12px;
            }

            .brand {
                justify-content: center;
            }

            .brand-text,
            .nav-link span:last-child {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 12px 5px;
            }

            .main {
                padding: 25px 16px;
            }

            .form-card {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

            <div class="brand-text">
                <div class="brand-name">Universitas Darma Persada</div>
            </div>
        </div>

        <a href="{{ route('admin.bank-survei') }}" class="nav-link">
            <span class="material-symbols-outlined">arrow_back</span>
            <span>Kembali ke Bank Survei</span>
        </a>
    </aside>

    <main class="main">

        <div class="page-heading">
            <h1>Buat Template Baru</h1>
            <p>
                Buat kerangka template yang dapat digunakan kembali
                untuk menyusun survei baru.
            </p>
        </div>

        <div class="form-card">

            <h2 class="form-section-title">Informasi Template</h2>

            <p class="form-section-description">
                Tentukan identitas template sebelum mulai menyusun kerangkanya.
                Template ini dapat digunakan oleh seluruh admin.
            </p>

            @if ($errors->any())
                <div style="background:#FEECEC; color:#D9363E; padding:12px 15px; border-radius:8px; margin-bottom:20px; font-size:13px;">
                    Periksa kembali data yang kamu masukkan.
                </div>
            @endif

            <form action="{{ route('admin.bank-survei.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">
                        Nama Template <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        placeholder="Contoh: Kerangka Survei Kepuasan Layanan Akademik"
                        value="{{ old('name') }}"
                        maxlength="255"
                        required
                    >

                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <div class="field-help">
                        Nama ini digunakan untuk mengenali template di Bank Survei,
                        bukan sebagai judul survei.
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Template</label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        placeholder="Jelaskan tujuan atau gambaran umum template ini..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">

                    <a href="{{ route('admin.bank-survei') }}" class="button cancel-button">
                        Batal
                    </a>

                    <button type="submit" class="button save-button">
                        <span class="material-symbols-outlined">arrow_forward</span>
                        Lanjutkan
                    </button>

                </div>

            </form>
        </div>

    </main>
</div>
</body>
</html>
