<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Change these passwords after your first login.
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin', 'role' => 'admin', 'password' => 'password'],
        );

        User::firstOrCreate(
            ['email' => 'staff@gmail.com'],
            ['name' => 'Staff', 'role' => 'staff', 'password' => 'password'],
        );

        Category::firstOrCreate(['name' => 'General'], ['description' => 'Default category']);

        Supplier::firstOrCreate(['name' => 'Sample Supplier'], ['phone' => '000-000-0000']);
    }
}
