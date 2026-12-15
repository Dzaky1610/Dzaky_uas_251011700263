@extends('layouts.admin')

@section('title', 'Tambah Data')
@section('page-title', 'Tambah Data Produk')

@section('content')
    <div class="card-clean">
        <div class="card-head">
            <h6 class="fw-bold mb-0">Form Tambah Produk UMKM</h6>
        </div>
        <div class="card-body-pad">
            @include('admin.data._form', [
                'action' => route('admin.produk.store'),
                'kategoriList' => $kategoriList,
                'kodeBaru' => $kodeBaru,
            ])
        </div>
    </div>
@endsection
