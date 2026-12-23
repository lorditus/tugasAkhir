<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="mobile-sidebar-trigger sidebar-toggle-btn" title="Buka Menu" aria-label="Buka Menu">
            <i class="bi bi-list"></i>
        </button>
        <h1>
            @yield('page-title', 'Dashboard')
        </h1>
    </div>

    <div class="topbar-right">
        <div class="topbar-profile">
            @php
                $currentUser = auth()->user();
                $teacherProfile = $currentUser?->teacherProfile;
                $username = $currentUser?->username ?? 'guru';
                $fullName = $teacherProfile?->full_name;
                $initials = collect(explode(' ', $fullName ?: $username))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                $roleLabel = ucfirst($currentUser?->role ?? 'Teacher');
            @endphp

            <div class="topbar-avatar" style="{{ !empty($teacherProfile?->photo) ? "background-image: url('" . asset('storage/' . $teacherProfile->photo) . "'); background-size: cover; background-position: center; color: transparent;" : "" }}">
                {{ empty($teacherProfile?->photo) ? ($initials ?: 'GR') : '' }}
            </div>

            <div class="topbar-user-info">
                <strong>{{ $username }}</strong>
                <span>{{ $fullName ?: $roleLabel }}</span>
            </div>
        </div>
    </div>
</header>
