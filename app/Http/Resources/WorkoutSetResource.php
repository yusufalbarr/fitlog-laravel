<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\WorkoutSet */
class WorkoutSetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'exercise_id' => $this->exercise_id,
            'exercise_name' => $this->exercise->name,
            'set_number' => $this->set_number,
            'reps' => $this->reps,
            'weight_kg' => (float) $this->weight_kg,
            'volume' => $this->volume(),
            'delete_url' => route('workout-sets.destroy', $this->id),
        ];
    }
}
