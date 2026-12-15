{{--
    Form bersama untuk tambah & edit.
    Variabel: $action, $method (POST/PUT), $kategoriList, $produk (opsional), $kodeBaru (opsional)
--}}
@php($isEdit = isset($produk))

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-4">
        {{-- Kolom kiri: gambar --}}
        <div class="col-lg-4">
            <label class="form-label">Gambar Produk {!! $isEdit ? '' : '<span class="text-danger">*</span>' !!}</label>
            <div class="preview-box mb-3" id="previewBox">
                @if ($isEdit && $produk->gambar_url)
                    <img src="{{ $produk->gambar_url }}" alt="Gambar saat ini" id="previewImg">
                @else
                    <i class="bi bi-image" id="previewIcon"></i>
                @endif
            </div>
            <input type="file" name="gambar" id="gambar" accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">
                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                {{ $isEdit ? 'Kosongkan jika tidak ingin mengganti gambar.' : '' }}
            </div>
        </div>

        {{-- Kolom kanan: data --}}
        <div class="col-lg-8">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="id_produk" class="form-label">ID Produk <span class="text-danger">*</span></label>
                    <input type="text" id="id_produk" name="id_produk" maxlength="20"
                           class="form-control @error('id_produk') is-invalid @enderror"
                           value="{{ old('id_produk', $isEdit ? $produk->id_produk : ($kodeBaru ?? '')) }}"
                           placeholder="Contoh: PRD-001">
                    @error('id_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $isEdit ? $produk->kategori : '') === $kat)>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" id="nama_produk" name="nama_produk" maxlength="150"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk', $isEdit ? $produk->nama_produk : '') }}"
                           placeholder="Masukkan nama produk">
                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text fw-semibold">Rp</span>
                        <input type="number" id="harga" name="harga" min="0" step="1"
                               class="form-control @error('harga') is-invalid @enderror"
                               value="{{ old('harga', $isEdit ? $produk->harga : '') }}"
                               placeholder="0">
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="2000"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Jelaskan produk secara singkat">{{ old('deskripsi', $isEdit ? $produk->deskripsi : '') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">
    <div class="d-flex gap-2 justify-content-end flex-wrap">
        <a href="{{ route('admin.produk.index') }}" class="btn btn-soft">
            <i class="bi bi-x-lg me-1"></i> Batal
        </a>
        <button type="submit" class="btn btn-gradient">
            <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
        </button>
    </div>
</form>

@push('scripts')
    <script>
        // Pratinjau gambar yang dipilih
        document.getElementById('gambar').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const box = document.getElementById('previewBox');
            const url = URL.createObjectURL(file);
            box.innerHTML = '<img src="' + url + '" alt="Pratinjau" style="width:100%;height:100%;object-fit:cover;">';
        });
    </script>
@endpush
