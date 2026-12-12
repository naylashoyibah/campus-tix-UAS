<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;

class KategoriEventController extends Controller
{
    public function index()
    {
        $kategori = KategoriEvent::withCount('events')->orderBy('nama_kategori')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        $kategori = new KategoriEvent();

        return view('admin.kategori.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        KategoriEvent::create($this->validasi($request));

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori event berhasil ditambahkan.');
    }

    public function edit(KategoriEvent $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriEvent $kategori)
    {
        $kategori->update($this->validasi($request));

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori event berhasil diperbarui.');
    }

    public function destroy(KategoriEvent $kategori)
    {
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama_kategori' => 'Nama kategori',
        ]);
    }
}