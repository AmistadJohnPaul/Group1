<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * 🧩 Register a new user
     */
    public function register(Request $request)
    {
        // Validate input fields
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        // Create new user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
           'password' => bcrypt($request->password),
        ]);

        

        return response()->json([
            'message' => 'User registered successfully!',
            'user' => $user,
            'token' => $token
        ], 201);
    }

    /**
     * 🔐 User login
     */
    public function login(Request $request)
    {
        // Validate login input
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        // Check credentials
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Generate new token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ], 200);
    }

    /**
     * 🚪 Logout (invalidate token)
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete(); // revoke all tokens for this user

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    /**
     * 👤 Get current logged-in user info
     */
    public function userProfile(Request $request)
    {
        return response()->json($request->user());
    }
}
