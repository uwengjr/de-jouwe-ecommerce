@extends('layouts.admin')

@section('title', ($product->exists ? 'Edit Produk' : 'Tambah Produk') . ' — DÉ JOUWÉ Admin')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="mb-4">
                <a href="{{ route('admin.products.index') }}" class="dj-product-link">&larr; KEMBALI KE DAFTAR PRODUK</a>
            </div>

            <div class="dj-admin-card p-4 p-md-5">
                <p class="dj-eyebrow mb-1">FORM ARTIKEL PRODUK</p>
                <h1 class="font-serif-editorial fs-2 mb-4">
                    {{ $product->exists ? 'Edit Produk: ' . $product->name : 'Tambah Produk Baru' }}
                </h1>

                <form action="{{ $product->exists ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @if ($product->exists)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="dj-eyebrow d-block mb-2">NAMA ARTIKEL PRODUK *</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $product->name) }}"
                                   class="form-control dj-input @error('name') is-invalid @enderror"
                                   placeholder="Contoh: M-65 Military Field Jacket — Army Green"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="category_id" class="dj-eyebrow d-block mb-2">KATEGORI *</label>
                            <select id="category_id"
                                    name="category_id"
                                    class="form-select dj-input @error('category_id') is-invalid @enderror"
                                    required>
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="dj-eyebrow d-block mb-2">HARGA (RP) *</label>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   value="{{ old('price', $product->price) }}"
                                   class="form-control dj-input @error('price') is-invalid @enderror"
                                   placeholder="415000"
                                   min="1000"
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="stock" class="dj-eyebrow d-block mb-2">STOK (PCS) *</label>
                            <input type="number"
                                   id="stock"
                                   name="stock"
                                   value="{{ old('stock', $product->stock) }}"
                                   class="form-control dj-input @error('stock') is-invalid @enderror"
                                   min="0"
                                   required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="tag" class="dj-eyebrow d-block mb-2">LABEL BADGE (OPSIONAL)</label>
                            <input type="text"
                                   id="tag"
                                   name="tag"
                                   value="{{ old('tag', $product->tag) }}"
                                   class="form-control dj-input @error('tag') is-invalid @enderror"
                                   placeholder="SIGNATURE / NEW DROP">
                            @error('tag')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="sizes" class="dj-eyebrow d-block mb-2">PILIHAN UKURAN (PISAHKAN KOMA) *</label>
                            <input type="text"
                                   id="sizes"
                                   name="sizes"
                                   value="{{ old('sizes', $product->sizes) }}"
                                   class="form-control dj-input @error('sizes') is-invalid @enderror"
                                   placeholder="S,M,L,XL atau 28,30,32,34"
                                   required>
                            @error('sizes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="material" class="dj-eyebrow d-block mb-2">MATERIAL BAHAN</label>
                            <input type="text"
                                   id="material"
                                   name="material"
                                   value="{{ old('material', $product->material) }}"
                                   class="form-control dj-input @error('material') is-invalid @enderror"
                                   placeholder="Contoh: 100% Cotton Ripstop 240 GSM">
                            @error('material')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="dj-eyebrow d-block mb-2">DESKRIPSI PRODUK</label>
                            <textarea id="description"
                                      name="description"
                                      rows="3"
                                      class="form-control dj-input @error('description') is-invalid @enderror"
                                      placeholder="Detail potongan, saku, dan karakter bahan...">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label for="image" class="dj-eyebrow d-block mb-2">UPLOAD FOTO PRODUK (JPG / PNG / WEBP, MAKS. 2MB)</label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="form-control dj-input @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small style="color: var(--dj-muted);">
                                {{ $product->exists ? 'Biarkan kosong jika tidak ingin mengganti foto saat ini.' : 'Foto akan disimpan otomatis ke folder public/images/products.' }}
                            </small>
                        </div>

                        @if ($product->exists)
                            <div class="col-md-4">
                                <label class="dj-eyebrow d-block mb-2">FOTO SAAT INI</label>
                                <div style="width: 90px; height: 115px; border: 1px solid var(--dj-stone); overflow: hidden;">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </div>
                        @endif

                        <div class="col-12 pt-2">
                            <div class="form-check">
                                <input type="checkbox"
                                       class="form-check-input rounded-0"
                                       id="is_featured"
                                       name="is_featured"
                                       value="1"
                                       {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="is_featured" style="font-size: 0.85rem;">
                                    Tampilkan produk ini di bagian "Koleksi Pilihan" Homepage
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4 pt-3 border-top" style="border-color: var(--dj-stone) !important;">
                        <button type="submit" class="btn btn-dj-primary">
                            {{ $product->exists ? 'SIMPAN PERUBAHAN' : 'SIMPAN PRODUK' }}
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-dj-outline">BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection