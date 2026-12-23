<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminLoginSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        RateLimiter::clear('admin-login:'.hash('sha256', 'admin@example.test|127.0.0.1'));
    }

    public function test_three_failed_attempts_temporarily_block_even_the_correct_password(): void
    {
        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'correct-password',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $this->post(route('admin.login.attempt'), [
                'username' => 'admin@example.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('username');
        }

        $this->post(route('admin.login.attempt'), [
            'username' => 'admin@example.test',
            'password' => 'correct-password',
        ])->assertSessionHasErrors(['username' => 'Terlalu banyak percobaan login. Coba lagi dalam 60 menit.']);
        $this->assertGuest();

        $this->travel(61)->minutes();
        $this->post(route('admin.login.attempt'), [
            'username' => 'admin@example.test',
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_successful_login_clears_previous_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'correct-password',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        for ($attempt = 0; $attempt < 2; $attempt++) {
            $this->post(route('admin.login.attempt'), [
                'username' => 'admin@example.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('username');
        }

        $this->post(route('admin.login.attempt'), [
            'username' => 'admin@example.test',
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.dashboard'));

        $key = 'admin-login:'.hash('sha256', 'admin@example.test|127.0.0.1');
        $this->assertSame(0, RateLimiter::attempts($key));
    }
}
