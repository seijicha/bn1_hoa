<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the HOA dashboard.
     */
    public function index(): View
    {
        return view('dashboard.index');
    }
}
