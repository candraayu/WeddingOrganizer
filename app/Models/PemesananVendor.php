<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemesananVendor extends Model
{
    protected $table = 'pemesanan_vendors';

    protected $fillable = [
        'pemesanan_id',
        'vendor_id',
        'kodePemesananVendor',
        'catatan',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
