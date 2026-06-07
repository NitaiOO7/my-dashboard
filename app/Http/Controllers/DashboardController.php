<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\DashboardDataService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardDataService $dashboard): View
    {
        return view('dashboard.index', $dashboard->payload());
    }
}
