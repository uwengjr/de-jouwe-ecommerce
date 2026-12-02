<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'DÉ JOUWÉ — Local Jacket & Denim Brand')</title>

    <!-- Google Fonts: Playfair Display (Editorial Serif) & Plus Jakarta Sans (Clean Modern Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Dé Jouwé Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/dejouwe.css') }}">

    @stack('styles')
</head>
<body>

    @php
        $cartCount = collect(session('cart', []))->sum('quantity');
    @endphp

    <!-- 1. Navbar -->
    <nav class="navbar navbar-expand-lg dj-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand dj-brand m-0" href="{{ route('home') }}">
                DÉ <span>JOUWÉ</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#deJouweNavbar" aria-controls="deJouweNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="deJouweNavbar">
                <ul class="navbar-nav align-items-lg-center gap-lg-4">
                    <li class="nav-item dj-nav-item">
                        <a class="nav-link dj-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            HOME
                        </a>
                    </li>
                    <li class="nav-item dj-nav-item">
                        <a class="nav-link dj-nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}" href="{{ route('catalog.index') }}">
                            CATALOG
                        </a>
                    </li>
                    <li class="nav-item dj-nav-item">
                        <a class="nav-link dj-nav-link {{ request()->routeIs('orders.track') ? 'active' : '' }}" href="{{ route('orders.track') }}">
                            TRACK ORDER
                        </a>
                    </li>
                    <li class="nav-item dj-nav-item">
                        <a class="nav-link dj-nav-link {{ request()->routeIs('cart.*') || request()->routeIs('checkout.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                            CART <span class="dj-cart-badge">{{ $cartCount }}</span>
                        </a>
                    </li>
                    <li class="nav-item dj-nav-item">
                        <button type="button"
                                class="btn btn-link nav-link dj-nav-link d-inline-flex align-items-center gap-2 border-0 p-0 shadow-none"
                                data-bs-toggle="modal"
                                data-bs-target="#regionCurrencyModal">
                            {!! dj_flag_svg(current_country()['code']) !!}
                            <span>{{ current_country()['code'] }} &middot; {{ current_currency() }}</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. Main Content Container -->
    <main class="dj-main-wrapper">
        @yield('content')
    </main>

    <!-- 3. Footer (Minimalist Editorial Style) -->
    <footer class="dj-footer">
        <div class="container">
            <div class="dj-footer-divider">
                <span class="dj-footer-tagline-top">CASUAL &middot; MINIMALIST &middot; LOCAL CRAFT</span>
            </div>

            <div class="row gy-4 justify-content-between align-items-start">
                <div class="col-lg-5">
                    <div class="dj-footer-brand">
                        DÉ <span>JOUWÉ</span>
                    </div>
                    <p class="dj-footer-desc">
                        Outerwear jaket dan celana denim lokal yang dirancang untuk gaya kasual sehari-hari anak muda Indonesia.
                    </p>
                </div>

                <div class="col-lg-5">
                    <div class="row gy-4">
                        <div class="col-6">
                            <h6 class="dj-footer-heading">KOLEKSI</h6>
                            <ul class="dj-footer-list">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('catalog.index') }}">Semua Produk</a></li>
                                <li><a href="{{ route('catalog.index', ['category' => 'jaket']) }}">Jaket &amp; Outerwear</a></li>
                                <li><a href="{{ route('catalog.index', ['category' => 'celana-denim']) }}">Celana Denim</a></li>
                                <li><a href="{{ route('orders.track') }}">Lacak Pesanan</a></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <h6 class="dj-footer-heading">KONTAK</h6>
                            <ul class="dj-footer-list">
                                <li><a href="#">Instagram (@dejouwe.id)</a></li>
                                <li><a href="#">WhatsApp</a></li>
                                <li>Bandung, Indonesia</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dj-footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} DÉ JOUWÉ. ALL RIGHTS RESERVED.</span>
                <span>LOCAL CLOTHING BRAND</span>
            </div>
        </div>
    </footer>

    @include('partials.region-modal')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    @stack('scripts')
</body>
</html>