<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin account
        User::updateOrCreate(
            ['email' => 'admin@shopflow.com'],
            [
                'name'           => 'Admin',
                'username'       => 'admin',
                'email'          => 'admin@shopflow.com',
                'role'           => 'admin',
                'store'          => 'Main Store',
                'store_password' => Hash::make('admin123'),
            ]
        );

        // Create a sample staff account
        User::updateOrCreate(
            ['email' => 'staff@shopflow.com'],
            [
                'name'           => 'Staff One',
                'username'       => 'staff1',
                'email'          => 'staff@shopflow.com',
                'role'           => 'user',
                'store'          => 'Branch A',
                'store_password' => Hash::make('staff123'),
            ]
        );
    }
}
