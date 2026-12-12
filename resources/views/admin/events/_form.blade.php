<div class="row">
    <div class="col-md-6 form-group">
        <label for="judul">Judul Event</label>
        <input type="text" id="judul" name="judul"
               value="{{ old('judul', $event->judul) }}"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="kategori_event_id">Kategori Event</label>
        <select id="kategori_event_id" name="kategori_event_id"
                class="form-control @error('kategori_event_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_event_id', $event->kategori_event_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_event_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="penyelenggara">Penyelenggara</label>
        <input type="text" id="penyelenggara" name="penyelenggara"
               value="{{ old('penyelenggara', $event->penyelenggara) }}"
               class="form-control @error('penyelenggara') is-invalid @enderror">
        @error('penyelenggara')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="lokasi">Lokasi</label>
        <input type="text" id="lokasi" name="lokasi"
               value="{{ old('lokasi', $event->lokasi) }}"
               class="form-control @error('lokasi') is-invalid @enderror">
        @error('lokasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="tanggal_event">Tanggal Event</label>
        <input type="date" id="tanggal_event" name="tanggal_event"
               value="{{ old('tanggal_event', $event->tanggal_event) }}"
               class="form-control @error('tanggal_event') is-invalid @enderror">
        @error('tanggal_event')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="harga_tiket">Harga Tiket (Rp)</label>
        <input type="number" id="harga_tiket" name="harga_tiket" min="0"
               value="{{ old('harga_tiket', $event->harga_tiket) }}"
               class="form-control @error('harga_tiket') is-invalid @enderror">
        @error('harga_tiket')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="kuota">Kuota</label>
        <input type="number" id="kuota" name="kuota" min="0"
               value="{{ old('kuota', $event->kuota) }}"
               class="form-control @error('kuota') is-invalid @enderror">
        @error('kuota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12 form-group">
        <label for="poster">Poster Event</label>
        <input type="file" id="poster" name="poster" accept="image/*"
               class="form-control @error('poster') is-invalid @enderror">
        @error('poster')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (!empty($event->poster))
            @php
                if (\Illuminate\Support\Str::startsWith($event->poster, ['http://', 'https://'])) {
                    $previewUrl = $event->poster;
                } elseif (\Illuminate\Support\Str::startsWith($event->poster, 'assetsUser/')) {
                    $previewUrl = asset($event->poster);
                } else {
                    $previewUrl = asset('storage/' . ltrim($event->poster, '/'));
                }
            @endphp
            <div class="mt-2">
                <small class="text-muted d-block mb-1">Poster saat ini:</small>
                <img src="{{ $previewUrl }}" alt="Poster {{ $event->judul }}"
                     style="max-height: 160px; object-fit: cover;" class="img-thumbnail">
            </div>
        @endif
    </div>
</div>