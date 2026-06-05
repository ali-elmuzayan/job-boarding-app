<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\User;
use App\Models\Company;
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
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $this->call([
            CategorySeeder::class,
        ]);

        Company::factory()->count(10)->create();


        // TODO: create Job Vacancies 
        // TODO: create applications 
        // TODO: create resumes 

    }
}