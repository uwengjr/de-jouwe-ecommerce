@extends('layouts.app')

@section('title', 'Lacak Pesanan — DÉ JOUWÉ')

@section('content')

    <section class="dj-page-header no-print">
        <div class="container text-center">
            <p class="dj-eyebrow">ORDER STATUS &amp; TRACKING</p>
            <h1 class="dj-page-title">Lacak Status Pesanan</h1>
            <p class="dj-page-desc">
                Masukkan kode pesanan dan alamat email yang digunakan saat checkout untuk memantau status pengiriman koleksi Dé Jouwé Anda.
            </p>
        </div>
    </section>

    <section class="dj-section">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Search Form -->
                <div class="col-lg-8 no-print mb-5">
                    <div class="dj-summary-box p-4">
                        <form action="{{ route('orders.track') }}" method="GET" class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label for="order_code" class="dj-eyebrow d-block mb-2">KODE PESANAN *</label>
                                <input type="text"
                                       id="order_code"
                                       name="order_code"
                                       value="{{ request('order_code') }}"
                                       class="form-control dj-input @error('order_code') is-invalid @enderror"
                                       placeholder="Contoh: DJ-20261125-001"
                                       required>
                                @error('order_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5">
                                <label for="email" class="dj-eyebrow d-block mb-2">EMAIL PEMBELI *</label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ request('email') }}"
                                       class="form-control dj-input @error('email') is-invalid @enderror"
                                       placeholder="nama@email.com"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dj-primary w-100">LACAK</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Search Result -->
                @if ($searched && !$order)
                    <div class="col-lg-8 no-print">
                        <div class="alert rounded-0 p-4 text-center" style="background-color: #F8EAE8; border: 1px solid #B84A39; color: #7A271A;">
                            <p class="font-serif-editorial fs-5 mb-1">Pesanan tidak ditemukan</p>
                            <p class="mb-0" style="font-size: 0.85rem;">
                                Pastikan kombinasi <strong>Kode Pesanan</strong> dan <strong>Email</strong> sudah sesuai dengan data saat transaksi.
                            </p>
                        </div>
                    </div>
                @endif

                @if ($order)
                    @php
                        $steps = ['pending', 'paid', 'shipped', 'completed'];
                        $currentIndex = array_search($order->status, $steps);
                    @endphp

                    <div class="col-lg-8" id="order-tracking-live" data-status="{{ $order->status }}">
                        <div class="dj-summary-box dj-invoice-sheet p-4 p-md-5">
                            <!-- Invoice Header -->
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start pb-4 mb-4 border-bottom" style="border-color: var(--dj-stone) !important;">
                                <div>
                                    <div class="font-serif-editorial fw-bold fs-4 mb-1" style="letter-spacing: 0.14em;">DÉ JOUWÉ</div>
                                    <p class="dj-eyebrow mb-1">INVOICE &amp; STATUS PENGIRIMAN</p>
                                    <h2 class="font-serif-editorial fs-3 mb-0">{{ $order->order_code }}</h2>
                                    <small style="color: var(--dj-muted);">Tanggal Order: {{ $order->created_at->format('d M Y, H:i') }} WIB</small>
                                </div>
                                <div class="mt-3 mt-sm-0 text-sm-end">
                                    <span class="badge rounded-0 px-3 py-2 text-uppercase"
                                          style="background-color: {{ $order->status === 'cancelled' ? '#9E3B2B' : 'var(--dj-olive)' }}; font-size: 0.72rem; letter-spacing: 0.14em;">
                                        STATUS: {{ $order->status }}
                                    </span>
                                    @if (!in_array($order->status, ['completed', 'cancelled']))
                                        <div class="mt-2 no-print" style="font-size: 0.7rem; color: var(--dj-muted);">
                                            <span style="color: var(--dj-olive);">&#9679;</span> Pembaruan status otomatis aktif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Visual Progress Stepper -->
                            @if ($order->status !== 'cancelled')
                                <div class="row g-2 mb-4 pb-3 border-bottom text-center no-print" style="border-color: var(--dj-stone) !important;">
                                    @foreach (['pending' => '01. MENUNGGU BAYAR', 'paid' => '02. TERKONFIRMASI', 'shipped' => '03. DIKIRIM KURIR', 'completed' => '04. SELESAI'] as $stepKey => $stepLabel)
                                        @php
                                            $stepIdx = array_search($stepKey, $steps);
                                            $isDone = $currentIndex !== false && $stepIdx <= $currentIndex;
                                        @endphp
                                        <div class="col-6 col-sm-3">
                                            <div class="p-2 border"
                                                 style="border-color: {{ $isDone ? 'var(--dj-olive)' : 'var(--dj-stone)' }} !important;
                                                        background-color: {{ $isDone ? 'var(--dj-olive)' : 'var(--dj-offwhite)' }};
                                                        color: {{ $isDone ? 'var(--dj-offwhite)' : 'var(--dj-muted)' }};
                                                        font-size: 0.64rem; font-weight: 700; letter-spacing: 0.12em;">
                                                {{ $stepLabel }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Customer & Shipping Info -->
                            <div class="row g-4 mb-4">
                                <div class="col-sm-6">
                                    <p class="dj-eyebrow mb-1">PENERIMA</p>
                                    <div class="fw-semibold">{{ $order->customer->name }}</div>
                                    <div style="font-size: 0.84rem; color: var(--dj-muted);">{{ $order->customer->email }}</div>
                                    <div style="font-size: 0.84rem; color: var(--dj-muted);">{{ $order->customer->phone }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <p class="dj-eyebrow mb-1">TUJUAN PENGIRIMAN</p>
                                    <div style="font-size: 0.84rem;">{{ $order->customer->address }}</div>
                                    <div class="fw-semibold" style="font-size: 0.84rem;">{{ $order->customer->city }}</div>
                                </div>
                            </div>

                            @if ($order->notes)
                                <div class="p-3 mb-4" style="background-color: var(--dj-offwhite); border-left: 3px solid var(--dj-olive); font-size: 0.84rem;">
                                    <span class="dj-eyebrow d-block mb-1" style="font-size: 0.64rem;">CATATAN / INFO RESI PENGIRIMAN</span>
                                    {{ $order->notes }}
                                </div>
                            @endif

                            <!-- Ordered Items -->
                            <div class="border-top border-bottom py-3 mb-4" style="border-color: var(--dj-stone) !important;">
                                @foreach ($order->items as $item)
                                    <div class="d-flex justify-content-between align-items-center py-2">
                                        <div>
                                            <div class="fw-semibold" style="font-size: 0.88rem;">{{ $item->product->name }}</div>
                                            <div style="font-size: 0.76rem; color: var(--dj-muted);">
                                                Ukuran {{ $item->size }} &times; {{ $item->quantity }} pcs (@ {{ format_price($item->price) }})
                                            </div>
                                        </div>
                                        <div class="fw-semibold" style="font-size: 0.88rem;">
                                            {{ format_price($item->price * $item->quantity) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold" style="font-size: 0.8rem; letter-spacing: 0.16em;">TOTAL PEMBAYARAN</span>
                                <span class="font-serif-editorial fs-3 fw-bold" style="color: var(--dj-olive);">
                                    {{ format_price($order->total_price) }}
                                </span>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top no-print" style="border-color: var(--dj-stone) !important;">
                                <a href="{{ route('catalog.index') }}" class="dj-product-link">&larr; KEMBALI KE KATALOG</a>
                                <button type="button" onclick="window.print()" class="btn btn-dj-outline">
                                    CETAK INVOICE / PDF
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('order-tracking-live');
        if (!container) return;

        const finalStatuses = ['completed', 'cancelled'];
        if (finalStatuses.includes(container.dataset.status)) return;

        const pollTimer = setInterval(function () {
            const currentBox = document.getElementById('order-tracking-live');
            if (!currentBox) {
                clearInterval(pollTimer);
                return;
            }

            fetch(window.location.href, {
                cache: 'no-store',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function (response) {
                return response.text();
            })
            .then(function (html) {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const updatedBox = doc.getElementById('order-tracking-live');

                if (updatedBox && updatedBox.innerHTML.trim() !== currentBox.innerHTML.trim()) {
                    currentBox.innerHTML = updatedBox.innerHTML;
                    currentBox.dataset.status = updatedBox.dataset.status;
                }

                if (updatedBox && finalStatuses.includes(updatedBox.dataset.status)) {
                    clearInterval(pollTimer);
                }
            })
            .catch(function (error) {
                console.error('Gagal menyinkronkan status pesanan:', error);
            });
        }, 4000);
    });
</script>
@endpush