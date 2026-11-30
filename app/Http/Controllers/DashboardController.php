<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administrative dashboard landing page.
     */
    public function index(): View
    {
        return view('dashboard.index');
    }
}
