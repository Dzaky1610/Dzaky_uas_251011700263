@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card">
                <span class="stat-icon blue mb-3"><i class="bi bi-box-seam"></i></span>
                <div class="stat-value">{{ $totalProduk }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card">
                <span class="stat-icon purple mb-3"><i class="bi bi-stars"></i></span>
                <div class="stat-value">{{ $produkBaru }}</div>
                <div class="stat-label">Data Terbaru (7 hari)</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card">
                <span class="stat-icon blue mb-3"><i class="bi bi-tags"></i></span>
                <div class="stat-value">{{ $totalKategori }}</div>
                <div class="stat-label">Kategori Terpakai</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card-clean stat-card">
                <span class="stat-icon purple mb-3"><i class="bi bi-cash-coin"></i></span>
                <div class="stat-value" style="font-size: 1.3rem;">Rp {{ number_format($rataHarga, 0, ',', '.') }}</div>
                <div class="stat-label">Rata-rata Harga</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Ringkasan per kategori --}}
        <div class="col-xl-4">
            <div class="card-clean h-100">
                <div class="card-head">
                    <h6 class="fw-bold mb-0">Ringkasan per Kategori</h6>
                </div>
                <div class="card-body-pad">
                    @forelse ($perKategori as $row)
                        @php($persen = $totalProduk > 0 ? round($row->total / $totalProduk * 100) : 0)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold">{{ $row->kategori }}</span>
                                <span class="text-muted">{{ $row->total }} produk ({{ $persen }}%)</span>
                            </div>
                            <div class="progress"><div class="progress-bar" style="width: {{ $persen }}%"></div></div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada data untuk diringkas.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Tabel data terbaru --}}
        <div class="col-xl-8">
            <div class="card-clean h-100">
                <div class="card-head">
                    <h6 class="fw-bold mb-0">Produk yang Baru Dimasukkan</h6>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-soft btn-sm">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-clean">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>ID</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-end">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produkTerbaru as $p)
                                <tr>
                                    <td>
                                        @if ($p->gambar_url)
                                            <img src="{{ $p->gambar_url }}" class="thumb" alt="{{ $p->nama_produk }}">
                                        @else
                                            <span class="thumb"><i class="bi bi-image"></i></span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $p->id_produk }}</td>
                                    <td>{{ $p->nama_produk }}</td>
                                    <td><span class="badge-cat">{{ $p->kategori }}</span></td>
                                    <td class="text-end fw-semibold">{{ $p->harga_rupiah }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada data. <a href="{{ route('admin.produk.create') }}">Tambah produk pertama</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
