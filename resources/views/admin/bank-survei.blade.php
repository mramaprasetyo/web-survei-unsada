<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Survei - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            --green: #16834A;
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
            align-items: flex-start;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 9px;
            font-size: 27px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .create-template-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 18px;
    background: #004680;
    color: #ffffff !important;
    text-decoration: none;
    border: 1px solid #004680;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.create-template-button:hover {
    background: #00365F;
    border-color: #00365F;
    color: #ffffff !important;
}

.create-template-button .material-symbols-outlined {
    font-size: 20px;
    color: #ffffff;
}

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 21px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            background: var(--pale-blue);
            color: var(--blue);
            display: grid;
            place-items: center;
            font-size: 25px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 6px;
        }

        .summary-number {
            font-size: 25px;
            font-weight: 800;
        }

        /* TOOLBAR */
        .toolbar {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 19px;
            margin-bottom: 22px;
        }

        .search-form {
            display: flex;
            gap: 12px;
            margin-bottom: 19px;
        }

        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box .material-symbols-outlined {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
        }

        .search-box input {
            width: 100%;
            height: 45px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0 14px 0 45px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .search-box input:focus {
            border-color: var(--blue);
        }

        .search-button {
            border: 0;
            background: var(--blue);
            color: white;
            padding: 0 22px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 10px 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .filter-tab.active,
        .filter-tab:hover {
            background: var(--pale-blue);
            border-color: #B7D1E9;
            color: var(--blue);
        }

        /* TEMPLATE CARDS */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-size: 19px;
            margin: 0;
        }

        .result-count {
            font-size: 14px;
            color: var(--muted);
        }

        .template-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .template-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 21px;
            display: flex;
            flex-direction: column;
            min-height: 235px;
            transition: .2s;
        }

        .template-card:hover {
            border-color: #A9C6E0;
            box-shadow: 0 5px 18px rgba(0, 54, 95, .07);
        }

        .template-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .template-icon {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            background: var(--pale-blue);
            color: var(--blue);
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .template-type {
            padding: 6px 10px;
            border-radius: 20px;
            background: #E8F1FA;
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
        }

        .template-type.custom {
            background: #E8F5ED;
            color: var(--green);
        }

        .template-card h3 {
            margin: 0 0 9px;
            font-size: 17px;
            line-height: 1.5;
        }

        .template-description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 18px;
            flex: 1;
        }

        .template-meta {
            border-top: 1px solid var(--border);
            padding-top: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--muted);
        }

        .template-actions {
            display: flex;
            gap: 9px;
            margin-top: 15px;
        }

        .delete-form {
    margin: 10px 0 0;
}

.delete-button {
    width: 100%;
    height: 100%;
    border: 1px solid #F1CACA;
    background: #FFF5F5;
    color: #C62828;
    cursor: pointer;
    font-family: inherit;
}

.delete-button:hover {
    background: #FDE8E8;
}

        .action-button {
            flex: 1;
            text-align: center;
            padding: 10px 8px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .preview-button {
            border: 1px solid var(--border);
            color: var(--text);
        }

        .use-button {
            background: var(--blue);
            color: white;
        }

        /* EMPTY STATE */
        .empty-state {
            background: white;
            border: 1px dashed #B8C8D8;
            border-radius: 12px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 17px;
            border-radius: 50%;
            background: var(--pale-blue);
            color: var(--blue);
            display: grid;
            place-items: center;
            font-size: 32px;
        }

        .empty-state h3 {
            margin: 0 0 9px;
            font-size: 18px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            max-width: 450px;
            margin: auto;
        }

        .pagination {
            margin-top: 25px;
        }

        @media (max-width: 1100px) {
            .template-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 18px 9px;
            }

            .brand-text,
            .menu-label,
            .nav-link span:not(.material-symbols-outlined) {
                display: none;
            }

            .main {
                margin-left: 75px;
            }

            .template-grid {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 22px 16px;
            }
        }

        @media (max-width: 550px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 0 16px;
            }

            .search-form {
                flex-direction: column;
            }

            .search-button {
                height: 43px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<div class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">Pengelolaan / Bank Survei</div>
            <div class="topbar-title">Bank Survei</div>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <div class="admin-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
    </header>

    <main class="content">

       <div class="page-heading">
    <div>
        <h1>Bank Survei</h1>
        <p>Kumpulan template survei yang dapat digunakan kembali untuk membuat survei baru.</p>
    </div>

    <a href="{{ route('admin.bank-survei.create') }}" class="create-template-button">
        <span class="material-symbols-outlined">add</span>
        Buat Template Baru
    </a>
</div>


        <section class="toolbar">

            <form action="{{ route('admin.bank-survei') }}" method="GET" class="search-form">
                @if(request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif

                <div class="search-box">
                    <span class="material-symbols-outlined">search</span>
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama atau deskripsi template..."
                        value="{{ request('search') }}"
                    >
                </div>

                <button type="submit" class="search-button">Cari Template</button>
            </form>

        </section>

        <section>

            <div class="section-heading">
                <h2>Daftar Template</h2>
                <span class="result-count">
                    {{ $templates->total() }} template ditemukan
                </span>
            </div>

            
@if($templates->count() > 0)

    <div class="template-grid">

        @foreach($templates as $template)

            <article class="template-card">

                <div class="template-top">
                    <div class="template-icon">
                        <span class="material-symbols-outlined">description</span>
                    </div>

                </div>

                <h3>{{ $template->name }}</h3>

                <p class="template-description">
                    {{ $template->description ?: 'Tidak ada deskripsi untuk template ini.' }}
                </p>

                <div class="template-meta">
                    <span>
                        <span class="material-symbols-outlined" style="font-size:16px; vertical-align:middle;">quiz</span>
                        {{ $template->questions->count() }} Pertanyaan
                    </span>

                </div>

                <div class="template-actions">

                    <a href="{{ route('admin.bank-survei.show', $template->id) }}"
                       class="action-button preview-button">
                        Pratinjau
                    </a>

                    <a href="{{ route('admin.bank-survei.use', $template->id) }}"
                       class="action-button use-button">
                        Gunakan
                    </a>

                </div>

                  @if(
                   $template->template_type === 'custom' &&
                  (
                   auth()->user()->role === 'admin' ||
                   (int) $template->admin_id === (int) auth()->id()
                  )
                     )

                    <form
                        action="{{ route('admin.bank-survei.destroy', $template->id) }}"
                        method="POST"
                        class="delete-form"
                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus template ini? Survei aslinya tidak akan dihapus.');"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="action-button delete-button">
                            Hapus Template
                        </button>
                    </form>

                @endif

            </article>

        @endforeach

    </div>

    <div class="pagination">
        {{ $templates->links() }}
    </div>

@else

    <div class="empty-state">
        <div class="empty-icon">
            <span class="material-symbols-outlined">inventory_2</span>
        </div>

        <h3>Belum Ada Template Survei</h3>

        <p>
            Template survei yang tersedia akan ditampilkan di halaman ini.
            Kamu dapat menggunakan template sistem atau menyimpan survei
            buatanmu sendiri sebagai template untuk digunakan kembali.
        </p>
    </div>

@endif


        </section>

    </main>
</div>

</body>
</html>
