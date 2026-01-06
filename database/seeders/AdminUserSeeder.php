<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari atau buat admin user
        $admin = User::where('email', 'admin@sahabaqu.com')->first();

        if (!$admin) {
            // Buat user baru
            $admin = User::create([
                'name' => 'Admin Sahabaqu',
                'email' => 'admin@sahabaqu.com',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]);
            $this->command->info('✅ Admin user berhasil dibuat!');
        } else {
            // Update user yang sudah ada
            $admin->name = 'Admin Sahabaqu';
            $admin->password = Hash::make('admin123'); // Reset password
            $admin->is_admin = true;
            $admin->save();
            $this->command->info('✅ Admin user berhasil diupdate!');
        }

        $this->command->info('📧 Email: admin@sahabaqu.com');
        $this->command->info('🔑 Password: admin123');
        $this->command->warn('⚠️  SILAKAN GANTI PASSWORD SETELAH LOGIN PERTAMA KALI!');
    }
}
