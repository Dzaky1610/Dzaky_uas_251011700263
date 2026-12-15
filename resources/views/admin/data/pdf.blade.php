
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk UMKM</title>
    <style>
        @page { margin: 28px 30px 40px 30px; }
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 10px; color: #1f2340; }

        .header {
            border-bottom: 3px solid #7c5cf5;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0 0 3px 0;
            color: #1f2340;
        }

        .header .sub {
            color: #6b7194;
            font-size: 10px;
        }

        .meta { width: 100%; margin-bottom: 12px; }
        .meta td { padding: 2px 0; font-size: 10px; }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #7c5cf5;
            color: #fff;
            text-align: left;
            padding: 7px 6px;
            font-size: 9px;
            text-transform: uppercase;
        }

        table.data td {
            padding: 6px;
            border-bottom: 1px solid #e7e9f5;
            vertical-align: top;
        }

        table.data tr:nth-child(even) td {
            background: #f8f7ff;
        }

        .center { text-align: center; }
        .right { text-align: right; white-space: nowrap; }
        .thumb { width: 42px; height: 42px; border-radius: 4px; }

        .noimg {
            width: 42px;
            height: 42px;
            background: #e8f2ff;
            color: #4f9cf9;
            text-align: center;
            line-height: 42px;
            font-size: 8px;
        }

        .kat { color: #7c5cf5; font-weight: bold; }
        .empty { text-align: center; padding: 24px; color: #6b7194; }
        .footer { margin-top: 14px; font-size: 9px; color: #6b7194; }
        .total { margin-top: 10px; font-size: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Data Produk UMKM</h1>
        <div class="sub">
            Aplikasi CRUD UMKM Produk &middot; Tugas UAS Pemrograman Web
        </div>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 90px;">Tanggal cetak</td>
            <td>: {{ $tanggalCetak }}</td>
        </tr>
        <tr>
            <td>Total data</td>
            <td>: {{ $produks->count() }} produk</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 24px;">No</th>
                <th style="width: 50px;">Gambar</th>
                <th style="width: 52px;">ID Produk</th>
                <th>Nama Produk</th>
                <th style="width: 60px;">Kategori</th>
                <th class="right" style="width: 62px;">Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($produks as $p)

                @php
                    // Mengambil gambar dari public/uploads/produk/
                    $imgSrc = null;

                    if ($p->gambar) {
                        $file = public_path('uploads/produk/' . basename($p->gambar));

                        if (is_file($file)) {
                            $mime = mime_content_type($file) ?: 'image/jpeg';

                            $imgSrc = 'data:' . $mime . ';base64,' .
                                base64_encode(file_get_contents($file));
                        }
                    }
                @endphp

                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" class="thumb" alt="">
                        @else
                            <div class="noimg">No img</div>
                        @endif
                    </td>

                    <td>{{ $p->id_produk }}</td>

                    <td>
                        <strong>{{ $p->nama_produk }}</strong>
                    </td>

                    <td class="kat">{{ $p->kategori }}</td>

                    <td class="right">{{ $p->harga_rupiah }}</td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($p->deskripsi, 120) }}
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($produks->count() > 0)
        <div class="total">
            <strong>Total nilai harga seluruh produk:</strong>
            Rp {{ number_format($produks->sum('harga'), 0, ',', '.') }}
        </div>
    @endif

    <div class="footer">
        Dicetak otomatis dari sistem pada {{ $tanggalCetak }}.
    </div>

</body>
</html>
