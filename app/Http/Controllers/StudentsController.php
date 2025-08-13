<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentsController extends Controller
{
    /**
     * Display a listing of all students
     */
    public function index()
    {
        $students = Student::with('user')->get();
        
        return response()->json(['students' => $students]);
    }

    /**
     * Display the specified student with their courses
     */
    public function show($id)
    {
        $student = Student::with('user.courses.courseSessions')->findOrFail($id);
        
        return response()->json(['student' => $student]);
    }

    /**
     * Update student profile
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'Semail' => 'sometimes|required|email|unique:students,Semail,' . $id,
            'PhoneNB' => 'sometimes|required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $student->update($request->only(['name', 'Semail', 'PhoneNB']));

        // Update user name if provided
        if ($request->has('name')) {
            $student->user->update(['Name' => $request->name]);
        }

        return response()->json([
            'message' => 'Student profile updated successfully',
            'student' => $student->load('user')
        ]);
    }

    /**
     * Get student dashboard data
     */
    public function dashboard($studentId)
    {
        $student = user::with(['courses.courseSessions', 'student'])->findOrFail($studentId);
        
        return response()->json([
            'student' => [
                'id' => $student->id,
                'name' => $student->Name,
                'email' => $student->student->Semail,
                'phone' => $student->student->PhoneNB,
            ],
            'enrolled_courses' => $student->courses,
            'total_courses' => $student->courses->count(),
            'total_sessions' => $student->courses->sum(function($course) {
                return $course->courseSessions->count();
            })
        ]);
    }

    /**
     * Get student profile
     */
    public function profile($studentId)
    {
        $student = user::with('student')->findOrFail($studentId);
        
        return response()->json([
            'profile' => [
                'id' => $student->id,
                'name' => $student->Name,
                'username' => $student->Username,
                'email' => $student->student->Semail,
                'phone' => $student->student->PhoneNB,
                'student_id' => $student->student->student_id,
            ]
        ]);
    }

    /**
     * Get student's enrolled courses
     */
    public function enrolledCourses($studentId)
    {
        $student = user::with('courses.courseSessions')->findOrFail($studentId);
        
        return response()->json([
            'student' => $student->Name,
            'courses' => $student->courses
        ]);
    }

    /**
     * Search students
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        $students = Student::with('user')
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('Semail', 'LIKE', "%{$query}%")
            ->orWhere('student_id', 'LIKE', "%{$query}%")
            ->get();
        
        return response()->json(['students' => $students]);
    }
}
