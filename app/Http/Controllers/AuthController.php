<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display the login page
    public function showLogin()
    {
        // Load the login view from resources/views/login.blade.php
        return view('login');
    }

    // Handle user login and role-based redirection
    public function login(Request $request)
    {
        // Extract email and password from request
        $credentials = $request->only('email', 'password');

        // Attempt to authenticate the user
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Redirect user based on their role
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            } elseif ($user->role === 'supervisor') {
                return redirect('/supervisor/dashboard');
            } elseif ($user->role === 'student') {
                return redirect('/student/dashboard');
            }

            // Default fallback redirect
            return redirect('/');
        }

        // If authentication fails, return with error message
        return back()->withErrors(['email' => 'Invalid email or password']);
    }

    // Handle user logout and session cleanup
    public function logout(Request $request)
    {
        // Logout the current user
        Auth::logout();

        // Invalidate current session and regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect user back to login page
        return redirect('/');
    }
}
