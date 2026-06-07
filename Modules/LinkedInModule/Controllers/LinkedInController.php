<?php

namespace Modules\LinkedInModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LinkedInController extends Controller
{
    public function index(): View
    {
        $profile = $this->profile();

        return view()->file(base_path('Modules/LinkedInModule/Views/index.blade.php'), [
            'title' => 'Experience & Social Links',
            'profileRecord' => $profile,
            'experiences' => DB::table('experiences')->where('profile_id', $profile->id)->latest('started_on')->get(),
            'socialLinks' => DB::table('social_links')->where('profile_id', $profile->id)->orderBy('platform')->get(),
        ]);
    }

    public function storeExperience(Request $request): RedirectResponse
    {
        DB::table('experiences')->insert(array_merge($this->experienceData($request), [
            'profile_id' => $this->profile()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Experience added.');
    }

    public function updateExperience(Request $request, int $experience): RedirectResponse
    {
        DB::table('experiences')->where('id', $experience)->where('profile_id', $this->profile()->id)->update(array_merge($this->experienceData($request), [
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Experience updated.');
    }

    public function destroyExperience(int $experience): RedirectResponse
    {
        DB::table('experiences')->where('id', $experience)->where('profile_id', $this->profile()->id)->delete();

        return back()->with('status', 'Experience deleted.');
    }

    public function storeSocial(Request $request): RedirectResponse
    {
        DB::table('social_links')->insert(array_merge($this->socialData($request), [
            'profile_id' => $this->profile()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Social link added.');
    }

    public function updateSocial(Request $request, int $social): RedirectResponse
    {
        DB::table('social_links')->where('id', $social)->where('profile_id', $this->profile()->id)->update(array_merge($this->socialData($request), [
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Social link updated.');
    }

    public function destroySocial(int $social): RedirectResponse
    {
        DB::table('social_links')->where('id', $social)->where('profile_id', $this->profile()->id)->delete();

        return back()->with('status', 'Social link deleted.');
    }

    private function experienceData(Request $request): array
    {
        $data = $request->validate([
            'company' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'started_on' => ['nullable', 'date'],
            'ended_on' => ['nullable', 'date'],
            'summary' => ['nullable', 'string'],
        ]);

        $data['is_current'] = $request->boolean('is_current');
        $data['highlights'] = json_encode([]);

        return $data;
    }

    private function socialData(Request $request): array
    {
        $data = $request->validate([
            'platform' => ['required', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:500'],
        ]);

        $data['is_public'] = $request->boolean('is_public');
        $data['stats'] = json_encode([]);

        return $data;
    }

    private function profile(): object
    {
        $user = auth()->user();
        $profile = DB::table('profiles')->where('user_id', $user->id)->first();

        if ($profile) {
            return $profile;
        }

        return DB::table('profiles')->find(DB::table('profiles')->insertGetId([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar_path' => $user->avatar_path,
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    }
}
