@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_code . ' — DÉ JOUWÉ Admin')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
                <a href="{{ route('admin.orders.index') }}" class="dj-product-link">&larr; KEMBALI KE DAFTAR PESANAN</a>
                <div class="d-flex gap-2">
                    <button type="button" onclick="window.print()" class="btn btn-dj-outline">
                        CETAK INVOICE / PDF
                    </button>
                    <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-dj-primary">
                        UBAH STATUS PESANAN
                    </a>
                </div>
            </div>

            <div class="dj-admin-card dj-invoice-sheet p-4 p-md-5">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center pb-4 mb-4 border-bottom" style="border-color: var(--dj-stone) !important;">
                    <div>
                        <div class="font-serif-editorial fw-bold fs-4 mb-1" style="letter-spacing: 0.14em;">DÉ JOUWÉ</div>
                        <p class="dj-eyebrow mb-1">INVOICE &amp; DETAIL TRANSAKSI</p>
                        <h1 class="font-serif-editorial fs-2 mb-0">{{ $order->order_code }}</h1>
                        <small style="color: var(--dj-muted);">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</small>
                    </div>
                    <div class="mt-3 mt-sm-0">
                        <span class="badge rounded-0 px-3 py-2 text-uppercase"
                              style="background-color: {{ $order->status === 'cancelled' ? '#9E3B2B' : 'var(--dj-olive)' }}; font-size: 0.74rem; letter-spacing: 0.14em;">
                            STATUS: {{ $order->status }}
                        </span>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <p class="dj-eyebrow mb-1">DATA PELANGGAN</p>
                        <div class="fw-semibold fs-6">{{ $order->customer->name }}</div>
                        <div style="font-size: 0.85rem; color: var(--dj-muted);">{{ $order->customer->email }}</div>
                        <div style="font-size: 0.85rem; color: var(--dj-muted);">{{ $order->customer->phone }}</div>
                    </div>
                    <div class="col-md-6">
                        <p class="dj-eyebrow mb-1">ALAMAT PENGIRIMAN</p>
                        <div style="font-size: 0.86rem;">{{ $order->customer->address }}</div>
                        <div class="fw-semibold" style="font-size: 0.86rem;">{{ $order->customer->city }}</div>
                        @if ($order->notes)
                            <div class="mt-2 p-2" style="background-color: var(--dj-stone-light); font-size: 0.82rem;">
                                <strong>Catatan:</strong> {{ $order->notes }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Items Table -->
                <div class="table-responsive mb-4">
                    <table class="table dj-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ARTIKEL PRODUK</th>
                                <th class="text-center">UKURAN</th>
                                <th class="text-end">HARGA SATUAN</th>
                                <th class="text-center">QTY</th>
                                <th class="text-end">SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->product->name }}</div>
                                        <small style="color: var(--dj-muted);">{{ $item->product->category->name ?? '' }}</small>
                                    </td>
                                    <td class="text-center fw-semibold">{{ $item->size }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $item->quantity }} pcs</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color: var(--dj-stone) !important;">
                    <span class="fw-bold" style="font-size: 0.82rem; letter-spacing: 0.16em;">TOTAL PEMBAYARAN</span>
                    <span class="font-serif-editorial fs-3 fw-bold" style="color: var(--dj-olive);">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

@endsection