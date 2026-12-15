@extends('layouts.app')

@section('title', $profil['nama'].' - Portfolio UMKM Produk')

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-md-7 order-2 order-md-1">
                    <span class="badge-soft"><i class="bi bi-mortarboard-fill me-1"></i> {{ $profil['prodi'] }}</span>
                    <h1 class="mt-3 mb-3">
                        Halo, saya <span class="grad-text">{{ $profil['nama'] }}</span>
                    </h1>
                    <p class="lead mb-4">{{ $profil['deskripsi'] }}</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                        <a href="#projects" class="btn btn-gradient"><i class="bi bi-grid me-1"></i> Lihat Data Produk</a>
                        <a href="#contact" class="btn btn-soft"><i class="bi bi-chat-dots me-1"></i> Hubungi Saya</a>
                    </div>
                </div>
                <div class="col-md-5 order-1 order-md-2 d-flex justify-content-center">
                    <div class="hero-photo">
                        @if (file_exists(public_path('img/profil.jpeg')))
                            <img src="{{ asset('img/profil.jpeg') }}" alt="Foto {{ $profil['nama'] }}">
                        @else
                            {{-- Cadangan jika foto belum diletakkan di public/images/profil.jpg --}}
                            <div class="initials">DR</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
