<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExerciseController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'muscle_group' => ['nullable', 'string', 'max:50'],
        ]);

        $exercises = Exercise::query()
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('muscle_group'), fn ($q) => $q->where('muscle_group', $request->input('muscle_group')))
            ->orderBy('muscle_group')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('exercises.index', [
            'exercises' => $exercises,
            'muscleGroups' => Exercise::query()->distinct()->orderBy('muscle_group')->pluck('muscle_group'),
        ]);
    }

    public function show(Exercise $exercise): View
    {
        return view('exercises.show', ['exercise' => $exercise]);
    }
}
