<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.portal', ['mode' => 'login']);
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
        return view('auth.portal', ['mode' => 'signup']);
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
            'password'   => $request->password,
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
        return view('students.student-overview', $this->studentViewData());
    }

    /**
     * Show the student profile page.
     */
    public function studentProfile()
    {
        return view('students.student-profile', $this->studentViewData());
    }

    /**
     * Show the student account status page.
     */
    public function studentAccountStatus()
    {
        return view('students.student-account-status', $this->studentViewData());
    }

    /**
     * Handle student password change (limited self-service).
     */
    public function studentChangePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required|string',
            'new_password'          => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = $request->new_password;
        $user->save();

        return back()->with('password_changed', true);
    }

    /**
     * Handle student profile photo upload (limited self-service).
     */
    public function studentUploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = Auth::user();
        $directory = public_path('profile-photos');

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        if (!empty($user->profile_photo_path)) {
            $oldPath = public_path($user->profile_photo_path);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $extension = $request->file('photo')->getClientOriginalExtension();
        $filename = 'student-' . $user->id . '-' . time() . '.' . $extension;
        $request->file('photo')->move($directory, $filename);
        $user->profile_photo_path = 'profile-photos/' . $filename;
        $user->save();

        return back()->with('photo_updated', true);
    }

    /**
     * Show the admin profile page.
     */
    public function profile()
    {
        $user = Auth::user();

        return view('students.profile', compact('user'));
    }

    /**
     * Update the authenticated admin profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'] ?? null;

        if ($request->hasFile('photo')) {
            $directory = public_path('profile-photos');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            if (!empty($user->profile_photo_path)) {
                $oldPath = public_path($user->profile_photo_path);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $extension = $request->file('photo')->getClientOriginalExtension();
            $filename = 'profile-' . $user->id . '-' . time() . '.' . $extension;
            $request->file('photo')->move($directory, $filename);
            $user->profile_photo_path = 'profile-photos/' . $filename;
        }

        if (!empty($validated['new_password'])) {
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'Current password is incorrect.'])
                    ->withInput($request->except(['current_password', 'new_password', 'new_password_confirmation']));
            }

            $user->password = $validated['new_password'];
        }

        $user->save();

        return redirect('/profile')->with('profile_updated', true);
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

    /**
     * Build shared view data for student-facing pages.
     */
    protected function studentViewData(): array
    {
        $user = Auth::user();
        $student = $user->student;

        return compact('user', 'student');
    }
}
