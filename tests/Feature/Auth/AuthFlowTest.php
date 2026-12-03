<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Pengujian alur autentikasi gaya Breeze: login, registrasi, reset password,
 * ganti password, dan profil.
 */
class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email = 'user@fitlog.test'): User
    {
        return User::create(['name' => 'Tester', 'email' => $email, 'password' => 'password123']);
    }

    // --- Login & logout ----------------------------------------------------

    public function test_login_and_register_screens_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Selamat datang kembali');
        $this->get('/register')->assertOk()->assertSee('Buat akun');
        $this->get('/forgot-password')->assertOk();
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = $this->makeUser();

        $this->post('/login', ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        $user = $this->makeUser();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'salah-total'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failures(): void
    {
        $user = $this->makeUser();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah']);
        }

        // Percobaan ke-6 ditolak walaupun password benar.
        $this->post('/login', ['email' => $user->email, 'password' => 'password123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logged_in_user_is_redirected_away_from_login(): void
    {
        $this->actingAs($this->makeUser())->get('/login')->assertRedirect('/dashboard');
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs($this->makeUser())->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    // --- Registrasi --------------------------------------------------------

    public function test_registration_rejects_short_password_and_duplicate_email(): void
    {
        $existing = $this->makeUser();

        $this->post('/register', [
            'name' => 'Baru', 'email' => 'baru@fitlog.test',
            'password' => 'pendek', 'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');

        $this->post('/register', [
            'name' => 'Dobel', 'email' => $existing->email,
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertSame(1, User::count());
    }

    // --- Reset password ----------------------------------------------------

    public function test_reset_password_flow(): void
    {
        Notification::fake();
        $user = $this->makeUser();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->get('/reset-password/'.$notification->token)->assertOk();

            $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])->assertSessionHasNoErrors()->assertRedirect('/login');

            return true;
        });

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }

    // --- Ganti password ----------------------------------------------------

    public function test_password_can_be_updated_with_correct_current_password(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->from('/profile')->put('/password', [
            'current_password' => 'password123',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }

    public function test_password_update_requires_correct_current_password(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->from('/profile')->put('/password', [
            'current_password' => 'bukan-password-saya',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertSessionHasErrorsIn('updatePassword', 'current_password');

        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
    }

    // --- Profil ------------------------------------------------------------

    public function test_profile_page_renders_and_updates(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Hapus akun');

        $this->actingAs($user)->patch('/profile', ['name' => 'Nama Baru', 'email' => 'baru@fitlog.test'])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@fitlog.test', $user->email);
    }

    public function test_profile_email_must_be_unique(): void
    {
        $this->makeUser('a@fitlog.test');
        $b = $this->makeUser('b@fitlog.test');

        $this->actingAs($b)->patch('/profile', ['name' => 'B', 'email' => 'a@fitlog.test'])
            ->assertSessionHasErrors('email');
    }

    public function test_account_deletion_requires_password_and_removes_data(): void
    {
        $user = $this->makeUser();
        $user->nutritionLogs()->create(['logged_at' => now()->toDateString(), 'food_name' => 'Nasi', 'calories' => 200]);

        $this->actingAs($user)->delete('/profile', ['password' => 'salah'])
            ->assertSessionHasErrorsIn('userDeletion', 'password');
        $this->assertNotNull(User::find($user->id));

        $this->actingAs($user)->delete('/profile', ['password' => 'password123'])->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull(User::find($user->id));
        $this->assertDatabaseCount('nutrition_logs', 0);
    }
}
