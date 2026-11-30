<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InventoryController extends Controller
{
    /**
     * Display the inventory management interface.
     */
    public function index(): View
    {
        return view('inventory.index');
    }
}
