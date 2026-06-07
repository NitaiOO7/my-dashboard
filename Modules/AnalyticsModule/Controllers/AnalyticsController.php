<?php

namespace Modules\AnalyticsModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\AnalyticsModule\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    public function index(AnalyticsService $service): View
    {
        return view()->file(base_path('Modules/AnalyticsModule/Views/index.blade.php'), $service->data());
    }
}
