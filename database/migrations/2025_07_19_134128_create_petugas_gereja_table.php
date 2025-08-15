<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('petugas_gereja', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori'); // pastor_paroki, sekretariat, petugas_paroki
            $table->string('foto');     // WAJIB untuk semua
            $table->text('keterangan')->nullable(); // hanya untuk pastor
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petugas_gereja');
    }
};
