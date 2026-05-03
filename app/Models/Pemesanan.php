<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'kodePemesanan',
        'klien_id',
        'paketwo_id',
        'tanggalAcara',
        'lokasiAcara',
        'status',
    ];

    // Relasi ke Klien
    public function klien()
    {
        return $this->belongsTo(Klien::class, 'klien_id');
    }

    // Relasi ke Paket WO
    public function paketwo()
    {
        return $this->belongsTo(Paketwo::class, 'paketwo_id');
    }
}
