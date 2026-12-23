<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Germ.id - Murid')</title>

    @vite([
        'resources/css/bootstrap-theme.css',
        'resources/css/lms.css',
        'resources/css/murid.css',
        'resources/css/kelasMurid.css',
        'resources/css/kelasDetailMurid.css',
        'resources/css/aktivitasKelasMurid.css',
        'resources/css/latihanMurid.css',
        'resources/css/vocabularyMurid.css',
        'resources/css/vocabulary-bootstrap.css',
        'resources/css/kalenderMurid.css',
        'resources/css/pengaturan.css',
        'resources/css/progress.css',
        'resources/css/progressMurid.css',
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

    <div class="murid-app">

        @include('murid.partials.sidebar')

        <main class="murid-main-content">

            @include('murid.partials.header')

            <div class="murid-page-content">
                @yield('content')
            </div>

        </main>

    </div>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>

    @stack('scripts')

</body>

</html>
