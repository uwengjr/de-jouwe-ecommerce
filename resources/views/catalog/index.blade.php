@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name . ' — ' : 'Catalog — ') . 'DÉ JOUWÉ')

@section('content')

    <!-- Catalog Header -->
    <section class="dj-page-header">
        <div class="container text-center">
            <p class="dj-eyebrow">ARSIP &amp; KOLEKSI</p>
            <h1 class="dj-page-title">
                {{ $activeCategory ? $activeCategory->name : 'Semua Koleksi' }}
            </h1>
            <p class="dj-page-desc">
                {{ $activeCategory ? $activeCategory->description : 'Eksplorasi seluruh rilis jaket military dan celana denim Dé Jouwé dengan potongan kasual dan material pilihan.' }}
            </p>
        </div>
    </section>

    <!-- Filter & Search Bar -->
    <section class="py-4 border-bottom" style="border-color: var(--dj-stone) !important;">
        <div class="container">
            <div class="row gy-3 align-items-center justify-content-between">
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('catalog.index', request()->only(['q', 'sort'])) }}"
                           class="dj-filter-tab {{ !$activeCategory ? 'active' : '' }}">
                            SEMUA ({{ $categories->sum('products_count') }})
                        </a>
                        @foreach ($categories as $category)
                            <a href="{{ route('catalog.index', array_merge(request()->only(['q', 'sort']), ['category' => $category->slug])) }}"
                               class="dj-filter-tab {{ $activeCategory && $activeCategory->id === $category->id ? 'active' : '' }}">
                                {{ strtoupper($category->name) }} ({{ $category->products_count }})
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-6">
                    <form action="{{ route('catalog.index') }}" method="GET" class="row g-2 justify-content-lg-end">
                        @if ($activeCategory)
                            <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                        @endif
                        <div class="col-sm-6 col-md-5">
                            <input type="text"
                                   name="q"
                                   value="{{ request('q') }}"
                                   class="form-control dj-input"
                                   placeholder="Cari jaket atau denim...">
                        </div>
                        <div class="col-sm-4 col-md-4">
                            <select name="sort" class="form-select dj-input" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga: Terendah</option>
                                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi</option>
                            </select>
                        </div>
                        <div class="col-sm-2 col-md-auto">
                            <button type="submit" class="btn btn-dj-primary w-100 px-3">CARI</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="dj-section">
        <div class="container">
            @if ($products->isEmpty())
                <div class="text-center py-5">
                    <p class="font-serif-editorial fs-4 mb-2">Produk tidak ditemukan</p>
                    <p class="mb-4" style="color: var(--dj-muted);">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-dj-outline">RESET FILTER</a>
                </div>
            @else
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="dj-eyebrow mb-0">MENAMPILKAN {{ $products->count() }} ARTIKEL</span>
                    @if (request('q'))
                        <a href="{{ route('catalog.index', request()->only('category')) }}" class="dj-product-link">
                            HAPUS PENCARIAN &times;
                        </a>
                    @endif
                </div>

                <div class="row g-4">
                    @foreach ($products as $product)
                        <div class="col-6 col-md-4">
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
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="dj-product-category">{{ $product->category->name }}</span>
                                    <span style="font-size: 0.72rem; color: var(--dj-muted);">Stok: {{ $product->stock }}</span>
                                </div>
                                <h2 class="dj-product-title">
                                    <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
                                </h2>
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
            @endif
        </div>
    </section>

@endsection