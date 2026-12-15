<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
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

        $data['gambar'] = $request->file('gambar')->store('produk', 'public');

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
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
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

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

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
