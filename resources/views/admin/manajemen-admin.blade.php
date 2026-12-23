<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin - UNSADA</title>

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
    flex-shrink: 0;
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
            font-size: 14px;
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
            font-size: 14px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 13px;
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
            font-size: 14px;
            line-height: 1.7;
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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

        /* TABS */
        .tab-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .tabs {
            display: flex;
            gap: 8px;
            padding: 0 22px;
            border-bottom: 1px solid var(--border);
        }

        .tab-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 18px 15px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 3px solid transparent;
            margin-bottom: -1px;
        }

        .tab-link.active {
            color: var(--blue);
            border-bottom-color: var(--blue);
        }

        .tab-link:hover {
            color: var(--blue);
            background: #FAFBFD;
        }

        .tab-link .material-symbols-outlined {
            font-size: 20px;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
        }

        .panel-description {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
            line-height: 1.5;
        }

        .panel-body {
            padding: 20px 22px;
        }

        /* BUTTON */
        .btn {
            border: 0;
            border-radius: 8px;
            padding: 11px 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--blue);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-blue);
        }

        .btn .material-symbols-outlined {
            font-size: 20px;
        }

        /* FILTER */
        .filter-row {
            display: grid;
            grid-template-columns: minmax(180px, 2fr) 1fr 1fr auto;
            gap: 12px;
            margin-bottom: 20px;
        }

        .field {
            width: 100%;
            height: 44px;
            border: 1px solid var(--border);
            background: #FAFBFD;
            border-radius: 8px;
            padding: 0 12px;
            color: var(--text);
            font-size: 13px;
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

        .filter-btn {
            height: 44px;
            padding: 0 17px;
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .reset-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            padding: 0 10px;
        }

        /* TABLE */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #F8FAFD;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 18px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FAFBFD;
        }

        .account-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 190px;
        }

        .account-avatar {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--pale-blue);
            color: var(--blue);
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 13px;
        }

        .account-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .account-email {
            color: var(--muted);
            font-size: 12px;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: var(--pale-blue);
            color: var(--blue);
            white-space: nowrap;
        }

        .role-badge.unit {
            background: #E8F5EC;
            color: var(--green);
        }

        .current-badge {
            display: inline-block;
            margin-top: 5px;
            font-size: 10px;
            color: var(--green);
            font-weight: 700;
        }

        .muted-text {
            color: var(--muted);
        }

        .unit-count {
            font-weight: 700;
            color: var(--text);
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: var(--muted);
        }

        .empty-state .material-symbols-outlined {
            display: block;
            font-size: 42px;
            margin-bottom: 12px;
            color: #94A3B8;
        }

        .empty-state strong {
            display: block;
            color: var(--text);
            font-size: 14px;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 13px;
            line-height: 1.6;
        }

        /* PAGINATION */
        .pagination-wrap {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
        }

        .pagination-wrap nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination-wrap nav div:first-child {
            display: none;
        }

        .pagination-wrap nav span,
        .pagination-wrap nav a {
            font-size: 12px;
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

            .panel-header {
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

            .summary-number {
                font-size: 23px;
            }

            .summary-label {
                font-size: 12px;
            }

            .summary-icon {
                width: 37px;
                height: 37px;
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

            .filter-row {
                grid-template-columns: 1fr;
            }

            .tabs {
                padding: 0 10px;
            }

            .tab-link {
                padding: 15px 10px;
                font-size: 12px;
            }

            .admin-details {
                display: none;
            }
        }

/* MANAJEMEN UNIT */
.add-unit-box {
    padding: 20px;
    border-bottom: 1px solid var(--border);
}

.add-unit-form {
    display: flex;
    gap: 10px;
    max-width: 650px;
}

.unit-name-input {
    width: 100%;
    min-width: 0;
    padding: 10px 12px;
    border: 1px solid var(--border);
    border-radius: 7px;
    background: white;
    color: var(--text);
    font-size: 14px;
    outline: none;
}

.unit-name-input:focus {
    border-color: var(--blue);
}

.unit-add-btn,
.unit-save-btn,
.unit-delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: 0;
    border-radius: 7px;
    padding: 10px 13px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}

.unit-add-btn {
    background: var(--blue);
    color: white;
}

.unit-add-btn .material-symbols-outlined,
.unit-delete-btn .material-symbols-outlined {
    font-size: 18px;
}

.edit-unit-form {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 260px;
}

.unit-save-btn {
    background: #E8F1FA;
    color: var(--blue);
}

.unit-delete-btn {
    background: #FDECEC;
    color: #D9363E;
}

.unit-alert {
    margin: 16px 20px 0;
    padding: 12px 15px;
    border-radius: 7px;
    font-size: 13px;
}

.unit-alert.success {
    background: #E8F7EE;
    color: #187443;
}

.unit-alert.error {
    background: #FDECEC;
    color: #B4232D;
}

@media (max-width: 600px) {
    .add-unit-form {
        flex-direction: column;
    }

    .edit-unit-form {
        min-width: 220px;
    }
}

.detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 12px;
    background: #E8F1FA;
    color: #004680;
    border-radius: 7px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    transition: background 0.2s;
}

