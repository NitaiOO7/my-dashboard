<?php

namespace Modules\GitHubModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\GitHubModule\Services\GitHubService;

class GitHubController extends Controller
{
    public function index(GitHubService $service): View
    {
        return view()->file(base_path('Modules/GitHubModule/Views/index.blade.php'), $service->data());
    }
}
