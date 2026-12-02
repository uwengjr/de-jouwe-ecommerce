@extends('layouts.app')

@section('title', 'DÉ JOUWÉ — Fondasi Layout')

@section('content')
<div class="container py-5 my-5 text-center">
    <p class="text-uppercase small fw-semibold text-olive mb-2" style="letter-spacing: 0.2em;">
        TAHAP 1 — FONDASI LAYOUT
    </p>
    <h1 class="font-serif-editorial display-5 fw-semibold mb-3">
        Struktur Dasar Dé Jouwé Siap
    </h1>
    <p class="mx-auto mb-4" style="max-width: 520px; color: #6E6F6A;">
        Area ini adalah wadah konten utama (<code>@yield('content')</code>). Bagian atas menampilkan Announcement Bar &amp; Navbar, sedangkan bagian bawah menampilkan Footer editorial.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="#" class="btn btn-dj-primary">TOMBOL UTAMA (OLIVE)</a>
        <a href="#" class="btn btn-dj-outline">TOMBOL SEKUNDER</a>
    </div>
</div>
@endsection