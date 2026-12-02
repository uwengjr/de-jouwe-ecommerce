@extends('layouts.admin')

@section('title', 'Dashboard — DÉ JOUWÉ Admin')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 pb-3 border-bottom" style="border-color: var(--dj-stone) !important;">
        <div>
            <p class="dj-eyebrow mb-1">OVERVIEW &amp; ANALYTICS</p>
            <h1 class="font-serif-editorial fs-2 mb-0">Dashboard Pengelolaan Toko</h1>
        </div>
        <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-dj-primary">+ TAMBAH PRODUK</a>
            <a href="{{ route('admin.orders.create') }}" class="btn btn-dj-outline">+ PESANAN MANUAL</a>
        </div>
    </div>

    <!-- Total Revenue & Pending Orders Highlight -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="dj-revenue-banner h-100 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <div>
                    <p class="dj-eyebrow mb-1" style="color: var(--dj-stone);">TOTAL PENDAPATAN TERKONFIRMASI</p>
                    <div class="font-serif-editorial fw-bold" style="font-size: clamp(1.75rem, 3vw, 2.35rem); color: var(--dj-offwhite);">
                        Rp {{ number_format($stats['revenue'], 0, ',', '.') }}
                    </div>
                    <small style="color: var(--dj-stone); font-size: 0.78rem;">
                        Akumulasi dari pesanan berstatus <strong>Paid</strong>, <strong>Shipped</strong>, dan <strong>Completed</strong>
                    </small>
                </div>
                <div>
                    <a href="{{ route('admin.orders.index') }}" class="btn rounded-0 px-3 py-2" style="background-color: var(--dj-offwhite); color: var(--dj-black); font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em;">
                        LIHAT TRANSAKSI &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dj-admin-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <p class="dj-eyebrow mb-1">PERLU KONFIRMASI</p>
                    <div class="font-serif-editorial fs-2 fw-bold" style="color: var(--dj-black);">
                        {{ $stats['pending_orders'] }} Pesanan
                    </div>
                    <p class="mb-3" style="font-size: 0.82rem; color: var(--dj-muted);">
                        Transaksi berstatus <em>pending</em> yang menunggu verifikasi pembayaran.
                    </p>
                </div>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="dj-product-link">
                    CEK PESANAN PENDING &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Main Database Table Counters -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="dj-stat-tile">
                <div class="dj-stat-value">{{ $stats['products'] }}</div>
                <div class="dj-stat-label mb-2">TOTAL PRODUK</div>
                <a href="{{ route('admin.products.index') }}" class="dj-product-link">KELOLA PRODUK &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="dj-stat-tile">
                <div class="dj-stat-value">{{ $stats['categories'] }}</div>
                <div class="dj-stat-label mb-2">KATEGORI</div>
                <a href="{{ route('admin.categories.index') }}" class="dj-product-link">KELOLA KATEGORI &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="dj-stat-tile">
                <div class="dj-stat-value">{{ $stats['customers'] }}</div>
                <div class="dj-stat-label mb-2">PELANGGAN</div>
                <a href="{{ route('admin.customers.index') }}" class="dj-product-link">KELOLA PELANGGAN &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="dj-stat-tile">
                <div class="dj-stat-value">{{ $stats['orders'] }}</div>
                <div class="dj-stat-label mb-2">TOTAL PESANAN</div>
                <a href="{{ route('admin.orders.index') }}" class="dj-product-link">KELOLA PESANAN &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert Section -->
    <div class="dj-admin-card mb-4" style="border-left: 4px solid {{ $lowStockProducts->isNotEmpty() ? '#B84A39' : 'var(--dj-olive)' }};">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <p class="dj-eyebrow mb-1" style="color: {{ $lowStockProducts->isNotEmpty() ? '#9E3B2B' : 'var(--dj-olive)' }};">
                    INVENTORY MONITOR
                </p>
                <h2 class="font-serif-editorial fs-4 mb-0">Peringatan Stok Menipis (&le; 5 Pcs)</h2>
            </div>
            <span class="badge rounded-0" style="background-color: {{ $lowStockProducts->isNotEmpty() ? '#9E3B2B' : 'var(--dj-olive)' }}; letter-spacing: 0.12em;">
                {{ $lowStockProducts->count() }} ARTIKEL
            </span>
        </div>

        @if ($lowStockProducts->isEmpty())
            <p class="mb-0" style="font-size: 0.85rem; color: var(--dj-muted);">
                Seluruh artikel jaket dan celana denim saat ini memiliki stok aman di atas 5 pcs.
            </p>
        @else
            <div class="table-responsive">
                <table class="table dj-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ARTIKEL PRODUK</th>
                            <th>KATEGORI</th>
                            <th class="text-center">SISA STOK</th>
                            <th class="text-end">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lowStockProducts as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-0" style="background-color: #9E3B2B; letter-spacing: 0.1em;">
                                        {{ $item->stock == 0 ? 'STOK HABIS (0)' : 'TERSISA ' . $item->stock . ' PCS' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.products.edit', $item->id) }}" class="btn btn-dj-outline px-3 py-1" style="font-size: 0.66rem;">
                                        UPDATE STOK &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Recent Orders Preview -->
    <div class="dj-admin-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <p class="dj-eyebrow mb-1">AKTIVITAS TERBARU</p>
                <h2 class="font-serif-editorial fs-4 mb-0">5 Pesanan Terakhir</h2>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="dj-product-link">SEMUA PESANAN &rarr;</a>
        </div>

        <div class="table-responsive">
            <table class="table dj-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>KODE ORDER</th>
                        <th>PELANGGAN</th>
                        <th>ITEM</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th>TANGGAL</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-decoration-underline">
                                    {{ $order->order_code }}
                                </a>
                            </td>
                            <td>
                                <div>{{ $order->customer->name }}</div>
                                <small style="color: var(--dj-muted);">{{ $order->customer->city }}</small>
                            </td>
                            <td>{{ $order->items->sum('quantity') }} pcs</td>
                            <td class="fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-0 text-uppercase"
                                      style="background-color: {{ $order->status === 'cancelled' ? '#9E3B2B' : 'var(--dj-olive)' }}; letter-spacing: 0.1em;">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td style="font-size: 0.82rem; color: var(--dj-muted);">{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: var(--dj-muted);">Belum ada data pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection