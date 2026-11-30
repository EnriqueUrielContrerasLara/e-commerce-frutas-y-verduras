<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class CustomerController extends Controller
{
    /**
     * Display the customer management interface.
     */
    public function index(): View
    {
        return view('customers.index');
    }
}
