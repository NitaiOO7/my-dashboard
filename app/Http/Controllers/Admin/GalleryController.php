<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryImageRequest;
use App\Http\Requests\Admin\StoreMemoryRequest;
use App\Http\Requests\Admin\UpdateGalleryImageRequest;
use App\Models\GalleryImage;
use App\Models\Memory;
use App\Services\Birthday\BirthdayExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(
        private readonly BirthdayExperienceService $experience,
    ) {}

    public function index(): View
    {
        $images = GalleryImage::query()
            ->with('memory')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $memories = Memory::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.gallery', [
            'birthday' => $this->experience->birthdaySetting(),
            'images' => $images,
            'memories' => $memories,
            'pageTitle' => 'Gallery & Memories Manager',
        ]);
    }

    public function storeImage(StoreGalleryImageRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $path = $this->experience->storePublicUpload($request->file('image'), 'birthday/gallery');

        GalleryImage::create([
            'user_id' => $request->user()->id,
            'memory_id' => $validated['memory_id'] ?? null,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'category' => $validated['category'],
            'taken_on' => $validated['taken_on'] ?? null,
            'memory_description' => $validated['memory_description'] ?? null,
            'image_path' => $path,
            'is_featured' => $request->boolean('is_featured', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Photo uploaded to the memories gallery! ❤️');
    }

    public function updateImage(UpdateGalleryImageRequest $request, GalleryImage $galleryImage): RedirectResponse
    {
        $validated = $request->validated();
        $path = $galleryImage->image_path;

        if ($request->hasFile('image')) {
            $path = $this->experience->storePublicUpload(
                $request->file('image'),
                'birthday/gallery',
                $galleryImage->image_path
            );
        }

        $galleryImage->update([
            'memory_id' => $validated['memory_id'] ?? null,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'category' => $validated['category'],
            'taken_on' => $validated['taken_on'] ?? null,
            'memory_description' => $validated['memory_description'] ?? null,
            'image_path' => $path,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Gallery photo updated successfully.');
    }

    public function destroyImage(GalleryImage $galleryImage): RedirectResponse
    {
        $this->experience->deletePublicUpload($galleryImage->image_path);
        $galleryImage->delete();

        return back()->with('status', 'Photo removed from gallery.');
    }

    public function storeMemory(StoreMemoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $coverPath = $request->hasFile('cover_image')
            ? $this->experience->storePublicUpload($request->file('cover_image'), 'birthday/memories')
            : null;

        Memory::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'memory_date' => $validated['memory_date'] ?? null,
            'date_label' => $validated['date_label'] ?? null,
            'location' => $validated['location'] ?? null,
            'category' => $validated['category'],
            'cover_image_path' => $coverPath,
            'is_featured' => $request->boolean('is_featured', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Memory album card saved.');
    }

    public function updateMemory(StoreMemoryRequest $request, Memory $memory): RedirectResponse
    {
        $validated = $request->validated();
        $coverPath = $memory->cover_image_path;

        if ($request->hasFile('cover_image')) {
            $coverPath = $this->experience->storePublicUpload(
                $request->file('cover_image'),
                'birthday/memories',
                $memory->cover_image_path
            );
        }

        $memory->update([
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'memory_date' => $validated['memory_date'] ?? null,
            'date_label' => $validated['date_label'] ?? null,
            'location' => $validated['location'] ?? null,
            'category' => $validated['category'],
            'cover_image_path' => $coverPath,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Memory updated.');
    }

    public function destroyMemory(Memory $memory): RedirectResponse
    {
        $this->experience->deletePublicUpload($memory->cover_image_path);
        $memory->delete();

        return back()->with('status', 'Memory deleted.');
    }
}
