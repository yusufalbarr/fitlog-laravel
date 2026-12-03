<?php

namespace App\Http\Controllers;

use App\Models\NutritionLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NutritionLogController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['date' => ['nullable', 'date']]);

        $user = $request->user();
        $date = $request->filled('date')
            ? Carbon::parse($request->input('date'))->startOfDay()
            : now()->startOfDay();

        $logs = $user->nutritionLogs()
            ->whereDate('logged_at', $date->toDateString())
            ->orderBy('id')
            ->get();

        $totals = [
            'calories' => round((float) $logs->sum('calories'), 1),
            'protein' => round((float) $logs->sum('protein_g'), 1),
            'carbs' => round((float) $logs->sum('carbs_g'), 1),
            'fat' => round((float) $logs->sum('fat_g'), 1),
        ];

        $history = $user->nutritionLogs()
            ->whereDate('logged_at', '>=', $date->copy()->subDays(6)->toDateString())
            ->whereDate('logged_at', '<=', $date->toDateString())
            ->selectRaw('DATE(logged_at) as logged_at, SUM(calories) as calories, SUM(protein_g) as protein, SUM(carbs_g) as carbs, SUM(fat_g) as fat')
            ->groupByRaw('DATE(logged_at)')
            ->orderByRaw('DATE(logged_at) DESC')
            ->get();

        return view('nutrition-logs.index', [
            'date' => $date,
            'logs' => $logs,
            'totals' => $totals,
            'history' => $history,
        ]);
    }

    public function create(Request $request): View
    {
        return view('nutrition-logs.create', [
            'defaultDate' => $request->query('date', now()->toDateString()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $log = $request->user()->nutritionLogs()->create($this->payload($data));

        return redirect()->route('nutrition-logs.index', ['date' => $log->logged_at->toDateString()])
            ->with('status', 'Catatan nutrisi disimpan.');
    }

    public function edit(NutritionLog $nutritionLog): View
    {
        Gate::authorize('update', $nutritionLog);

        return view('nutrition-logs.edit', ['log' => $nutritionLog]);
    }

    public function update(Request $request, NutritionLog $nutritionLog): RedirectResponse
    {
        Gate::authorize('update', $nutritionLog);

        $data = $request->validate($this->rules());

        $nutritionLog->update($this->payload($data));

        return redirect()->route('nutrition-logs.index', ['date' => $nutritionLog->logged_at->toDateString()])
            ->with('status', 'Catatan nutrisi diperbarui.');
    }

    public function destroy(NutritionLog $nutritionLog): RedirectResponse
    {
        Gate::authorize('delete', $nutritionLog);

        $date = $nutritionLog->logged_at->toDateString();
        $nutritionLog->delete();

        return redirect()->route('nutrition-logs.index', ['date' => $date])
            ->with('status', 'Catatan nutrisi dihapus.');
    }

    private function rules(): array
    {
        return [
            'logged_at' => ['required', 'date'],
            'food_name' => ['required', 'string', 'max:150'],
            'serving_amount' => ['nullable', 'string', 'max:80'],
            'calories' => ['required', 'numeric', 'min:0', 'max:20000'],
            'protein_g' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'carbs_g' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'fat_g' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Makro yang dikosongkan disimpan sebagai 0. */
    private function payload(array $data): array
    {
        return [
            'logged_at' => $data['logged_at'],
            'food_name' => $data['food_name'],
            'serving_amount' => $data['serving_amount'] ?? null,
            'calories' => $data['calories'],
            'protein_g' => $data['protein_g'] ?? 0,
            'carbs_g' => $data['carbs_g'] ?? 0,
            'fat_g' => $data['fat_g'] ?? 0,
            'notes' => $data['notes'] ?? null,
        ];
    }
}
