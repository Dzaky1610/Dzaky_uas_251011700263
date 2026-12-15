@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
    <div class="card-clean">
        <div class="card-head">
            <h6 class="fw-bold mb-0">{{ $produk->nama_produk }}</h6>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.produk.index') }}" class="btn btn-soft">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-gradient">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
            </div>
        </div>
        <div class="card-body-pad">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="preview-box" style="width: 100%; height: 280px;">
                        @if ($produk->gambar_url)
                            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
                        @else
                            <i class="bi bi-image"></i>
                        @endif
                    </div>
                </div>
                <div class="col-lg-8">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">ID Produk</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $produk->id_produk }}</dd>

                        <dt class="col-sm-4 text-muted">Nama Produk</dt>
                        <dd class="col-sm-8">{{ $produk->nama_produk }}</dd>

                        <dt class="col-sm-4 text-muted">Kategori</dt>
                        <dd class="col-sm-8"><span class="badge-cat">{{ $produk->kategori }}</span></dd>

                        <dt class="col-sm-4 text-muted">Harga</dt>
                        <dd class="col-sm-8 fw-bold" style="color: var(--purple)">{{ $produk->harga_rupiah }}</dd>

                        <dt class="col-sm-4 text-muted">Deskripsi</dt>
                        <dd class="col-sm-8">{!! nl2br(e($produk->deskripsi)) !!}</dd>

                        <dt class="col-sm-4 text-muted">Dibuat</dt>
                        <dd class="col-sm-8">{{ $produk->created_at->translatedFormat('d F Y, H:i') }}</dd>

                        <dt class="col-sm-4 text-muted">Terakhir diubah</dt>
                        <dd class="col-sm-8">{{ $produk->updated_at->translatedFormat('d F Y, H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
