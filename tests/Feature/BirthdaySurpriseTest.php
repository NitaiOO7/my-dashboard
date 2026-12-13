<?php

namespace Tests\Feature;

use App\Models\BirthdayMessage;
use App\Models\DateInvitation;
use App\Models\GalleryImage;
use App\Models\LoveStoryMilestone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BirthdaySurpriseTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_birthday_routes_render_cleanly(): void
    {
        $this->get('/')->assertOk()->assertSee('Happy Birthday, My Beautiful Pallabi!');
        $this->get('/birthday')->assertOk()->assertSee('Dear Pallabi,');
        $this->get('/our-memories')->assertOk()->assertSee('Every Picture Has a Story, Every Memory Has You');
        $this->get('/love-story')->assertOk()->assertSee('The Day We First Met');
        $this->get('/special-surprise')->assertOk()->assertSee('Pallabi, I Have One More Question for You...');
        $this->get('/forever')->assertOk()->assertSee('Will You Be Mine Forever?');
        $this->get('/date-planner')->assertOk()->assertSee("Let's Celebrate Together!", false);
        $this->get('/final-surprise')->assertOk()->assertSee('One Last Thing, Pallabi...');
    }

    public function test_forever_yes_and_no_responses_update_session_and_show_corresponding_date_invite(): void
    {
        $this->postJson('/forever', ['choice' => 'yes'])
            ->assertOk()
            ->assertJsonPath('choice', 'yes')
            ->assertJsonPath('date_type', 'dinner');

        $this->get('/date-planner')
            ->assertOk()
            ->assertSee("Yes, Let's Go for Dinner", false);

        $this->postJson('/forever', ['choice' => 'no'])
            ->assertOk()
            ->assertJsonPath('choice', 'no')
            ->assertJsonPath('date_type', 'lunch');

        $this->get('/date-planner')
            ->assertOk()
            ->assertSee("Yes, Let's Go for Lunch", false);
    }

    public function test_date_planner_saves_date_invitation_in_database(): void
    {
        $this->post('/date-planner', [
            'forever_response' => 'yes',
            'date_type' => 'dinner',
            'preferred_date' => '2026-12-20',
            'preferred_time' => '19:30',
            'dining_preference' => 'Romantic Candlelight Dinner',
            'guest_name' => 'Pallabi',
            'message' => 'Cannot wait for our evening!',
        ])
            ->assertRedirect('/date-planner?choice=yes')
            ->assertSessionHas('date_planned', 'Yay! Our little date is planned! ❤️');

        $this->assertDatabaseHas('date_invitations', [
            'forever_response' => 'yes',
            'date_type' => 'dinner',
            'preferred_time' => '19:30',
            'dining_preference' => 'Romantic Candlelight Dinner',
            'message' => 'Cannot wait for our evening!',
        ]);
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/gallery')->assertRedirect('/login');
        $this->get('/admin/messages')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    public function test_admin_can_upload_update_and_delete_gallery_photos(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('pallabi.jpg', 800, 1000);

        $this->actingAs($user)
            ->post('/admin/gallery', [
                'title' => 'Golden Hour Smile',
                'caption' => 'Captured forever',
                'category' => 'solo',
                'image' => $file,
                'is_featured' => '1',
            ])
            ->assertRedirect();

        $photo = GalleryImage::query()->firstOrFail();
        Storage::disk('public')->assertExists($photo->image_path);

        $this->get('/our-memories')
            ->assertOk()
            ->assertSee('Golden Hour Smile');

        $this->actingAs($user)
            ->patch("/admin/gallery/{$photo->id}", [
                'title' => 'Updated Golden Hour Smile',
                'caption' => 'Updated caption',
                'category' => 'couple',
                'sort_order' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('gallery_images', [
            'id' => $photo->id,
            'title' => 'Updated Golden Hour Smile',
            'category' => 'couple',
        ]);

        $this->actingAs($user)
            ->delete("/admin/gallery/{$photo->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('gallery_images', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($photo->image_path);
    }

    public function test_admin_can_manage_messages_milestones_and_settings(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/messages', [
                'title' => 'Sweetest Note',
                'salutation' => 'My Dearest Pallabi,',
                'body' => 'Every moment with you feels magical.',
                'closing' => 'Love Always ❤️',
                'section' => 'wishes',
                'is_primary' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('birthday_messages', [
            'title' => 'Sweetest Note',
            'is_primary' => true,
        ]);

        $this->actingAs($user)
            ->post('/admin/milestones', [
                'title' => 'First Coffee Date',
                'date_label' => 'Autumn Evening',
                'caption' => 'We talked for hours without checking the clock.',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('love_story_milestones', [
            'title' => 'First Coffee Date',
        ]);

        $heroPhoto = UploadedFile::fake()->image('hero.jpg', 900, 1200);

        $this->actingAs($user)
            ->patch('/admin/settings', [
                'girlfriend_name' => 'Pallabi',
                'nickname' => 'My Queen',
                'hero_heading' => 'Happy Birthday, My Beautiful Pallabi! ❤️',
                'hero_subtitle' => 'Today is all about your smile.',
                'forever_heading' => 'Pallabi, I Have One More Question for You...',
                'forever_question' => 'Will You Be Mine Forever? ❤️',
                'final_heading' => 'One Last Thing, Pallabi...',
                'final_message' => 'Forever grateful for you.',
                'hero_image' => $heroPhoto,
                'site_title' => 'Happy Birthday Pallabi ❤️',
                'theme_preset' => 'velvet-evening',
                'primary_color' => '#EC4899',
                'secondary_color' => '#7E22CE',
                'accent_color' => '#D4AF7A',
                'enable_floating_hearts' => '1',
                'enable_sparkles' => '1',
                'enable_custom_cursor' => '1',
                'enable_preloader' => '1',
                'music_enabled' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('website_settings', [
            'theme_preset' => 'velvet-evening',
        ]);

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/gallery')->assertOk();
        $this->get('/admin/messages')->assertOk();
        $this->get('/admin/settings')->assertOk();
    }
}
