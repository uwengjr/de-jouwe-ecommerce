@extends('layouts.admin')

@section('title', 'Update Pesanan ' . $order->order_code . ' — DÉ JOUWÉ Admin')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="mb-4">
                <a href="{{ route('admin.orders.index') }}" class="dj-product-link">&larr; KEMBALI KE DAFTAR PESANAN</a>
            </div>

            <div class="dj-admin-card p-4 p-md-5">
                <p class="dj-eyebrow mb-1">UPDATE ORDER</p>
                <h1 class="font-serif-editorial fs-2 mb-2">Edit Pesanan {{ $order->order_code }}</h1>
                <p class="mb-4" style="font-size: 0.85rem; color: var(--dj-muted);">
                    Pelanggan: <strong>{{ $order->customer->name }}</strong> &middot; Total: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                </p>

                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="dj-eyebrow d-block mb-2">STATUS TRANSAKSI *</label>
                        <select id="status"
                                name="status"
                                class="form-select dj-input @error('status') is-invalid @enderror"
                                required>
                            <option value="pending" {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>PENDING (Menunggu Pembayaran)</option>
                            <option value="paid" {{ old('status', $order->status) === 'paid' ? 'selected' : '' }}>PAID (Sudah Dibayar)</option>
                            <option value="shipped" {{ old('status', $order->status) === 'shipped' ? 'selected' : '' }}>SHIPPED (Sedang Dikirim)</option>
                            <option value="completed" {{ old('status', $order->status) === 'completed' ? 'selected' : '' }}>COMPLETED (Pesanan Selesai)</option>
                            <option value="cancelled" {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>CANCELLED (Dibatalkan — Otomatis Kembalikan Stok)</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="dj-eyebrow d-block mb-2">CATATAN ADMIN / RESI PENGIRIMAN</label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="3"
                                  class="form-control dj-input @error('notes') is-invalid @enderror"
                                  placeholder="Masukkan nomor resi kurir atau catatan pesanan...">{{ old('notes', $order->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-dj-primary">SIMPAN PERUBAHAN</button>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-dj-outline">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection