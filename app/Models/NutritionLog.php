<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutritionLog extends Model
{
    protected $fillable = [
        'user_id',
        'logged_at',
        'food_name',
        'serving_amount',
        'calories',
        'protein_g',
        'carbs_g',
        'fat_g',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'logged_at' => 'date',
            'calories' => 'decimal:1',
            'protein_g' => 'decimal:1',
            'carbs_g' => 'decimal:1',
            'fat_g' => 'decimal:1',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
