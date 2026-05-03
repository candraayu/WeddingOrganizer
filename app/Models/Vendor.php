<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'gambar',
        'kodeVendor',
        'namaVendor',
        'kategoriVendor',
        'kontak',
        'alamat',
    ];
}
