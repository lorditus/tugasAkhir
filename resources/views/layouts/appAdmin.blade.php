<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - Germ.id LMS')</title>

    @vite([
        'resources/css/bootstrap-theme.css',
        'resources/css/lms.css',
        'resources/css/kelas.css',
        'resources/css/progress.css',
        'resources/css/pengaturan.css',
        'resources/css/admin.css',
        'resources/js/app.js',
        'resources/js/lms.js'
    ])
    <script>
        (function() {
            if (localStorage.getItem('germ_sidebar_collapsed') === 'true' && window.innerWidth > 991) {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        })();
    </script>
</head>

<body>

    <div class="app">

        @include('layouts.sidebarAdmin')

        <main class="main-content">

            @include('layouts.headerAdmin')

            <div class="page-content">

                {{-- Alert Sukses --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                        <div class="fw-semibold small">{{ session('success') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Alert Error --}}
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 shadow-sm mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <div class="fw-semibold small">{{ session('error') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Alert Validasi Error --}}
                @if (isset($errors) && $errors->any())
                    <div class="alert alert-danger rounded-3 shadow-sm mb-4" role="alert">
                        <div class="fw-bold small mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span>Terdapat beberapa kesalahan pengisian:</span>
                        </div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </div>

        </main>

    </div>

    @stack('scripts')

</body>

</html>
