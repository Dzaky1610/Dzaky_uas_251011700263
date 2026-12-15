<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    /** Folder tujuan upload, relatif terhadap public/. */
    private const FOLDER_GAMBAR = 'uploads/produk';

    /** READ: daftar semua produk (DataTables di sisi view). */
    public function index()
    {
        $produks = Produk::orderBy('id_produk')->get();

        return view('admin.data.index', compact('produks'));
    }

    /** CREATE: tampilkan form tambah. */
    public function create()
    {
        return view('admin.data.create', [
            'kodeBaru' => Produk::nextKode(),
            'kategoriList' => Produk::KATEGORI,
        ]);
    }

    /** CREATE: simpan data baru. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        $data['gambar'] = $this->simpanGambar($request->file('gambar'));

        Produk::create($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk "'.$data['nama_produk'].'" berhasil ditambahkan.');
    }

    /** READ: detail satu produk. */
    public function show(Produk $produk)
    {
        return view('admin.data.show', compact('produk'));
    }

    /** UPDATE: tampilkan form edit. */
    public function edit(Produk $produk)
    {
        return view('admin.data.edit', [
            'produk' => $produk,
            'kategoriList' => Produk::KATEGORI,
        ]);
    }

    /** UPDATE: simpan perubahan. */
    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $data = $request->validate(
            $this->rules($produk),
            $this->messages(),
            $this->attributes()
        );

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama, lalu simpan gambar baru
            $this->hapusGambar($produk->gambar);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            // Tidak upload gambar baru: pertahankan gambar lama
            unset($data['gambar']);
        }

        $produk->update($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk "'.$produk->nama_produk.'" berhasil diperbarui.');
    }

    /** DELETE: hapus produk beserta file gambarnya. */
    public function destroy(Produk $produk): RedirectResponse
    {
        $nama = $produk->nama_produk;

        $this->hapusGambar($produk->gambar);

        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk "'.$nama.'" berhasil dihapus.');
    }

    /** Export seluruh data ke PDF (DomPDF, A4). */
    public function exportPdf()
    {
        // Gambar di-embed ke PDF, beri ruang memori & waktu yang cukup
        @ini_set('memory_limit', '512M');
        @set_time_limit(120);

        $produks = Produk::orderBy('id_produk')->get();

        $pdf = Pdf::loadView('admin.data.pdf', [
            'produks' => $produks,
            'tanggalCetak' => now()->translatedFormat('d F Y, H:i').' WIB',
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-produk-umkm.pdf');
    }

    /**
     * Simpan gambar langsung ke public/uploads/produk.
     * Mengembalikan path relatif (mis. "uploads/produk/abc123.jpg") untuk disimpan di DB.
     */
    private function simpanGambar(UploadedFile $file): string
    {
        $tujuan = public_path(self::FOLDER_GAMBAR);

        if (! is_dir($tujuan)) {
            mkdir($tujuan, 0755, true);
        }

        $nama = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
        $file->move($tujuan, $nama);

        return self::FOLDER_GAMBAR.'/'.$nama;
    }

    /** Hapus file gambar dari public/ jika ada. */
    private function hapusGambar(?string $path): void
    {
        if (! $path) {
            return;
        }

        $lengkap = public_path($path);

        if (is_file($lengkap)) {
            @unlink($lengkap);
        }
    }

    private function rules(?Produk $produk = null): array
    {
        return [
            'id_produk' => [
                'required', 'string', 'max:20',
                Rule::unique('produks', 'id_produk')->ignore($produk?->id),
            ],
            // Wajib saat tambah, opsional saat edit
            'gambar' => [
                $produk ? 'nullable' : 'required',
                'image', 'mimes:jpg,jpeg,png,webp', 'max:2048',
            ],
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Produk::KATEGORI)],
            'harga' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'deskripsi' => ['required', 'string', 'max:2000'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal 2 MB.',
            'max.numeric' => ':attribute terlalu besar.',
            'unique' => ':attribute sudah digunakan, gunakan kode lain.',
            'in' => ':attribute yang dipilih tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
        ];
    }

    private function attributes(): array
    {
        return [
            'id_produk' => 'ID produk',
            'gambar' => 'Gambar',
            'nama_produk' => 'Nama produk',
            'kategori' => 'Kategori',
            'harga' => 'Harga',
            'deskripsi' => 'Deskripsi',
        ];
    }
}
