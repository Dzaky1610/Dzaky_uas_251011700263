<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /** Data contoh (tanpa gambar) agar dashboard tidak kosong saat pertama dijalankan. */
    public function run(): void
    {
        $data = [
         ['PRD-001', 'Risol Mayo', 'Makanan', 3000, 'Risol mayo dengan isian sosis dan mayones, cocok untuk camilan.'],
        ];

        foreach ($data as [$kode, $nama, $kategori, $harga, $deskripsi]) {
            Produk::updateOrCreate(
                ['id_produk' => $kode],
                [
                    'nama_produk' => $nama,
                    'kategori' => $kategori,
                    'harga' => $harga,
                    'deskripsi' => $deskripsi,
                ]
            );
        }
    }
}
