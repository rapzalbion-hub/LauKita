<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@novusnine.com'],
            [
                'name'     => 'Admin NOVUSNINE',
                'phone'    => '081234567890',
                'password' => Hash::make('admin123'),
            ]
        );

        $admin->assignRole('admin');

        $this->command->info('Admin user seeded: admin@novusnine.com / admin123');
    }
}
