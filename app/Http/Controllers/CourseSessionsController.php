<?php

namespace App\Http\Controllers;

use App\Models\CourseSession;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CourseSessionsController extends Controller
{
    /**
     * Display a listing of sessions for a specific course
     */
    public function index($courseId)
    {
        $course = Course::with('courseSessions')->findOrFail($courseId);
        
        return response()->json([
            'course' => $course,
            'sessions' => $course->courseSessions
        ]);
    }

    /**
     * Store a newly created session in storage
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:mp4,avi,mov,pdf,doc,docx|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('course_sessions', $fileName, 'public');

        $session = CourseSession::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'file_url' => Storage::url($filePath),
        ]);

        return response()->json([
            'message' => 'Session created successfully',
            'session' => $session
        ], 201);
    }

    /**
     * Display the specified session
     */
    public function show($id)
    {
        $session = CourseSession::with('course')->findOrFail($id);
        
        return response()->json(['session' => $session]);
    }

    /**
     * Update the specified session
     */
    public function update(Request $request, $id)
    {
        $session = CourseSession::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'file' => 'sometimes|required|file|mimes:mp4,avi,mov,pdf,doc,docx|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = ['title' => $request->title];

        if ($request->hasFile('file')) {
            // Delete old file
            if ($session->file_url) {
                $oldPath = str_replace('/storage/', '', $session->file_url);
                Storage::disk('public')->delete($oldPath);
            }

            // Upload new file
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('course_sessions', $fileName, 'public');
            $data['file_url'] = Storage::url($filePath);
        }

        $session->update($data);

        return response()->json([
            'message' => 'Session updated successfully',
            'session' => $session
        ]);
    }

    /**
     * Remove the specified session
     */
    public function destroy($id)
    {
        $session = CourseSession::findOrFail($id);

        // Delete file from storage
        if ($session->file_url) {
            $filePath = str_replace('/storage/', '', $session->file_url);
            Storage::disk('public')->delete($filePath);
        }

        $session->delete();

        return response()->json(['message' => 'Session deleted successfully']);
    }

    /**
     * Get sessions for a specific course (for students)
     */
    public function getCourseSessions($courseId)
    {
        $sessions = CourseSession::where('course_id', $courseId)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json(['sessions' => $sessions]);
    }
}
