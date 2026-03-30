<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MiniShop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .category-link,
        .category-link:link,
        .category-link:visited,
        .category-link:hover,
        .category-link:focus,
        .category-link:active {
            color: #111111 !important;
            text-decoration: none !important;
        }
    </style>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Vite manifest missing (dev/build not run). Fall back to public assets if present. --}}
        @if (file_exists(public_path('css/app.css')))
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @endif
        @if (file_exists(public_path('js/app.js')))
            <script src="{{ asset('js/app.js') }}" defer></script>
        @endif
    @endif
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="/">MiniShop</a>

            <form class="d-flex ms-auto me-3" action="/products" method="get">
                <input class="form-control me-2" type="search" name="search" placeholder="Search products" aria-label="Search" value="{{ request('search') }}">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>

            <ul class="navbar-nav">
                <li class="nav-item me-3">
                    <a class="nav-link position-relative" href="/cart">
                        Cart
                        <span class="badge bg-danger ms-1">
                            {{ array_sum(session('cart', [])) ?: 0 }}
                        </span>
                    </a>
                </li>
                @auth
                <li class="nav-item me-3">
                    <a class="nav-link" href="/orders/history">My Orders</a>
                </li>
                @endauth
                @guest
                <li class="nav-item">
                    <a class="nav-link" href="/login">Login</a>
                </li>
                @endguest
                @auth
                <li class="nav-item">
                    <form method="POST" action="/logout" class="d-inline">
                        @csrf
                        <button class="btn btn-link nav-link">Logout</button>
                    </form>
                </li>
                @endauth
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <aside class="col-md-3">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Categories</h5>
                        <ul class="list-unstyled">
                            @if(isset($categories) && $categories->count())
                                @foreach($categories as $cat)
                                    <li><a class="category-link" href="{{ url('/products?category_id='.$cat->id) }}">{{ $cat->name }}</a></li>
                                @endforeach
                            @else
                                <li>No categories</li>
                            @endif
                        </ul>
                    </div>
                </div>

                @yield('sidebar')
            </aside>

            <main class="col-md-9">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <footer class="bg-light py-4 mt-5">
        <div class="container text-center">
            <small>© {{ date('Y') }} MiniShop</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
