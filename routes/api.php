<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\ClassController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/student/login', [AuthController::class, 'studentLogin']);
Route::post('/teacher/login', [AuthController::class, 'teacherLogin']);

// Protected routes for students
Route::middleware(['auth:sanctum', 'student'])->group(function () {
    Route::post('/attendance/process', [AttendanceController::class, 'processAttendance']);
    Route::get('/student/profile', [StudentController::class, 'profile']);
    Route::get('/student/attendance/history', [StudentController::class, 'attendanceHistory']);
});

// Protected routes for teachers/admins
Route::middleware(['auth:sanctum', 'teacher'])->group(function () {
    Route::get('/classes', [ClassController::class, 'index']);
    Route::get('/classes/{id}/students', [ClassController::class, 'students']);
    Route::get('/classes/{id}/attendance', [ClassController::class, 'attendanceReport']);
});
