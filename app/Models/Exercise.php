<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    /**
     * Sumber gambar: dataset publik free-exercise-db (lisensi Unlicense / domain publik).
     * Tiap gerakan punya dua frame: 0.jpg (posisi awal) dan 1.jpg (posisi akhir).
     */
    public const IMAGE_BASE = 'https://raw.githubusercontent.com/yuhonas/free-exercise-db/main/exercises/';

    protected $fillable = ['name', 'muscle_group', 'equipment', 'image_folder', 'instructions'];

    public function imageUrl(int $frame = 0): ?string
    {
        if (! $this->image_folder) {
            return null;
        }

        return self::IMAGE_BASE.rawurlencode($this->image_folder).'/'.$frame.'.jpg';
    }

    public function planItems(): HasMany
    {
        return $this->hasMany(WorkoutPlanExercise::class);
    }

    public function sets(): HasMany
    {
        return $this->hasMany(WorkoutSet::class);
    }
}
