<?php

namespace Modules\ProjectModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view()->file(base_path('Modules/ProjectModule/Views/index.blade.php'), [
            'title' => 'Project Showcase',
            'projects' => DB::table('projects')->where('user_id', auth()->id())->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->slug($data['title']);
        $data['tech_stack'] = $this->jsonList($data['tech_stack'] ?? '');
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('projects')->insert($data);

        return back()->with('status', 'Project added.');
    }

    public function update(Request $request, int $project): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['title'], $project);
        $data['tech_stack'] = $this->jsonList($data['tech_stack'] ?? '');
        $data['updated_at'] = now();

        DB::table('projects')->where('id', $project)->where('user_id', $request->user()->id)->update($data);

        return back()->with('status', 'Project updated.');
    }

    public function destroy(int $project): RedirectResponse
    {
        DB::table('projects')->where('id', $project)->where('user_id', auth()->id())->delete();

        return back()->with('status', 'Project deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'max:255'],
            'image_path' => ['nullable', 'url', 'max:500'],
            'github_url' => ['nullable', 'url', 'max:500'],
            'demo_url' => ['nullable', 'url', 'max:500'],
            'tech_stack' => ['nullable', 'string'],
            'completion' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
    }

    private function slug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $count = 2;

        while (DB::table('projects')->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$count++;
        }

        return $slug;
    }

    private function jsonList(string $value): string
    {
        return json_encode(collect(explode(',', $value))->map(fn ($item) => trim($item))->filter()->values());
    }
}
