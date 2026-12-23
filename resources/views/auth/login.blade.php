<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Germ.id</title>

    @vite(['resources/css/bootstrap-theme.css', 'resources/css/login.css', 'resources/js/app.js'])
</head>

<body class="login-body">

    <main class="login-page">

        <div class="login-card">

            <!-- Brand -->
            <div class="login-brand">
                <div class="login-logo">G</div>

                <h1>Germ<span>.id</span></h1>

                <p>German Learning Management System</p>
            </div>

            <!-- Heading -->
            <div class="login-heading">
                <h2>Selamat Datang!</h2>

                <p>
                    Masuk ke akunmu untuk melanjutkan pembelajaran.
                </p>
            </div>

            <!-- Error Message -->
            @if ($errors->any())
                <div class="login-error d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="login-field">
                    <label for="email" class="form-label">Email</label>

                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="form-control" placeholder="Masukkan email" autocomplete="username" required>
                </div>

                <div class="login-field">
                    <label for="password" class="form-label">Password</label>

                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password"
                        autocomplete="current-password" required>
                </div>

                <button type="submit" class="login-button btn">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <p class="login-footer">
                Germ.id &copy; {{ date('Y') }}
                <br>
                German Learning Management System
            </p>

        </div>

    </main>

    <!-- JavaScript -->
    <script>
        function fillLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>

</body>

</html>
