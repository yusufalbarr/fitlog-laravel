<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\WorkoutSession;
use App\Models\WorkoutSet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkoutSessionController extends Controller
{
    /** Riwayat sesi + filter rentang tanggal dan kelompok otot. */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'muscle_group' => ['nullable', 'string', 'max:50'],
        ]);

        $sessions = $request->user()->workoutSessions()
            ->select('workout_sessions.*')
            ->addSelect([
                'volume' => WorkoutSet::query()
                    ->selectRaw('COALESCE(SUM(reps * weight_kg), 0)')
                    ->whereColumn('workout_session_id', 'workout_sessions.id'),
            ])
            ->withCount('sets')
            ->with('plan')
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('session_date', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('session_date', '<=', $to))
            ->when($filters['muscle_group'] ?? null, fn ($q, $group) => $q->whereHas(
                'sets.exercise',
                fn ($e) => $e->where('muscle_group', $group)
            ))
            ->orderByDesc('session_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('workout-sessions.index', [
            'sessions' => $sessions,
            'muscleGroups' => Exercise::query()->distinct()->orderBy('muscle_group')->pluck('muscle_group'),
        ]);
    }

    public function create(Request $request): View
    {
        return view('workout-sessions.create', [
            'plans' => $request->user()->workoutPlans()->orderBy('name')->get(),
            'selectedPlan' => $request->query('plan'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // Program hanya boleh dipilih dari milik sendiri.
            'workout_plan_id' => [
                'nullable',
                'integer',
                Rule::exists('workout_plans', 'id')->where('user_id', $request->user()->id),
            ],
            'session_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $session = $request->user()->workoutSessions()->create($data + ['status' => 'in_progress']);

        return redirect()->route('workout-sessions.show', $session)
            ->with('status', 'Sesi dimulai. Catat set pertama Anda!');
    }

    public function show(WorkoutSession $workoutSession): View
    {
        Gate::authorize('view', $workoutSession);

        $workoutSession->load(['sets.exercise', 'plan.items.exercise']);

        $exercises = Exercise::query()->orderBy('muscle_group')->orderBy('name')->get();
        $planExerciseIds = $workoutSession->plan
            ? $workoutSession->plan->items->pluck('exercise_id')->unique()->all()
            : [];

        return view('workout-sessions.show', [
            'session' => $workoutSession,
            'planExercises' => $exercises->whereIn('id', $planExerciseIds),
            'otherExercises' => $exercises->whereNotIn('id', $planExerciseIds),
            'summary' => $workoutSession->summary(),
        ]);
    }

    public function edit(WorkoutSession $workoutSession): View
    {
        Gate::authorize('update', $workoutSession);

        return view('workout-sessions.edit', ['session' => $workoutSession]);
    }

    public function update(Request $request, WorkoutSession $workoutSession): RedirectResponse
    {
        Gate::authorize('update', $workoutSession);

        $data = $request->validate([
            'session_date' => ['required', 'date'],
            'status' => ['required', Rule::in(WorkoutSession::STATUSES)],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $workoutSession->update($data);

        return redirect()->route('workout-sessions.show', $workoutSession)
            ->with('status', 'Sesi berhasil diperbarui.');
    }

    public function complete(Request $request, WorkoutSession $workoutSession): RedirectResponse
    {
        Gate::authorize('update', $workoutSession);

        $data = $request->validate([
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
        ]);

        $workoutSession->update([
            'status' => 'completed',
            'duration_minutes' => $data['duration_minutes'] ?? $workoutSession->duration_minutes,
        ]);

        return redirect()->route('workout-sessions.show', $workoutSession)
            ->with('status', 'Sesi ditandai selesai. Kerja bagus!');
    }

    public function destroy(WorkoutSession $workoutSession): RedirectResponse
    {
        Gate::authorize('delete', $workoutSession);

        $workoutSession->delete(); // set ikut terhapus lewat foreign key cascade

        return redirect()->route('workout-sessions.index')
            ->with('status', 'Sesi latihan dihapus.');
    }
}
