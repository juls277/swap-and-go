<?php

namespace Tests\Feature;
use App\Models\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Gate;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_registration_always_creates_a_student(): void
    {
        $response = $this->post('/register', [
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'moderator',
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'student@example.com',
            'role' => 'student',
        ]);
    }
    public function test_user_can_log_in(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/logout');

        $response->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_student_does_not_have_moderator_permission(): void
{
    $user = User::factory()->create([
        'role' => 'student',
    ]);

    $allowed = Gate::forUser($user)->allows('moderator');

    $this->assertFalse($allowed);
}

public function test_moderator_has_moderator_permission(): void
{
    $user = User::factory()->create([
        'role' => 'moderator',
    ]);

    $allowed = Gate::forUser($user)->allows('moderator');

    $this->assertTrue($allowed);
}

}
