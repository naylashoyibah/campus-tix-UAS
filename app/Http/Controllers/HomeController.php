<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda(Request $request)
    {
        $search = $request->input('q');
        $kategoriId = $request->input('kategori_id');
        $hasFilter = filled($search) || filled($kategoriId);

        $events = Event::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('penyelenggara', 'like', '%' . $search . '%')
                        ->orWhere('lokasi', 'like', '%' . $search . '%');
                });
            })
            ->when($kategoriId, function ($query, $kategoriId) {
                $query->where('kategori_event_id', $kategoriId);
            })
            ->latest()
            ->when(!$hasFilter, function ($query) {
                $query->take(6);
            })
            ->get();

        $kategoris = KategoriEvent::orderBy('id')->get();

        return view('user.home', compact('events', 'kategoris', 'search', 'kategoriId'));
    }

    public function index(Request $request)
    {
        $search = $request->input('q');
        $kategoriId = $request->input('kategori_id');

        $events = Event::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('penyelenggara', 'like', '%' . $search . '%')
                        ->orWhere('lokasi', 'like', '%' . $search . '%');
                });
            })
            ->when($kategoriId, function ($query, $kategoriId) {
                $query->where('kategori_event_id', $kategoriId);
            })
            ->latest()
            ->get();

        $kategoris = KategoriEvent::orderBy('id')->get();

        return view('user.events.index', compact('events', 'kategoris', 'search', 'kategoriId'));
    }
}