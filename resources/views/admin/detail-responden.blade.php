<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Responden | Survei UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        :root {
            --primary: #004680;
            --primary-dark: #00365F;
            --primary-light: #E8F1FA;
            --background: #F5F7FF;
            --text: #172B4D;
            --muted: #64748B;
            --border: #E1E7F0;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
        }

    .sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: #004680;
    color: white;
    padding: 25px 16px;
    overflow-y: auto;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 8px 28px;
    border-bottom: 1px solid rgba(255,255,255,.18);
    margin-bottom: 15px;
}

.brand img {
    width: 45px;
    height: 45px;
    object-fit: contain;
}

.brand-name {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.5;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 12px;
    margin-bottom: 5px;
    border-radius: 8px;
    color: rgba(255,255,255,.85);
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    transition: .2s;
}

.nav-link:hover {
    background: rgba(255,255,255,.17);
    color: white;
}

.nav-link .material-symbols-outlined {
    font-size: 23px;
}

.main {
    margin-left: 260px;
    padding: 28px 35px 50px;
    min-height: 100vh;
}

        .topbar {
            margin-bottom: 25px;
        }

        .topbar h1 {
            color: var(--primary);
            font-size: 26px;
            font-weight: 800;
        }

        .topbar p {
            color: var(--muted);
            margin-top: 5px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .detail-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 25px;
            max-width: 850px;
        }

        .profile-heading {
            display: flex;
            align-items: center;
            gap: 17px;
            padding-bottom: 23px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 22px;
        }

        .avatar {
            width: 60px;
            height: 60px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .avatar span {
            font-size: 32px;
        }

        .profile-heading h2 {
            color: var(--primary);
            font-size: 20px;
        }

        .profile-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        .section-title {
            color: var(--primary);
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-item {
            padding: 13px;
            background: #F8FAFD;
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .info-item .label {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 5px;
        }

        .info-item .value {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .category {
            display: inline-block;
            padding: 5px 11px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .activity-card {
            margin-top: 22px;
            padding: 18px;
            background: #F8FAFD;
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .activity-number {
            color: var(--primary);
            font-size: 28px;
            font-weight: 800;
        }

        .activity-label {
            color: var(--muted);
            font-size: 13px;
        }

    @media (max-width: 600px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 18px 16px;
    }

    .brand {
        padding-bottom: 15px;
    }

    .main {
        margin-left: 0;
        padding: 20px 18px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    .detail-card {
        padding: 18px;
    }
}
    </style>
</head>

<body>

    <aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

        <div class="brand-text">
            <div class="brand-name">Universitas Darma Persada</div>
        </div>
    </div>

    <a href="{{ route('admin.data-responden') }}" class="nav-link">
        <span class="material-symbols-outlined">arrow_back</span>
        <span>Kembali ke Data Responden</span>
    </a>
</aside>

    <main class="main">

        <header class="topbar">
            <h1>Detail Responden</h1>
            <p>Informasi lengkap akun responden yang terdaftar.</p>
        </header>

        <section class="detail-card">

            <div class="profile-heading">
                <div class="avatar">
                    <span class="material-symbols-outlined">person</span>
                </div>

                <div>
                    <h2>{{ $responden->name }}</h2>
                    <p>{{ $responden->email }}</p>
                </div>
            </div>

            <h3 class="section-title">Informasi Akun</h3>

            <div class="info-grid">

                <div class="info-item">
                    <span class="label">Nama Lengkap</span>
                    <div class="value">{{ $responden->name }}</div>
                </div>

                <div class="info-item">
                    <span class="label">Alamat Email</span>
                    <div class="value">{{ $responden->email }}</div>
                </div>

                <div class="info-item">
                    <span class="label">Kategori Responden</span>
                    <div class="value">
                        @php
                            $kategori = [
                                'mahasiswa' => 'Mahasiswa',
                                'dosen' => 'Dosen',
                                'karyawan' => 'Karyawan',
                                'alumni' => 'Alumni',
                                'lainnya' => 'Lainnya',
                            ];
                        @endphp

                        <span class="category">
                            {{ $kategori[$responden->status] ?? 'Belum ditentukan' }}
                        </span>
                    </div>
                </div>

                <div class="info-item">
                    <span class="label">Tanggal Bergabung</span>
                    <div class="value">
                        {{ $responden->created_at
                            ? $responden->created_at->format('d F Y, H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="label">Status Verifikasi Email</span>
                    <div class="value">
                        {{ $responden->email_verified_at ? 'Terverifikasi' : 'Belum terverifikasi' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="label">Metode Akun</span>
                    <div class="value">
                        {{ $responden->google_id ? 'Terhubung dengan Google' : 'Email dan Password' }}
                    </div>
                </div>

            </div>

            <div class="activity-card">
                <div class="activity-number">
                    {{ number_format($responden->responses_count) }}
                </div>
                <div class="activity-label">
                    Total survei yang telah dikirim oleh responden ini
                </div>
            </div>

        </section>

    </main>

</body>
</html>
