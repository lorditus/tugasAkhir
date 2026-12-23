<aside class="sidebar">

    <!-- Logo & Toggle -->
    <div class="sidebar-logo">
        <div class="sidebar-brand">
            <div class="logo-icon" title="Germ.id">
                G
            </div>

            <div class="logo-text">
                <h2>Germ.id</h2>
                <span>LMS Administrator</span>
            </div>
        </div>

        <button type="button" class="sidebar-toggle-btn" title="Minimize / Buka Sidebar" aria-label="Toggle Sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
    </div>

    <!-- Menu Admin -->
    <div class="sidebar-label">MENU ADMINISTRATOR</div>

    <nav class="sidebar-menu">

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
            class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            title="Dashboard">
            <span class="menu-icon"><i class="bi bi-house-door"></i></span>
            <span class="menu-text">Dashboard</span>
        </a>

        <!-- Manajemen Pengguna -->
        <a href="{{ route('admin.users.index') }}"
            class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
            title="Manajemen Pengguna">
            <span class="menu-icon"><i class="bi bi-people"></i></span>
            <span class="menu-text">Manajemen Pengguna</span>
        </a>

        <!-- Manajemen Kelas & Anggota -->
        <a href="{{ route('admin.kelas.index') }}"
            class="menu-item {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}"
            title="Manajemen Kelas">
            <span class="menu-icon"><i class="bi bi-journal-bookmark"></i></span>
            <span class="menu-text">Manajemen Kelas</span>
        </a>

    </nav>

    <!-- Menu Bawah -->
    <div class="sidebar-bottom">

        <!-- Pengaturan -->
        <a href="{{ route('admin.pengaturan.index') }}"
            class="menu-item {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}"
            title="Pengaturan">
            <span class="menu-icon"><i class="bi bi-gear"></i></span>
            <span class="menu-text">Pengaturan</span>
        </a>

        <!-- Tombol Log Out -->
        <form method="POST" action="{{ route('logout') }}" style="margin: 0; width: 100%;">
            @csrf
            <button type="submit" class="menu-item logout-btn" title="Log out" style="width: 100%; border: none; background: transparent; cursor: pointer; text-align: left; font-family: inherit; font-size: 13px;">
                <span class="menu-icon"><i class="bi bi-box-arrow-right"></i></span>
                <span class="menu-text">Log out</span>
            </button>
        </form>

        <!-- Profil Pengguna Admin -->
        @php
            $adminUser = auth()->user();
            $adminUsername = $adminUser?->username ?? 'admin';
            $adminInitials = strtoupper(substr($adminUsername, 0, 2));
        @endphp
        <div class="sidebar-user" title="{{ $adminUsername }}">
            <div class="user-avatar">
                {{ $adminInitials }}
            </div>
            <div class="user-info-text">
                <strong>{{ $adminUsername }}</strong>
                <span>Administrator</span>
            </div>
        </div>

    </div>

</aside>
