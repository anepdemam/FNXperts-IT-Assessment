<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Create 15 Companies
        $companies = \App\Models\Company::factory(15)->create();

        // 3. Create 50 Employees distributed among companies
        \App\Models\Employee::factory(50)->recycle($companies)->create();
    }
}
