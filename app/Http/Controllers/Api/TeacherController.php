<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Course;

class TeacherController extends Controller
{
    // 1️⃣ Get all teachers with subjects (courses)
    public function indexT()
    {
        $teachers = Teacher::with('courses')->get();

        return response()->json([
            'status' => true,
            'teachers' => $teachers
        ]);
    }

    // 2️⃣ Get single teacher by id with subjects
    public function show($id)
    {
        $teacher = Teacher::with('courses')->find($id);

        if (!$teacher) {
            return response()->json([
                'status' => false,
                'message' => 'Teacher not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'teacher' => $teacher
        ]);
    }

    // 3️⃣ Get all subjects with their teachers
    public function subjectsWithTeachers()
    {
        $courses = Course::with('teachers')->get();

        return response()->json([
            'status' => true,
            'subjects' => $courses
        ]);
    }
}
