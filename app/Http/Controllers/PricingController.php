<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PricingController extends Controller
{
    /**
     * Display the price administration interface.
     */
    public function index(): View
    {
        return view('pricing.index');
    }
}
