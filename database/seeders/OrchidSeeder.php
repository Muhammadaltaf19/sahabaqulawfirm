<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Orchid\Platform\Models\Role;

class OrchidSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin role
        $adminRole = Role::firstOrCreate([
            'slug' => 'admin',
            'name' => 'Administrator',
        ]);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@sahabaqu.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        // Attach admin role to users
        foreach ([$admin] as $user) {
            if (!$user->roles()->where('role_id', $adminRole->id)->exists()) {
                $user->roles()->attach($adminRole);
            }
        }

        $this->command->info('Admin created successfully!');
        $this->command->info('Email: admin@sahabaqu.com');
        $this->command->info('Password: admin123');
        $this->command->info('Note: Anda bisa menambah admin baru dari panel Orchid atau dengan seeder terpisah.');
    }
}

