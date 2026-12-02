@extends('layouts.app')

@section('title', 'Shopping Cart — DÉ JOUWÉ')

@section('content')

    <section class="dj-page-header">
        <div class="container text-center">
            <p class="dj-eyebrow">PILIHAN ANDA</p>
            <h1 class="dj-page-title">Keranjang Belanja</h1>
            <p class="dj-page-desc">
                Periksa kembali ukuran dan jumlah artikel jaket atau celana denim sebelum melanjutkan ke proses checkout.
            </p>
        </div>
    </section>

    <section class="dj-section">
        <div class="container">
            @if (session('success'))
                <div class="alert rounded-0 mb-4" style="background-color: var(--dj-stone-light); border: 1px solid var(--dj-olive); color: var(--dj-black);">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert rounded-0 mb-4" style="background-color: #F8EAE8; border: 1px solid #B84A39; color: #7A271A;">
                    {{ session('error') }}
                </div>
            @endif

            @if (empty($cart))
                <div class="text-center py-5 border" style="border-color: var(--dj-stone) !important;">
                    <p class="font-serif-editorial fs-3 mb-2">Keranjang belanja masih kosong</p>
                    <p class="mb-4" style="color: var(--dj-muted);">Jelajahi koleksi jaket military dan celana denim lokal kami terlebih dahulu.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-dj-primary">MULAI BELANJA</a>
                </div>
            @else
                <div class="row gy-5">
                    <div class="col-lg-8">
                        <div class="border-top" style="border-color: var(--dj-stone) !important;">
                            @foreach ($cart as $key => $item)
                                <div class="py-4 border-bottom" style="border-color: var(--dj-stone) !important;">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-3 col-sm-2">
                                            <a href="{{ route('catalog.show', $item['slug']) }}" class="d-block dj-cart-thumb">
                                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" onerror="this.style.display='none'">
                                            </a>
                                        </div>

                                        <div class="col-9 col-sm-4">
                                            <div class="dj-product-category">{{ $item['category'] }}</div>
                                            <h2 class="dj-product-title mb-1">
                                                <a href="{{ route('catalog.show', $item['slug']) }}">{{ $item['name'] }}</a>
                                            </h2>
                                            <div style="font-size: 0.78rem; color: var(--dj-muted);">
                                                Ukuran: <strong style="color: var(--dj-black);">{{ $item['size'] }}</strong> &middot;
                                                {{ format_price($item['price']) }}
                                            </div>
                                        </div>

                                        <div class="col-7 col-sm-3">
                                            <form action="{{ route('cart.update', $key) }}" method="POST" class="d-flex align-items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number"
                                                       name="quantity"
                                                       value="{{ $item['quantity'] }}"
                                                       min="1"
                                                       class="form-control dj-input text-center px-2"
                                                       style="width: 62px;">
                                                <button type="submit" class="btn btn-dj-outline px-2 py-2" style="font-size: 0.65rem;">
                                                    UBAH
                                                </button>
                                            </form>
                                        </div>

                                        <div class="col-5 col-sm-3 text-end">
                                            <div class="fw-semibold mb-2" style="font-size: 0.9rem;">
                                                {{ format_price($item['price'] * $item['quantity']) }}
                                            </div>
                                            <form action="{{ route('cart.remove', $key) }}" method="POST" class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-dj-remove">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6l-1 14H6L5 6"></path>
                                                        <path d="M10 11v6"></path>
                                                        <path d="M14 11v6"></path>
                                                        <path d="M9 6V4h6v2"></path>
                                                    </svg>
                                                    <span>HAPUS</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('catalog.index') }}" class="dj-product-link">&larr; LANJUT PILIH KOLEKSI</a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="dj-summary-box">
                            <p class="dj-eyebrow mb-2">RINGKASAN BELANJA</p>
                            <h3 class="font-serif-editorial fs-4 mb-4">Total Pesanan</h3>

                            <div class="dj-spec-row">
                                <span class="dj-spec-label">TOTAL ITEM</span>
                                <span class="dj-spec-value">{{ collect($cart)->sum('quantity') }} pcs</span>
                            </div>
                            <div class="dj-spec-row">
                                <span class="dj-spec-label">SUBTOTAL</span>
                                <span class="dj-spec-value">{{ format_price($total) }}</span>
                            </div>
                            <div class="dj-spec-row mb-4">
                                <span class="dj-spec-label">PENGIRIMAN</span>
                                <span class="dj-spec-value">Kurir Reguler</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold" style="font-size: 0.78rem; letter-spacing: 0.16em;">TOTAL BAYAR</span>
                                <span class="font-serif-editorial fs-4 fw-bold" style="color: var(--dj-olive);">
                                    {{ format_price($total) }}
                                </span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="btn btn-dj-primary w-100 text-center">
                                LANJUT KE CHECKOUT
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection