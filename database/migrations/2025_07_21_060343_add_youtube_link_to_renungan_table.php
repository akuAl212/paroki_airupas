<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddYoutubeLinkToRenunganTable extends Migration
{
    public function up()
    {
        Schema::table('renungan', function (Blueprint $table) {
            $table->string('youtube_link')->nullable()->after('foto');
        });
    }

    public function down()
    {
        Schema::table('renungan', function (Blueprint $table) {
            $table->dropColumn('youtube_link');
        });
    }
}
