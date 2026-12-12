<div class="form-group">
    <label for="nama_kategori">Nama Kategori</label>
    <input type="text" id="nama_kategori" name="nama_kategori"
           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
           class="form-control @error('nama_kategori') is-invalid @enderror">
    @error('nama_kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>