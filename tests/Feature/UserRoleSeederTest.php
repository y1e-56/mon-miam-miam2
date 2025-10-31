<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Database\Seeders\UserRoleSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use App\Models\User;

class UserRoleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_role_seeder_assigns_admin_role()
    {
    // Ensure roles exist first
    $this->seed(RolesAndPermissionsSeeder::class);
    // run the seeder we want to test
    $this->seed(UserRoleSeeder::class);

        $admin = User::where('email', 'admin@miammiam.com')->first();
        $this->assertNotNull($admin, 'Admin user should be created by seeder');

        $this->assertTrue($admin->hasRole('admin'), 'Admin user should have role admin');
    }
}
