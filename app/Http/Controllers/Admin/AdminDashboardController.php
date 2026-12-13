<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BirthdayMessage;
use App\Models\DateInvitation;
use App\Models\GalleryImage;
use App\Models\LoveStoryMilestone;
use App\Models\Memory;
use App\Services\Birthday\BirthdayExperienceService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly BirthdayExperienceService $experience,
    ) {}

    public function index(): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();

        $stats = [
            'gallery_count' => GalleryImage::query()->count(),
            'memories_count' => Memory::query()->count(),
            'messages_count' => BirthdayMessage::query()->count(),
            'milestones_count' => LoveStoryMilestone::query()->count(),
            'invitations_count' => DateInvitation::query()->count(),
        ];

        $recentInvitations = DateInvitation::query()
            ->latest('responded_at')
            ->latest('id')
            ->limit(5)
            ->get();

        $recentPhotos = GalleryImage::query()
            ->latest('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'birthday' => $birthday,
            'site' => $site,
            'stats' => $stats,
            'recentInvitations' => $recentInvitations,
            'recentPhotos' => $recentPhotos,
            'pageTitle' => 'Birthday Surprise Admin',
        ]);
    }
}
