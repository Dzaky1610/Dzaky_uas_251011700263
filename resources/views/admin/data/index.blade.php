@extends('layouts.admin')

@section('title', 'Data Produk UMKM')
@section('page-title', 'Data Produk UMKM')

@push('styles')
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    <div class="card-clean">
        <div class="card-head">
            <div>
                <h6 class="fw-bold mb-0">Daftar Produk</h6>
                <small class="text-muted">{{ $produks->count() }} data tersimpan</small>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.produk.pdf') }}" target="_blank" class="btn btn-soft">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('admin.produk.create') }}" class="btn btn-gradient">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="card-body-pad">
            <div class="table-responsive">
                <table id="tabelProduk" class="table table-clean align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>ID Produk</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $p)
                            <tr>
                                <td></td>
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
                                <td data-order="{{ $p->harga }}" class="fw-semibold text-nowrap">{{ $p->harga_rupiah }}</td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('admin.produk.show', $p) }}" class="btn-icon view" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.produk.edit', $p) }}" class="btn-icon edit" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn-icon del btn-hapus" title="Hapus"
                                            data-url="{{ route('admin.produk.destroy', $p) }}"
                                            data-nama="{{ $p->nama_produk }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formHapus" class="modal-content" style="border-radius: 18px; border: 0;">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center p-4">
                    <span class="stat-icon mx-auto mb-3" style="background:#ffe6e9;color:#dc3545;width:64px;height:64px;font-size:1.8rem;">
                        <i class="bi bi-trash3"></i>
                    </span>
                    <h5 class="fw-bold">Hapus produk ini?</h5>
                    <p class="text-muted mb-4">
                        Produk <strong id="namaHapus"></strong> akan dihapus permanen dan tidak bisa dikembalikan.
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" style="border-radius: 12px; font-weight: 600;">
                            Ya, Hapus
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function () {
            const tabel = new DataTable('#tabelProduk', {
                order: [[2, 'asc']],
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                columnDefs: [
                    { targets: [0, 1, 6], orderable: false, searchable: false },
                ],
                language: {
                    search: 'Cari:',
                    searchPlaceholder: 'Cari produk...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(disaring dari _MAX_ data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data produk',
                    paginate: { first: '«', last: '»', next: '›', previous: '‹' },
                },
            });

            // Nomor urut otomatis mengikuti urutan & halaman yang tampil
            tabel.on('draw.dt', function () {
                const start = tabel.page.info().start;
                tabel.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                    cell.innerHTML = start + i + 1;
                });
            }).draw();

            // Konfirmasi hapus lewat modal Bootstrap (event delegation agar jalan di semua halaman tabel)
            const modal = new bootstrap.Modal(document.getElementById('modalHapus'));
            $('#tabelProduk').on('click', '.btn-hapus', function () {
                $('#formHapus').attr('action', $(this).data('url'));
                $('#namaHapus').text($(this).data('nama'));
                modal.show();
            });
        });
    </script>
@endpush
