<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hasAdmin = Role::query()->where('name', 'admin')->exists();
        $hasStaff = Role::query()->where('name', 'staff')->exists();

        if (! $hasAdmin || ! $hasStaff) {
            throw new RuntimeException('UserSeeder requires admin and staff roles to exist.');
        }

        User::factory()
            ->admin()
            ->create([
                'name' => 'Admin User',
                'email' => 'admin@library.local',
            ]);

        User::factory()
            ->staff()
            ->count(2)
            ->sequence(
                [
                    'name' => 'Staff User 1',
                    'email' => 'staff1@library.local',
                ],
                [
                    'name' => 'Staff User 2',
                    'email' => 'staff2@library.local',
                ]
            )
            ->create();
    }
}
