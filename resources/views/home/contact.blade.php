@extends('layouts.app')

@section('title', $profil['nama'].' - Portfolio UMKM Produk')

@section('content')

    {{-- ================= CONTACT ================= --}}
    <section class="section section-alt" id="contact">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Kontak</h2>
                <p class="section-sub mb-0">Terbuka untuk diskusi seputar teknologi, web, dan konten.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="card-soft p-4 text-center">
                        <span class="contact-icon"><i class="bi bi-envelope-fill"></i></span>
                        <h6 class="fw-bold">Email</h6>
                        <p class="text-muted mb-0">{{ $profil['email'] }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-soft p-4 text-center">
                        <span class="contact-icon"><i class="bi bi-instagram"></i></span>
                        <h6 class="fw-bold">Instagram</h6>
                        <p class="text-muted mb-0">{{ $profil['instagram'] }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-soft p-4 text-center">
                        <span class="contact-icon"><i class="bi bi-tiktok"></i></span>
                        <h6 class="fw-bold">TikTok</h6>
                        <p class="text-muted mb-0">{{ $profil['tiktok'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
