<?php

namespace Modules\SettingsModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\SettingsModule\Services\SettingsService;

class SettingsController extends Controller
{
    public function index(SettingsService $service): View
    {
        return view()->file(base_path('Modules/SettingsModule/Views/index.blade.php'), $service->data());
    }
}
