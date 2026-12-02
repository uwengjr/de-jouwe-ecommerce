@extends('layouts.admin')

@section('title', ($customer->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan') . ' — DÉ JOUWÉ Admin')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('admin.customers.index') }}" class="dj-product-link">&larr; KEMBALI KE DAFTAR PELANGGAN</a>
            </div>

            <div class="dj-admin-card p-4 p-md-5">
                <p class="dj-eyebrow mb-1">FORM DATA PELANGGAN</p>
                <h1 class="font-serif-editorial fs-2 mb-4">
                    {{ $customer->exists ? 'Edit Pelanggan: ' . $customer->name : 'Tambah Pelanggan Baru' }}
                </h1>

                <form action="{{ $customer->exists ? route('admin.customers.update', $customer->id) : route('admin.customers.store') }}" method="POST">
                    @csrf
                    @if ($customer->exists)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="dj-eyebrow d-block mb-2">NAMA LENGKAP *</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $customer->name) }}"
                                   class="form-control dj-input @error('name') is-invalid @enderror"
                                   placeholder="Nama pelanggan"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="dj-eyebrow d-block mb-2">EMAIL *</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $customer->email) }}"
                                   class="form-control dj-input @error('email') is-invalid @enderror"
                                   placeholder="pelanggan@email.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="dj-eyebrow d-block mb-2">NOMOR HP / WHATSAPP *</label>
                            <input type="text"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $customer->phone) }}"
                                   class="form-control dj-input @error('phone') is-invalid @enderror"
                                   placeholder="0812xxxxxxxx"
                                   required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="dj-eyebrow d-block mb-2">KOTA / KABUPATEN *</label>
                            <input type="text"
                                   id="city"
                                   name="city"
                                   value="{{ old('city', $customer->city) }}"
                                   class="form-control dj-input @error('city') is-invalid @enderror"
                                   placeholder="Bandung"
                                   required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="dj-eyebrow d-block mb-2">ALAMAT LENGKAP *</label>
                            <textarea id="address"
                                      name="address"
                                      rows="3"
                                      class="form-control dj-input @error('address') is-invalid @enderror"
                                      placeholder="Alamat lengkap pengiriman..."
                                      required>{{ old('address', $customer->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4 pt-3 border-top" style="border-color: var(--dj-stone) !important;">
                        <button type="submit" class="btn btn-dj-primary">
                            {{ $customer->exists ? 'SIMPAN PERUBAHAN' : 'SIMPAN PELANGGAN' }}
                        </button>
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-dj-outline">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection