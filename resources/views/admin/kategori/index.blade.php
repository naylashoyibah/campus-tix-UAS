@extends('layout.admin')

@section('title', 'Data Kategori')

@section('content')
    @include('admin._alert')

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="card">
        <div class="card-header bg-white py-3 border-bottom">
            <h3 class="card-title fs-6 fw-semibold mb-0">Daftar Kategori Event</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 70px;" class="text-center">No</th>
                        <th>Nama Kategori</th>
                        <th style="width: 160px;" class="text-center">Jumlah Event</th>
                        <th style="width: 190px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td class="text-center text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $item->nama_kategori }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-light border px-2 py-1">
                                    {{ $item->event_count ?? $item->events_count ?? 0 }} Event
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus kategori ini? Event terkait bisa ikut terhapus jika cascade aktif.')">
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
                            <td colspan="4" class="text-center text-muted py-4">Belum ada kategori event.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection