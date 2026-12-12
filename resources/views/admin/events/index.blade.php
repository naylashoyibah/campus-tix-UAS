@extends('layout.admin')

@section('title', 'Data Event')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <form action="{{ route('admin.events.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   class="form-control" placeholder="Cari judul event...">
            <button type="submit" class="btn btn-primary text-nowrap">
                <i class="bi bi-search me-1"></i> Cari
            </button>
        </form>

        <a href="{{ route('admin.events.create') }}" class="btn btn-primary text-nowrap">
            <i class="bi bi-plus-lg me-1"></i> Tambah Event
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Event</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Penyelenggara</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Harga Tiket</th>
                        <th class="text-center">Kuota</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $item)
                        <tr>
                            <td class="text-center text-muted">{{ $events->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $item->judul }}</td>
                            <td>
                                <span class="badge-category">
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $item->penyelenggara }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->tanggal_event }}</td>
                            <td class="fw-medium">Rp {{ number_format($item->harga_tiket, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $item->kuota }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.events.show', $item) }}" class="btn btn-info btn-sm text-white">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('admin.events.edit', $item) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data event.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($events->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $events->links() }}
            </div>
        @endif
    </div>
@endsection