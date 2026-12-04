<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            // Nama folder gambar di dataset free-exercise-db (0.jpg = posisi awal, 1.jpg = posisi akhir).
            $table->string('image_folder', 120)->nullable()->after('equipment');
        });
    }

    public function down(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->dropColumn('image_folder');
        });
    }
};
