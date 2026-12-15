@extends('layouts.admin')

@section('title', 'Edit Data')
@section('page-title', 'Edit Data Produk')

@section('content')
    <div class="card-clean">
        <div class="card-head">
            <h6 class="fw-bold mb-0">Form Edit Produk: {{ $produk->nama_produk }}</h6>
        </div>
        <div class="card-body-pad">
            @include('admin.data._form', [
                'action' => route('admin.produk.update', $produk),
                'kategoriList' => $kategoriList,
                'produk' => $produk,
            ])
        </div>
    </div>
@endsection
