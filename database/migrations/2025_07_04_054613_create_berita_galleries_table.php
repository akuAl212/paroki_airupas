<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
// database/migrations/xxxx_xx_xx_create_berita_galleries_table.php

public function up()
{
    Schema::create('berita_galleries', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('berita_paroki_id'); // gunakan nama ini
        $table->string('gambar');
        $table->timestamps();

        $table->foreign('berita_paroki_id') // foreign key
              ->references('id')
              ->on('berita_parokis')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_galleries');
    }
};
