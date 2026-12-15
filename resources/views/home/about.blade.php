@extends('layouts.app')

@section('title', $profil['nama'].' - Portfolio UMKM Produk')

@section('content')


    {{-- ================= ABOUT ================= --}}
    <section class="section section-alt" id="about">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Tentang Saya</h2>
                <p class="section-sub mb-0">Sedikit cerita tentang latar belakang dan ketertarikan saya.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card-soft p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-person-badge me-2" style="color: var(--purple)"></i>Profil</h5>
                        <p class="text-muted">{{ $profil['deskripsi'] }}</p>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><strong>Nama:</strong> {{ $profil['nama'] }}</li>
                            <li class="mb-2"><strong>NIM:</strong> {{ $profil['nim'] }}</li>
                            <li><strong>Program Studi:</strong> {{ $profil['prodi'] }}</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card-soft p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-stars me-2" style="color: var(--blue)"></i>Minat &amp; Fokus</h5>
                        <div class="mb-3">
                            @foreach ($profil['minat'] as $minat)
                                <span class="interest-chip">{{ $minat }}</span>
                            @endforeach
                        </div>
                        <p class="text-muted mb-0">
                            Website ini adalah aplikasi CRUD data UMKM produk yang dibuat dengan Laravel, MySQL,
                            dan Bootstrap 5 sebagai tugas UAS Pemrograman Web.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
