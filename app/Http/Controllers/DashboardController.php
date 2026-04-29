<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Handles the display of the main dashboard view for authenticated users.
 */
class DashboardController extends Controller
{
    /**
     * Show the main dashboard view.
     *
     * This method is the entry point for authenticated users and simply
     * returns the main dashboard view file.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        return view('dashboard');
    }
}