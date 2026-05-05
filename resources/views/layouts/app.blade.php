<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>YOMONOID — Archive Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --yomono-black: #000000;
            --yomono-white: #ffffff;
            --yomono-gray: #f8f8f8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--yomono-white);
            color: var(--yomono-black);
            overflow-x: hidden;
        }

        .fw-black { font-weight: 900; }

        /* Navbar Styling */
        .navbar {
            border-bottom: 2px solid var(--yomono-black);
            padding: 1.5rem 0;
            background: var(--yomono-white) !important;
        }

        .navbar-brand img {
            height: 35px;
            filter: grayscale(1);
        }

        .nav-link {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--yomono-black) !important;
        }

        .cart-badge {
            font-size: 0.6rem;
            vertical-align: top;
            margin-left: -5px;
            padding: 4px 6px;
        }

        /* Footer */
        footer {
            border-top: 1px solid #eee;
            margin-top: 5rem;
            padding: 3rem 0;
        }

        .footer-text {
            font-size: 0.7rem;
            letter-spacing: 2px;
            color: #999;
        }

        /* Button Custom */
        .btn-yomono {
            background: var(--yomono-black);
            color: var(--yomono-white);
            border-radius: 0;
            font-weight: 900;
            text-transform: uppercase;
            transition: 0.3s;
            border: 1px solid var(--yomono-black);
        }

        .btn-yomono:hover {
            background: white;
            color: black;
        }

        .dropdown-menu {
            border: 2px solid black !important;
            border-radius: 0 !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-black" href="{{ route('home') }}">
                <img src="{{ asset('images/logo_yomono.jpg') }}" alt="YOMONOID">
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('home') }}">Archive</a>
                    </li>
                    
                    @auth
                        <li class="nav-item">
                            <a class="nav-link px-3 position-relative" href="{{ route('cart.index') }}">
                                <i class="fa-solid fa-bag-shopping fs-5"></i>
                                @php
                                    $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                                @endphp
                                @if($cartCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle px-3 fw-black" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Str::upper(Auth::user()->name) }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item small fw-bold" href="{{ route('dashboard') }}">MY DASHBOARD</a></li>
                                
                                <li>
                                    <a class="dropdown-item small fw-bold" href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}">
                                        SETTINGS
                                    </a>
                                </li>

                                @if(Auth::user()->role === 'admin')
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item small fw-bold text-danger" href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}">
                                            ADMIN PANEL
                                        </a>
                                    </li>
                                @endif

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item small fw-bold text-secondary">LOGOUT</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link px-3" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-yomono px-4 py-2 ms-lg-3 text-white" href="{{ route('register') }}">Join</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-center">
        <div class="container">
            <div class="mb-4">
                <a href="#" class="text-dark mx-2 small text-decoration-none fw-bold">INSTAGRAM</a>
                <a href="#" class="text-dark mx-2 small text-decoration-none fw-bold">TWITTER</a>
                <a href="#" class="text-dark mx-2 small text-decoration-none fw-bold">CONTACT</a>
            </div>
            <p class="footer-text mb-0 uppercase">&copy; {{ date('Y') }} YOMONOID — ALL RIGHTS RESERVED.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>