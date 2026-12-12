<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/auth/register', [
            'name' => 'Mahasiswa Test',
            'email' => 'mahasiswa@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('has_character', false);

        $this->assertAuthenticated();

        $user = User::where(
            'email',
            'mahasiswa@example.com'
        )->firstOrFail();

        $this->assertTrue(
            Hash::check('Password123!', $user->password)
        );

        $this->assertDatabaseHas('learning_progress', [
            'user_id' => $user->id,
            'total_xp' => 0,
            'level' => 1,
            'study_streak' => 0,
        ]);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'mahasiswa@example.com',
        ]);

        $this->postJson('/auth/register', [
            'name' => 'Mahasiswa Test',
            'email' => 'mahasiswa@example.com',
            'password' => 'Password123!',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors('email');
    }

    public function test_short_password_is_rejected(): void
    {
        $this->postJson('/auth/register', [
            'name' => 'Mahasiswa Test',
            'email' => 'mahasiswa@example.com',
            'password' => '123456',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors('password');
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'mahasiswa@example.com',
            'password' => 'Password123!',
        ]);

        $this->postJson('/auth/login', [
            'email' => 'mahasiswa@example.com',
            'password' => 'Password123!',
        ])->assertOk()
          ->assertJsonPath('success', true);

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'mahasiswa@example.com',
            'password' => 'Password123!',
        ]);

        $this->postJson('/auth/login', [
            'email' => 'mahasiswa@example.com',
            'password' => 'WrongPassword!',
        ])->assertUnprocessable()
          ->assertJsonPath('success', false);

        $this->assertGuest();
    }

    public function test_guest_cannot_access_user_session(): void
    {
        $this->getJson('/auth/me')
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_access_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/auth/me')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/auth/login', [
                'email' => 'unknown@example.com',
                'password' => 'WrongPassword!',
            ])->assertUnprocessable();
        }

        $this->postJson('/auth/login', [
            'email' => 'unknown@example.com',
            'password' => 'WrongPassword!',
        ])->assertStatus(429);
    }
}
