<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'id_produk',
        'gambar',
        'nama_produk',
        'kategori',
        'harga',
        'deskripsi',
    ];

    /** Pilihan kategori produk UMKM (dipakai di form & validasi). */
    public const KATEGORI = [
        'Makanan',
        'Minuman',
        'Fashion',
        'Kerajinan',
        'Jasa',
        'Lainnya',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
        ];
    }

    /** URL gambar produk (null jika belum ada gambar). */
    public function getGambarUrlAttribute(): ?string
    {
  if (!$this->gambar) {
        return null;
    }

    return asset('uploads/produk/' . $this->gambar);
    }

    /** Harga dalam format Rupiah, contoh: Rp 25.000 */
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }

    /** Saran ID produk berikutnya, contoh: PRD-004 */
    public static function nextKode(): string
    {
        $angka = (int) static::max('id') + 1;

        do {
            $kode = 'PRD-'.str_pad((string) $angka, 3, '0', STR_PAD_LEFT);
            $angka++;
        } while (static::where('id_produk', $kode)->exists());

        return $kode;
    }
}
