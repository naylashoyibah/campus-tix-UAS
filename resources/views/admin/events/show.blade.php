@extends('layout.admin')

@section('title', 'Detail Event')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $event->judul }}</h3>
        </div>
        <div class="card-body">
            @if ($event->poster)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $event->poster) }}"
                         alt="Poster {{ $event->judul }}"
                         class="img-thumbnail"
                         style="max-height: 240px;">
                </div>
            @endif

            <table class="table table-borderless" style="max-width: 600px;">
                <tr>
                    <th style="width: 180px;">Kategori</th>
                    <td>{{ $event->kategori->nama_kategori ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Penyelenggara</th>
                    <td>{{ $event->penyelenggara }}</td>
                </tr>
                <tr>
                    <th>Lokasi</th>
                    <td>{{ $event->lokasi }}</td>
                </tr>
                <tr>
                    <th>Tanggal Event</th>
                    <td>{{ $event->tanggal_event }}</td>
                </tr>
                <tr>
                    <th>Harga Tiket</th>
                    <td>Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Kuota</th>
                    <td>{{ $event->kuota }}</td>
                </tr>
            </table>

            <div class="mt-3">
                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection