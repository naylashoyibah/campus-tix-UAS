<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';
    protected $fillable = [
        'kategori_event_id',
        'judul',
        'penyelenggara',
        'lokasi',
        'tanggal_event',
        'harga_tiket',
        'kuota',
        'poster',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriEvent::class, 'kategori_event_id');
    }
}