<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display Register Page
    public function register()
    {
        return view('auth.register');
    }

    // Store New User
    public function store(Request $request)
    {
        // Validate Data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Create User
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('register')
            ->with('success', 'Account created successfully!');
    }

    // Display Login Page
    public function login()
    {
        return view('auth.login');
    }


    // Authenticate User
    public function authenticate(Request $request)
    {
        // Validate Input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check Login Credentials
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect('/products');
        }

        return back()->withErrors([
            'email' => 'Email or password is incorrect.',
        ])->onlyInput('email');
    }
    // Logout User
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
