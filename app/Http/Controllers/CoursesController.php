<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\user;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CoursesController extends Controller
{
    /**
     * Display a listing of all courses
     */
    public function index()
    {
        $courses = Course::with('courseSessions')->get();
        
        return response()->json(['courses' => $courses]);
    }

    /**
     * Store a newly created course
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'CName' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $course = Course::create([
            'CName' => $request->CName,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Course created successfully',
            'course' => $course
        ], 201);
    }

    /**
     * Display the specified course with sessions
     */
    public function show($id)
    {
        $course = Course::with('courseSessions')->findOrFail($id);
        
        return response()->json(['course' => $course]);
    }

    /**
     * Update the specified course
     */
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'CName' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $course->update($request->only(['CName', 'description']));

        return response()->json([
            'message' => 'Course updated successfully',
            'course' => $course
        ]);
    }

    /**
     * Remove the specified course
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return response()->json(['message' => 'Course deleted successfully']);
    }

    /**
     * Assign students to a course
     */
    public function assignStudents(Request $request, $courseId)
    {
        $validator = Validator::make($request->all(), [
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $course = Course::findOrFail($courseId);
        $course->users()->attach($request->student_ids);

        return response()->json([
            'message' => 'Students assigned to course successfully',
            'assigned_count' => count($request->student_ids)
        ]);
    }

    /**
     * Remove students from a course
     */
    public function removeStudents(Request $request, $courseId)
    {
        $validator = Validator::make($request->all(), [
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $course = Course::findOrFail($courseId);
        $course->users()->detach($request->student_ids);

        return response()->json([
            'message' => 'Students removed from course successfully',
            'removed_count' => count($request->student_ids)
        ]);
    }

    /**
     * Get students enrolled in a course
     */
    public function getEnrolledStudents($courseId)
    {
        $course = Course::with('users.student')->findOrFail($courseId);
        
        return response()->json([
            'course' => $course->CName,
            'students' => $course->users
        ]);
    }

    /**
     * Get courses for a specific student
     */
    public function getStudentCourses($studentId)
    {
        $student = user::with('courses.courseSessions')->findOrFail($studentId);
        
        return response()->json([
            'student' => $student->Name,
            'courses' => $student->courses
        ]);
    }
}
