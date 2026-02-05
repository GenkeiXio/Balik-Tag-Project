<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin01@gmail.com'], // unique identifier
            [
                'name' => 'System Admin',
                'password' => Hash::make('admin01'),
                'role' => 'admin',
                'status' => 'active'
            ]
        );
    }
}
