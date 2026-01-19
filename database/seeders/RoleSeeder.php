<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'code' => 'super_admin',
                'description' => 'Super Administrator with full access to the system',
                'is_active' => true,
            ],
            [
                'name' => 'Admin',
                'code' => 'admin',
                'description' => 'Administrator with management access',
                'is_active' => true,
            ],
            [
                'name' => 'User',
                'code' => 'user',
                'description' => 'Regular user with limited access',
                'is_active' => true,
            ],
            [
                'name' => 'Guest',
                'code' => 'guest',
                'description' => 'Guest user with read-only access',
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
