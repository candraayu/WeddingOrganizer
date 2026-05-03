<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pemesanan_vendors', function (Blueprint $table) {
            $table->id();
             // Relasi ke pemesanan
            $table->foreignId('pemesanan_id')
                  ->constrained('pemesanans')
                  ->onDelete('cascade');

            // Relasi ke vendor
            $table->foreignId('vendor_id')
                  ->constrained('vendors')
                  ->onDelete('cascade');

            // Kode pemesanan vendor unik
            $table->string('kodePemesananVendor')->unique();

            // Catatan tambahan
            $table->text('catatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan_vendors');
    }
};
