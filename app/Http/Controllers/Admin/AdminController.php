<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Automatically ensure a default admin account exists.
     */
    public function __construct()
    {
        // Create a default admin if not yet existing
        if (!User::where('email', 'admin@shop.com')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@shop.com',
                'password' => Hash::make('admin123'), // default password
                'is_admin' => true,
            ]);
        }
    }

    /**
     * Show the shared login form (used by both users and admin).
     */
    public function showLoginForm()
    {
        return view('auth.login'); // ✅ uses the same login.blade.php as users
    }

    /**
     * Handle admin login authentication.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->is_admin) {
                return redirect()->route('admin.admindashboard')
                    ->with('success', 'Welcome back, Admin!');
            }

            // If not admin, redirect to user home/dashboard
            return redirect()->route('userdashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }
public function updateOrderStatus($id, Request $request)
{
    $order = Order::findOrFail($id);
    $order->status = $request->status; // e.g., 'Completed' or 'Cancelled'
    $order->save();

    return back()->with('success', 'Order status updated.');
}
    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        return view('admin.admindashboard'); // ✅ Create resources/views/admin/dashboard.blade.php
    }

    /**
     * Logout admin and redirect to login page.
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}