@extends('layouts.admin')

@section('title', 'Kelola Pesanan — DÉ JOUWÉ Admin')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 pb-3 border-bottom" style="border-color: var(--dj-stone) !important;">
        <div>
            <p class="dj-eyebrow mb-1">CRUD TABEL 4 — ORDERS</p>
            <h1 class="font-serif-editorial fs-2 mb-0">Manajemen Transaksi Pesanan</h1>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.orders.create') }}" class="btn btn-dj-primary">+ CATAT PESANAN MANUAL</a>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="dj-admin-card mb-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control dj-input"
                       placeholder="Cari kode order atau nama pelanggan...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select dj-input">
                    <option value="">Semua Status</option>
                    @foreach (['pending', 'paid', 'shipped', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ strtoupper($st) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dj-primary w-100">FILTER</button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-dj-outline">RESET</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="dj-admin-card">
        <div class="table-responsive">
            <table class="table dj-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>KODE ORDER</th>
                        <th>PELANGGAN</th>
                        <th>ITEM</th>
                        <th>TOTAL BAYAR</th>
                        <th>STATUS</th>
                        <th>TANGGAL</th>
                        <th class="text-end" style="width: 240px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_code }}</td>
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
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-dj-outline px-2 py-1" style="font-size: 0.65rem;">
                                        DETAIL
                                    </a>
                                    <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-dj-outline px-2 py-1" style="font-size: 0.65rem;">
                                        EDIT
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Hapus pesanan {{ $order->order_code }}? Stok produk akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-dj-remove">HAPUS</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4" style="color: var(--dj-muted);">Belum ada data pesanan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection