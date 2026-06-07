<?php

namespace Modules\AchievementModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        return view()->file(base_path('Modules/AchievementModule/Views/index.blade.php'), [
            'title' => 'Achievement Tracker',
            'achievements' => DB::table('achievements')->where('user_id', auth()->id())->latest('earned_on')->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        DB::table('achievements')->insert(array_merge($this->validated($request), [
            'user_id' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Achievement added.');
    }

    public function update(Request $request, int $achievement): RedirectResponse
    {
        DB::table('achievements')->where('id', $achievement)->where('user_id', $request->user()->id)->update(array_merge($this->validated($request), [
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Achievement updated.');
    }

    public function destroy(int $achievement): RedirectResponse
    {
        DB::table('achievements')->where('id', $achievement)->where('user_id', auth()->id())->delete();

        return back()->with('status', 'Achievement deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'issuer' => ['nullable', 'string', 'max:255'],
            'earned_on' => ['nullable', 'date'],
            'proof_url' => ['nullable', 'url', 'max:500'],
            'image_path' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