.detail-btn:hover {
    background: #D6E7F6;
}

.detail-btn .material-symbols-outlined {
    font-size: 18px;
}

.add-admin-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 15px;
    background: #004680;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    transition: background 0.2s;
}

.add-admin-btn:hover {
    background: #00365F;
}

.add-admin-btn .material-symbols-outlined {
    font-size: 19px;
}


/* Tombol status akun */
.status-toggle-btn {
    border: none;
    border-radius: 7px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}

.status-toggle-btn.active {
    background: #E8F5EC;
    color: #16834A;
}

.status-toggle-btn.inactive {
    background: #FDEBEC;
    color: #D9363E;
}

/* Kelompok tombol aksi */
.admin-action-group {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.edit-admin-btn,
.delete-admin-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 8px 10px;
    border: none;
    border-radius: 7px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}

.edit-admin-btn {
    background: #E8F1FA;
    color: #004680;
}

.delete-admin-btn {
    background: #FDEBEC;
    color: #D9363E;
}

.edit-admin-btn:hover {
    background: #D6E7F6;
}

.delete-admin-btn:hover {
    background: #F9D5D7;
}

.admin-action-group .material-symbols-outlined {
    font-size: 17px;
}


    </style>
</head>

<body>

@include('admin.partials.sidebar')

<div class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">UNSADA / Administrasi / Manajemen Admin</div>
            <div class="topbar-title">Halaman Manajemen Admin</div>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="admin-details">
                <div class="admin-name">{{ auth()->user()->name }}</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
    </header>

    <main class="content">

        <section class="page-heading">
            <div>
                <h1>Manajemen Admin</h1>
                <p>
                    Kelola akun administrator dan unit di lingkungan
                    Universitas Darma Persada.
                </p>
            </div>
        </section>

        <!-- RINGKASAN -->
        <section class="summary-grid">

            <div class="summary-card">
                <div>
                    <div class="summary-label">Admin Utama</div>
                    <div class="summary-number">{{ $totalAdmin }}</div>
                </div>
                <div class="summary-icon">
                    <span class="material-symbols-outlined">admin_panel_settings</span>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Admin Unit</div>
                    <div class="summary-number">{{ $totalAdminUnit }}</div>
                </div>
                <div class="summary-icon">
                    <span class="material-symbols-outlined">manage_accounts</span>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Total Unit</div>
                    <div class="summary-number">{{ $totalUnit }}</div>
                </div>
                <div class="summary-icon">
                    <span class="material-symbols-outlined">corporate_fare</span>
                </div>
            </div>

        </section>

        <!-- TAB NAVIGASI -->
        <section class="tab-panel">
            <div class="tabs">

                <a href="{{ route('admin.manajemen-admin', ['tab' => 'admin']) }}"
                   class="tab-link {{ request('tab', 'admin') === 'admin' ? 'active' : '' }}">
                    <span class="material-symbols-outlined">manage_accounts</span>
                    Manajemen Admin
                </a>

                <a href="{{ route('admin.manajemen-admin', ['tab' => 'unit']) }}"
                   class="tab-link {{ request('tab') === 'unit' ? 'active' : '' }}">
                    <span class="material-symbols-outlined">corporate_fare</span>
                    Manajemen Unit
                </a>

            </div>
        </section>

        @if (request('tab', 'admin') === 'unit')

            
