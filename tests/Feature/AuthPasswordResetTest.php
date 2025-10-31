<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;

class AuthPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_password_reset_link()
    {
        $user = User::factory()->create(['email' => 'alice@example.com']);

        // Prevent actual mail transport during tests
        Mail::fake();

        $response = $this->postJson('/api/password/forgot', ['email' => 'alice@example.com']);

        $response->assertStatus(200);
    }

    public function test_user_can_reset_password_with_valid_token()
    {
        $user = User::factory()->create(['email' => 'bob@example.com']);

        // create token
        $token = Password::createToken($user);

        $response = $this->postJson('/api/password/reset', [
            'email' => 'bob@example.com',
            'token' => $token,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertStatus(200);
    }
}
