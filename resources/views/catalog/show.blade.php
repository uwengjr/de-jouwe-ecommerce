@extends('layouts.app')

@section('title', $product->name . ' — DÉ JOUWÉ')

@section('content')

    @php
        $isDenim = \Illuminate\Support\Str::contains(strtolower($product->category->slug), 'denim');
    @endphp

    <section class="py-5">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb dj-breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">HOME</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}">CATALOG</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}">
                            {{ strtoupper($product->category->name) }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ strtoupper($product->name) }}</li>
                </ol>
            </nav>

            @if (session('error'))
                <div class="alert rounded-0 mb-4" style="background-color: #F8EAE8; border: 1px solid #B84A39; color: #7A271A;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Product Main Detail -->
            <div class="row gy-5 align-items-start">
                <!-- Left Image -->
                <div class="col-lg-6">
                    <div class="dj-detail-image">
                        @if ($product->tag)
                            <span class="dj-product-badge">{{ $product->tag }}</span>
                        @endif
                        <img src="{{ $product->image_url }}"
                             alt="{{ $product->name }}"
                             onerror="this.style.display='none'">
                    </div>
                </div>

                <!-- Right Product Information -->
                <div class="col-lg-6 ps-lg-5">
                    <p class="dj-eyebrow">{{ $product->category->name }}</p>
                    <h1 class="dj-detail-title">{{ $product->name }}</h1>
                    <div class="dj-detail-price">
                        {{ format_price($product->price) }}
                    </div>

                    <p class="dj-detail-desc">
                        {{ $product->description }}
                    </p>

                    <!-- Specifications Table -->
                    <div class="dj-spec-box mb-4">
                        <div class="dj-spec-row">
                            <span class="dj-spec-label">MATERIAL</span>
                            <span class="dj-spec-value">{{ $product->material ?? 'Katun Pilihan' }}</span>
                        </div>
                        <div class="dj-spec-row">
                            <span class="dj-spec-label">KETERSEDIAAN</span>
                            <span class="dj-spec-value">
                                {{ $product->stock > 0 ? $product->stock . ' pcs tersedia' : 'Stok habis' }}
                            </span>
                        </div>
                        <div class="dj-spec-row">
                            <span class="dj-spec-label">PRODUKSI</span>
                            <span class="dj-spec-value">Bandung, Indonesia</span>
                        </div>
                    </div>

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="dj-eyebrow mb-0">PILIH UKURAN</label>
                                <button type="button"
                                        class="btn-dj-size-guide"
                                        data-bs-toggle="modal"
                                        data-bs-target="#sizeGuideModal">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M21.3 8.7L8.7 21.3c-1 1-2.5 1-3.4 0l-2.6-2.6c-1-1-1-2.5 0-3.4L15.3 2.7c1-1 2.5-1 3.4 0l2.6 2.6c1 1 1 2.5 0 3.4Z"></path>
                                        <path d="m7.5 10.5 2 2"></path>
                                        <path d="m10.5 7.5 2 2"></path>
                                        <path d="m13.5 4.5 2 2"></path>
                                        <path d="m4.5 13.5 2 2"></path>
                                    </svg>
                                    <span>PANDUAN UKURAN</span>
                                </button>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($product->size_list as $index => $size)
                                    <input type="radio"
                                           class="btn-check"
                                           name="size"
                                           id="size-{{ $size }}"
                                           value="{{ $size }}"
                                           {{ old('size', $index === 0 ? $size : '') === $size ? 'checked' : '' }}>
                                    <label class="dj-size-option" for="size-{{ $size }}">{{ $size }}</label>
                                @endforeach
                            </div>
                            @error('size')
                                <div class="text-danger mt-1" style="font-size: 0.78rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 align-items-end mb-4">
                            <div class="col-4 col-sm-3">
                                <label for="quantity" class="dj-eyebrow d-block mb-2">JUMLAH</label>
                                <input type="number"
                                       id="quantity"
                                       name="quantity"
                                       value="{{ old('quantity', 1) }}"
                                       min="1"
                                       max="{{ max(1, $product->stock) }}"
                                       class="form-control dj-input text-center">
                            </div>
                            <div class="col-8 col-sm-9">
                                <button type="submit"
                                        class="btn btn-dj-primary w-100"
                                        {{ $product->stock < 1 ? 'disabled' : '' }}>
                                    {{ $product->stock > 0 ? 'TAMBAH KE KERANJANG' : 'STOK HABIS' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if ($relatedProducts->isNotEmpty())
        <section class="dj-section border-top" style="border-color: var(--dj-stone) !important;">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <p class="dj-eyebrow">KOLEKSI SERUPA</p>
                        <h2 class="dj-section-heading mb-0">Lainnya di Kategori {{ $product->category->name }}</h2>
                    </div>
                    <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="dj-product-link">
                        LIHAT SEMUA &rarr;
                    </a>
                </div>

                <div class="row g-4">
                    @foreach ($relatedProducts as $related)
                        <div class="col-6 col-md-4">
                            <div class="dj-product-card">
                                <a href="{{ route('catalog.show', $related->slug) }}" class="d-block">
                                    <div class="dj-product-thumb">
                                        @if ($related->tag)
                                            <span class="dj-product-badge">{{ $related->tag }}</span>
                                        @endif
                                        <img src="{{ $related->image_url }}"
                                             alt="{{ $related->name }}"
                                             onerror="this.style.display='none'">
                                    </div>
                                </a>
                                <div class="dj-product-category">{{ $related->category->name }}</div>
                                <h3 class="dj-product-title">
                                    <a href="{{ route('catalog.show', $related->slug) }}">{{ $related->name }}</a>
                                </h3>
                                <div class="dj-product-price">
                                    {{ format_price($related->price) }}
                                </div>
                                <a href="{{ route('catalog.show', $related->slug) }}" class="dj-product-link">
                                    LIHAT DETAIL &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Size Guide Modal -->
    <div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-labelledby="sizeGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content dj-modal-content">
                <div class="modal-header dj-modal-header">
                    <div>
                        <p class="dj-eyebrow mb-1">DÉ JOUWÉ FIT REFERENCE</p>
                        <h5 class="font-serif-editorial fs-3 mb-0" id="sizeGuideModalLabel">Panduan Ukuran (Size Chart)</h5>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Category Tabs -->
                    <ul class="nav nav-tabs dj-modal-tabs mb-4" id="sizeGuideTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ !$isDenim ? 'active' : '' }}"
                                    id="jacket-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#jacket-pane"
                                    type="button"
                                    role="tab">
                                JAKET &amp; OUTERWEAR (CM)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $isDenim ? 'active' : '' }}"
                                    id="denim-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#denim-pane"
                                    type="button"
                                    role="tab">
                                CELANA DENIM (CM)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="sizeGuideTabContent">
                        <!-- Tab 1: Jacket Size Chart -->
                        <div class="tab-pane fade {{ !$isDenim ? 'show active' : '' }}" id="jacket-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table dj-size-table text-center align-middle mb-3">
                                    <thead>
                                        <tr>
                                            <th class="text-start">SIZE</th>
                                            <th>LEBAR DADA (CHEST)</th>
                                            <th>PANJANG BADAN (LENGTH)</th>
                                            <th>PANJANG LENGAN (SLEEVE)</th>
                                            <th>LEBAR BAHU (SHOULDER)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-start fw-bold">S</td>
                                            <td>54 cm</td>
                                            <td>66 cm</td>
                                            <td>59 cm</td>
                                            <td>46 cm</td>
                                        </tr>
                                        <tr>
                                            <td class="text-start fw-bold">M</td>
                                            <td>56 cm</td>
                                            <td>68 cm</td>
                                            <td>61 cm</td>
                                            <td>48 cm</td>
                                        </tr>
                                        <tr>
                                            <td class="text-start fw-bold">L</td>
                                            <td>59 cm</td>
                                            <td>71 cm</td>
                                            <td>63 cm</td>
                                            <td>50 cm</td>
                                        </tr>
                                        <tr>
                                            <td class="text-start fw-bold">XL</td>
                                            <td>62 cm</td>
                                            <td>73 cm</td>
                                            <td>65 cm</td>
                                            <td>52 cm</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="mb-0" style="font-size: 0.78rem; color: var(--dj-muted);">
