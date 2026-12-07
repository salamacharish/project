<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- IDINAGDAG PARA SA USER MODEL
use Illuminate\Support\Facades\Hash; // <--- IDINAGDAG PARA SA HASH (PASSWORD)

class LoginController extends Controller
{
    public function index()
    {
        $student = [
            'id' => '2024-1234',
            'Fistname' => 'Charish',
            'Year' => '3rd Year',
            'MI' => 'D.',
            'Lastname' => 'Salama',
            'Course' => 'Bachelor of Science in Information Technology',
            'Address' => 'Sto. Nino, Kiblawan, Davao del Sur',
            'Status' => 'Single',
        ];

        return view('Authentication.login', compact('student'));
    }

    public function login()
    {
        return view('Authentication.login');
    }

    public function process_login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Check kung inactive
            if (! Auth::user()->is_active) {
                Auth::logout();

                return back()->with('danger', 'Your account is inactive. Please contact admin.');
            }

            // I-redirect base sa role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
            }

            if (Auth::user()->role === 'student') {
                return redirect()->route('student.dashboard')->with('success', 'Login successful.');
            }

            // Default redirect para sa normal users
            return redirect()->route('user.dashboard')->with('success', 'Login successful.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('danger', 'Invalid email or password.');
    }

    public function forgot_password()
    {
        return view('Authentication.forgot-password');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have successfully logged out.');
    }

    public function showRegisterForm()
    {
        return view('Authentication.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',      // Default role
            'is_active' => true,   // Default active
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! You can now log in.');
    }
}
