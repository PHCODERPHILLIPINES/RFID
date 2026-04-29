<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

/**
 * Handles user authentication logic.
 *
 * This service encapsulates the core login functionality, keeping authentication
 * concerns separate from the controllers.
 */
class AuthService
{
    /**
     * Attempts to authenticate a user with the provided credentials.
     *
     * @param array $credentials An array containing the user's login credentials.
     * @return bool True on successful authentication, false otherwise.
     */
    public function attemptLogin(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }
}