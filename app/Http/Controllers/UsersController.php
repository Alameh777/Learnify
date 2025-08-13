<?php

namespace App\Http\Controllers;

use App\Models\user;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    /**
     * Display a listing of all users
     */
    public function index()
    {
        $users = user::with('student')->get();
        
        return response()->json(['users' => $users]);
    }

    /**
     * Display the specified user
     */
    public function show($id)
    {
        $user = user::with('student.courses')->findOrFail($id);
        
        return response()->json(['user' => $user]);
    }

    /**
     * Update user information
     */
    public function update(Request $request, $id)
    {
        $user = user::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'Name' => 'sometimes|required|string|max:255',
            'Username' => 'sometimes|required|string|unique:users,Username,' . $id,
            'Role' => 'sometimes|required|in:Admin,Student',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update($request->only(['Name', 'Username', 'Role']));

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->load('student')
        ]);
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        $user = user::findOrFail($id);
        
        // Delete associated student record if exists
        if ($user->student) {
            $user->student->delete();
        }
        
        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }

    /**
     * Create admin user
     */
    public function createAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,Username',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = user::create([
            'Name' => $request->name,
            'Username' => $request->username,
            'password' => Hash::make($request->password),
            'Role' => 'Admin',
        ]);

        return response()->json([
            'message' => 'Admin user created successfully',
            'user' => $user
        ], 201);
    }

    /**
     * Reset user password
     */
    public function resetPassword(Request $request, $id)
    {
        $user = user::findOrFail($id);
        
        $newPassword = Str::random(10);
        
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return response()->json([
            'message' => 'Password reset successfully',
            'new_password' => $newPassword // This should be sent via email in production
        ]);
    }

    /**
     * Get system statistics
     */
    public function statistics()
    {
        $totalUsers = user::count();
        $totalStudents = Student::count();
        $totalAdmins = user::where('Role', 'Admin')->count();
        
        return response()->json([
            'statistics' => [
                'total_users' => $totalUsers,
                'total_students' => $totalStudents,
                'total_admins' => $totalAdmins,
            ]
        ]);
    }

    /**
     * Search users
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        $users = user::with('student')
            ->where('Name', 'LIKE', "%{$query}%")
            ->orWhere('Username', 'LIKE', "%{$query}%")
            ->orWhere('Role', 'LIKE', "%{$query}%")
            ->get();
        
        return response()->json(['users' => $users]);
    }
}
