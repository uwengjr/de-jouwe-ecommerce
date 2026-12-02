@extends('layouts.app')

@section('title', 'Pesanan Berhasil — DÉ JOUWÉ')

@section('content')

    <section class="dj-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="dj-summary-box dj-invoice-sheet p-4 p-md-5">
                        <div class="text-center mb-4 pb-3 border-bottom" style="border-color: var(--dj-stone) !important;">
                            <div class="font-serif-editorial fw-bold fs-4 mb-1" style="letter-spacing: 0.14em;">DÉ JOUWÉ</div>
                            <p class="dj-eyebrow">ORDER CONFIRMED &amp; INVOICE</p>
                            <h1 class="font-serif-editorial fs-2 mb-2">Terima Kasih, {{ $order->customer->name }}</h1>
                            <p class="mb-3 no-print" style="color: var(--dj-muted); font-size: 0.9rem;">
                                Simpan kode pesanan di bawah ini untuk melacak status pengiriman kapan saja.
                            </p>
                            <div class="d-inline-block px-3 py-2" style="background-color: var(--dj-offwhite); border: 1px solid var(--dj-olive);">
                                <span style="font-size: 0.7rem; letter-spacing: 0.16em; color: var(--dj-muted);">KODE PESANAN:</span>
                                <strong class="ms-1" style="letter-spacing: 0.12em;">{{ $order->order_code }}</strong>
                            </div>
                        </div>

                        <!-- Customer & Order Info -->
                        <div class="row g-4 mb-4">
                            <div class="col-sm-6">
                                <p class="dj-eyebrow mb-1">PENERIMA</p>
                                <div class="fw-semibold">{{ $order->customer->name }}</div>
                                <div style="font-size: 0.84rem; color: var(--dj-muted);">{{ $order->customer->email }}</div>
                                <div style="font-size: 0.84rem; color: var(--dj-muted);">{{ $order->customer->phone }}</div>
                            </div>
                            <div class="col-sm-6">
                                <p class="dj-eyebrow mb-1">ALAMAT TUJUAN</p>
                                <div style="font-size: 0.84rem;">{{ $order->customer->address }}</div>
                                <div class="fw-semibold" style="font-size: 0.84rem;">{{ $order->customer->city }}</div>
                                <div class="mt-1">
                                    <span class="badge rounded-0 text-uppercase" style="background-color: var(--dj-olive); letter-spacing: 0.12em;">
                                        STATUS: {{ $order->status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Ordered Items -->
                        <div class="border-top border-bottom py-3 mb-4" style="border-color: var(--dj-stone) !important;">
                            @foreach ($order->items as $item)
                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <div class="fw-semibold" style="font-size: 0.88rem;">{{ $item->product->name }}</div>
                                        <div style="font-size: 0.76rem; color: var(--dj-muted);">
                                            Ukuran {{ $item->size }} &times; {{ $item->quantity }} pcs
                                        </div>
                                    </div>
                                    <div class="fw-semibold" style="font-size: 0.88rem;">
                                        {{ format_price($item->price * $item->quantity) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold" style="font-size: 0.8rem; letter-spacing: 0.16em;">TOTAL TRANSAKSI</span>
                            <span class="font-serif-editorial fs-3 fw-bold" style="color: var(--dj-olive);">
                                {{ format_price($order->total_price) }}
                            </span>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center gap-3 no-print">
                            <button type="button" onclick="window.print()" class="btn btn-dj-primary">
                                CETAK INVOICE / PDF
                            </button>
                            <a href="{{ route('orders.track', ['order_code' => $order->order_code, 'email' => $order->customer->email]) }}" class="btn btn-dj-outline">
                                LACAK PESANAN
                            </a>
                            <a href="{{ route('catalog.index') }}" class="btn btn-dj-outline">
                                KEMBALI KE KATALOG
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection