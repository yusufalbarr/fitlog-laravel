<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh OPSIONAL khusus akun demo, berguna untuk screenshot README.
 * Jalankan manual: php artisan db:seed --class=DemoDataSeeder
 * Bukan bagian dari seeding default.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ExerciseSeeder::class);

        $user = User::firstOrCreate(
            ['email' => 'demo@fitlog.test'],
            ['name' => 'Demo FitLog', 'password' => 'password']
        );

        $byName = Exercise::pluck('id', 'name');

        $plan = $user->workoutPlans()->create([
            'name' => 'Push Pull Legs (contoh)',
            'description' => 'Program contoh 3 hari untuk demo aplikasi.',
            'is_active' => true,
        ]);

        $items = [
            ['Hari 1 - Push', 'Barbell Bench Press', 4, 8],
            ['Hari 1 - Push', 'Overhead Press', 3, 10],
            ['Hari 1 - Push', 'Triceps Pushdown', 3, 12],
            ['Hari 2 - Pull', 'Barbell Row', 4, 8],
            ['Hari 2 - Pull', 'Lat Pulldown', 3, 10],
            ['Hari 2 - Pull', 'Barbell Curl', 3, 12],
            ['Hari 3 - Legs', 'Back Squat', 4, 6],
            ['Hari 3 - Legs', 'Romanian Deadlift', 3, 8],
            ['Hari 3 - Legs', 'Standing Calf Raise', 3, 15],
        ];

        foreach ($items as $i => [$day, $name, $sets, $reps]) {
            $plan->items()->create([
                'exercise_id' => $byName[$name],
                'day_label' => $day,
                'target_sets' => $sets,
                'target_reps' => $reps,
                'sort_order' => $i,
            ]);
        }

        // Tiga sesi selesai dalam beberapa hari terakhir.
        foreach ([[6, 'Barbell Bench Press', 60], [4, 'Barbell Row', 55], [2, 'Back Squat', 80]] as [$daysAgo, $name, $weight]) {
            $session = $user->workoutSessions()->create([
                'workout_plan_id' => $plan->id,
                'session_date' => now()->subDays($daysAgo)->toDateString(),
                'status' => 'completed',
                'duration_minutes' => 55,
                'notes' => 'Sesi contoh.',
            ]);

            foreach ([1 => 10, 2 => 8, 3 => 8, 4 => 6] as $setNumber => $reps) {
                $session->sets()->create([
                    'exercise_id' => $byName[$name],
                    'set_number' => $setNumber,
                    'reps' => $reps,
                    'weight_kg' => $weight + ($setNumber > 1 ? 2.5 : 0),
                ]);
            }
        }

        // Riwayat berat badan contoh (data demo, bukan data pengguna sebenarnya).
        foreach ([[35, 72.4], [28, 72.0], [21, 71.8], [14, 71.5], [7, 71.2], [0, 71.0]] as [$daysAgo, $weight]) {
            $user->bodyProgress()->create([
                'recorded_at' => now()->subDays($daysAgo)->toDateString(),
                'weight_kg' => $weight,
            ]);
        }

        foreach ([
            ['Nasi putih', '1 porsi', 205, 4.2, 44.5, 0.4],
            ['Dada ayam panggang', '150 g', 248, 46.5, 0, 5.4],
            ['Telur rebus', '2 butir', 155, 12.6, 1.1, 10.6],
        ] as [$food, $serving, $cal, $protein, $carbs, $fat]) {
            $user->nutritionLogs()->create([
                'logged_at' => now()->toDateString(),
                'food_name' => $food,
                'serving_amount' => $serving,
                'calories' => $cal,
                'protein_g' => $protein,
                'carbs_g' => $carbs,
                'fat_g' => $fat,
            ]);
        }
    }
}
