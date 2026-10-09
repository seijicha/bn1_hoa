<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the HOA dashboard.
     */
    public function index(): View
    {
        return view('features.dashboard.index');
    }
}
