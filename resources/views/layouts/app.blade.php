<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'LMS Bahasa Jerman')
    </title>

    @vite(['resources/css/bootstrap-theme.css', 'resources/css/lms.css', 'resources/css/kelas.css', 'resources/css/soal.css', 'resources/css/pengaturan.css', 'resources/css/progress.css', 'resources/css/vocabulary.css', 'resources/css/vocabulary-bootstrap.css', 'resources/css/kalender.css', 'resources/js/app.js', 'resources/js/lms.js'])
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

        @include('layouts.sidebar')


        <main class="main-content">

            @include('layouts.header')

            <div class="page-content">

                @yield('content')

            </div>

        </main>

    </div>

    @stack('scripts')

</body>

</html>
