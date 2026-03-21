<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\UserRegistered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        // 1. VALIDATE INPUT
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            // Allow the user to pass a role: e.g., 'admin', 'chairman', 'teacher', 'student'
            'role' => 'required|string|in:admin,chairman,teacher,student' 
        ]);

        // 2. CREATE USER
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // 3. ASSIGN DYNAMIC ROLE
        // This takes whatever 'role' you send in Postman and assigns it
        $user->assignRole($request->role); 

        // 4. NOTIFY ADMIN
        try {
            $admin = User::role('admin')->first();
            if ($admin) {
                $admin->notify(new UserRegistered($user));
            }
        } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
            // Silently fail if 'admin' role doesn't exist in DB yet
        }

        // 5. CREATE TOKEN (Sanctum)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully as ' . $request->role,
            'token' => $token,
            'user' => $user->load('roles') // This shows the assigned role in the JSON response
        ]);
    }

    // Login (Remains the same, but loading roles is good practice)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        /** @var \App\Models\User $user **/
        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user->load('roles')
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}