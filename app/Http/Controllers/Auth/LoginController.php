<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Services\LoggerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle the user login request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Services\AuthService $authService
     * @param \App\Services\LoggerService $loggerService
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request, AuthService $authService, LoggerService $loggerService): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($authService->attemptLogin($credentials)) {
            $request->session()->regenerate();

            // Correctly log a successful login
            $loggerService->log('login', null, ['status' => 'User logged in']);

            return redirect()->intended('/dashboard');
        }

        // Log a failed login attempt
        $loggerService->log('login_failed', null, ['username' => $credentials['username']]);

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Log the user out of the application.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Services\LoggerService $loggerService
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request, LoggerService $loggerService): RedirectResponse
    {
        // Log the logout action before the user is logged out
        $loggerService->log('logout', ['status' => 'User logged out']);
        
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}