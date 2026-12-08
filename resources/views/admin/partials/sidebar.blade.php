<aside class="sidebar">
    <div>
        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}"
                 alt="Logo Universitas Darma Persada"
                 class="brand-logo">

            <div class="brand-text">
                <div class="brand-name">Universitas Darma Persada</div>
            </div>
        </div>

        <div class="menu-label">Menu Utama</div>

        <a href="{{ auth()->user()->role === 'admin_unit'
        ? route('admin-unit.dashboard')
        : route('admin.dashboard') }}"
        class="nav-link {{ request()->routeIs('admin.dashboard', 'admin-unit.dashboard') ? 'active' : '' }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>

        <div class="menu-label">Pengelolaan</div>

        <a href="{{ route('admin.survei') }}"
           class="nav-link {{ request()->routeIs('admin.survei*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">assignment</span>
            <span>Kelola Survei</span>
        </a>

        <a href="{{ route('admin.bank-survei') }}" class="nav-link {{ request()->routeIs('admin.bank-survei*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">folder_copy</span>
            <span>Bank Survei</span>
        </a>

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.data-responden') }}" class="nav-link {{ request()->routeIs('admin.data-responden*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">groups</span>
            <span>Data Responden</span>
        </a>
        @endif

        @if(auth()->user()->role === 'admin')
        <div class="menu-label">Administrasi</div>

        <a href="{{ route('admin.manajemen-admin') }}" class="nav-link {{ request()->routeIs('admin.manajemen-admin*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">manage_accounts</span>
            <span>Manajemen Admin</span>
        </a>

        <div class="menu-label">Pengaturan</div>

        <a href="{{ route('admin.pengaturan-sistem') }}"
           class="nav-link {{ request()->routeIs('admin.pengaturan-sistem*') ? 'active' : '' }}">
           <span class="material-symbols-outlined">settings</span>
           <span>Pengaturan Sistem</span>
        </a>
        @endif
    </div>

    <div class="logout-link">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="nav-link logout-link">
                <span class="material-symbols-outlined">logout</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
