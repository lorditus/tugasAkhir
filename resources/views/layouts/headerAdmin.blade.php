<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="mobile-sidebar-trigger sidebar-toggle-btn" title="Buka Menu" aria-label="Buka Menu">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <span class="topbar-greeting">Panel Administrator · Germ.id</span>
            <h1>
                @yield('page-title', 'Dashboard')
            </h1>
        </div>
    </div>

    <div class="topbar-right">
        <div class="topbar-profile">
            @php
                $currentUser = auth()->user();
                $username = $currentUser?->username ?? 'admin';
                $initials = strtoupper(substr($username, 0, 2));
            @endphp

            <div class="topbar-avatar">
                {{ $initials }}
            </div>

            <div class="topbar-user-info">
                <strong>{{ $username }}</strong>
                <span>Administrator</span>
            </div>
        </div>
    </div>
</header>
