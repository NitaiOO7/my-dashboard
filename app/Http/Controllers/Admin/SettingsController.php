<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\Birthday\BirthdayExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        private readonly BirthdayExperienceService $experience,
    ) {}

    public function index(): View
    {
        return view('admin.settings', [
            'birthday' => $this->experience->birthdaySetting(),
            'site' => $this->experience->websiteSetting(),
            'pageTitle' => 'Birthday & Website Settings',
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();

        $heroPath = $birthday->hero_image_path;
        if ($request->hasFile('hero_image')) {
            $heroPath = $this->experience->storePublicUpload(
                $request->file('hero_image'),
                'birthday/hero',
                $birthday->hero_image_path
            );
        }

        $couplePath = $birthday->couple_image_path;
        if ($request->hasFile('couple_image')) {
            $couplePath = $this->experience->storePublicUpload(
                $request->file('couple_image'),
                'birthday/couple',
                $birthday->couple_image_path
            );
        }

        $finalPath = $birthday->final_background_path;
        if ($request->hasFile('final_background')) {
            $finalPath = $this->experience->storePublicUpload(
                $request->file('final_background'),
                'birthday/final',
                $birthday->final_background_path
            );
        }

        $musicPath = $birthday->music_path;
        if ($request->hasFile('music_file')) {
            $musicPath = $this->experience->storePublicUpload(
                $request->file('music_file'),
                'birthday/music',
                $birthday->music_path
            );
        }

        $birthday->update([
            'user_id' => $request->user()->id,
            'girlfriend_name' => $validated['girlfriend_name'],
            'nickname' => $validated['nickname'] ?? null,
            'hero_heading' => $validated['hero_heading'],
            'hero_subtitle' => $validated['hero_subtitle'],
            'birthday_date' => $validated['birthday_date'] ?? null,
            'music_title' => ($validated['music_title'] ?? null) ?: 'Our Birthday Melody',
            'forever_heading' => $validated['forever_heading'],
            'forever_question' => $validated['forever_question'],
            'final_heading' => $validated['final_heading'],
            'final_message' => $validated['final_message'],
            'hero_image_path' => $heroPath,
            'couple_image_path' => $couplePath,
            'final_background_path' => $finalPath,
            'music_path' => $musicPath,
        ]);

        $site->update([
            'user_id' => $request->user()->id,
            'site_title' => $validated['site_title'],
            'meta_description' => $validated['meta_description'] ?? null,
            'theme_preset' => $validated['theme_preset'],
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'accent_color' => $validated['accent_color'],
            'enable_floating_hearts' => $request->boolean('enable_floating_hearts'),
            'enable_sparkles' => $request->boolean('enable_sparkles'),
            'enable_custom_cursor' => $request->boolean('enable_custom_cursor'),
            'enable_preloader' => $request->boolean('enable_preloader'),
            'music_enabled' => $request->boolean('music_enabled'),
        ]);

        return back()->with('status', 'All birthday & website settings updated! ❤️');
    }
}