- Potongan <strong>Regular Utilitarian Fit</strong> (nyaman dipakai melapisi kaos maupun kemeja).
                            </p>
                        </div>

                        <!-- Tab 2: Denim Size Chart -->
                        <div class="tab-pane fade {{ $isDenim ? 'show active' : '' }}" id="denim-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table dj-size-table text-center align-middle mb-3">
                                    <thead>
                                        <tr>
                                            <th class="text-start">SIZE</th>
                                            <th>LINGKAR PINGGANG (WAIST)</th>
                                            <th>LINGKAR PAHA (THIGH)</th>
                                            <th>PANJANG CELANA (INSEAM)</th>
                                            <th>LEBAR KAKI (LEG OPENING)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-start fw-bold">28</td>
                                            <td>76 cm</td>
                                            <td>58 cm</td>
                                            <td>100 cm</td>
                                            <td>19 cm</td>
                                        </tr>
                                        <tr>
                                            <td class="text-start fw-bold">30</td>
                                            <td>80 cm</td>
                                            <td>60 cm</td>
                                            <td>102 cm</td>
                                            <td>20 cm</td>
                                        </tr>
                                        <tr>
                                            <td class="text-start fw-bold">32</td>
                                            <td>85 cm</td>
                                            <td>63 cm</td>
                                            <td>103 cm</td>
                                            <td>21 cm</td>
                                        </tr>
                                        <tr>
                                            <td class="text-start fw-bold">34</td>
                                            <td>90 cm</td>
                                            <td>66 cm</td>
                                            <td>104 cm</td>
                                            <td>22 cm</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="mb-0" style="font-size: 0.78rem; color: var(--dj-muted);">
- Untuk bahan <strong>Raw Indigo Selvedge Denim</strong>, disarankan memilih ukuran sesuai lingkar pinggang aktual karena kain akan menyesuaikan bentuk tubuh setelah beberapa kali pemakaian.
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top" style="border-color: var(--dj-stone) !important; font-size: 0.76rem; color: var(--dj-muted);">
                        Catatan: Toleransi selisih ukuran &plusmn;1–2 cm dapat terjadi pada proses penjahitan dan pencucian kain lokal.
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection