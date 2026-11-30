<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SalesReportController extends Controller
{
    /**
     * Display the sales reporting interface.
     */
    public function index(): View
    {
        return view('sales-reports.index');
    }
}
