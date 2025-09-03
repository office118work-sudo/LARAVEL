<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run()
    {
        Subject::create(['name' => 'English']);
        Subject::create(['name' => 'Math']);
        Subject::create(['name' => 'Science']);
    }
}

