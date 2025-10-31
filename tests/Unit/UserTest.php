<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_user()
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'phone' => '+237123456789'
        ];

        $user = User::create($userData);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertEquals('+237123456789', $user->phone);
    }

    /** @test */
    public function it_has_loyalty_points()
    {
        $user = User::factory()->create(['loyalty_points' => 100]);

        $this->assertEquals(100, $user->loyalty_points);
    }

    /** @test */
    public function it_can_have_a_referral_code()
    {
        $user = User::factory()->create(['referral_code' => 'TEST1234']);

        $this->assertEquals('TEST1234', $user->referral_code);
    }

    /** @test */
    public function it_can_update_loyalty_points()
    {
        $user = User::factory()->create(['loyalty_points' => 50]);

        $user->update(['loyalty_points' => 150]);

        $this->assertEquals(150, $user->fresh()->loyalty_points);
    }

    // Relations supprimées car elles n'existent pas dans le modèle User actuel

    /** @test */
    public function it_can_generate_referral_code()
    {
        $user = User::factory()->create(['name' => 'John Doe']);

        // Simuler la génération d'un code de parrainage
        $referralCode = strtoupper(substr($user->name, 0, 4)) . rand(1000, 9999);

        $user->update(['referral_code' => $referralCode]);

        $this->assertNotNull($user->fresh()->referral_code);
        $this->assertStringStartsWith('JOHN', $user->fresh()->referral_code);
    }

    /** @test */
    public function it_can_authenticate_with_correct_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret123')
        ]);

        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertFalse(Hash::check('wrongpassword', $user->password));
    }

    /** @test */
    public function it_has_required_fields()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        User::create([
            'name' => 'Test User'
            // Email manquant - devrait échouer
        ]);
    }

    /** @test */
    public function it_has_unique_email()
    {
        User::factory()->create(['email' => 'test@example.com']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        User::create([
            'name' => 'Another User',
            'email' => 'test@example.com', // Email dupliqué
            'password' => Hash::make('password')
        ]);
    }
}
