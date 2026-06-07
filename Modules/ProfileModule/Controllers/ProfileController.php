<?php

namespace Modules\ProfileModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profile = $this->profile();

        return view()->file(base_path('Modules/ProfileModule/Views/index.blade.php'), [
            'title' => 'Profile Manager',
            'profileRecord' => $profile,
            'skills' => DB::table('skills')->where('profile_id', $profile->id)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->id)],
            'phone' => ['nullable', 'string', 'max:255'],
            'avatar_path' => ['nullable', 'url', 'max:500'],
            'avatar_upload' => ['nullable', 'image', 'max:102400'],
            'cover_path' => ['nullable', 'url', 'max:500'],
        ]);

        unset($data['avatar_upload']);

        if ($request->hasFile('avatar_upload')) {
            $data['avatar_path'] = Storage::disk('public')->url($request->file('avatar_upload')->store('avatars', 'public'));
        }

        $profile = $this->profile();

        DB::table('profiles')->where('id', $profile->id)->update(array_merge($data, ['updated_at' => now()]));
        $request->user()->update([
            'name' => $data['name'],
            'email' => $data['email'] ?: $request->user()->email,
            'avatar_path' => $data['avatar_path'] ?? $profile->avatar_path,
        ]);

        return back()->with('status', 'Profile updated successfully.');
    }

    public function storeSkill(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:in_progress,completed'],
            'level' => ['required', 'integer', 'min:0', 'max:100'],
            'experience_level' => ['nullable', 'string'],
            'certification_url' => ['nullable', 'url', 'max:500'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::table('skills')->insert(array_merge($data, [
            'profile_id' => $this->profile()->id,
            'sort_order' => $data['sort_order'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Skill added.');
    }

    public function updateSkill(Request $request, int $skill): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:in_progress,completed'],
            'level' => ['required', 'integer', 'min:0', 'max:100'],
            'experience_level' => ['nullable', 'string'],
            'certification_url' => ['nullable', 'url', 'max:500'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::table('skills')->where('id', $skill)->where('profile_id', $this->profile()->id)->update(array_merge($data, [
            'sort_order' => $data['sort_order'] ?? 0,
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Skill updated.');
    }

    public function destroySkill(int $skill): RedirectResponse
    {
        DB::table('skills')->where('id', $skill)->where('profile_id', $this->profile()->id)->delete();

        return back()->with('status', 'Skill deleted.');
    }

    private function profile(): object
    {
        $user = auth()->user();
        $profile = DB::table('profiles')->where('user_id', $user->id)->first();

        if ($profile) {
            return $profile;
        }

        $id = DB::table('profiles')->insertGetId([
            'user_id' => $user->id,
            'name' => $user->name,
            'designation' => 'Full-stack Laravel Developer',
            'bio' => 'Building polished web products, developer tools, and a personal operating system that keeps portfolio, productivity, cricket, and achievements in one place.',
            'location' => 'India',
            'email' => $user->email,
            'avatar_path' => $user->avatar_path ?: 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&auto=format&fit=crop',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('profiles')->find($id);
    }
}
