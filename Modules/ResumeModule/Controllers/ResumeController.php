<?php

namespace Modules\ResumeModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function index(): View
    {
        $profile = $this->profile();

        return view()->file(base_path('Modules/ResumeModule/Views/index.blade.php'), [
            'title' => 'Resume Builder',
            'profileRecord' => $profile,
            'education' => DB::table('education')->where('profile_id', $profile->id)->latest('end_year')->get(),
            'skills' => DB::table('skills')->where('profile_id', $profile->id)->orderByDesc('level')->get(),
            'experiences' => DB::table('experiences')->where('profile_id', $profile->id)->latest('started_on')->get(),
        ]);
    }

    public function storeEducation(Request $request): RedirectResponse
    {
        DB::table('education')->insert(array_merge($this->educationData($request), [
            'profile_id' => $this->profile()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Education added.');
    }

    public function updateEducation(Request $request, int $education): RedirectResponse
    {
        DB::table('education')->where('id', $education)->where('profile_id', $this->profile()->id)->update(array_merge($this->educationData($request), [
            'updated_at' => now(),
        ]));

        return back()->with('status', 'Education updated.');
    }

    public function destroyEducation(int $education): RedirectResponse
    {
        DB::table('education')->where('id', $education)->where('profile_id', $this->profile()->id)->delete();

        return back()->with('status', 'Education deleted.');
    }

    private function educationData(Request $request): array
    {
        return $request->validate([
            'institution' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:255'],
            'field' => ['nullable', 'string', 'max:255'],
            'start_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'end_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'summary' => ['nullable', 'string'],
        ]);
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
