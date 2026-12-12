@extends('layout.admin')

@section('title', 'Tambah Event')
@section('subtitle', 'Isi formulir berikut untuk menambah event baru')

@section('content')
    <div class="text-start">
        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.events._form')

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection