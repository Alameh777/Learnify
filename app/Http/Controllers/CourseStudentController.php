<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\user;
use App\Models\course_student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseStudentController extends Controller
{
    /**
     * Display all course enrollments
     */
    public function index()
    {
        $enrollments = course_student::with(['course', 'user.student'])->get();
        
        return response()->json(['enrollments' => $enrollments]);
    }

    /**
     * Enroll a student in a course
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if enrollment already exists
        $existingEnrollment = course_student::where('course_id', $request->course_id)
            ->where('user_id', $request->user_id)
            ->first();

        if ($existingEnrollment) {
            return response()->json(['message' => 'Student is already enrolled in this course'], 409);
        }

        $enrollment = course_student::create([
            'course_id' => $request->course_id,
            'user_id' => $request->user_id,
        ]);

        return response()->json([
            'message' => 'Student enrolled successfully',
            'enrollment' => $enrollment->load(['course', 'user.student'])
        ], 201);
    }

    /**
     * Remove student enrollment from a course
     */
    public function destroy($id)
    {
        $enrollment = course_student::findOrFail($id);
        $enrollment->delete();

        return response()->json(['message' => 'Enrollment removed successfully']);
    }

    /**
     * Get enrollments for a specific course
     */
    public function getCourseEnrollments($courseId)
    {
        $enrollments = course_student::with('user.student')
            ->where('course_id', $courseId)
            ->get();

        return response()->json(['enrollments' => $enrollments]);
    }

    /**
     * Get enrollments for a specific student
     */
    public function getStudentEnrollments($userId)
    {
        $enrollments = course_student::with('course.courseSessions')
            ->where('user_id', $userId)
            ->get();

        return response()->json(['enrollments' => $enrollments]);
    }

    /**
     * Bulk enroll students in a course
     */
    public function bulkEnroll(Request $request, $courseId)
    {
        $validator = Validator::make($request->all(), [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $enrolledCount = 0;
        $alreadyEnrolled = 0;

        foreach ($request->user_ids as $userId) {
            $existingEnrollment = course_student::where('course_id', $courseId)
                ->where('user_id', $userId)
                ->first();

            if (!$existingEnrollment) {
                course_student::create([
                    'course_id' => $courseId,
                    'user_id' => $userId,
                ]);
                $enrolledCount++;
            } else {
                $alreadyEnrolled++;
            }
        }

        return response()->json([
            'message' => 'Bulk enrollment completed',
            'newly_enrolled' => $enrolledCount,
            'already_enrolled' => $alreadyEnrolled
        ]);
    }

    /**
     * Bulk remove students from a course
     */
    public function bulkRemove(Request $request, $courseId)
    {
        $validator = Validator::make($request->all(), [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $removedCount = course_student::where('course_id', $courseId)
            ->whereIn('user_id', $request->user_ids)
            ->delete();

        return response()->json([
            'message' => 'Students removed from course successfully',
            'removed_count' => $removedCount
        ]);
    }
}
