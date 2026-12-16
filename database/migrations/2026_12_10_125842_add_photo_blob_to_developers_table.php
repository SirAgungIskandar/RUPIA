<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('developers', function (Blueprint $table) {
            $table->string('photo_mime', 50)->nullable()->after('photo');
        });

        // LONGBLOB di MySQL agar muat file gambar (hingga ~4 GB)
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE developers ADD photo_blob LONGBLOB NULL AFTER photo_mime');
    }

    public function down(): void
    {
        Schema::table('developers', function (Blueprint $table) {
            $table->dropColumn(['photo_mime', 'photo_blob']);
        });
    }
};