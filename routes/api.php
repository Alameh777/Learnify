<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\CourseSessionsController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\CourseStudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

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

// Public routes (no authentication required)
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    
    // Authentication routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/update-password', [AuthController::class, 'updatePassword']);
    
    // Dashboard routes
    Route::get('/dashboard/admin', [DashboardController::class, 'adminStats']);
    Route::get('/dashboard/student/{studentId}', [DashboardController::class, 'studentStats']);
    Route::get('/dashboard/courses', [DashboardController::class, 'courseOverview']);
    Route::get('/dashboard/enrollments', [DashboardController::class, 'enrollmentOverview']);
    Route::get('/dashboard/health', [DashboardController::class, 'systemHealth']);
    
    // Profile routes
    Route::get('/profile/{studentId}', [ProfileController::class, 'show']);
    Route::put('/profile/{studentId}', [ProfileController::class, 'update']);
    Route::post('/profile/{studentId}/password', [ProfileController::class, 'updatePassword']);
    Route::get('/profile/{studentId}/settings', [ProfileController::class, 'settings']);
    Route::put('/profile/{studentId}/settings', [ProfileController::class, 'updateSettings']);
    
    // Courses routes
    Route::get('/courses', [CoursesController::class, 'index']);
    Route::post('/courses', [CoursesController::class, 'store']);
    Route::get('/courses/{id}', [CoursesController::class, 'show']);
    Route::put('/courses/{id}', [CoursesController::class, 'update']);
    Route::delete('/courses/{id}', [CoursesController::class, 'destroy']);
    Route::post('/courses/{courseId}/assign-students', [CoursesController::class, 'assignStudents']);
    Route::post('/courses/{courseId}/remove-students', [CoursesController::class, 'removeStudents']);
    Route::get('/courses/{courseId}/enrolled-students', [CoursesController::class, 'getEnrolledStudents']);
    Route::get('/students/{studentId}/courses', [CoursesController::class, 'getStudentCourses']);
    
    // Course Sessions routes
    Route::get('/courses/{courseId}/sessions', [CourseSessionsController::class, 'index']);
    Route::post('/sessions', [CourseSessionsController::class, 'store']);
    Route::get('/sessions/{id}', [CourseSessionsController::class, 'show']);
    Route::put('/sessions/{id}', [CourseSessionsController::class, 'update']);
    Route::delete('/sessions/{id}', [CourseSessionsController::class, 'destroy']);
    Route::get('/courses/{courseId}/sessions-list', [CourseSessionsController::class, 'getCourseSessions']);
    
    // Students routes
    Route::get('/students', [StudentsController::class, 'index']);
    Route::get('/students/{id}', [StudentsController::class, 'show']);
    Route::put('/students/{id}', [StudentsController::class, 'update']);
    Route::get('/students/{studentId}/dashboard', [StudentsController::class, 'dashboard']);
    Route::get('/students/{studentId}/profile', [StudentsController::class, 'profile']);
    Route::get('/students/{studentId}/enrolled-courses', [StudentsController::class, 'enrolledCourses']);
    Route::get('/students/search', [StudentsController::class, 'search']);
    
    // Course-Student enrollment routes
    Route::get('/enrollments', [CourseStudentController::class, 'index']);
    Route::post('/enrollments', [CourseStudentController::class, 'store']);
    Route::delete('/enrollments/{id}', [CourseStudentController::class, 'destroy']);
    Route::get('/courses/{courseId}/enrollments', [CourseStudentController::class, 'getCourseEnrollments']);
    Route::get('/students/{userId}/enrollments', [CourseStudentController::class, 'getStudentEnrollments']);
    Route::post('/courses/{courseId}/bulk-enroll', [CourseStudentController::class, 'bulkEnroll']);
    Route::post('/courses/{courseId}/bulk-remove', [CourseStudentController::class, 'bulkRemove']);
    
    // Admin routes (Admin role required)
    Route::middleware('role:Admin')->group(function () {
        
        // Users management (Admin only)
        Route::get('/users', [UsersController::class, 'index']);
        Route::get('/users/{id}', [UsersController::class, 'show']);
        Route::put('/users/{id}', [UsersController::class, 'update']);
        Route::delete('/users/{id}', [UsersController::class, 'destroy']);
        Route::post('/users/admin', [UsersController::class, 'createAdmin']);
        Route::post('/users/{id}/reset-password', [UsersController::class, 'resetPassword']);
        Route::get('/users/statistics', [UsersController::class, 'statistics']);
        Route::get('/users/search', [UsersController::class, 'search']);
        
    });
    
});

// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});
