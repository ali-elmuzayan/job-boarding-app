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
        // seed the root admin & default users if there
        $this->call(
            UserSeeder::class);

        // Create Job Categories
        
        // Create Some Companies & user with role owner as company owner 

        // create some vacancies for those companies

        // create some applications for those vacancies with teh demo resumes 

    }

}
