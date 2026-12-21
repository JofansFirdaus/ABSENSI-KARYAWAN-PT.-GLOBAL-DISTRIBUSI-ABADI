<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login()
    {
        $this->get('/')
            ->assertRedirect('/login');
    }

    public function test_user_can_login_with_username()
    {
        User::factory()->create([
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password-aman-123'),
        ]);

        $this->post('/login', [
            'login' => 'admin',
            'password' => 'password-aman-123',
        ])
            ->assertRedirect('/');

        $this->assertAuthenticated();
    }

    public function test_invalid_login_is_rejected()
    {
        $this->post('/login', [
            'login' => 'admin',
            'password' => 'password-salah',
        ])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout()
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
