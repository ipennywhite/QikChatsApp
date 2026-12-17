<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;

class UserController extends Controller
{
    public function login(Request $request)
    {
    $validated = $request->validate([
        'email' => ['required', 'string', 'email'],
        'password' => ['required', 'string'],
    ]);

        if (auth()->attempt($validated)) {
            $request->session()->regenerate();
            return redirect()->route('chats.index')->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255', Rule::unique('users', 'name')], // fixed space
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        auth()->login($user);

        return redirect()->route('chats.index')->with('success', 'Account created successfully!');
    }
    // Show a single chat
    public function show(User $user)
    {
        $chats = $user->chats()->with('category')->latest()->paginate(10); // Fetch chats with related category, paginated
        return view('users.show', compact('user', 'chats'));
    }
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle logout action (POST): clear user session, regenerate CSRF token, and redirect
    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('logged-out');
    }

    // Show logout confirmation page (GET) after redirecting from the POST logout action
    public function loggedOut()
    {
        return view('auth.logout');
    }

}
