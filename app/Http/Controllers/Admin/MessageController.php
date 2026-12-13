<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBirthdayMessageRequest;
use App\Http\Requests\Admin\StoreLoveStoryMilestoneRequest;
use App\Models\BirthdayMessage;
use App\Models\DateInvitation;
use App\Models\LoveStoryMilestone;
use App\Services\Birthday\BirthdayExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function __construct(
        private readonly BirthdayExperienceService $experience,
    ) {}

    public function index(): View
    {
        $this->experience->ensureDefaults();

        $messages = BirthdayMessage::query()
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $milestones = LoveStoryMilestone::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $invitations = DateInvitation::query()
            ->latest('responded_at')
            ->latest('id')
            ->get();

        return view('admin.messages', [
            'birthday' => $this->experience->birthdaySetting(),
            'messages' => $messages,
            'milestones' => $milestones,
            'invitations' => $invitations,
            'pageTitle' => 'Messages, Love Story & Date Plans',
        ]);
    }

    public function storeMessage(StoreBirthdayMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isPrimary = $request->boolean('is_primary');

        if ($isPrimary) {
            BirthdayMessage::query()->update(['is_primary' => false]);
        }

        $photoPath = $request->hasFile('photo')
            ? $this->experience->storePublicUpload($request->file('photo'), 'birthday/messages')
            : null;

        BirthdayMessage::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'salutation' => $validated['salutation'] ?? null,
            'body' => $validated['body'],
            'closing' => $validated['closing'] ?? null,
            'section' => $validated['section'],
            'photo_path' => $photoPath,
            'is_primary' => $isPrimary,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Birthday message saved.');
    }

    public function updateMessage(StoreBirthdayMessageRequest $request, BirthdayMessage $birthdayMessage): RedirectResponse
    {
        $validated = $request->validated();
        $isPrimary = $request->boolean('is_primary');

        if ($isPrimary) {
            BirthdayMessage::query()
                ->whereKeyNot($birthdayMessage->id)
                ->update(['is_primary' => false]);
        }

        $photoPath = $birthdayMessage->photo_path;
        if ($request->hasFile('photo')) {
            $photoPath = $this->experience->storePublicUpload(
                $request->file('photo'),
                'birthday/messages',
                $birthdayMessage->photo_path
            );
        }

        $birthdayMessage->update([
            'title' => $validated['title'],
            'salutation' => $validated['salutation'] ?? null,
            'body' => $validated['body'],
            'closing' => $validated['closing'] ?? null,
            'section' => $validated['section'],
            'photo_path' => $photoPath,
            'is_primary' => $isPrimary,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Birthday message updated.');
    }

    public function destroyMessage(BirthdayMessage $birthdayMessage): RedirectResponse
    {
        $this->experience->deletePublicUpload($birthdayMessage->photo_path);
        $birthdayMessage->delete();

        return back()->with('status', 'Message deleted.');
    }

    public function storeMilestone(StoreLoveStoryMilestoneRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $photoPath = $request->hasFile('photo')
            ? $this->experience->storePublicUpload($request->file('photo'), 'birthday/timeline')
            : null;

        LoveStoryMilestone::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'date_label' => $validated['date_label'] ?? null,
            'milestone_date' => $validated['milestone_date'] ?? null,
            'caption' => $validated['caption'],
            'photo_path' => $photoPath,
            'icon' => ($validated['icon'] ?? null) ?: 'heart',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Love story milestone added.');
    }

    public function updateMilestone(StoreLoveStoryMilestoneRequest $request, LoveStoryMilestone $milestone): RedirectResponse
    {
        $validated = $request->validated();
        $photoPath = $milestone->photo_path;

        if ($request->hasFile('photo')) {
            $photoPath = $this->experience->storePublicUpload(
                $request->file('photo'),
                'birthday/timeline',
                $milestone->photo_path
            );
        }

        $milestone->update([
            'title' => $validated['title'],
            'date_label' => $validated['date_label'] ?? null,
            'milestone_date' => $validated['milestone_date'] ?? null,
            'caption' => $validated['caption'],
            'photo_path' => $photoPath,
            'icon' => ($validated['icon'] ?? null) ?: 'heart',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Love story milestone updated.');
    }

    public function destroyMilestone(LoveStoryMilestone $milestone): RedirectResponse
    {
        $this->experience->deletePublicUpload($milestone->photo_path);
        $milestone->delete();

        return back()->with('status', 'Milestone removed.');
    }

    public function updateInvitation(Request $request, DateInvitation $dateInvitation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['planned', 'confirmed', 'celebrated'])],
        ]);

        $dateInvitation->update($validated);

        return back()->with('status', 'Date plan status updated.');
    }

    public function destroyInvitation(DateInvitation $dateInvitation): RedirectResponse
    {
        $dateInvitation->delete();

        return back()->with('status', 'Date plan entry deleted.');
    }
}
