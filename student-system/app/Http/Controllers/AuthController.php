<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login for both admin and students.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended('/dashboard');
            }

            return redirect()->intended('/student/dashboard');
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Invalid credentials. Please check your username and password.']);
    }

    /**
     * Show the student signup form.
     */
    public function showSignup()
    {
        return view('auth.signup');
    }

    /**
     * Handle student signup.
     */
    public function signup(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string|size:8',
            'password'   => 'required|string|min:6|confirmed',
        ]);

        // Check if the student record exists
        $student = Student::where('student_id', $request->student_id)->first();

        if (!$student) {
            return back()
                ->withInput($request->only('student_id'))
                ->withErrors(['student_id' => 'Student ID not found. Please contact your admin to register you first.']);
        }

        // Check if an account already exists for this student
        $existingUser = User::where('username', $request->student_id)->first();

        if ($existingUser) {
            return back()
                ->withInput($request->only('student_id'))
                ->withErrors(['student_id' => 'An account already exists for this Student ID. Please login instead.']);
        }

        // Create the user account
        User::create([
            'name'       => $student->first_name . ' ' . $student->last_name,
            'username'   => $request->student_id,
            'password'   => Hash::make($request->password),
            'role'       => 'student',
            'student_id' => $student->id,
        ]);

        return redirect('/login')->with('success', 'Account created successfully! You can now log in.');
    }

    /**
     * Show the student dashboard.
     */
    public function studentDashboard()
    {
        $user = Auth::user();
        $student = $user->student;

        return view('students.student-dashboard', compact('user', 'student'));
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
