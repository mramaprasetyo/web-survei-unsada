<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Survei UNSADA</title>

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
            --white: #FFFFFF;
            --text: #172B4D;
            --muted: #64748B;
            --border: #E1E7F0;
            --danger: #D9363E;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-size: 15px;
            line-height: 1.6;
        }

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: var(--primary);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px 16px;
    z-index: 100;
    overflow-y: auto;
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
    flex-shrink: 0;
}

.brand-name {
    color: white;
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
    margin: 0;
    text-transform: uppercase;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 12px;
    margin-bottom: 5px;
    border: none;
    border-radius: 8px;
    background: transparent;
    text-decoration: none;
    color: #E5EFF8;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.5;
    text-align: left;
    cursor: pointer;
    transition: .2s;
}

.nav-link .material-symbols-outlined {
    font-size: 22px;
    flex-shrink: 0;
}

.nav-link:hover,
.nav-link.active {
    background: white;
    color: var(--primary);
}

.logout-link {
    border-top: 1px solid rgba(255,255,255,.2);
    padding-top: 18px;
    margin-top: 18px;
}

.logout-link button {
    background: transparent;
    color: #FFE1E1;
    justify-content: flex-start;
    font-weight: 500;
}

.logout-link button:hover {
    background: rgba(255,255,255,.13);
    color: white;
}


        /* MAIN CONTENT */
        .main {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            color: var(--primary);
            font-size: 26px;
            font-weight: 800;
            line-height: 1.3;
        }

        .topbar p {
            color: var(--muted);
            margin-top: 5px;
            font-size: 14px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 15px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 20px;
        }

        .admin-info strong {
            display: block;
            color: var(--primary);
            font-size: 14px;
        }

        .admin-info span {
            display: block;
            color: var(--muted);
            font-size: 12px;
        }

        /* WELCOME */
        .welcome {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 27px 30px;
            margin-bottom: 30px;
            border: 1px solid #D8E7F5;
            border-radius: 16px;
            background: linear-gradient(115deg, #FFFFFF 0%, #E8F1FA 100%);
        }

        .welcome h2 {
            color: var(--primary);
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .welcome p {
            max-width: 680px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .welcome-icon {
            width: 70px;
            height: 70px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 20px;
            background: white;
            color: var(--primary);
        }

        .welcome-icon span {
            font-size: 38px;
        }

        /* STATISTICS */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 15px;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            color: var(--text);
            font-size: 19px;
            font-weight: 800;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 3px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            min-height: 180px;
            padding: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(23,43,77,0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(0,70,128,0.08);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--primary-light);
            color: var(--primary);
        }

        .stat-icon span {
            font-size: 26px;
        }

        .stat-number {
            color: var(--primary);
            font-size: 34px;
            font-weight: 800;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .stat-card h3 {
            color: var(--text);
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-card .description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .stat-accent {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary);
        }

        /* INFORMATION */
        .information {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-top: 25px;
            padding: 21px 23px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .information-icon {
            color: var(--primary);
            font-size: 25px;
            flex-shrink: 0;
        }

        .information h3 {
            color: var(--text);
            font-size: 15px;
            margin-bottom: 5px;
        }

        .information p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome {
                padding: 22px;
            }
        }

        @media (max-width: 480px) {
            .welcome-icon {
                display: none;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-info {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('admin.partials.sidebar')

    <main class="main">

        
@php
    $isAdminUnit = auth()->user()->role === 'admin_unit';
    $namaUnit = $unit->name ?? 'Unit belum ditentukan';
@endphp

<header class="topbar">
    <div>
        <h1>{{ $isAdminUnit ? 'Dashboard Admin Unit' : 'Dashboard Admin' }}</h1>
        <p>
            {{ $isAdminUnit
                ? 'Ringkasan dan informasi survei unit ' . $namaUnit
                : 'Ringkasan dan informasi sistem survei UNSADA' }}
        </p>
    </div>

    <div class="admin-info">
        <div class="admin-avatar">
            <span class="material-symbols-outlined">person</span>
        </div>
        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ $isAdminUnit ? 'Admin Unit - ' . $namaUnit : 'Administrator' }}</span>
        </div>
    </div>
</header>

<section class="welcome">
    <div>
        <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p>
            @if($isAdminUnit)
                Selamat datang di Sistem Survei Kepuasan Digital UNSADA.
                Melalui halaman ini, Anda dapat memantau jumlah survei,
                pengisian survei, dan tanggapan yang masuk dari unit
                {{ $namaUnit }}.
            @else
                Selamat datang di Sistem Survei Kepuasan Digital
                Universitas Darma Persada. Melalui halaman ini, Anda
                dapat memantau jumlah survei, pengisian survei, dan
                tanggapan yang telah masuk ke dalam sistem.
            @endif
        </p>
    </div>

    <div class="welcome-icon">
        <span class="material-symbols-outlined">monitoring</span>
    </div>
</section>

<section>
    <div class="section-heading">
        <div>
            <h2>Ringkasan Data</h2>
            <p>
                {{ $isAdminUnit
                    ? 'Gambaran data survei unit ' . $namaUnit
                    : 'Gambaran keseluruhan data yang tersimpan di sistem' }}
            </p>
        </div>
    </div>

    <div class="stats">

        <div class="stat-card">
            <div class="stat-accent"></div>

            <div class="stat-top">
                <div>
                    <h3>Total Survei</h3>
                    <p class="description">Jumlah survei yang telah dibuat</p>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">assignment</span>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalSurveys, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-accent"></div>

            <div class="stat-top">
                <div>
                    <h3>Total Pengisian Survei</h3>
                    <p class="description">Jumlah pengisian, termasuk responden anonim</p>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">groups</span>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalResponses, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-accent"></div>

            <div class="stat-top">
                <div>
                    <h3>Total Tanggapan</h3>
                    <p class="description">Jumlah jawaban yang diberikan pada pertanyaan</p>
                </div>
                <div class="stat-icon">
                    <span class="material-symbols-outlined">forum</span>
                </div>
            </div>

            <div class="stat-number">
                {{ number_format($totalAnswers, 0, ',', '.') }}
            </div>
        </div>

    </div>
</section>

<section class="information">
    <span class="material-symbols-outlined information-icon">info</span>
    <div>
        <h3>Informasi Dashboard</h3>
        <p>
            @if($isAdminUnit)
                Data ringkasan menampilkan survei dan tanggapan
                yang terkait dengan unit {{ $namaUnit }}.
                Total pengisian menghitung setiap pengiriman formulir,
                termasuk responden anonim.
            @else
                Data ringkasan diperbarui berdasarkan data yang tersimpan
                di database. Total pengisian survei menghitung setiap
                pengiriman formulir, sedangkan total tanggapan menghitung
                seluruh jawaban yang masuk pada setiap pertanyaan.
            @endif
        </p>
    </div>
</section>

</main>


</body>
</html>
