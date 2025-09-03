<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;
use App\Models\Subject;

class DemoController extends Controller
{
    
   public function insert(Request $request)
{
    $request->validate([
        'students' => 'required|array',
        'students.*.name' => 'required|string',
        'students.*.address' => 'required|string',
        'students.*.address' => 'required|string',
        'students.*.course_id' => 'nullable|string',
        'students.*.subject_id' => 'nullable|string',
    ]);

    $course1 = Course::firstOrCreate(['courses' => 'Arts']);
    $course2 = Course::firstOrCreate(['courses' => 'Science']);
    $course3 = Course::firstOrCreate(['courses' => 'Commerce']);

    $subject1 = Subject::firstOrCreate(['subjects' => 'Bio']);
    $subject2 = Subject::firstOrCreate(['subjects' => 'Phy']);
    $subject3 = Subject::firstOrCreate(['subjects' => 'Chem']);

    foreach ($request->students as $stu) {
        $student = Student::create([
            'name' => $stu['name'],
            'address' => $stu['address'],
            'course_id' => $stu['course_id'],
            'subject_id' => $stu['subject_id']
        ]);

        $student->courses()->attach([$course1->id, $course2->id, $course3->id]);
        $student->subjects()->attach([$subject1->id, $subject2->id, $subject3->id]);
    }

    return response()->json([
        'message' => 'Students, courses, and subjects inserted successfully!'
    ]);
}


public function update(Request $request)
{
    $request->validate([
        'students' => 'required|array',
        'students.*.id' => 'required|integer|exists:students,id',
        'students.*.name' => 'sometimes|string',
        'students.*.address' => 'sometimes|string',
    ]);

    foreach ($request->students as $stu) {
        $student = Student::findOrFail($stu['id']);

        // Update basic details
        $student->update([
            'name' => $stu['name'] ?? $student->name,
            'address' => $stu['address'] ?? $student->address,
        ]);

        // Update courses if provided
        if (isset($stu['courses'])) {
            $courseIds = [];
            foreach ($stu['courses'] as $courseName) {
                $course = Course::firstOrCreate(['courses' => $courseName]);
                $courseIds[] = $course->id;
            }
            $student->courses()->sync($courseIds);
        }

        // Update subjects if provided
        if (isset($stu['subjects'])) {
            $subjectIds = [];
            foreach ($stu['subjects'] as $subjectName) {
                $subject = Subject::firstOrCreate(['subjects' => $subjectName]);
                $subjectIds[] = $subject->id;
            }
            $student->subjects()->sync($subjectIds);
        }
    }

    return response()->json([
        'message' => 'Students updated successfully!'
    ]);
}

}
