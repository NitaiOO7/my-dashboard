<?php

namespace Modules\FootballModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\FootballModule\Services\FootballScoreService;

class FootballController extends Controller
{
    public function index(FootballScoreService $service): View
    {
        return view()->file(base_path('Modules/FootballModule/Views/index.blade.php'), $service->data());
    }
}
