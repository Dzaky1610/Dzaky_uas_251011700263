@extends('layouts.app')

@section('title', $profil['nama'].' - Portfolio UMKM Produk')

@section('content')



    {{-- ================= PROJECTS / DATA ================= --}}
    <section class="section" id="projects">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Data Produk UMKM</h2>
                <p class="section-sub mb-0">
                    {{ $totalProduk > 0 ? 'Produk terbaru dari '.$totalProduk.' data yang tersimpan.' : 'Belum ada data produk.' }}
                </p>
            </div>

            @if ($produks->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Data produk akan tampil di sini setelah admin menambahkannya.
                </div>
            @else
                <div class="row g-4">
                    @foreach ($produks as $produk)
                        <div class="col-sm-6 col-lg-4">
                            <div class="card-soft">
                                <div class="product-thumb">
                                    @if ($produk->gambar_url)
                                        <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
                                    @else
                                        <i class="bi bi-image"></i>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <span class="badge-soft small">{{ $produk->kategori }}</span>
                                    <h5 class="fw-bold mt-3 mb-1">{{ $produk->nama_produk }}</h5>
                                    <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 80) }}</p>
                                    <div class="price-tag">{{ $produk->harga_rupiah }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
