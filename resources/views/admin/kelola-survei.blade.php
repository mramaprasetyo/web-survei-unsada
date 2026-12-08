<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Survei - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        :root {
            --blue: #004680;
            --dark-blue: #00365F;
            --pale-blue: #E8F1FA;
            --background: #F5F7FF;
            --white: #FFFFFF;
            --text: #172B4D;
            --muted: #64748B;
            --border: #E1E7F0;
            --red: #D9363E;
            --green: #16834A;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        button, input, select {
            font-family: inherit;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: var(--blue);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            z-index: 10;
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
        }

        .brand-name {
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
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            text-decoration: none;
            color: #E5EFF8;
            font-size: 15px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link .material-symbols-outlined {
            font-size: 22px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: white;
            color: var(--blue);
        }

        .logout-link {
            border-top: 1px solid rgba(255,255,255,.2);
            padding-top: 18px;
        }

        .logout-link button {
            width: 100%;
            border: 0;
            background: transparent;
            color: #FFE1E1;
            cursor: pointer;
            text-align: left;
        }

        /* MAIN */
        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 32px;
        }

        .breadcrumb {
            font-size: 15px;
            color: var(--muted);
            margin-bottom: 7px;
            font-weight: 500;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 600;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 39px;
            height: 39px;
            background: var(--pale-blue);
            color: var(--blue);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 15px;
        }

        .admin-name {
            font-size: 15px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 14px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* CONTENT */
        .content {
            padding: 30px 32px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .heading-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: nowrap;
        }

        /* BUTTON */
        .btn {
            border: 0;
            border-radius: 8px;
            padding: 12px 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn .material-symbols-outlined {
            font-size: 21px;
        }

        .btn-primary {
            background: var(--blue);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
        }

        .btn-outline {
            background: white;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: var(--pale-blue);
            color: var(--blue);
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-label {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .summary-number {
            font-size: 28px;
            font-weight: 700;
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: var(--blue);
            background: var(--pale-blue);
        }

        .summary-icon .material-symbols-outlined {
            font-size: 25px;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        /* FILTER */
        .filter-panel {
            padding: 20px;
        }

        .filter-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .filter-row {
            display: grid;
            grid-template-columns: minmax(200px, 2fr) 1fr 1fr auto;
            gap: 12px;
        }

        .field {
            width: 100%;
            height: 44px;
            border: 1px solid var(--border);
            background: #FAFBFD;
            border-radius: 8px;
            padding: 0 12px;
            color: var(--text);
            font-size: 14px;
            outline: none;
        }

        .field:focus {
            border-color: var(--blue);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap .material-symbols-outlined {
            position: absolute;
            left: 12px;
            top: 11px;
            color: var(--muted);
            font-size: 21px;
        }

        .search-wrap input {
            padding-left: 42px;
        }

        .reset-btn {
            height: 44px;
            padding: 0 12px;
            border: 0;
            background: transparent;
            color: var(--blue);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            white-space: nowrap;
        }
        
        
/* CHECKBOX EKSPOR */
.select-col {
    width: 45px;
    text-align: center;
}

.survey-checkbox {
    width: 17px;
    height: 17px;
    accent-color: var(--blue);
    cursor: pointer;
    vertical-align: middle;
}

.survey-checkbox:disabled {
    cursor: not-allowed;
    opacity: .35;
}

.alert-error {
    padding: 14px 18px;
    margin-bottom: 18px;
    background: #FDEBEC;
    border: 1px solid #F5C6C8;
    color: var(--red);
    border-radius: 8px;
    font-size: 14px;
}


        /* TABLE */
        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid var(--border);
        }

        .table-heading h2 {
            font-size: 17px;
        }

        .table-heading span {
            font-size: 13px;
            color: var(--muted);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }

        th {
            background: #F7F9FC;
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: left;
            padding: 16px 15px;
            white-space: nowrap;
        }

        td {
            padding: 17px 15px;
            border-top: 1px solid #EDF0F5;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #FAFCFF;
        }

        .survey-name {
            font-weight: 700;
            font-size: 14px;
            line-height: 1.6;
            max-width: 290px;
        }

        .survey-meta {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        /* CATEGORY */
        .category {
            display: inline-block;
            background: var(--pale-blue);
            color: var(--blue);
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            margin: 2px;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status::before {
            content: "";
            width: 7px;
            height: 7px;
            background: currentColor;
            border-radius: 50%;
        }

        .status-active {
            color: #16834A;
            background: #E6F6EC;
        }

        .status-draft {
            color: #A36B00;
            background: #FFF4D8;
        }

        .status-scheduled {
            color: #2863A5;
            background: #E8F1FA;
        }

        .status-finished {
            color: #64748B;
            background: #EDF0F4;
        }

        /* ACTIONS */
        .actions {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
        }

        .actions form {
            display: inline-flex;
            margin: 0;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border: 0;
            background: transparent;
            color: var(--muted);
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
        }

        .action-btn .material-symbols-outlined {
            font-size: 21px;
        }

        .action-btn:hover {
            background: var(--pale-blue);
            color: var(--blue);
        }

        .action-btn.delete:hover {
            background: #FDEBEC;
            color: var(--red);
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 17px 20px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 13px;
        }

        .page-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-buttons a,
        .page-buttons button {
            width: 34px;
            height: 34px;
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 15px;
        }

        .page-buttons a:hover {
            background: var(--pale-blue);
            color: var(--blue);
        }

        .page-buttons button:disabled {
            color: #B8C1CC;
            cursor: not-allowed;
        }

        .page-info {
            white-space: nowrap;
        }

        /* NOTICE */
        .notice {
            display: flex;
            gap: 12px;
            padding: 18px;
            background: var(--pale-blue);
            border-radius: 10px;
            color: var(--blue);
            font-size: 14px;
            line-height: 1.8;
        }

        .notice strong {
            display: block;
            margin-bottom: 4px;
        }

        .notice .material-symbols-outlined {
            font-size: 23px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-row {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 18px 9px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 25px;
            }

            .brand-text,
            .nav-link span:not(.material-symbols-outlined),
            .menu-label {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 75px;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 24px 18px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 550px) {
            .summary-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .summary-card {
                padding: 13px;
            }

            .summary-label {
                font-size: 12px;
            }

            .summary-number {
                font-size: 23px;
            }

            .filter-row {
                grid-template-columns: 1fr;
            }

            .admin-details {
                display: none;
            }

            .content {
                padding: 20px 12px;
            }

            .topbar {
                padding: 0 12px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .page-heading p {
                font-size: 14px;
            }

            .pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<div class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">UNSADA / Administrasi / Kelola Survei</div>
            <div class="topbar-title">Halaman Kelola Survei</div>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">A</div>

            <div class="admin-details">
                <div class="admin-name">Admin UNSADA</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
    </header>

    <main class="content">

@if (session('error'))
    <div class="alert-error">
        <span class="material-symbols-outlined"
              style="vertical-align:middle; margin-right:5px;">
            error
        </span>
        {{ session('error') }}
    </div>
@endif

        <section class="page-heading">
            <div>
                <h1>Kelola Survei</h1>
                <p>
                    Kelola seluruh survei kepuasan digital Universitas Darma Persada.
                    Buat survei baru, pantau respons, dan atur status survei.
                </p>
            </div>

            <div class="heading-actions">
<a href="{{ route('admin.survei.trashed') }}"
   class="btn btn-outline">
    <span class="material-symbols-outlined">delete_sweep</span>
    Tempat Sampah
</a>

                
<button class="btn btn-outline"
        type="button"
        onclick="exportSelectedSurveys()">
    <span class="material-symbols-outlined">download</span>
    Ekspor Pilihan
</button>

<button class="btn btn-outline"
        type="button"
        onclick="exportAllSurveys()">
    <span class="material-symbols-outlined">download_for_offline</span>
    Ekspor Semua
</button>


                <a href="{{ route('admin.survei.create') }}"
                   class="btn btn-primary">
                    <span class="material-symbols-outlined">add</span>
                    Buat Survei Baru
                </a>

            </div>
        </section>

        <!-- RINGKASAN SURVEI -->
        <section class="summary-grid">

            <div class="summary-card">
                <div>
                    <div class="summary-label">Total Survei</div>
                    <div class="summary-number">{{ $totalSurveys }}</div>
                </div>

                <div class="summary-icon">
                    <span class="material-symbols-outlined">assignment</span>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Survei Aktif</div>
                    <div class="summary-number">{{ $totalActive }}</div>
                </div>

                <div class="summary-icon">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Survei Draft</div>
                    <div class="summary-number">{{ $totalDraft }}</div>
                </div>

                <div class="summary-icon">
                    <span class="material-symbols-outlined">edit_note</span>
                </div>
            </div>

            <div class="summary-card">
    <div>
        <div class="summary-label">Total Survei Ditutup</div>
        <div class="summary-number">
            {{ number_format($totalClosed, 0, ',', '.') }}
        </div>
    </div>

    <div class="summary-icon">
        <span class="material-symbols-outlined">lock</span>
    </div>
</div>

        </section>

        <!-- FILTER SURVEI -->
        <section class="panel filter-panel">

            <div class="filter-title">Cari dan Filter Survei</div>

            <form action="{{ route('admin.survei') }}" method="GET">

                <div class="filter-row">

                    <div class="search-wrap">
                        <span class="material-symbols-outlined">search</span>

                        <input
                            type="text"
                            name="search"
                            id="searchInput"
                            class="field"
                            placeholder="Cari nama atau kode survei..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <select
                        name="status"
                        id="statusFilter"
                        class="field"
                        onchange="this.form.submit()"
                    >
                        <option value="">Semua Status</option>

                        <option value="aktif" @selected(request('status') === 'aktif')>
                            Aktif
                        </option>

                        <option value="draft" @selected(request('status') === 'draft')>
                            Draft
                        </option>

                        <option value="dijadwalkan" @selected(request('status') === 'dijadwalkan')>
                            Dijadwalkan
                        </option>

                        <option value="selesai" @selected(request('status') === 'selesai')>
                            Selesai
                        </option>
                    </select>

                    <select
                        id="categoryFilter"
                        name="category"
                        class="field"
                        onchange="this.form.submit()"
                    >
                        <option value="">Semua Kategori</option>

                        <option value="mahasiswa" @selected(request('category') === 'mahasiswa')>
                            Mahasiswa
                        </option>

                        <option value="dosen" @selected(request('category') === 'dosen')>
                            Dosen
                        </option>

                        <option value="karyawan" @selected(request('category') === 'karyawan')>
                            Karyawan
                        </option>

                        <option value="alumni" @selected(request('category') === 'alumni')>
                            Alumni
                        </option>

                        <option value="lainnya" @selected(request('category') === 'lainnya')>
                            Lainnya
                        </option>
                    </select>

                    <a href="{{ route('admin.survei') }}" class="reset-btn">
                        <span class="material-symbols-outlined" style="font-size:18px">
                            restart_alt
                        </span>
                        Reset Filter
                    </a>

                </div>
            </form>

        </section>

        <!-- DAFTAR SURVEI -->
        <section class="panel">

            <div class="table-heading">
                <h2>Daftar Survei</h2>

                <span>
                    Menampilkan
                    {{ $surveys->firstItem() ?? 0 }}–{{ $surveys->lastItem() ?? 0 }}
                    dari {{ $surveys->total() }} survei
                </span>
            </div>

            <div class="table-wrap">

                <table>
                    
<thead>
    <tr>
        <th class="select-col">
            <input type="checkbox"
                   id="selectAllSurveys"
                   class="survey-checkbox"
                   title="Pilih semua survei pada halaman ini">
        </th>
        <th>Nama Survei</th>
        <th>Target Responden</th>
        <th>Periode Survei</th>
        <th>Jumlah Respons</th>
        <th>Status</th>
        <th style="text-align:center">Aksi</th>
    </tr>
</thead>


                    <tbody>

                        @forelse ($surveys as $survey)

                            @php
                                $now = now();

                                if ($survey->status === 'draft') {
                                    $statusLabel = 'Draft';
                                    $statusClass = 'status-draft';

                                } elseif (
                                    $survey->status === 'closed' ||
                                    (
                                        !$survey->no_deadline &&
                                        $survey->end_date &&
                                        $survey->end_date->lt($now)
                                    )
                                ) {
                                    $statusLabel = 'Selesai';
                                    $statusClass = 'status-finished';

                                } elseif (
                                    $survey->start_date &&
                                    $survey->start_date->gt($now)
                                ) {
                                    $statusLabel = 'Dijadwalkan';
                                    $statusClass = 'status-scheduled';

                                } else {
                                    $statusLabel = 'Aktif';
                                    $statusClass = 'status-active';
                                }

                                
if ($survey->no_deadline) {
    if ($survey->start_date) {
        $period = 'Mulai ' .
            $survey->start_date->format('d-m-Y H.i') .
            ' WIB - Tanpa batas waktu';
    } else {
        $period = 'Tanpa batas waktu';
    }

} elseif ($survey->start_date || $survey->end_date) {
    $period = (
        $survey->start_date
            ? $survey->start_date->format('d-m-Y H.i') . ' WIB'
            : 'Belum ditentukan'
    ) . ' - ' . (
        $survey->end_date
            ? $survey->end_date->format('d-m-Y H.i') . ' WIB'
            : 'Tanpa tanggal akhir'
    );

} else {
    $period = 'Belum ditentukan';
}
@endphp


                            <tr>
                                <!-- CHECKBOX EKSPOR -->
                                <td class="select-col">
                                 <input type="checkbox"
                                  class="survey-checkbox survey-row-checkbox"
                                   value="{{ $survey->id }}"
                                    {{ $survey->responses_count > 0 ? '' : 'disabled' }}
                                    title="{{ $survey->responses_count > 0 ? 'Pilih survei ini' : 'Belum memiliki respons' }}">
                               </td>

                                <!-- NAMA SURVEI -->
                                <td>
                                    <div class="survey-name">
                                        {{ $survey->title }}
                                    </div>

                                    <div class="survey-meta">
                                        SRV-{{ str_pad($survey->id, 4, '0', STR_PAD_LEFT) }}
                                        ·
                                        {{ $survey->admin->name ?? 'Admin tidak diketahui' }}
                                    </div>
                                </td>

                                <!-- TARGET RESPONDEN -->
                                <td>
                                    @forelse ($survey->targets as $target)
                                        <span class="category">
                                            {{ ucfirst($target->category) }}
                                        </span>
                                    @empty
                                        <span class="category">
                                            Belum Ditentukan
                                        </span>
                                    @endforelse
                                </td>

                                <!-- PERIODE -->
                                <td>{{ $period }}</td>

                                <!-- JUMLAH RESPONS -->
                                <td>
                                    <strong>
                                        {{ number_format($survey->responses_count, 0, ',', '.') }}
                                    </strong>
                                    respons
                                </td>

                                <!-- STATUS -->
                                <td>
                                    <span class="status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <!-- AKSI -->
                                <td>
                                    <div class="actions">

                                        <!-- Lihat Detail -->
                                        <a href="{{ route('admin.survei.show', $survey->id) }}"
                                           class="action-btn"
                                           title="Lihat Detail">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </a>

                                        <!-- Edit Survei -->
                                        <a href="{{ route('admin.survei.edit', $survey->id) }}"
                                           class="action-btn"
                                           title="Edit Survei">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>

                                        <!-- Hasil Survei -->
                                        <a href="{{ route('admin.survei.hasil', $survey->id) }}"
                                           class="action-btn"
                                           title="Hasil Survei">
                                            <span class="material-symbols-outlined">bar_chart</span>
                                        </a>

<!-- Simpan sebagai Template -->
<form action="{{ route('admin.survei.save-template', $survey->id) }}"
      method="POST"
      style="display: inline;"
      onsubmit="return confirm('Simpan survei ini sebagai template di Bank Survei?')">

    @csrf

    <button type="submit"
            class="action-btn"
            title="Simpan sebagai Template">
        <span class="material-symbols-outlined">bookmark_add</span>
    </button>
</form>

<!-- Publikasikan Survei -->
@if ($survey->status === 'draft')
    <form action="{{ route('admin.survei.publish', $survey->id) }}"
          method="POST"
          style="display: inline;"
          onsubmit="return confirm('Apakah kamu yakin ingin mempublikasikan survei ini?')">
        @csrf

        <button type="submit"
                class="action-btn"
                title="Publikasikan Survei"
                style="border: none; cursor: pointer; color: #16A34A;">
            <span class="material-symbols-outlined">publish</span>
        </button>
    </form>
@endif

                                        
<!-- Ekspor Satu Survei -->
@if ($survey->responses_count > 0)
    <a href="{{ route('admin.survei.export', ['survey_ids' => [$survey->id]]) }}"
       class="action-btn"
       title="Ekspor Data Survei">
        <span class="material-symbols-outlined">download</span>
    </a>
@endif


                                        <!-- Hapus Survei -->
                                        <form action="{{ route('admin.survei.destroy', $survey->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Pindahkan survei ini ke Tempat Sampah? Data dan tanggapan tetap tersimpan.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn delete"
                                                    title="Hapus Survei">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    style="text-align:center; padding:30px; color:#64748B;">
                                    Belum ada data survei.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination">

                <div>
                    Menampilkan
                    {{ $surveys->firstItem() ?? 0 }}–{{ $surveys->lastItem() ?? 0 }}
                    dari {{ $surveys->total() }} survei
                </div>

                <div class="page-buttons">

                    @if ($surveys->onFirstPage())
                        <button type="button" disabled title="Halaman sebelumnya">
                            ‹
                        </button>
                    @else
                        <a href="{{ $surveys->previousPageUrl() }}"
                           title="Halaman sebelumnya">
                            ‹
                        </a>
                    @endif

                    <span class="page-info">
                        Halaman {{ $surveys->currentPage() }}
                        dari {{ max($surveys->lastPage(), 1) }}
                    </span>

                    @if ($surveys->hasMorePages())
                        <a href="{{ $surveys->nextPageUrl() }}"
                           title="Halaman berikutnya">
                            ›
                        </a>
                    @else
                        <button type="button" disabled title="Halaman berikutnya">
                            ›
                        </button>
                    @endif

                </div>

            </div>

        </section>

        <!-- INFORMASI -->
        <div class="notice">

            <span class="material-symbols-outlined">info</span>

            <div>
                <strong>Informasi Pengelolaan Survei</strong>

                Halaman ini menampilkan data survei yang tersimpan di database.
                Admin dapat melakukan pencarian, memfilter survei berdasarkan
                status dan kategori responden, melihat target responden,
                memantau jumlah tanggapan, serta mengelola data survei.
                Fitur ekspor data akan dikembangkan lebih lanjut.
            </div>

        </div>

    </main>
</div>

<script>
    
function exportSelectedSurveys() {
    const selected = document.querySelectorAll(
        '.survey-row-checkbox:checked'
    );

    const surveyIds = Array.from(selected).map(
        checkbox => checkbox.value
    );

    if (surveyIds.length === 0) {
        alert('Pilih minimal satu survei yang memiliki respons.');
        return;
    }

    const params = new URLSearchParams();

    surveyIds.forEach(id => {
        params.append('survey_ids[]', id);
    });

    window.location.href =
        "{{ route('admin.survei.export') }}?" + params.toString();
}

function exportAllSurveys() {
    if (!confirm(
        'Ekspor seluruh survei yang sudah memiliki respons?'
    )) {
        return;
    }

    window.location.href =
        "{{ route('admin.survei.export') }}?all=1";
}

const selectAllCheckbox = document.getElementById('selectAllSurveys');

if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('change', function () {
        document.querySelectorAll('.survey-row-checkbox:not(:disabled)')
            .forEach(checkbox => {
                checkbox.checked = this.checked;
            });
    });
}

document.querySelectorAll('.survey-row-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function () {
        const available = document.querySelectorAll(
            '.survey-row-checkbox:not(:disabled)'
        );

        const selected = document.querySelectorAll(
            '.survey-row-checkbox:not(:disabled):checked'
        );

        selectAllCheckbox.checked =
            available.length > 0 &&
            available.length === selected.length;
    });
});

</script>

</body>
</html>
