<?php

namespace Tests\Feature;

use App\Models\BodyProgress;
use App\Models\Exercise;
use App\Models\NutritionLog;
use App\Models\User;
use App\Models\WorkoutPlan;
use App\Models\WorkoutSession;
use App\Models\WorkoutSet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Checklist pengujian minimum dari blueprint FitLog.
 */
class FitlogTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email = 'a@fitlog.test'): User
    {
        return User::create(['name' => 'User '.$email, 'email' => $email, 'password' => 'password123']);
    }

    private function makeExercise(): Exercise
    {
        return Exercise::create(['name' => 'Back Squat', 'muscle_group' => 'Kaki']);
    }

    private function makeSession(User $user, array $attrs = []): WorkoutSession
    {
        return $user->workoutSessions()->create($attrs + [
            'session_date' => now()->toDateString(),
            'status' => 'in_progress',
        ]);
    }

    // --- Autentikasi -------------------------------------------------------

    public function test_guest_cannot_open_private_pages(): void
    {
        foreach (['/dashboard', '/workout-plans', '/workout-sessions', '/body-progress', '/nutrition-logs', '/exercises', '/profile'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_user_can_register_and_login(): void
    {
        $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@fitlog.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', ['email' => 'budi@fitlog.test', 'password' => 'password123'])
            ->assertRedirect('/dashboard');
    }

    // --- Otorisasi (Pengguna A tidak boleh menyentuh data Pengguna B) -------

    public function test_user_cannot_access_other_users_records_by_changing_url_id(): void
    {
        $a = $this->makeUser('a@fitlog.test');
        $b = $this->makeUser('b@fitlog.test');

        $plan = $b->workoutPlans()->create(['name' => 'Rahasia B']);
        $session = $this->makeSession($b);
        $progress = $b->bodyProgress()->create(['recorded_at' => now()->toDateString(), 'weight_kg' => 70]);
        $log = $b->nutritionLogs()->create(['logged_at' => now()->toDateString(), 'food_name' => 'Nasi', 'calories' => 200]);

        $this->actingAs($a);

        $this->get(route('workout-plans.show', $plan))->assertForbidden();
        $this->get(route('workout-plans.edit', $plan))->assertForbidden();
        $this->delete(route('workout-plans.destroy', $plan))->assertForbidden();

        $this->get(route('workout-sessions.show', $session))->assertForbidden();
        $this->delete(route('workout-sessions.destroy', $session))->assertForbidden();

        $this->get(route('body-progress.edit', $progress))->assertForbidden();
        $this->get(route('body-progress.photo', $progress))->assertForbidden();
        $this->delete(route('body-progress.destroy', $progress))->assertForbidden();

        $this->get(route('nutrition-logs.edit', $log))->assertForbidden();
        $this->delete(route('nutrition-logs.destroy', $log))->assertForbidden();

        $this->assertDatabaseHas('workout_plans', ['id' => $plan->id]);
        $this->assertDatabaseHas('nutrition_logs', ['id' => $log->id]);
    }

    public function test_session_cannot_use_another_users_plan(): void
    {
        $a = $this->makeUser('a@fitlog.test');
        $b = $this->makeUser('b@fitlog.test');
        $planOfB = $b->workoutPlans()->create(['name' => 'Milik B']);

        $this->actingAs($a)
            ->post(route('workout-sessions.store'), [
                'workout_plan_id' => $planOfB->id,
                'session_date' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('workout_plan_id');
    }

    // --- Workout plan CRUD -------------------------------------------------

    public function test_user_can_create_plan_with_items(): void
    {
        $user = $this->makeUser();
        $exercise = $this->makeExercise();

        $this->actingAs($user)
            ->post(route('workout-plans.store'), [
                'name' => 'Leg Day',
                'is_active' => 1,
                'items' => [
                    ['exercise_id' => $exercise->id, 'day_label' => 'Hari 1', 'target_sets' => 4, 'target_reps' => 8],
                ],
            ])
            ->assertRedirect();

        $plan = WorkoutPlan::first();
        $this->assertSame($user->id, $plan->user_id);
        $this->assertCount(1, $plan->items);
        $this->assertSame(4, $plan->items->first()->target_sets);
    }

    public function test_plan_requires_at_least_one_valid_item(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->post(route('workout-plans.store'), ['name' => 'Kosong', 'items' => []])
            ->assertSessionHasErrors('items');
    }

    // --- AJAX / JSON set ---------------------------------------------------

    public function test_set_can_be_added_via_json_and_summary_is_returned(): void
    {
        $user = $this->makeUser();
        $exercise = $this->makeExercise();
        $session = $this->makeSession($user);

        $this->actingAs($user)
            ->postJson(route('workout-sessions.sets.store', $session), [
                'exercise_id' => $exercise->id, 'reps' => 10, 'weight_kg' => 50,
            ])
            ->assertCreated()
            ->assertJsonPath('data.set_number', 1)
            ->assertJsonPath('summary.total_sets', 1)
            ->assertJsonPath('summary.total_volume', 500);

        $this->actingAs($user)
            ->postJson(route('workout-sessions.sets.store', $session), [
                'exercise_id' => $exercise->id, 'reps' => 5, 'weight_kg' => 60,
            ])
            ->assertCreated()
            ->assertJsonPath('data.set_number', 2)
            ->assertJsonPath('summary.total_volume', 800);
    }

    public function test_set_json_validation_returns_422(): void
    {
        $user = $this->makeUser();
        $session = $this->makeSession($user);

        $this->actingAs($user)
            ->postJson(route('workout-sessions.sets.store', $session), [
                'exercise_id' => 999, 'reps' => 0, 'weight_kg' => -5,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['exercise_id', 'reps', 'weight_kg']);
    }

    public function test_set_endpoints_respect_ownership_and_completed_sessions(): void
    {
        $a = $this->makeUser('a@fitlog.test');
        $b = $this->makeUser('b@fitlog.test');
        $exercise = $this->makeExercise();
        $sessionOfB = $this->makeSession($b);
        $set = $sessionOfB->sets()->create(['exercise_id' => $exercise->id, 'set_number' => 1, 'reps' => 5, 'weight_kg' => 20]);

        $this->actingAs($a)
            ->postJson(route('workout-sessions.sets.store', $sessionOfB), ['exercise_id' => $exercise->id, 'reps' => 5, 'weight_kg' => 20])
            ->assertForbidden();
        $this->actingAs($a)->deleteJson(route('workout-sets.destroy', $set))->assertForbidden();

        $done = $this->makeSession($a, ['status' => 'completed']);
        $this->actingAs($a)
            ->postJson(route('workout-sessions.sets.store', $done), ['exercise_id' => $exercise->id, 'reps' => 5, 'weight_kg' => 20])
            ->assertUnprocessable();

        $this->assertSame(1, WorkoutSet::count());
    }

    public function test_guest_cannot_call_json_endpoint(): void
    {
        $user = $this->makeUser();
        $session = $this->makeSession($user);

        $this->postJson(route('workout-sessions.sets.store', $session), [])->assertUnauthorized();
    }

    // --- Validasi body progress & nutrisi ----------------------------------

    public function test_body_progress_validation_rejects_bad_input(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->post(route('body-progress.store'), ['recorded_at' => now()->toDateString(), 'weight_kg' => -3])
            ->assertSessionHasErrors('weight_kg');

        $this->actingAs($user)
            ->post(route('body-progress.store'), [])
            ->assertSessionHasErrors(['recorded_at', 'weight_kg']);
    }

    public function test_nutrition_validation_rejects_negative_values(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->post(route('nutrition-logs.store'), [
                'logged_at' => now()->toDateString(), 'food_name' => '', 'calories' => -10, 'protein_g' => -1,
            ])
            ->assertSessionHasErrors(['food_name', 'calories', 'protein_g']);
    }

    public function test_nutrition_log_can_be_created_and_totals_are_shown(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->post(route('nutrition-logs.store'), [
            'logged_at' => now()->toDateString(), 'food_name' => 'Telur', 'calories' => 150, 'protein_g' => 12,
        ])->assertRedirect();

        $this->assertSame(1, NutritionLog::count());

        $this->actingAs($user)->get(route('nutrition-logs.index'))
            ->assertOk()
            ->assertSee('Telur');
    }

    // --- Upload foto -------------------------------------------------------

    public function test_photo_upload_replace_and_delete_manage_files(): void
    {
        Storage::fake('local');
        $user = $this->makeUser();

        $this->actingAs($user)->post(route('body-progress.store'), [
            'recorded_at' => now()->toDateString(),
            'weight_kg' => 70,
            'photo' => UploadedFile::fake()->image('a.jpg'),
        ])->assertRedirect();

        $record = BodyProgress::first();
        $oldPath = $record->photo_path;
        Storage::disk('local')->assertExists($oldPath);

        // Pemilik dapat melihat fotonya.
        $this->actingAs($user)->get(route('body-progress.photo', $record))->assertOk();

        // Ganti foto -> file lama terhapus.
        $this->actingAs($user)->put(route('body-progress.update', $record), [
            'recorded_at' => now()->toDateString(),
            'weight_kg' => 70,
            'photo' => UploadedFile::fake()->image('b.png'),
        ])->assertRedirect();

        $record->refresh();
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($record->photo_path);

        // Hapus catatan -> file ikut terhapus.
        $path = $record->photo_path;
        $this->actingAs($user)->delete(route('body-progress.destroy', $record))->assertRedirect();
        Storage::disk('local')->assertMissing($path);
    }

    public function test_photo_rejects_non_image_files(): void
    {
        Storage::fake('local');
        $user = $this->makeUser();

        $this->actingAs($user)->post(route('body-progress.store'), [
            'recorded_at' => now()->toDateString(),
            'weight_kg' => 70,
            'photo' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('photo');
    }

    // --- Dashboard ---------------------------------------------------------

    public function test_dashboard_counts_only_own_data(): void
    {
        $a = $this->makeUser('a@fitlog.test');
        $b = $this->makeUser('b@fitlog.test');

        $this->makeSession($a, ['status' => 'completed']);
        $this->makeSession($b, ['status' => 'completed']);
        $this->makeSession($b, ['status' => 'completed']);
        $b->bodyProgress()->create(['recorded_at' => now()->toDateString(), 'weight_kg' => 99]);

        $this->actingAs($a)->getJson(route('ajax.summary'))
            ->assertOk()
            ->assertJsonPath('data.week_sessions', 1)
            ->assertJsonPath('data.latest_weight', null);
    }

    public function test_dashboard_page_renders_for_new_user_with_empty_state(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Belum ada sesi latihan');
    }
}
