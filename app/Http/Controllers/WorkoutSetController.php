<?php

namespace App\Http\Controllers;

use App\Http\Resources\WorkoutSetResource;
use App\Models\WorkoutSession;
use App\Models\WorkoutSet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * Endpoint JSON (AJAX) untuk mencatat dan menghapus set latihan.
 * Tetap memeriksa autentikasi (middleware auth) dan kepemilikan (Policy).
 */
class WorkoutSetController extends Controller
{
    public function store(Request $request, WorkoutSession $workoutSession): JsonResponse
    {
        Gate::authorize('update', $workoutSession);

        if ($workoutSession->isCompleted()) {
            throw ValidationException::withMessages([
                'session' => 'Sesi sudah selesai, set baru tidak dapat ditambahkan.',
            ]);
        }

        $data = $request->validate([
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'reps' => ['required', 'integer', 'min:1', 'max:200'],
            'weight_kg' => ['required', 'numeric', 'min:0', 'max:1000'],
        ]);

        $nextNumber = (int) $workoutSession->sets()
            ->where('exercise_id', $data['exercise_id'])
            ->max('set_number') + 1;

        $set = $workoutSession->sets()->create($data + ['set_number' => $nextNumber]);
        $set->load('exercise');

        return response()->json([
            'data' => new WorkoutSetResource($set),
            'summary' => $workoutSession->summary(),
        ], 201);
    }

    public function destroy(WorkoutSet $workoutSet): JsonResponse
    {
        $session = $workoutSet->workoutSession;

        Gate::authorize('update', $session);

        $workoutSet->delete();

        return response()->json([
            'summary' => $session->summary(),
        ]);
    }
}
