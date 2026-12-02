<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard — DÉ JOUWÉ')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/dejouwe.css') }}">
</head>
<body>

    <div class="dj-admin-shell">
        <div class="dj-sidebar-backdrop" id="sidebarBackdrop" onclick="toggleAdminSidebar()"></div>

        <aside class="dj-admin-sidebar" id="adminSidebar">
            <div class="dj-sidebar-brand">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.dashboard') }}" class="dj-brand m-0">
                        DÉ <span>JOUWÉ</span>
                    </a>
                    <button type="button" class="btn btn-sm text-white d-lg-none p-1" onclick="toggleAdminSidebar()" aria-label="Tutup Menu">
                        &times;
                    </button>
                </div>
                <div class="dj-sidebar-subtitle">ADMIN MANAGEMENT</div>
            </div>

            <div class="dj-sidebar-menu">
                <div class="dj-sidebar-section-label">MENU UTAMA</div>

                <a href="{{ route('admin.dashboard') }}"
                   class="dj-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    <span>DASHBOARD</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="dj-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>KATEGORI</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="dj-sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                    </svg>
                    <span>PRODUK</span>
                </a>

                <a href="{{ route('admin.customers.index') }}"
                   class="dj-sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>PELANGGAN</span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   class="dj-sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span>PESANAN</span>
                </a>

                <div class="dj-sidebar-section-label mt-4">PINTASAN</div>

                <a href="{{ route('home') }}" target="_blank" class="dj-sidebar-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    <span>LIHAT TOKO &nearr;</span>
                </a>
            </div>

            <div class="dj-sidebar-footer">
                <div class="dj-sidebar-user mb-3">
                    <div class="fw-semibold text-truncate" style="font-size: 0.82rem; color: var(--dj-offwhite);">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-truncate" style="font-size: 0.72rem; color: var(--dj-stone);">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn w-100 rounded-0 py-2" style="background-color: var(--dj-offwhite); color: var(--dj-black); font-size: 0.7rem; font-weight: 700; letter-spacing: 0.16em;">
                        LOGOUT
                    </button>
                </form>
            </div>
        </aside>

        <div class="dj-admin-workspace">
            <header class="dj-admin-topbar">
                <div class="container-fluid px-4 px-lg-5 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" class="btn btn-dj-outline px-2 py-1 d-lg-none" onclick="toggleAdminSidebar()">
                            &#9776; MENU
                        </button>
                        <span class="dj-eyebrow mb-0" style="color: var(--dj-muted);">
                            DÉ JOUWÉ &middot; CONTROL PANEL
                        </span>
                    </div>
                    <div style="font-size: 0.74rem; font-weight: 600; letter-spacing: 0.12em; color: var(--dj-muted);">
                        {{ date('d M Y') }}
                    </div>
                </div>
            </header>

            <main class="dj-admin-main py-4 py-lg-5">
                <div class="container-fluid px-4 px-lg-5">
                    @if (session('success'))
                        <div class="alert rounded-0 mb-4" style="background-color: var(--dj-stone-light); border: 1px solid var(--dj-olive); color: var(--dj-black); font-size: 0.86rem;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert rounded-0 mb-4" style="background-color: #F8EAE8; border: 1px solid #B84A39; color: #7A271A; font-size: 0.86rem;">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="dj-admin-footer">
                <div class="container-fluid px-4 px-lg-5 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <span>&copy; {{ date('Y') }} DÉ JOUWÉ — INTERNAL MANAGEMENT SYSTEM</span>
                    <span>JACKET &amp; DENIM CRAFT</span>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        function toggleAdminSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
            document.getElementById('sidebarBackdrop').classList.toggle('show');
        }
    </script>
</body>
</html>