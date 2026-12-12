<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('kategori')
            ->when($request->q, fn ($query, $cari) => $query->where('judul', 'like', "%{$cari}%"))
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $kategori = KategoriEvent::orderBy('nama_kategori')->get();
        $event = new Event();

        return view('admin.events.create', compact('kategori', 'event'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        $event->load('kategori');

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $kategori = KategoriEvent::orderBy('nama_kategori')->get();

        return view('admin.events.edit', compact('event', 'kategori'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('poster')) {
            if (!empty($event->poster) && !Str::startsWith($event->poster, ['http://', 'https://', 'assetsUser/'])) {
                Storage::disk('public')->delete($event->poster);
            }

            $data['poster'] = $request->file('poster')->store('posters', 'public');
        } else {
            unset($data['poster']);
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        if (!empty($event->poster) && !Str::startsWith($event->poster, ['http://', 'https://', 'assetsUser/'])) {
            Storage::disk('public')->delete($event->poster);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event "' . $event->judul . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_event_id' => 'required|exists:kategori_event,id',
            'judul'             => 'required|string|max:150',
            'penyelenggara'     => 'required|string|max:100',
            'lokasi'            => 'required|string|max:150',
            'tanggal_event'     => 'required|date',
            'harga_tiket'       => 'required|integer|min:0',
            'kuota'             => 'required|integer|min:0',
            'poster'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'date'     => ':attribute harus berupa tanggal yang valid.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'exists'   => 'Kategori event yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'poster.max' => ':attribute maksimal berukuran 2 MB.',
        ], [
            'kategori_event_id' => 'Kategori Event',
            'judul'             => 'Judul',
            'penyelenggara'     => 'Penyelenggara',
            'lokasi'            => 'Lokasi',
            'tanggal_event'     => 'Tanggal Event',
            'harga_tiket'       => 'Harga Tiket',
            'kuota'             => 'Kuota',
            'poster'            => 'Poster Event',
        ]);
    }
}