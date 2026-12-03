<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('body_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('recorded_at')->index();
            $table->decimal('weight_kg', 5, 2);
            $table->decimal('body_fat_percent', 4, 1)->nullable();
            $table->decimal('waist_cm', 5, 1)->nullable();
            $table->string('photo_path')->nullable(); // path di disk privat, bukan isi file
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('nutrition_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('logged_at')->index();
            $table->string('food_name', 150);
            $table->string('serving_amount', 80)->nullable();
            $table->decimal('calories', 8, 1)->default(0);
            $table->decimal('protein_g', 7, 1)->default(0);
            $table->decimal('carbs_g', 7, 1)->default(0);
            $table->decimal('fat_g', 7, 1)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutrition_logs');
        Schema::dropIfExists('body_progress');
    }
};
