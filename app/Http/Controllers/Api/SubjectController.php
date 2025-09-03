<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
   // Get all subjects
    public function index()
    {
        $subjects = Subject::all();

        return response()->json([
            'status' => true,
            'subjects' => $subjects
        ]);
    }
}