<!-- TAB MANAJEMEN UNIT -->
<section class="panel">

    <div class="panel-header">
        <div>
            <div class="panel-title">Daftar Unit Kampus</div>
            <div class="panel-description">
                Kelola unit kampus yang dapat memiliki satu akun Admin Unit.
            </div>
        </div>
    </div>

    {{-- Pesan berhasil atau gagal --}}
    @if (session('success'))
        <div class="unit-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="unit-alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="unit-alert error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Form tambah unit --}}
    <div class="add-unit-box">
        <form action="{{ route('admin.manajemen-unit.store') }}"
              method="POST"
              class="add-unit-form">
            @csrf

            <input
                type="text"
                name="name"
                class="unit-name-input"
                placeholder="Masukkan nama unit kampus..."
                value="{{ old('name') }}"
                maxlength="100"
                required
            >

            <button type="submit" class="unit-add-btn">
                <span class="material-symbols-outlined">add</span>
                Tambah Unit
            </button>
        </form>
    </div>

    
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>NO.</th>
                <th>AKUN ADMIN</th>
                <th>JENIS ADMIN</th>
                <th>UNIT</th>
                <th>STATUS AKUN</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarAdmin as $index => $admin)
                <tr>
                    <td>{{ $daftarAdmin->firstItem() + $index }}</td>

                    <td>
                        <div class="account-cell">
                            <div class="account-avatar">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </div>

                            <div>
                                <div class="account-name">
                                    {{ $admin->name }}
                                </div>

                                <div class="account-email">
                                    {{ $admin->email }}
                                </div>

                                @if ($admin->id === auth()->id())
                                    <span class="current-badge">
                                        AKUN SEDANG DIGUNAKAN
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>

                    <td>
                        @if ($admin->role === 'admin')
                            <span class="role-badge">Admin Utama</span>
                        @else
                            <span class="role-badge unit">Admin Unit</span>
                        @endif
                    </td>

                    <td>{{ $admin->unit?->name ?? '—' }}</td>

                    <td>
                        @if ($admin->role === 'admin_unit')
                            <form action="{{ route('admin.manajemen-admin.toggle-status', $admin->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="status-toggle-btn {{ $admin->is_active ? 'active' : 'inactive' }}"
                                        onclick="return confirm('Yakin ingin {{ $admin->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun ini?')">
                                    {{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        @else
                            <span class="status-toggle-btn active">Aktif</span>
                        @endif
                    </td>

                    <td>
                        @if ($admin->role === 'admin_unit')
                            <div class="admin-action-group">
                                <a href="{{ route('admin.manajemen-admin.edit', $admin->id) }}"
                                   class="edit-admin-btn">
                                    <span class="material-symbols-outlined">edit</span>
                                    Edit
                                </a>

                                <a href="{{ route('admin.manajemen-admin.detail', $admin->id) }}"
                                   class="detail-btn">
                                    <span class="material-symbols-outlined">visibility</span>
                                    Detail
                                </a>

                                <form action="{{ route('admin.manajemen-admin.destroy', $admin->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus akun Admin Unit ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-admin-btn">
                                        <span class="material-symbols-outlined">delete</span>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="muted-text">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <span class="material-symbols-outlined">manage_accounts</span>
                            <strong>Data admin tidak ditemukan</strong>
                            <p>Belum ada akun yang sesuai dengan pencarian atau filter.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

    @if ($daftarUnit->hasPages())
        <div class="pagination-wrap">
            {{ $daftarUnit->appends(['tab' => 'unit'])->links() }}
        </div>
    @endif

</section>


        @else

            <!-- TAB MANAJEMEN ADMIN -->
            <section class="panel">

<div class="panel-header">
    <div>
        <div class="panel-title">Daftar Akun Administrator Yang Telah Aktif</div>
        <div class="panel-description">
            Untuk Mengaktifkan akun Unit Yang Telah Dibuat di Manajemen Unit,Anda Perlu manambahkan Nama User dan Alamat Email Di Tambah Admin.
        </div>
    </div>

    <a href="{{ route('admin.manajemen-admin.create') }}"
       class="add-admin-btn">
        <span class="material-symbols-outlined">add</span>
        Tambah Admin
    </a>
</div>


                <div class="panel-body">

                    <form action="{{ route('admin.manajemen-admin') }}" method="GET">
                        <input type="hidden" name="tab" value="admin">

                        <div class="filter-row">

                            <div class="search-wrap">
                                <span class="material-symbols-outlined">search</span>
                                <input
                                    type="text"
                                    name="search"
                                    class="field"
                                    placeholder="Cari nama atau email admin..."
                                    value="{{ request('search') }}">
                            </div>

                            <select name="jenis" class="field">
                                <option value="">Semua Jenis Admin</option>
                                <option value="admin" {{ request('jenis') === 'admin' ? 'selected' : '' }}>
                                    Admin Utama
                                </option>
                                <option value="admin_unit" {{ request('jenis') === 'admin_unit' ? 'selected' : '' }}>
                                    Admin Unit
                                </option>
                            </select>

<select name="unit_id" class="field">
    <option value="">Semua Unit</option>

    @foreach ($semuaUnit as $unit)
        <option value="{{ $unit->id }}"
            {{ request('unit_id') == $unit->id ? 'selected' : '' }}>
            {{ $unit->name }}
        </option>
    @endforeach
</select>

                            <button type="submit" class="filter-btn">
                                Cari
                            </button>

                        </div>

                        @if (request()->hasAny(['search', 'jenis', 'unit_id']))
                            <a href="{{ route('admin.manajemen-admin') }}" class="reset-link">
                                Reset Filter
                            </a>
                        @endif

                    </form>

                </div>

                

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>NO.</th>
                <th>NAMA UNIT</th>
                <th>JUMLAH ADMIN UNIT</th>
                <th>JUMLAH SURVEI</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarUnit as $index => $unit)
                <tr>
                    <td>{{ $daftarUnit->firstItem() + $index }}</td>

                    <td>
                        <div class="account-cell">
                            <div class="account-avatar">
                                {{ strtoupper(substr($unit->name, 0, 1)) }}
                            </div>
                            <div class="account-name">
                                {{ $unit->name }}
                            </div>
                        </div>
                    </td>

                    <td>{{ $unit->admins_count }}</td>

                    <td>{{ $unit->surveys_count }}</td>

                    <td>
                        <div class="admin-action-group">
                            <button type="button"
                                    class="edit-admin-btn"
                                    onclick="editUnit({{ $unit->id }}, @js($unit->name))">
                                <span class="material-symbols-outlined">edit</span>
                                Edit
                            </button>

                            <form action="{{ route('admin.manajemen-unit.destroy', $unit->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus unit ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-admin-btn">
                                    <span class="material-symbols-outlined">delete</span>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <strong>Belum ada unit kampus</strong>
                            <p>Silakan tambahkan unit kampus terlebih dahulu.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


<div id="editUnitBox" class="add-unit-box" style="display:none;">
    <h3>Edit Nama Unit</h3>

    <form id="editUnitForm" method="POST" class="add-unit-form">
        @csrf
        @method('PUT')

        <input type="text"
               id="editUnitName"
               name="name"
               class="unit-name-input"
               maxlength="100"
               required>

        <button type="submit" class="unit-add-btn">
            Simpan Perubahan
        </button>

        <button type="button"
                class="delete-admin-btn"
                onclick="document.getElementById('editUnitBox').style.display='none'">
            Batal
        </button>
    </form>
</div>

<script>
function editUnit(id, name) {
    const form = document.getElementById('editUnitForm');

    form.action = `/admin/manajemen-unit/${id}`;

    document.getElementById('editUnitName').value = name;
    document.getElementById('editUnitBox').style.display = 'block';

    document.getElementById('editUnitBox').scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
}
</script>

                @if ($daftarAdmin->hasPages())
                    <div class="pagination-wrap">
                        {{ $daftarAdmin->links() }}
                    </div>
                @endif

            </section>

        @endif

    </main>
</div>

</body>
</html>
