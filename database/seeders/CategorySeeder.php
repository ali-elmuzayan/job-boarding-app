<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Backend Developer',
        ]);
        Category::create([
            'name' => 'Frontend Developer',
        ]);
        Category::create([
            'name' => 'Full Stack Developer',
        ]);

        Category::create([
            'name' => 'DevOps Engineer',
        ]);

        Category::create([
            'name' => 'Mobile Development',
        ]);

        Category::create([
            'name' => 'Cloud Engineer',
        ]);

        Category::create([
            'name' => 'Software Architect',
        ]);
    }
}
