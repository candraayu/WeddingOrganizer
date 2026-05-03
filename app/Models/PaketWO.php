<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketWO extends Model
{
    protected $fillable = [
        'gambar',
        'kodePaket',
        'namaPaket',
        'harga',
        'deskripsi',
    ];
}
