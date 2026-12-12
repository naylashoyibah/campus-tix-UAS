@extends('layout.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Form Tambah Kategori Event</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                @include('admin.kategori._form')

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection