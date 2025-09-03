<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Subject;

class StudentController extends Controller
{
  
    // Register student with subject
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'subject_id' => 'required|exists:subjects,id'
        ]);

        $student = Student::create([
            'name' => $request->name,
            'subject_id' => $request->subject_id,
        ]);

        return response()->json([
            'message' => 'Student registered successfully',
            'student' => $student
        ]);
    }

    // List students by subject
    public function getBySubject($subject_id)
    {
        $students = Student::with('subject')->where('subject_id', $subject_id)->get();

        return response()->json([
            'subject' => Subject::find($subject_id),
            'students' => $students
        ]);
    }
}

