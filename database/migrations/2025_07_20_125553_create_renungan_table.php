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
        Schema::create('renungan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('kategori')->nullable();
            $table->text('kutipan')->nullable(); // ringkasan / deskripsi pendek
            $table->longText('isi');             // isi lengkap
            $table->string('foto')->nullable();  // path gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('renungan');
    }
};
