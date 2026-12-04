<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use Database\Seeders\ExerciseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExerciseImageTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::create(['name' => 'Tester', 'email' => 't@fitlog.test', 'password' => 'password123']);
    }

    public function test_image_url_is_built_from_folder_name(): void
    {
        $exercise = Exercise::create(['name' => 'Push-up', 'muscle_group' => 'Dada', 'image_folder' => 'Pushups']);

        $this->assertSame(Exercise::IMAGE_BASE.'Pushups/0.jpg', $exercise->imageUrl(0));
        $this->assertSame(Exercise::IMAGE_BASE.'Pushups/1.jpg', $exercise->imageUrl(1));
        $this->assertNull(Exercise::create(['name' => 'Tanpa gambar', 'muscle_group' => 'Kaki'])->imageUrl());
    }

    public function test_seeder_assigns_an_image_to_every_exercise(): void
    {
        $this->seed(ExerciseSeeder::class);

        $this->assertSame(30, Exercise::count());
        $this->assertSame(0, Exercise::whereNull('image_folder')->count());
    }

    
public function test_detail_page_shows_both_frames_and_list_shows_thumbnail(): void
{
    $this->seed(ExerciseSeeder::class);
    $exercise = Exercise::where('name', 'Plank')->firstOrFail();

    // Buat satu pengguna dan gunakan kembali untuk kedua request
    $user = $this->user();

    $this->actingAs($user)
        ->get(route('exercises.show', $exercise))
        ->assertOk()
        ->assertSee($exercise->imageUrl(0), false)
        ->assertSee($exercise->imageUrl(1), false);

    $this->actingAs($user)
        ->get(route('exercises.index', ['q' => 'Plank']))
        ->assertOk()
        ->assertSee($exercise->imageUrl(0), false);
}


    public function test_detail_page_without_image_shows_placeholder_text(): void
    {
        $exercise = Exercise::create(['name' => 'Gerakan Baru', 'muscle_group' => 'Kaki']);

        $this->actingAs($this->user())->get(route('exercises.show', $exercise))
            ->assertOk()
            ->assertSee('Belum ada gambar untuk gerakan ini.');
    }
}
