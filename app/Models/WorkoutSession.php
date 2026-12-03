<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutSession extends Model
{
    public const STATUSES = ['planned', 'in_progress', 'completed'];

    protected $fillable = [
        'user_id',
        'workout_plan_id',
        'session_date',
        'status',
        'notes',
        'duration_minutes',
    ];

    protected function casts(): array
    {
        return ['session_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(WorkoutPlan::class, 'workout_plan_id');
    }

    public function sets(): HasMany
    {
        return $this->hasMany(WorkoutSet::class)->orderBy('id');
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Ringkasan total set dan total volume (reps x beban) sesi ini.
     *
     * @return array{total_sets:int,total_volume:float}
     */
    public function summary(): array
    {
        $row = WorkoutSet::query()
            ->where('workout_session_id', $this->id)
            ->selectRaw('COUNT(*) as total_sets, COALESCE(SUM(reps * weight_kg), 0) as total_volume')
            ->first();

        return [
            'total_sets' => (int) $row->total_sets,
            'total_volume' => round((float) $row->total_volume, 2),
        ];
    }
}
