<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klien extends Model
{
    protected $fillable = [
        'kodeKlien',
        'namaPengantinPria',
        'namaPengantinWanita',
        'noHp',
        'email',
        'alamat',
    ];
    
    // relasi: 1 klien punya banyak pemesanan
    // public function pemesanan()
    // {
    //     return $this->hasMany(Pemesanan::class, 'klien_id');
    // }
}
