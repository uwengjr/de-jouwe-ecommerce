@extends('layouts.app')

@section('title', 'DÉ JOUWÉ — Jacket & Denim Craft')

@section('content')

    <!-- 1. Editorial Hero Section -->
    <section class="dj-hero">
        <div class="container">
            <p class="dj-hero-kicker">Koleksi Lokal Pilihan</p>
            <h1 class="dj-hero-title">DÉ JOUWÉ</h1>
            <p class="dj-hero-subtitle">JACKET &amp; DENIM CRAFT</p>
            <p class="dj-hero-lead">
                Merancang outerwear jaket military dan celana denim berkarakter kasual dengan material pilihan untuk menemani aktivitas sehari-hari.
            </p>
            <div>
                <a href="#koleksi-pilihan" class="btn btn-dj-primary">JELAJAHI KOLEKSI</a>
            </div>

            <div class="dj-hero-meta">
                <div class="dj-hero-meta-item">
                    <span class="dj-hero-meta-label">KATEGORI UTAMA</span>
                    <span class="dj-hero-meta-value">JAKET &amp; CELANA DENIM</span>
                </div>
                <div class="dj-hero-meta-divider"></div>
                <div class="dj-hero-meta-item">
                    <span class="dj-hero-meta-label">PRODUKSI LOKAL</span>
                    <span class="dj-hero-meta-value">BANDUNG, INDONESIA</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Featured Collection -->
    <section id="koleksi-pilihan" class="dj-section dj-section-border">
        <div class="container">
            <div class="text-center mb-5">
                <p class="dj-eyebrow">KOLEKSI PILIHAN</p>
                <h2 class="dj-section-heading">
                    Potongan yang Bicara<br>Lewat Detail Bahan
                </h2>
            </div>

            <div class="row g-4">
                @foreach ($featuredProducts as $product)
                    <div class="col-6 col-lg-3">
                        <div class="dj-product-card">
                            <a href="{{ route('catalog.show', $product->slug) }}" class="d-block">
                                <div class="dj-product-thumb">
                                    @if ($product->tag)
                                        <span class="dj-product-badge">{{ $product->tag }}</span>
                                    @endif
                                    <img src="{{ $product->image_url }}"
                                         alt="{{ $product->name }}"
                                         onerror="this.style.display='none'">
                                </div>
                            </a>
                            <div class="dj-product-category">{{ $product->category->name }}</div>
                            <h3 class="dj-product-title">
                                <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            <div class="dj-product-price">
                                {{ format_price($product->price) }}
                            </div>
                            <a href="{{ route('catalog.show', $product->slug) }}" class="dj-product-link">
                                LIHAT DETAIL &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5 pt-2">
                <a href="{{ route('catalog.index') }}" class="btn btn-dj-outline">LIHAT SEMUA KOLEKSI</a>
            </div>
        </div>
    </section>

    <!-- 3. Brand Pillars -->
    <section class="dj-section dj-section-border">
        <div class="container">
            <div class="text-center mb-5">
                <p class="dj-eyebrow">STANDAR KAMI</p>
                <h2 class="dj-section-heading">
                    Sebuah Kualitas yang<br>Kami Pegang Teguh
                </h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="dj-pillar-box">
                        <span class="dj-pillar-number">01</span>
                        <h3 class="dj-pillar-title">Material Ripstop &amp; Denim Pilihan</h3>
                        <p class="dj-pillar-text">
                            Menggunakan kain katun ripstop, kanvas twill, dan denim berbobot ideal agar tetap nyaman dipakai di iklim tropis namun kokoh untuk jangka panjang.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dj-pillar-box">
                        <span class="dj-pillar-number">02</span>
                        <h3 class="dj-pillar-title">Siluet Utilitarian yang Presisi</h3>
                        <p class="dj-pillar-text">
                            Setiap pola jaket military dan celana denim dirancang dengan saku fungsional dan potongan kasual agar mudah dipadupadankan sehari-hari.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="dj-pillar-box">
                        <span class="dj-pillar-number">03</span>
                        <h3 class="dj-pillar-title">Pengerjaan Pengrajin Lokal</h3>
                        <p class="dj-pillar-text">
                            Diproduksi dalam jumlah terukur bersama penjahit lokal berpengalaman untuk menjaga kerapian jahitan di setiap bagian.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Brand Story & Stats -->
    <section class="dj-section pb-2">
        <div class="container">
            <div class="row gy-5 align-items-center justify-content-between">
                <div class="col-lg-5">
                    <p class="dj-eyebrow">TENTANG DÉ JOUWÉ</p>
                    <h2 class="dj-section-heading mb-4">
                        Perjalanan Kecil<br>yang Nyata
                    </h2>
                    <p class="mb-4" style="color: var(--dj-muted);">
                        Dé Jouwé berfokus menghadirkan dua kebutuhan utama lemari kasual: jaket outerwear bergaya military yang fungsional dan celana denim berpotongan bersih. Tanpa desain berlebihan, setiap rilis dibuat agar relevan dipakai lintas waktu.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('catalog.index', ['category' => 'jaket']) }}" class="btn btn-dj-outline">KOLEKSI JAKET</a>
                        <a href="{{ route('catalog.index', ['category' => 'celana-denim']) }}" class="btn btn-dj-outline">CELANA DENIM</a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="dj-stat-tile">
                                <div class="dj-stat-value">02</div>
                                <div class="dj-stat-label">KATEGORI FOKUS</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="dj-stat-tile">
                                <div class="dj-stat-value">14 OZ</div>
                                <div class="dj-stat-label">BAHAN RAW DENIM</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="dj-stat-tile">
                                <div class="dj-stat-value">100%</div>
                                <div class="dj-stat-label">KARYA LOKAL</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="dj-stat-tile">
                                <div class="dj-stat-value">S – XL</div>
                                <div class="dj-stat-label">PILIHAN UKURAN</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection