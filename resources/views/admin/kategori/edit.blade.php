@extends('layout.admin')

@section('title', 'Ubah Kategori')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Ubah Kategori Event</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.kategori._form')

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection