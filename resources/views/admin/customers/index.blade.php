@extends('layouts.admin')

@section('title', 'Kelola Pelanggan — DÉ JOUWÉ Admin')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 pb-3 border-bottom" style="border-color: var(--dj-stone) !important;">
        <div>
            <p class="dj-eyebrow mb-1">CRUD TABEL 3 — CUSTOMERS</p>
            <h1 class="font-serif-editorial fs-2 mb-0">Manajemen Data Pelanggan</h1>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.customers.create') }}" class="btn btn-dj-primary">+ TAMBAH PELANGGAN</a>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="dj-admin-card mb-4">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control dj-input"
                       placeholder="Cari nama pelanggan, email, atau kota...">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dj-primary w-100">CARI</button>
                @if (request('q'))
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-dj-outline">RESET</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="dj-admin-card">
        <div class="table-responsive">
            <table class="table dj-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;">NO</th>
                        <th>NAMA PELANGGAN</th>
                        <th>KONTAK</th>
                        <th>KOTA &amp; ALAMAT</th>
                        <th class="text-center">RIWAYAT ORDER</th>
                        <th class="text-end" style="width: 190px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $index => $customer)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $customer->name }}</td>
                            <td>
                                <div style="font-size: 0.84rem;">{{ $customer->email }}</div>
                                <small style="color: var(--dj-muted);">{{ $customer->phone }}</small>
                            </td>
                            <td style="max-width: 280px;">
                                <div class="fw-semibold" style="font-size: 0.82rem;">{{ $customer->city }}</div>
                                <small style="color: var(--dj-muted);">{{ $customer->address }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-0" style="background-color: var(--dj-stone-light); color: var(--dj-black); border: 1px solid var(--dj-stone);">
                                    {{ $customer->orders_count }} pesanan
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-dj-outline px-3 py-1" style="font-size: 0.66rem;">
                                        EDIT
                                    </a>
                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Hapus data pelanggan {{ $customer->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-dj-remove">HAPUS</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: var(--dj-muted);">Belum ada data pelanggan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection