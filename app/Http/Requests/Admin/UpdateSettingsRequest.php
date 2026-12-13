<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'girlfriend_name' => ['required', 'string', 'max:80'],
            'nickname' => ['nullable', 'string', 'max:80'],
            'hero_heading' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['required', 'string', 'max:600'],
            'birthday_date' => ['nullable', 'date'],
            'music_title' => ['nullable', 'string', 'max:120'],
            'forever_heading' => ['required', 'string', 'max:200'],
            'forever_question' => ['required', 'string', 'max:200'],
            'final_heading' => ['required', 'string', 'max:200'],
            'final_message' => ['required', 'string', 'max:4000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'couple_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'final_background' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'music_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:20480'],
            'site_title' => ['required', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'theme_preset' => ['required', Rule::in(['rose-gold-lavender', 'velvet-evening', 'blush-cream'])],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'enable_floating_hearts' => ['nullable', 'boolean'],
            'enable_sparkles' => ['nullable', 'boolean'],
            'enable_custom_cursor' => ['nullable', 'boolean'],
            'enable_preloader' => ['nullable', 'boolean'],
            'music_enabled' => ['nullable', 'boolean'],
        ];
    }
}
