<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $recentSessions = $user->workoutSessions()
            ->withCount('sets')
            ->with('plan')
            ->latest('session_date')
            ->latest('id')
            ->limit(5)
            ->get();

        $weights = $user->bodyProgress()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->limit(30)
            ->get(['recorded_at', 'weight_kg'])
            ->reverse()
            ->values();

        return view('dashboard.index', [
            'summary' => $this->summaryData($user),
            'recentSessions' => $recentSessions,
            'chart' => [
                'labels' => $weights->map(fn ($w) => $w->recorded_at->format('d M'))->all(),
                'data' => $weights->map(fn ($w) => (float) $w->weight_kg)->all(),
            ],
        ]);
    }

    /** Endpoint JSON untuk memperbarui kartu ringkasan tanpa reload (Modul 10). */
    public function summary(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->summaryData($request->user())]);
    }

    /**
     * Semua angka dihitung hanya dari data milik pengguna aktif.
     */
    private function summaryData(User $user): array
    {
        $weekCount = $user->workoutSessions()
            ->where('status', 'completed')
            ->whereDate('session_date', '>=', now()->startOfWeek()->toDateString())
            ->whereDate('session_date', '<=', now()->endOfWeek()->toDateString())
            ->count();

        $latest = $user->bodyProgress()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();

        $nutrition = $user->nutritionLogs()
            ->whereDate('logged_at', now()->toDateString())
            ->selectRaw('COALESCE(SUM(calories),0) as calories, COALESCE(SUM(protein_g),0) as protein, COALESCE(SUM(carbs_g),0) as carbs, COALESCE(SUM(fat_g),0) as fat')
            ->first();

        return [
            'week_sessions' => $weekCount,
            'latest_weight' => $latest ? (float) $latest->weight_kg : null,
            'latest_weight_date' => $latest?->recorded_at->format('d M Y'),
            'nutrition' => [
                'calories' => round((float) $nutrition->calories, 1),
                'protein' => round((float) $nutrition->protein, 1),
                'carbs' => round((float) $nutrition->carbs, 1),
                'fat' => round((float) $nutrition->fat, 1),
            ],
        ];
    }
}
