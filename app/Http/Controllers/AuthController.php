<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Doctor;

class AuthController extends Controller
{
    // Show Register Page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle Register
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:3',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:user,doctor',
        ]);

        // Create User
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,   // ✔ fixed
        ]);

        // Auto-create doctor profile (optional)
        if ($request->role === 'doctor') {
            Doctor::create([
                'user_id'     => $user->id,
                'name'        => $user->name,
                // provide a safe default designation so DB inserts don't fail
                'designation' => $request->input('designation', 'General Practitioner'),
            ]);
        }

        return redirect()->route('login')->with('success', 'Account created successfully. Please login.');
    }

    // Show Login Page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            if (Auth::user()->role === 'doctor') {
                // Redirect to the doctor's today appointments page
                return redirect()->route('today.appointments')->with('success', 'Logged in successfully.');
            } else {
                return redirect('home')->with('success', 'Logged in successfully.');
            }
        }

        return back()->withErrors(['email' => 'Invalid login credentials']);
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
