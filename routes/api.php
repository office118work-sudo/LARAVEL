<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Api\UsableController;
use App\Http\Controllers\Api\DemoController;
use App\Http\Controllers\Api\EmpDepartController;
use App\Http\Controllers\Api\ForgotpasswordController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\ResourceController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
Route::get('/user', [AuthController::class, 'user']);
Route::post('/logout', [AuthController::class, 'logout']);

});
Route::get('/onetomany', [UsableController::class, 'insertData']);
Route::post('/manytomany', [DemoController::class, 'insert']);
Route::put('/students/{id}', [DemoController::class, 'update']);
Route::get('/manytoOne', [EmpDepartController::class, 'insertD']);
Route::get('/employee/{id}', [EmpDepartController::class, 'show']);
Route::get('/department/{id}', [EmpDepartController::class, 'showDepartment']);
Route::post('/emails/password', [ForgotpasswordController::class, 'sendResetLink']);
Route::post('password/reset', [ForgotpasswordController::class, 'resetPassword']);
Route::post('password/change', [ForgotpasswordController::class, 'changePassword']);
Route::post('/students/register', [StudentController::class, 'register']);
Route::get('/students/subject/{subject_id}', [StudentController::class, 'getBySubject']);
Route::get('/teachers', [TeacherController::class, 'indexT']); 
Route::get('/teachers/{id}', [TeacherController::class, 'show']); 
Route::get('/subTeachers', [TeacherController::class, 'subjectsWithTeachers']); 

Route::apiResource('profiles', ResourceController::class);




