<?php

namespace Database\Seeders;

use App\Models\Project;

use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Defult Some Projects in DB

        Project::create(['name'=>'Project 1']);
        Project::create(['name'=>'Project 2']);
        Project::create(['name'=>'Project 3']);
        Project::create(['name'=>'Project 4']);

    }
}
