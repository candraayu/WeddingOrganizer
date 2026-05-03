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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();

            // kode pemesanan unik
            $table->string('kodePemesanan')->unique();

            // foreign key ke klien
            $table->foreignId('klien_id')->constrained('kliens')->onDelete('cascade');

            // foreign key ke paket_w_o_s
            $table->foreignId('paketwo_id')->constrained('paket_w_o_s')->onDelete('cascade');

            // detail pemesanan
            $table->date('tanggalAcara');
            $table->string('lokasiAcara');

            // status pemesanan
            $table->enum('status', ['pending', 'confirmed', 'canceled', 'done'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
