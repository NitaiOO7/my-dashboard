<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birthday_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('girlfriend_name')->default('Pallabi');
            $table->string('nickname')->nullable()->default('My Princess');
            $table->string('hero_heading')->default('Happy Birthday, My Beautiful Pallabi! ❤️');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('couple_image_path')->nullable();
            $table->string('final_background_path')->nullable();
            $table->dateTime('birthday_date')->nullable();
            $table->string('music_path')->nullable();
            $table->string('music_title')->nullable()->default('Our Birthday Melody');
            $table->string('forever_heading')->default('Pallabi, I Have One More Question for You...');
            $table->string('forever_question')->default('Will You Be Mine Forever? ❤️');
            $table->string('final_heading')->default('One Last Thing, Pallabi...');
            $table->text('final_message')->nullable();
            $table->string('last_forever_choice')->nullable();
            $table->timestamps();
        });

        Schema::create('birthday_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('salutation')->nullable();
            $table->text('body');
            $table->string('closing')->nullable();
            $table->string('section')->default('wishes');
            $table->string('photo_path')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('memories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('caption')->nullable();
            $table->date('memory_date')->nullable();
            $table->string('date_label')->nullable();
            $table->string('location')->nullable();
            $table->string('category')->default('couple');
            $table->string('cover_image_path')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('memory_id')->nullable()->constrained('memories')->nullOnDelete();
            $table->string('title');
            $table->text('caption')->nullable();
            $table->string('category')->default('couple');
            $table->date('taken_on')->nullable();
            $table->text('memory_description')->nullable();
            $table->string('image_path');
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('love_story_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('date_label')->nullable();
            $table->date('milestone_date')->nullable();
            $table->text('caption');
            $table->string('photo_path')->nullable();
            $table->string('icon')->default('heart');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('date_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('forever_response')->default('yes');
            $table->string('date_type')->default('dinner');
            $table->date('preferred_date');
            $table->string('preferred_time');
            $table->string('dining_preference');
            $table->string('guest_name')->default('Pallabi');
            $table->text('message')->nullable();
            $table->string('status')->default('planned');
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('site_title')->default('Happy Birthday, Pallabi ❤️');
            $table->text('meta_description')->nullable();
            $table->string('theme_preset')->default('rose-gold-lavender');
            $table->string('primary_color')->default('#EC4899');
            $table->string('secondary_color')->default('#7E22CE');
            $table->string('accent_color')->default('#D4AF7A');
            $table->boolean('enable_floating_hearts')->default(true);
            $table->boolean('enable_sparkles')->default(true);
            $table->boolean('enable_custom_cursor')->default(true);
            $table->boolean('enable_preloader')->default(true);
            $table->boolean('music_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
        Schema::dropIfExists('date_invitations');
        Schema::dropIfExists('love_story_milestones');
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('memories');
        Schema::dropIfExists('birthday_messages');
        Schema::dropIfExists('birthday_settings');
    }
};
