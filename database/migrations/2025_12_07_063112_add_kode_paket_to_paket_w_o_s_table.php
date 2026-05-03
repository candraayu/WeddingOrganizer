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
        Schema::table('paket_w_o_s', function (Blueprint $table) {
            $table->string('kodePaket')->unique()->after('gambar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paket_w_o_s', function (Blueprint $table) {
            $table->dropColumn('kodePaket');
        });
    }
};
