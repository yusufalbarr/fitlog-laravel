<?php

use App\Http\Controllers\BodyProgressController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\NutritionLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkoutPlanController;
use App\Http\Controllers\WorkoutSessionController;
use App\Http\Controllers\WorkoutSetController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// --- Area privat (wajib login) ----------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ajax/summary', [DashboardController::class, 'summary'])->name('ajax.summary');

    // Profil (Breeze): ubah profil, hapus akun. Ganti password ada di routes/auth.php
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Katalog latihan (read-only; diisi lewat seeder)
    Route::get('/exercises', [ExerciseController::class, 'index'])->name('exercises.index');
    Route::get('/exercises/{exercise}', [ExerciseController::class, 'show'])->name('exercises.show');

    Route::resource('workout-plans', WorkoutPlanController::class);

    Route::patch('/workout-sessions/{workoutSession}/complete', [WorkoutSessionController::class, 'complete'])
        ->name('workout-sessions.complete');
    Route::resource('workout-sessions', WorkoutSessionController::class);

    // Endpoint JSON/AJAX untuk set latihan
    Route::post('/workout-sessions/{workoutSession}/sets', [WorkoutSetController::class, 'store'])
        ->name('workout-sessions.sets.store');
    Route::delete('/workout-sets/{workoutSet}', [WorkoutSetController::class, 'destroy'])
        ->name('workout-sets.destroy');

    Route::get('/body-progress/{bodyProgress}/photo', [BodyProgressController::class, 'photo'])
        ->name('body-progress.photo');
    Route::resource('body-progress', BodyProgressController::class)
        ->parameters(['body-progress' => 'bodyProgress'])
        ->except(['show']);

    Route::resource('nutrition-logs', NutritionLogController::class)->except(['show']);
});

require __DIR__.'/auth.php';
