<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    /**
     * Show the login form
     */
    public function showLogin()
    {
        // If already logged in, redirect to blogs list
        if (Session::has('admin_logged_in')) {
            return redirect()->route('admin.blogs.index');
        }
        
        return view('admin.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        // Validate the input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');
        
        // Hash password with MD5
        $hashedPassword = md5($password);

        try {
            // Query the user table
            $user = DB::table('user')
                ->where('user_name', $username)
                ->first();

            // Check if user exists and password matches
            if ($user && $user->password === $hashedPassword) {
                // Set session
                Session::put('admin_logged_in', true);
                Session::put('admin_id', $user->user_id);
                Session::put('admin_username', $user->user_name);
                Session::put('admin_name', $user->name);
                
                // Remember me functionality
                if ($request->has('remember')) {
                    Session::put('admin_remember', true);
                }

                return redirect()->route('admin.blogs.index')->with('success', 'Login successful!');
            }

            // Login failed
            return back()->with('error', 'Invalid username or password. Please try again.');

        } catch (\Exception $e) {
            return back()->with('error', 'Database connection error: ' . $e->getMessage());
        }
    }

    /**
     * Show the dashboard
     */
    public function dashboard()
    {
        // Check if admin is logged in
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        $adminUsername = Session::get('admin_name', Session::get('admin_username', 'Admin'));

        return view('admin.dashboard', compact('adminUsername'));
    }

    /**
     * Handle logout
     */
    public function logout()
    {
        Session::forget('admin_logged_in');
        Session::forget('admin_id');
        Session::forget('admin_username');
        Session::forget('admin_name');
        Session::forget('admin_remember');
        
        return redirect()->route('admin.login')->with('success', 'You have been logged out successfully.');
    }
}