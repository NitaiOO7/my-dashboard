<?php

namespace App\Services\Birthday;

use App\Models\BirthdayMessage;
use App\Models\BirthdaySetting;
use App\Models\GalleryImage;
use App\Models\LoveStoryMilestone;
use App\Models\WebsiteSetting;
use Database\Seeders\BirthdaySurpriseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class BirthdayExperienceService
{
    public function ensureDefaults(): void
    {
        if (! BirthdaySetting::query()->exists() || ! WebsiteSetting::query()->exists()) {
            (new BirthdaySurpriseSeeder())->run();
        }
    }

    public function birthdaySetting(): BirthdaySetting
    {
        $this->ensureDefaults();

        return BirthdaySetting::query()->firstOrFail();
    }

    public function websiteSetting(): WebsiteSetting
    {
        $this->ensureDefaults();

        return WebsiteSetting::query()->firstOrFail();
    }

    public function primaryWish(): ?BirthdayMessage
    {
        $this->ensureDefaults();

        return BirthdayMessage::query()
            ->where('is_active', true)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->first();
    }

    public function romanticNotes(): Collection
    {
        return BirthdayMessage::query()
            ->where('is_active', true)
            ->where('is_primary', false)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }

    public function featuredPhotos(int $limit = 6): Collection
    {
        return GalleryImage::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function activeMilestones(): Collection
    {
        $this->ensureDefaults();

        return LoveStoryMilestone::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function storePublicUpload(UploadedFile $file, string $directory, ?string $previousPath = null): string
    {
        $storedPath = $file->store($directory, 'public');

        if ($previousPath && $previousPath !== $storedPath) {
            $this->deletePublicUpload($previousPath);
        }

        return $storedPath;
    }

    public function deletePublicUpload(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
