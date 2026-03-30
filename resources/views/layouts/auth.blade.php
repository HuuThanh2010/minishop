<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MiniShop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .auth-card {
            width: 400px;
            max-width: calc(100% - 32px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="/">MiniShop</a>
        </div>
    </nav>

    <main class="min-vh-100 d-flex align-items-center justify-content-center">
        <div class="auth-card">
            @yield('content')
        </div>
    </main>

    <footer class="bg-light py-3">
        <div class="container text-center">
            <small>© {{ date('Y') }} MiniShop</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
