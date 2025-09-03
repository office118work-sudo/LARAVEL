<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;

class CourseFactory extends Factory
{ 
    protected $model = Course::class;

    public function definition()
    {
        $subjects = ['Math', 'English', 'Science', 'History', 'Geography', 'Biology', 'Physics', 'Chemistry', 'Economics', 'Computer Science'];

        return [
            'name' => $this->faker->unique()->randomElement($subjects),
        ];
    }
}
