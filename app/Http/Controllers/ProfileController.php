<?php

namespace App\Http\Controllers;

use App\Models\user;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Get student profile
     */
    public function show($studentId)
    {
        $user = user::with('student')->findOrFail($studentId);
        
        return response()->json([
            'profile' => [
                'id' => $user->id,
                'name' => $user->Name,
                'username' => $user->Username,
                'email' => $user->student->Semail,
                'phone' => $user->student->PhoneNB,
                'student_id' => $user->student->student_id,
                'created_at' => $user->created_at,
            ]
        ]);
    }

    /**
     * Update student profile
     */
    public function update(Request $request, $studentId)
    {
        $user = user::with('student')->findOrFail($studentId);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:students,Semail,' . $user->student->id,
            'phone' => 'sometimes|required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Update user name if provided
        if ($request->has('name')) {
            $user->update(['Name' => $request->name]);
        }

        // Update student information
        $studentData = [];
        if ($request->has('email')) {
            $studentData['Semail'] = $request->email;
        }
        if ($request->has('phone')) {
            $studentData['PhoneNB'] = $request->phone;
        }

        if (!empty($studentData)) {
            $user->student->update($studentData);
        }

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $user->fresh('student')
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request, $studentId)
    {
        $user = user::findOrFail($studentId);

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
            'new_password_confirmation' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 401);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json(['message' => 'Password updated successfully']);
    }

    /**
     * Get student account settings
     */
    public function settings($studentId)
    {
        $user = user::with('student')->findOrFail($studentId);
        
        return response()->json([
            'settings' => [
                'notifications_enabled' => true, // Default setting
                'email_notifications' => true,
                'account_created' => $user->created_at,
                'last_login' => $user->updated_at,
            ]
        ]);
    }

    /**
     * Update account settings
     */
    public function updateSettings(Request $request, $studentId)
    {
        $validator = Validator::make($request->all(), [
            'notifications_enabled' => 'sometimes|boolean',
            'email_notifications' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // In a real application, you would store these settings in a separate table
        // For now, we'll just return success
        return response()->json([
            'message' => 'Settings updated successfully',
            'settings' => $request->only(['notifications_enabled', 'email_notifications'])
        ]);
    }
}
