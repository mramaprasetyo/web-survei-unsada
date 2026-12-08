
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempat Sampah Survei - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #F5F7FF;
            color: #172B4D;
            font-size: 15px;
        }

        /* SIDEBAR */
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
            z-index: 100;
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
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .brand-subtitle {
            font-size: 12px;
            opacity: .8;
            margin-top: 3px;
        }

        .menu-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            opacity: .7;
            padding: 22px 12px 9px;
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

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255,255,255,.17);
            color: white;
        }

        .nav-link .material-symbols-outlined {
            font-size: 23px;
        }

        .logout {
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,.18);
            padding-top: 15px;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 260px;
            padding: 28px 35px 50px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .breadcrumb {
            color: #64748B;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .topbar-title {
            font-size: 17px;
            font-weight: 700;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #E8F1FA;
            color: #004680;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 11px;
            color: #64748B;
            margin-top: 3px;
        }

        /* AREA KONTEN */
        .content {
            padding: 0;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        h1 {
            margin: 0 0 9px;
            font-size: 25px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 0;
            color: #64748B;
            font-size: 13px;
            line-height: 1.7;
            max-width: 650px;
        }

        /* TOMBOL */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-outline {
            background: #fff;
            color: #004680;
            border-color: #D5DFEA;
        }

        .btn-outline:hover {
            background: #E8F1FA;
        }

        .btn-primary {
            background: #004680;
            color: #fff;
        }

        .btn-primary:hover {
            background: #00365F;
        }

        .btn-danger {
            background: #FFF0F0;
            color: #D9363E;
            border-color: #F5D0D0;
        }

        .btn-danger:hover {
            background: #FFE1E1;
        }

        .btn .material-symbols-outlined {
            font-size: 18px;
        }

        /* INFORMASI */
        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #E8F1FA;
            border: 1px solid #D5E5F5;
            color: #174B78;
            padding: 15px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.7;
        }

        .info-box .material-symbols-outlined {
            font-size: 21px;
            flex-shrink: 0;
        }

        /* ALERT */
        .alert-success,
        .alert-error {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #EAF8EF;
            color: #187343;
            border: 1px solid #C9EBD5;
        }

        .alert-error {
            background: #FFF0F0;
            color: #B4232B;
            border: 1px solid #F5D0D0;
        }

        /* TABEL */
        .table-card {
            background: #fff;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            padding: 19px 22px;
            border-bottom: 1px solid #E1E7F0;
        }

        .table-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }

        .table-header p {
            margin: 6px 0 0;
            font-size: 12px;
            color: #64748B;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #F8FAFD;
            color: #64748B;
            font-size: 11px;
            font-weight: 700;
            text-align: left;
            padding: 14px 17px;
            border-bottom: 1px solid #E1E7F0;
            white-space: nowrap;
        }

        td {
            padding: 16px 17px;
            border-bottom: 1px solid #EDF0F5;
            font-size: 12px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .survey-title {
            font-weight: 700;
            color: #172B4D;
            max-width: 280px;
        }

        .sub-text {
            color: #64748B;
            font-size: 11px;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #F1F3F6;
            color: #64748B;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-group form {
            margin: 0;
        }

        /* KONDISI KOSONG */
        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: #64748B;
        }

        .empty-state .material-symbols-outlined {
            font-size: 48px;
            color: #AAB7C8;
            margin-bottom: 10px;
        }

        .empty-state h3 {
            color: #172B4D;
            font-size: 15px;
            margin: 5px 0 7px;
        }

        .empty-state p {
            font-size: 12px;
            margin: 0;
        }

        /* PAGINATION */
        .pagination-wrapper {
            padding: 17px 20px;
            border-top: 1px solid #E1E7F0;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .main {
                margin-left: 260px;
                padding: 22px 20px;
            }

            .page-heading {
                flex-direction: column;
            }

            .action-group {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 20px;
            }

            .brand img {
                width: 42px;
                height: 42px;
            }

            .brand-name,
            .brand-subtitle,
            .menu-label,
            .nav-link span:not(.material-symbols-outlined) {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 12px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 20px 14px;
            }

            .admin-details {
                display: none;
            }

            .topbar {
                align-items: flex-start;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

        <div>
            <div class="brand-name">Universitas Darma Persada</div>
            <div class="brand-subtitle">Sistem Survei Kepuasan Digital</div>
        </div>
    </div>

    <a href="{{ route('admin.survei') }}" class="nav-link">
        <span class="material-symbols-outlined">arrow_back</span>
        <span>Kembali ke Kelola Survei</span>
    </a>
</aside>

    <div class="main">

        <header class="topbar">
            <div>
                <div class="breadcrumb">UNSADA / Kelola Survei / Tempat Sampah</div>
                <div class="topbar-title">Tempat Sampah Survei</div>
            </div>

            <div class="admin-info">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="admin-details">
                    <div class="admin-name">{{ auth()->user()->name }}</div>
                    <div class="admin-role">
                        {{ auth()->user()->role === 'admin_unit' ? 'Admin Unit' : 'Administrator' }}
                    </div>
                </div>
            </div>
        </header>

        <main class="content">

            @if (session('success'))
                <div class="alert-success">
                    <span class="material-symbols-outlined" style="vertical-align:middle;">
                        check_circle
                    </span>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="page-heading">
                <div>
                    <h1>Tempat Sampah Survei</h1>
                    <p>
                        Survei yang dihapus akan disimpan sementara di sini.
                        Kamu dapat memulihkan survei atau menghapusnya secara permanen.
                    </p>
                </div>

                
            </section>

            <div class="info-box">
                <span class="material-symbols-outlined">info</span>
                <div>
                    Survei yang berada di Tempat Sampah masih menyimpan pertanyaan,
                    tanggapan, jawaban, dan lampirannya. Jika dipulihkan, data tersebut
                    dapat digunakan kembali. Penghapusan permanen tidak dapat dibatalkan.
                </div>
            </div>

            <section class="table-card">

                <div class="table-header">
                    <h2>Daftar Survei Terhapus</h2>
                    <p>
                        Total {{ $surveys->total() }} survei berada di Tempat Sampah.
                    </p>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>JUDUL SURVEI</th>
                                <th>UNIT</th>
                                <th>STATUS SEBELUM DIHAPUS</th>
                                <th>TANGGAL DIHAPUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($surveys as $index => $survey)
                                <tr>
                                    <td>
                                        {{ $surveys->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="survey-title">
                                            {{ $survey->title }}
                                        </div>
                                        <div class="sub-text">
                                            Dibuat oleh:
                                            {{ $survey->admin->name ?? 'Admin tidak tersedia' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $survey->unit->name ?? 'Belum ditentukan' }}
                                    </td>

                                    <td>
                                        <span class="status">
                                            {{ $survey->status }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $survey->deleted_at
                                            ? $survey->deleted_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB'
                                            : '-' }}
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            <form action="{{ route('admin.survei.restore', $survey->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Pulihkan survei ini?');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn btn-primary">
                                                    <span class="material-symbols-outlined">restore</span>
                                                    Pulihkan
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.survei.force-delete', $survey->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus survei ini secara permanen beserta seluruh pertanyaan, tanggapan, jawaban, dan lampirannya? Tindakan ini tidak dapat dibatalkan.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">
                                                    <span class="material-symbols-outlined">delete_forever</span>
                                                    Hapus Permanen
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <span class="material-symbols-outlined">delete_sweep</span>
                                            <h3>Tempat Sampah Kosong</h3>
                                            <p>Belum ada survei yang dihapus.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($surveys->hasPages())
                    <div class="pagination-wrapper">
                        {{ $surveys->links() }}
                    </div>
                @endif

            </section>

        </main>
    </div>

</body>
</html>
