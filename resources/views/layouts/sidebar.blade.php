<aside class="sidebar d-flex flex-column flex-shrink-0">

    <!-- Logo & Toggle -->
    <div class="sidebar-logo d-flex align-items-center justify-content-between gap-2">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <div class="logo-icon" title="Germ.id">
                G
            </div>

            <div class="logo-text">
                <h2>Germ.id</h2>
                <span>Learning Management System</span>
            </div>
        </div>

        <button type="button" class="sidebar-toggle-btn" title="Minimize / Buka Sidebar" aria-label="Toggle Sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
    </div>

    <!-- Menu Guru -->
    <div class="sidebar-label">MENU PEMBELAJARAN</div>

    <nav class="sidebar-menu nav flex-column gap-1" aria-label="Menu guru">

        <!-- Dashboard -->
        <a href="{{ route('guru.dashboard') }}"
            class="menu-item nav-link d-flex align-items-center {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}"
            title="Dashboard">

            <span class="menu-icon"><i class="bi bi-house-door"></i></span>
            <span class="menu-text">Dashboard</span>
        </a>

        <!-- Kelas -->
        <a href="{{ route('guru.kelas.index') }}"
            class="menu-item nav-link d-flex align-items-center {{ request()->routeIs('guru.kelas.*') ? 'active' : '' }}"
            title="Kelas">

            <span class="menu-icon"><i class="bi bi-journal-bookmark"></i></span>
            <span class="menu-text">Kelas</span>
        </a>

        <!-- Bank Soal -->
        <a href="{{ route('guru.soal.index') }}"
            class="menu-item nav-link d-flex align-items-center {{ request()->routeIs('guru.soal.*') ? 'active' : '' }}"
            title="Bank Soal">

            <span class="menu-icon"><i class="bi bi-patch-question"></i></span>
            <span class="menu-text">Bank Soal</span>
        </a>

        <!-- Vocabulary -->
        <a href="{{ route('guru.vocabulary.index') }}"
            class="menu-item nav-link d-flex align-items-center {{ request()->routeIs('guru.vocabulary.*') ? 'active' : '' }}"
            title="Vocabulary">

            <span class="menu-icon"><i class="bi bi-translate"></i></span>
            <span class="menu-text">Vocabulary</span>
        </a>

        <!-- Progress -->
        <a href="{{ route('guru.progress.index') }}"
            class="menu-item nav-link d-flex align-items-center {{ request()->routeIs('guru.progress.*') ? 'active' : '' }}"
            title="Progress">

            <span class="menu-icon"><i class="bi bi-bar-chart-line"></i></span>
            <span class="menu-text">Progress</span>
        </a>

        <!-- Kalender -->
        <a href="{{ route('guru.kalender.index') }}"
            class="menu-item nav-link d-flex align-items-center {{ request()->routeIs('guru.kalender.*') ? 'active' : '' }}"
            title="Kalender">

            <span class="menu-icon"><i class="bi bi-calendar3"></i></span>
            <span class="menu-text">Kalender</span>
        </a>

    </nav>

    <!-- Menu Bawah -->
    <div class="sidebar-bottom mt-auto d-flex flex-column gap-1">

        <!-- Pengaturan -->
        <a href="{{ route('guru.pengaturan') }}"
            class="menu-item nav-link d-flex align-items-center {{ request()->routeIs('guru.pengaturan') ? 'active' : '' }}"
            title="Pengaturan">

            <span class="menu-icon"><i class="bi bi-gear"></i></span>
            <span class="menu-text">Pengaturan</span>
        </a>

        <!-- Tombol Log Out -->
        <form method="POST" action="{{ route('logout') }}" class="m-0 w-100">
            @csrf
            <button type="submit" class="menu-item logout-btn btn d-flex align-items-center w-100 text-start" title="Log out">
                <span class="menu-icon"><i class="bi bi-box-arrow-right"></i></span>
                <span class="menu-text">Log out</span>
            </button>
        </form>

        <!-- Profil Pengguna -->
        @php
            $sidebarUser = auth()->user();
            $sTeacherProfile = $sidebarUser?->teacherProfile;
            $sUsername = $sidebarUser?->username ?? 'guru';
            $sFullName = $sTeacherProfile?->full_name;
            $sInitials = collect(explode(' ', $sFullName ?: $sUsername))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
        @endphp
        <div class="sidebar-user" title="{{ $sFullName ?: $sUsername }}">
            <div class="user-avatar" style="{{ !empty($sTeacherProfile?->photo) ? "background-image: url('" . asset('storage/' . $sTeacherProfile->photo) . "'); background-size: cover; background-position: center; color: transparent;" : "" }}">
                {{ empty($sTeacherProfile?->photo) ? ($sInitials ?: 'DY') : '' }}
            </div>
            <div class="user-info-text">
                <strong>{{ $sUsername }}</strong>
                <span>{{ $sFullName ?: 'Guru Bahasa Jerman' }}</span>
            </div>
        </div>

    </div>

</aside>
