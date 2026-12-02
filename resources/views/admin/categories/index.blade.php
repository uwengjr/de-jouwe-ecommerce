@extends('layouts.admin')

@section('title', 'Kelola Kategori — DÉ JOUWÉ Admin')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 pb-3 border-bottom" style="border-color: var(--dj-stone) !important;">
        <div>
            <p class="dj-eyebrow mb-1">CRUD TABEL 1 — CATEGORIES</p>
            <h1 class="font-serif-editorial fs-2 mb-0">Manajemen Kategori Produk</h1>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-dj-primary">+ TAMBAH KATEGORI</a>
        </div>
    </div>

    <div class="dj-admin-card">
        <div class="table-responsive">
            <table class="table dj-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">NO</th>
                        <th>NAMA KATEGORI</th>
                        <th>SLUG</th>
                        <th>DESKRIPSI</th>
                        <th class="text-center">JUMLAH PRODUK</th>
                        <th class="text-end" style="width: 190px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td style="max-width: 320px; font-size: 0.84rem; color: var(--dj-muted);">
                                {{ $category->description ?? '-' }}
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-0" style="background-color: var(--dj-stone-light); color: var(--dj-black); border: 1px solid var(--dj-stone);">
                                    {{ $category->products_count }} artikel
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-dj-outline px-3 py-1" style="font-size: 0.66rem;">
                                        EDIT
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-dj-remove">HAPUS</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: var(--dj-muted);">Belum ada kategori terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection