<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class SimpleUserTest extends TestCase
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

    /** @test */
    public function it_can_be_created_with_factory()
    {
        $user = User::factory()->create();

        $this->assertInstanceOf(User::class, $user);
        $this->assertNotNull($user->name);
        $this->assertNotNull($user->email);
        $this->assertNotNull($user->password);
    }

    /** @test */
    public function it_can_be_updated()
    {
        $user = User::factory()->create(['name' => 'Original Name']);

        $user->update(['name' => 'Updated Name']);

        $this->assertEquals('Updated Name', $user->fresh()->name);
    }

    /** @test */
    public function it_can_be_deleted()
    {
        $user = User::factory()->create();
        $userId = $user->id;

        $user->delete();

        $this->assertNull(User::find($userId));
    }

    /** @test */
    public function it_can_have_null_phone()
    {
        $user = User::factory()->create(['phone' => null]);

        $this->assertNull($user->phone);
    }

    /** @test */
    public function it_can_have_null_referral_code()
    {
        $user = User::factory()->create(['referral_code' => null]);

        $this->assertNull($user->referral_code);
    }

    /** @test */
    public function it_can_have_zero_loyalty_points()
    {
        $user = User::factory()->create(['loyalty_points' => 0]);

        $this->assertEquals(0, $user->loyalty_points);
    }

    /** @test */
    public function it_can_have_high_loyalty_points()
    {
        $user = User::factory()->create(['loyalty_points' => 10000]);

        $this->assertEquals(10000, $user->loyalty_points);
    }
}
