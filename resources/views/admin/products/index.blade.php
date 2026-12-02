@extends('layouts.admin')

@section('title', 'Kelola Produk — DÉ JOUWÉ Admin')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 pb-3 border-bottom" style="border-color: var(--dj-stone) !important;">
        <div>
            <p class="dj-eyebrow mb-1">CRUD TABEL 2 — PRODUCTS</p>
            <h1 class="font-serif-editorial fs-2 mb-0">Manajemen Koleksi Produk</h1>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.products.create') }}" class="btn btn-dj-primary">+ TAMBAH PRODUK BARU</a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="dj-admin-card mb-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control dj-input" placeholder="Cari nama jaket atau celana denim...">
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select dj-input">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dj-primary w-100">FILTER</button>
                @if (request()->hasAny(['q', 'category_id']))
                    <a href="{{ route('admin.products.index') }}" class="btn btn-dj-outline">RESET</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="dj-admin-card">
        <div class="table-responsive">
            <table class="table dj-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 75px;">FOTO</th>
                        <th>ARTIKEL PRODUK</th>
                        <th>KATEGORI</th>
                        <th>HARGA</th>
                        <th class="text-center">STOK</th>
                        <th class="text-center">FEATURED</th>
                        <th class="text-end" style="width: 190px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div style="width: 52px; height: 68px; background: var(--dj-stone-light); border: 1px solid var(--dj-stone); overflow: hidden;">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <small style="color: var(--dj-muted);">Ukuran: {{ $product->sizes }}</small>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td class="fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $product->stock }} pcs</td>
                            <td class="text-center">
                                @if ($product->is_featured)
                                    <span class="badge rounded-0" style="background-color: var(--dj-olive);">YA</span>
                                @else
                                    <span style="font-size: 0.78rem; color: var(--dj-muted);">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-dj-outline px-3 py-1" style="font-size: 0.66rem;">
                                        EDIT
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-dj-remove">HAPUS</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4" style="color: var(--dj-muted);">Belum ada produk ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection