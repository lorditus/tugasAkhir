<aside class="murid-sidebar d-flex flex-column flex-shrink-0">

    {{-- Logo & Toggle --}}
    <div class="murid-sidebar-logo d-flex align-items-center justify-content-between gap-2">
        <div class="murid-sidebar-brand d-flex align-items-center gap-2">
            <div class="murid-logo-icon" title="Germ.id">G</div>
            <div class="murid-logo-text">
                <h2>Germ.id</h2>
                <span>Learning Management System</span>
            </div>
        </div>
        <button type="button" class="sidebar-toggle-btn" title="Minimize / Buka Sidebar" aria-label="Toggle Sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
    </div>

    {{-- Menu pembelajaran --}}
    <div class="murid-sidebar-label">MENU PEMBELAJARAN</div>

    <nav class="murid-sidebar-menu nav flex-column gap-1" aria-label="Menu murid">

        <a href="{{ route('murid.dashboard') }}" class="nav-link d-flex align-items-center {{ request()->routeIs('murid.dashboard') ? 'active' : '' }}" title="Dashboard">
            <span class="menu-icon"><i class="bi bi-house-door"></i></span>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('murid.kelas.index') }}" class="nav-link d-flex align-items-center {{ request()->routeIs('murid.kelas.*') ? 'active' : '' }}" title="Kelas Saya">
            <span class="menu-icon"><i class="bi bi-journal-bookmark"></i></span>
            <span class="menu-text">Kelas Saya</span>
        </a>

        <a href="{{ route('murid.latihan.index') }}" class="nav-link d-flex align-items-center {{ request()->routeIs('murid.latihan.*') ? 'active' : '' }}" title="To-do">
            <span class="menu-icon"><i class="bi bi-pencil-square"></i></span>
            <span class="menu-text">To-do</span>
        </a>

        <a href="{{ route('murid.vocabulary.index') }}"
            class="nav-link d-flex align-items-center {{ request()->routeIs('murid.vocabulary.*') ? 'active' : '' }}" title="Vocabulary">
            <span class="menu-icon"><i class="bi bi-translate"></i></span>
            <span class="menu-text">Vocabulary</span>
        </a>

        <a href="{{ route('murid.kalender.index') }}"
            class="nav-link d-flex align-items-center {{ request()->routeIs('murid.kalender.*') ? 'active' : '' }}" title="Kalender">
            <span class="menu-icon"><i class="bi bi-calendar3"></i></span>
            <span class="menu-text">Kalender</span>
        </a>

        <a href="{{ route('murid.progress.index') }}"
            class="nav-link d-flex align-items-center {{ request()->routeIs('murid.progress.*') ? 'active' : '' }}" title="Progres Belajar">
            <span class="menu-icon"><i class="bi bi-bar-chart-line"></i></span>
            <span class="menu-text">Progres Belajar</span>
        </a>

    </nav>

    {{-- Menu bawah --}}
    <div class="murid-sidebar-bottom mt-auto d-flex flex-column gap-1">

        <a href="{{ route('murid.pengaturan.index') }}"
            class="nav-link d-flex align-items-center {{ request()->routeIs('murid.pengaturan.*') ? 'active' : '' }}" title="Pengaturan">
            <span class="menu-icon"><i class="bi bi-gear"></i></span>
            <span class="menu-text">Pengaturan</span>
        </a>

        <!-- Tombol Log Out -->
        <form method="POST" action="{{ route('logout') }}" class="m-0 w-100">
            @csrf
            <button type="submit" class="murid-logout-btn btn d-flex align-items-center w-100 text-start" title="Log out">
                <span class="menu-icon"><i class="bi bi-box-arrow-right"></i></span>
                <span class="menu-text">Log out</span>
            </button>
        </form>

        @php
            $sidebarMurid = auth()->user();
            $mStudentProfile = $sidebarMurid?->studentProfile;
            $smUsername = $sidebarMurid?->username ?? 'murid';
            $smFullName = $mStudentProfile?->full_name;
            $smCefrCode = $mStudentProfile?->cefrLevel?->code ?? 'A1';
            $smInitials = collect(explode(' ', $smFullName ?: $smUsername))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
        @endphp
        <div class="murid-sidebar-user" title="{{ $smFullName ?: $smUsername }}">
            <div class="murid-avatar" style="{{ !empty($mStudentProfile?->photo) ? "background-image: url('" . asset('storage/' . $mStudentProfile->photo) . "'); background-size: cover; background-position: center; color: transparent;" : "" }}">
                {{ empty($mStudentProfile?->photo) ? ($smInitials ?: 'MR') : '' }}
            </div>
            <div class="user-info-text">
                <strong>{{ $smUsername }}</strong>
                <span>{{ ($smFullName ? $smFullName . ' · ' : 'Murid · ') . 'CEFR ' . $smCefrCode }}</span>
            </div>
        </div>

    </div>

</aside>
