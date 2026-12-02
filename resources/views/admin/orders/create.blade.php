@extends('layouts.admin')

@section('title', 'Catat Pesanan Manual — DÉ JOUWÉ Admin')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('admin.orders.index') }}" class="dj-product-link">&larr; KEMBALI KE DAFTAR PESANAN</a>
            </div>

            <div class="dj-admin-card p-4 p-md-5">
                <p class="dj-eyebrow mb-1">CREATE ORDER</p>
                <h1 class="font-serif-editorial fs-2 mb-4">Catat Pesanan Manual (WhatsApp / Instagram)</h1>

                <form action="{{ route('admin.orders.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="customer_id" class="dj-eyebrow d-block mb-2">PILIH PELANGGAN *</label>
                            <select id="customer_id"
                                    name="customer_id"
                                    class="form-select dj-input @error('customer_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->city }})
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="dj-eyebrow d-block mb-2">STATUS AWAL PESANAN *</label>
                            <select id="status"
                                    name="status"
                                    class="form-select dj-input @error('status') is-invalid @enderror"
                                    required>
                                @foreach (['pending', 'paid', 'shipped', 'completed'] as $st)
                                    <option value="{{ $st }}" {{ old('status', 'paid') === $st ? 'selected' : '' }}>
                                        {{ strtoupper($st) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="product_id" class="dj-eyebrow d-block mb-2">PILIH ARTIKEL PRODUK *</label>
                            <select id="product_id"
                                    name="product_id"
                                    class="form-select dj-input @error('product_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="size" class="dj-eyebrow d-block mb-2">UKURAN *</label>
                            <input type="text"
                                   id="size"
                                   name="size"
                                   value="{{ old('size', 'L') }}"
                                   class="form-control dj-input @error('size') is-invalid @enderror"
                                   placeholder="L / 32"
                                   required>
                            @error('size')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="quantity" class="dj-eyebrow d-block mb-2">JUMLAH *</label>
                            <input type="number"
                                   id="quantity"
                                   name="quantity"
                                   value="{{ old('quantity', 1) }}"
                                   min="1"
                                   class="form-control dj-input @error('quantity') is-invalid @enderror"
                                   required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="dj-eyebrow d-block mb-2">CATATAN PESANAN (OPSIONAL)</label>
                            <textarea id="notes"
                                      name="notes"
                                      rows="2"
                                      class="form-control dj-input @error('notes') is-invalid @enderror"
                                      placeholder="Contoh: Order via WhatsApp admin...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4 pt-3 border-top" style="border-color: var(--dj-stone) !important;">
                        <button type="submit" class="btn btn-dj-primary">SIMPAN PESANAN</button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-dj-outline">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection