<?php

namespace Modules\CricketModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\CricketModule\Services\CricketScoreService;

class CricketController extends Controller
{
    public function index(CricketScoreService $service): View
    {
        return view()->file(base_path('Modules/CricketModule/Views/index.blade.php'), $service->data());
    }
}
