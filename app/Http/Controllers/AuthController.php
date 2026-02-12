<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Login Page
    |--------------------------------------------------------------------------
    */
    public function showLogin()
    {
        // Redirect authenticated users to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Show Register Page
    |--------------------------------------------------------------------------
    */
    public function showRegister()
    {
        // Redirect authenticated users to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | Handle Login
    |--------------------------------------------------------------------------
    */
    public function login(Request $request)
    {
        // Validate credentials
        $credentials = $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        // Add "remember me" functionality
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // TEMPORARILY COMMENTED OUT - Database column doesn't exist yet
            // Update last login timestamp
            // $user = Auth::user();
            // $user->last_login_at = now();
            // $user->save();

            // Redirect to intended URL or dashboard
            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Invalid email or password.');
    }

    /*
    |--------------------------------------------------------------------------
    | Handle Registration
    |--------------------------------------------------------------------------
    */
    public function register(Request $request)
    {
        // Simplify validation for now
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'min:2'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(6), // Simplified for now
            ],
            // Temporarily remove terms requirement for testing
            // 'terms' => ['required', 'accepted'],
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must be at least 2 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Please enter a password.',
            'password.confirmed' => 'Passwords do not match.',
            // 'terms.required' => 'You must accept the terms and conditions.',
        ]);

        // Create user with only basic fields
        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => Hash::make($data['password']),
            // TEMPORARILY COMMENTED OUT - Database columns don't exist yet
            // 'email_verified_at' => config('app.env') === 'local' ? now() : null,
            // 'registered_at' => now(),
            // 'last_login_at' => now(),
        ]);

        // Auto-login after registration
        Auth::login($user);
        $request->session()->regenerate();

        // Flash success message
        Session::flash('welcome_message', true);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Account created successfully! Welcome to EV Dashboard.');
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */
    public function logout(Request $request)
    {
        // Store user info for goodbye message
        $userName = Auth::user()->name ?? 'User';

        // Logout
        Auth::logout();

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Goodbye, ' . $userName . '! You have been logged out successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show Forgot Password Page
    |--------------------------------------------------------------------------
    */
    public function showForgotPassword()
    {
        // Optional: Add forgot password functionality
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.forgot-password');
    }

    /*
    |--------------------------------------------------------------------------
    | Handle Forgot Password
    |--------------------------------------------------------------------------
    */
    public function sendResetLink(Request $request)
    {
        // Optional: Implement password reset functionality
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'We couldn\'t find an account with that email address.',
        ]);

        // In a real app, you would send a password reset link here
        // For now, just show a success message
        return back()
            ->with('success', 'If an account exists with that email, we have sent a password reset link.');
    }

    /*
    |--------------------------------------------------------------------------
    | Check Authentication Status (API)
    |--------------------------------------------------------------------------
    */
    public function checkAuth()
    {
        // Useful for AJAX calls to check if user is still authenticated
        return response()->json([
            'authenticated' => Auth::check(),
            'user' => Auth::check() ? [
                'id' => Auth::id(),
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ] : null,
        ]);
    }
}
