@php
    $currentMurid = auth()->user();
    $muridProfile = $currentMurid?->studentProfile;
    $mUsername = $currentMurid?->username ?? 'murid';
    $mFullName = $muridProfile?->full_name;
    $muridInitials = collect(explode(' ', $mFullName ?: $mUsername))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
@endphp

<header class="murid-header">

    <div class="murid-header-left">
        <button type="button" class="mobile-sidebar-trigger sidebar-toggle-btn d-lg-none" title="Buka Menu" aria-label="Buka Menu">
            <i class="bi bi-list"></i>
        </button>
        <div class="murid-header-title">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>Terus berkembang dalam perjalanan belajar bahasa Jermanmu.</p>
        </div>
    </div>

    <div class="murid-header-right">
        <div class="murid-header-avatar" title="{{ $mUsername }}" style="{{ !empty($muridProfile?->photo) ? "background-image: url('" . asset('storage/' . $muridProfile->photo) . "'); background-size: cover; background-position: center; color: transparent;" : "" }}">
            {{ empty($muridProfile?->photo) ? ($muridInitials ?: 'MR') : '' }}
        </div>
    </div>

</header>
