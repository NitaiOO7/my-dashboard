<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDateInvitationRequest;
use App\Http\Requests\StoreForeverResponseRequest;
use App\Models\DateInvitation;
use App\Models\GalleryImage;
use App\Models\Memory;
use App\Services\Birthday\BirthdayExperienceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BirthdayPageController extends Controller
{
    public function __construct(
        private readonly BirthdayExperienceService $experience,
    ) {}

    public function home(): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();
        $featuredPhotos = $this->experience->featuredPhotos(4);
        $primaryWish = $this->experience->primaryWish();

        return view('birthday.home', [
            'birthday' => $birthday,
            'site' => $site,
            'featuredPhotos' => $featuredPhotos,
            'primaryWish' => $primaryWish,
            'pageTitle' => $site->site_title ?: $birthday->hero_heading,
        ]);
    }

    public function wishes(): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();
        $primaryWish = $this->experience->primaryWish();
        $romanticNotes = $this->experience->romanticNotes();
        $featuredPhotos = $this->experience->featuredPhotos(6);

        return view('birthday.wishes', [
            'birthday' => $birthday,
            'site' => $site,
            'primaryWish' => $primaryWish,
            'romanticNotes' => $romanticNotes,
            'featuredPhotos' => $featuredPhotos,
            'pageTitle' => "Birthday Wishes for {$birthday->girlfriend_name} ❤️",
        ]);
    }

    public function memories(): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();

        $images = GalleryImage::query()
            ->with('memory')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $memories = Memory::query()
            ->with('galleryImages')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('birthday.memories', [
            'birthday' => $birthday,
            'site' => $site,
            'images' => $images,
            'memories' => $memories,
            'pageTitle' => "Our Memories — {$birthday->girlfriend_name} ❤️",
        ]);
    }

    public function loveStory(): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();
        $milestones = $this->experience->activeMilestones();

        return view('birthday.love-story', [
            'birthday' => $birthday,
            'site' => $site,
            'milestones' => $milestones,
            'pageTitle' => "Our Love Story — {$birthday->girlfriend_name} ❤️",
        ]);
    }

    public function specialSurprise(Request $request): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();
        $choice = $request->session()->get('forever_choice', $birthday->last_forever_choice);

        return view('birthday.special-surprise', [
            'birthday' => $birthday,
            'site' => $site,
            'choice' => $choice,
            'pageTitle' => "A Special Surprise for {$birthday->girlfriend_name} ❤️",
        ]);
    }

    public function forever(Request $request): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();
        $choice = $request->session()->get('forever_choice', $birthday->last_forever_choice);

        return view('birthday.forever', [
            'birthday' => $birthday,
            'site' => $site,
            'choice' => $choice,
            'pageTitle' => $birthday->forever_question,
        ]);
    }

    public function respondForever(StoreForeverResponseRequest $request): JsonResponse|RedirectResponse
    {
        $choice = $request->validated('choice');
        $request->session()->put('forever_choice', $choice);

        $birthday = $this->experience->birthdaySetting();
        $birthday->update(['last_forever_choice' => $choice]);

        if ($request->expectsJson()) {
            return response()->json([
                'choice' => $choice,
                'date_type' => $choice === 'yes' ? 'dinner' : 'lunch',
                'redirect_url' => route('birthday.date-planner', ['choice' => $choice]),
                'message' => $choice === 'yes'
                    ? 'Yayyyy! ❤️ You just made my day even more beautiful!'
                    : 'Haha! Okay, '.$birthday->girlfriend_name.'! No pressure. But can I still steal a little time with you? 🥺❤️',
            ]);
        }

        return redirect()->route('birthday.date-planner', ['choice' => $choice]);
    }

    public function datePlanner(Request $request): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();

        $queryChoice = $request->query('choice');
        $choice = in_array($queryChoice, ['yes', 'no'], true)
            ? $queryChoice
            : $request->session()->get('forever_choice', $birthday->last_forever_choice ?? 'yes');

        $request->session()->put('forever_choice', $choice);

        $latestInvitation = null;
        if ($invitationId = $request->session()->get('latest_date_invitation_id')) {
            $latestInvitation = DateInvitation::query()->find($invitationId);
        }

        return view('birthday.date-planner', [
            'birthday' => $birthday,
            'site' => $site,
            'choice' => $choice,
            'dateType' => $choice === 'no' ? 'lunch' : 'dinner',
            'latestInvitation' => $latestInvitation,
            'pageTitle' => "Let's Celebrate Together — {$birthday->girlfriend_name} ❤️",
        ]);
    }

    public function storeDateInvitation(StoreDateInvitationRequest $request): RedirectResponse
    {
        $birthday = $this->experience->birthdaySetting();
        $validated = $request->validated();

        $invitation = DateInvitation::create([
            'forever_response' => $validated['forever_response'],
            'date_type' => $validated['date_type'],
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'dining_preference' => $validated['dining_preference'],
            'guest_name' => $validated['guest_name'] ?: $birthday->girlfriend_name,
            'message' => $validated['message'] ?? null,
            'status' => 'planned',
            'responded_at' => now(),
        ]);

        $request->session()->put('forever_choice', $validated['forever_response']);
        $request->session()->put('latest_date_invitation_id', $invitation->id);

        return redirect()
            ->route('birthday.date-planner', ['choice' => $validated['forever_response']])
            ->with('date_planned', 'Yay! Our little date is planned! ❤️');
    }

    public function finalSurprise(): View
    {
        $birthday = $this->experience->birthdaySetting();
        $site = $this->experience->websiteSetting();

        return view('birthday.final-surprise', [
            'birthday' => $birthday,
            'site' => $site,
            'pageTitle' => "One Last Thing, {$birthday->girlfriend_name}... ❤️",
        ]);
    }
}
