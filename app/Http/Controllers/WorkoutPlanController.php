<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\WorkoutPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WorkoutPlanController extends Controller
{
    public function index(Request $request): View
    {
        $plans = $request->user()->workoutPlans()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('workout-plans.index', ['plans' => $plans]);
    }

    public function create(): View
    {
        return view('workout-plans.create', [
            'exercises' => $this->exercises(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $plan = DB::transaction(function () use ($request, $data) {
            $plan = $request->user()->workoutPlans()->create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncItems($plan, $data['items']);

            return $plan;
        });

        return redirect()->route('workout-plans.show', $plan)
            ->with('status', 'Program latihan berhasil dibuat.');
    }

    public function show(WorkoutPlan $workoutPlan): View
    {
        Gate::authorize('view', $workoutPlan);

        $workoutPlan->load('items.exercise');

        return view('workout-plans.show', [
            'plan' => $workoutPlan,
            'itemsByDay' => $workoutPlan->items->groupBy('day_label'),
        ]);
    }

    public function edit(WorkoutPlan $workoutPlan): View
    {
        Gate::authorize('update', $workoutPlan);

        $workoutPlan->load('items');

        return view('workout-plans.edit', [
            'plan' => $workoutPlan,
            'exercises' => $this->exercises(),
        ]);
    }

    public function update(Request $request, WorkoutPlan $workoutPlan): RedirectResponse
    {
        Gate::authorize('update', $workoutPlan);

        $data = $request->validate($this->rules());

        DB::transaction(function () use ($request, $workoutPlan, $data) {
            $workoutPlan->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $workoutPlan->items()->delete();
            $this->syncItems($workoutPlan, $data['items']);
        });

        return redirect()->route('workout-plans.show', $workoutPlan)
            ->with('status', 'Program latihan berhasil diperbarui.');
    }

    public function destroy(WorkoutPlan $workoutPlan): RedirectResponse
    {
        Gate::authorize('delete', $workoutPlan);

        $workoutPlan->delete();

        return redirect()->route('workout-plans.index')
            ->with('status', 'Program latihan dihapus. Riwayat sesi tetap tersimpan.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1', 'max:40'],
            'items.*.exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'items.*.day_label' => ['required', 'string', 'max:50'],
            'items.*.target_sets' => ['required', 'integer', 'min:1', 'max:20'],
            'items.*.target_reps' => ['required', 'integer', 'min:1', 'max:200'],
        ];
    }

    private function syncItems(WorkoutPlan $plan, array $items): void
    {
        foreach (array_values($items) as $index => $item) {
            $plan->items()->create([
                'exercise_id' => $item['exercise_id'],
                'day_label' => $item['day_label'],
                'target_sets' => $item['target_sets'],
                'target_reps' => $item['target_reps'],
                'sort_order' => $index,
            ]);
        }
    }

    private function exercises()
    {
        return Exercise::query()->orderBy('muscle_group')->orderBy('name')->get();
    }
}
