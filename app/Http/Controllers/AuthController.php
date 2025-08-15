<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new student
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students,Semail',
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Generate unique username and password
        $username = 'student_' . Str::random(8);
        $password = Str::random(10);

        // Create user account
        $user = User::create([
            'Name' => $request->name,
            'Username' => $username,
            'password' => Hash::make($password),
            'Role' => 'Student',
        ]);

        // Create student profile
        $student = Student::create([
            'user_id' => $user->id,
            'student_id' => 'STU' . str_pad($user->id, 6, '0', STR_PAD_LEFT),
            'name' => $request->name,
            'Semail' => $request->email,
            'PhoneNB' => $request->phone,
        ]);

        return response()->json([
            'message' => 'Student registered successfully',
            'user' => [
                'id' => $user->id,
                'name' => $user->Name,
                'username' => $username,
                'password' => $password, // This should be sent via email in production
                'email' => $request->email,
                'phone' => $request->phone,
            ]
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('Username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Generate JWT token (you'll need to implement JWT package)
        $token = $this->generateJWTToken($user);

        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->Name,
                'username' => $user->Username,
                'role' => $user->Role,
            ],
            'token' => $token,
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        // Invalidate JWT token (implement based on your JWT package)
        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 401);
        }

        User::where('id', $user->id)->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json(['message' => 'Password updated successfully']);
    }

    /**
     * Generate JWT token (placeholder - implement with JWT package)
     */
    private function generateJWTToken($user)
    {
        // This is a placeholder. You'll need to implement JWT token generation
        // using a package like tymon/jwt-auth or similar
        return 'jwt_token_placeholder_' . $user->id;
    }
}
