<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Responden | Survei UNSADA</title>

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
        }

        body {
            background: var(--background);
            color: var(--text);
            font-size: 14px;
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
    transition: .2s;
}

.nav-link .material-symbols-outlined {
    font-size: 22px;
}

.nav-link:hover,
.nav-link.active {
    background: white;
    color: var(--primary);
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

        .admin-info {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 15px;
            color: var(--primary);
            font-weight: 600;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 19px;
        }

        .summary-card .label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .summary-card .number {
            color: var(--primary);
            font-size: 27px;
            font-weight: 800;
            margin-top: 7px;
        }

        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
        }

        .table-heading {
            margin-bottom: 18px;
        }

        .table-heading h2 {
            color: var(--primary);
            font-size: 18px;
            font-weight: 700;
        }

        .table-heading p {
            color: var(--muted);
            margin-top: 4px;
            font-size: 13px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .filter-form input,
        .filter-form select {
            min-height: 42px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0 12px;
            color: var(--text);
            background: white;
            font-size: 13px;
            outline: none;
        }

        .filter-form input {
            flex: 1;
            min-width: 200px;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--primary);
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 10px 17px;
            background: var(--primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-reset {
            background: #EEF2F7;
            color: var(--text);
        }

        .btn-reset:hover {
            background: #E1E7F0;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th {
            background: #F5F8FC;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 14px 12px;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #FAFCFF;
        }

        .name {
            font-weight: 700;
            color: var(--text);
        }

        .email {
            color: var(--muted);
            font-size: 12px;
        }

        .category {
            display: inline-block;
            padding: 5px 10px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .detail-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            white-space: nowrap;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav > div:last-child {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
            display: inline-block;
            padding: 7px 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            text-decoration: none;
            color: var(--primary);
            background: white;
        }

        .pagination span[aria-current="page"] span {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        @media (max-width: 900px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 22px;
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
}

    @media (max-width: 600px) {
    .main {
        padding: 18px;
    }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .summary-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .summary-card {
                padding: 14px;
            }

            .summary-card .number {
                font-size: 23px;
            }

            .table-card {
                padding: 15px;
            }

            .filter-form {
                flex-direction: column;
            }

            .filter-form input,
            .filter-form select,
            .filter-form button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('admin.partials.sidebar')

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Data Responden</h1>
                <p>Informasi akun responden yang terdaftar di sistem survei UNSADA.</p>
            </div>

            <div class="admin-info">
                {{ auth()->user()->name }}
            </div>
        </header>

        <section class="summary-grid">

            <div class="summary-card">
                <div class="label">Total Responden</div>
                <div class="number">{{ number_format($totalResponden) }}</div>
            </div>

            @foreach ($kategori as $key => $label)
                <div class="summary-card">
                    <div class="label">Responden {{ $label }}</div>
                    <div class="number">
                        {{ number_format($jumlahKategori[$key] ?? 0) }}
                    </div>
                </div>
            @endforeach

        </section>

        <section class="table-card">

            <div class="table-heading">
                <h2>Daftar Responden</h2>
                <p>Kelola informasi dan lihat aktivitas akun responden.</p>
            </div>

            <form action="{{ route('admin.data-responden') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama atau email responden..."
                    value="{{ request('search') }}"
                >

                <select name="kategori">
                    <option value="">Semua Kategori</option>

                    @foreach ($kategori as $key => $label)
                        <option value="{{ $key }}"
                            {{ request('kategori') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn">Cari</button>

                <a href="{{ route('admin.data-responden') }}"
                   class="btn btn-reset">Reset</a>
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Responden</th>
                            <th>Kategori</th>
                            <th>Jumlah Survei Diisi</th>
                            <th>Tanggal Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($responden as $index => $user)
                            <tr>
                                <td>
                                    {{ $responden->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="name">{{ $user->name }}</div>
                                    <div class="email">{{ $user->email }}</div>
                                </td>

                                <td>
                                    <span class="category">
                                        {{ $kategori[$user->status] ?? 'Belum ditentukan' }}
                                    </span>
                                </td>

                                <td>{{ number_format($user->responses_count) }}</td>

                                <td>
                                    {{ $user->created_at
                                        ? $user->created_at->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.data-responden.show', $user->id) }}"
                                       class="detail-link">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Tidak ada data responden yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <div>
                    Menampilkan {{ $responden->firstItem() ?? 0 }}
                    sampai {{ $responden->lastItem() ?? 0 }}
                    dari {{ $responden->total() }} responden
                </div>

                {{ $responden->links() }}
            </div>

        </section>

    </main>

</body>
</html>
