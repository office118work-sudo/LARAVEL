<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;

class EmpDepartController extends Controller
{
    public function insertD()
    {
        // Create a department
        $department = Department::create(['department' => 'IT']);

        // Add employees under that department
        $department->employees()->createMany([
            ['name' => 'Sahim'],
            ['name' => 'Lata'],
        ]);

        return "Employees added successfully!";
    }

    public function show($id)
    {
        $employee = Employee::with('departments')->find($id);
        return $employee;
    }

    public function showDepartment($id)
    {
        $department = Department::with('employees')->find($id);
        return $department;
    }
}
