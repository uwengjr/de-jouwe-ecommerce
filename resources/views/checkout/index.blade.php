@extends('layouts.app')

@section('title', 'Checkout — DÉ JOUWÉ')

@section('content')

    <section class="dj-page-header">
        <div class="container text-center">
            <p class="dj-eyebrow">ORDER &amp; SHIPPING</p>
            <h1 class="dj-page-title">Checkout Pesanan</h1>
            <p class="dj-page-desc">
                Lengkapi informasi pengiriman di bawah ini untuk menyelesaikan pesanan koleksi Dé Jouwé Anda.
            </p>
        </div>
    </section>

    <section class="dj-section">
        <div class="container">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row gy-5">
                    <div class="col-lg-7">
                        <p class="dj-eyebrow">DATA PENERIMA</p>
                        <h2 class="font-serif-editorial fs-3 mb-4">Informasi Pengiriman</h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="dj-eyebrow d-block mb-2">NAMA LENGKAP *</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control dj-input @error('name') is-invalid @enderror" placeholder="Nama lengkap penerima" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="dj-eyebrow d-block mb-2">ALAMAT EMAIL *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control dj-input @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="dj-eyebrow d-block mb-2">NOMOR WHATSAPP / HP *</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control dj-input @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="city" class="dj-eyebrow d-block mb-2">KOTA / KABUPATEN *</label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control dj-input @error('city') is-invalid @enderror" placeholder="Contoh: Bandung" required>
                                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="address" class="dj-eyebrow d-block mb-2">ALAMAT LENGKAP PENGIRIMAN *</label>
                                <textarea id="address" name="address" rows="3" class="form-control dj-input @error('address') is-invalid @enderror" placeholder="Nama jalan, nomor rumah, kecamatan, kode pos..." required>{{ old('address') }}</textarea>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="notes" class="dj-eyebrow d-block mb-2">CATATAN PESANAN (OPSIONAL)</label>
                                <textarea id="notes" name="notes" rows="2" class="form-control dj-input @error('notes') is-invalid @enderror" placeholder="Catatan tambahan untuk pengiriman...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="dj-summary-box">
                            <p class="dj-eyebrow mb-2">RINGKASAN PESANAN</p>
                            <h3 class="font-serif-editorial fs-4 mb-4">Detail Artikel</h3>

                            <div class="border-top mb-3" style="border-color: var(--dj-stone) !important;">
                                @foreach ($cart as $item)
                                    <div class="py-3 border-bottom d-flex justify-content-between align-items-start gap-3" style="border-color: var(--dj-stone) !important;">
                                        <div>
                                            <div class="fw-semibold" style="font-size: 0.86rem;">{{ $item['name'] }}</div>
                                            <div style="font-size: 0.75rem; color: var(--dj-muted);">
                                                Ukuran {{ $item['size'] }} &times; {{ $item['quantity'] }} pcs
                                            </div>
                                        </div>
                                        <div class="fw-semibold text-nowrap" style="font-size: 0.85rem;">
                                            {{ format_price($item['price'] * $item['quantity']) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4 pt-2">
                                <span class="fw-bold" style="font-size: 0.78rem; letter-spacing: 0.16em;">TOTAL PEMBAYARAN</span>
                                <span class="font-serif-editorial fs-4 fw-bold" style="color: var(--dj-olive);">
                                    {{ format_price($total) }}
                                </span>
                            </div>

                            <button type="submit" class="btn btn-dj-primary w-100 mb-3">
                                BUAT PESANAN SEKARANG
                            </button>

                            <a href="{{ route('cart.index') }}" class="btn btn-dj-outline w-100 text-center">
                                KEMBALI KE KERANJANG
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection