@extends('layouts.admin')

@section('title', ($category->exists ? 'Edit Kategori' : 'Tambah Kategori') . ' — DÉ JOUWÉ Admin')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="mb-4">
                <a href="{{ route('admin.categories.index') }}" class="dj-product-link">&larr; KEMBALI KE DAFTAR KATEGORI</a>
            </div>

            <div class="dj-admin-card p-4 p-md-5">
                <p class="dj-eyebrow mb-1">FORM KATEGORI</p>
                <h1 class="font-serif-editorial fs-2 mb-4">
                    {{ $category->exists ? 'Edit Kategori: ' . $category->name : 'Tambah Kategori Baru' }}
                </h1>

                <form action="{{ $category->exists ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST">
                    @csrf
                    @if ($category->exists)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="dj-eyebrow d-block mb-2">NAMA KATEGORI *</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $category->name) }}"
                               class="form-control dj-input @error('name') is-invalid @enderror"
                               placeholder="Contoh: Jaket Military"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="dj-eyebrow d-block mb-2">DESKRIPSI SINGKAT</label>
                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  class="form-control dj-input @error('description') is-invalid @enderror"
                                  placeholder="Penjelasan singkat kategori...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-dj-primary">
                            {{ $category->exists ? 'SIMPAN PERUBAHAN' : 'SIMPAN KATEGORI' }}
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-dj-outline">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection