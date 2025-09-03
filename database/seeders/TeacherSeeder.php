<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\Course;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        // create subjects (courses)
        $subjectNames = ['Math', 'English', 'Science', 'History', 'Geography'];
        foreach ($subjectNames as $name) {
            Course::firstOrCreate(['name' => $name]);
        }

        $courses = Course::all();

        // create teachers and assign random subjects
        Teacher::factory()->count(10)->create()->each(function ($teacher) use ($courses) {
            $teacher->courses()->attach(
                $courses->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}
