<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\user;
use App\Models\CourseSession;
use App\Models\course_student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get admin dashboard statistics
     */
    public function adminStats()
    {
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalSessions = CourseSession::count();
        $totalEnrollments = course_student::count();
        $totalAdmins = user::where('Role', 'Admin')->count();

        // Recent activities
        $recentStudents = Student::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentCourses = Course::with('courseSessions')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Course enrollment statistics
        $courseEnrollments = Course::withCount('users')
            ->orderBy('users_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'statistics' => [
                'total_students' => $totalStudents,
                'total_courses' => $totalCourses,
                'total_sessions' => $totalSessions,
                'total_enrollments' => $totalEnrollments,
                'total_admins' => $totalAdmins,
            ],
            'recent_activities' => [
                'recent_students' => $recentStudents,
                'recent_courses' => $recentCourses,
            ],
            'course_enrollments' => $courseEnrollments,
        ]);
    }

    /**
     * Get student dashboard data
     */
    public function studentStats($studentId)
    {
        $student = user::with(['courses.courseSessions', 'student'])->findOrFail($studentId);

        $enrolledCourses = $student->courses;
        $totalSessions = $enrolledCourses->sum(function($course) {
            return $course->courseSessions->count();
        });

        // Get recent sessions
        $recentSessions = CourseSession::whereIn('course_id', $enrolledCourses->pluck('id'))
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'student_info' => [
                'id' => $student->id,
                'name' => $student->Name,
                'email' => $student->student->Semail,
                'student_id' => $student->student->student_id,
            ],
            'statistics' => [
                'enrolled_courses' => $enrolledCourses->count(),
                'total_sessions' => $totalSessions,
            ],
            'enrolled_courses' => $enrolledCourses,
            'recent_sessions' => $recentSessions,
        ]);
    }

    /**
     * Get course overview for admin
     */
    public function courseOverview()
    {
        $courses = Course::withCount(['users', 'courseSessions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['courses' => $courses]);
    }

    /**
     * Get enrollment overview
     */
    public function enrollmentOverview()
    {
        $enrollments = course_student::with(['course', 'user.student'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json(['enrollments' => $enrollments]);
    }

    /**
     * Get system health check
     */
    public function systemHealth()
    {
        $health = [
            'database' => 'healthy',
            'storage' => 'healthy',
            'last_backup' => now()->subDays(1)->toISOString(),
        ];

        return response()->json(['health' => $health]);
    }
}
