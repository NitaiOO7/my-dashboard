<?php

namespace Database\Seeders;

use App\Models\BirthdayMessage;
use App\Models\BirthdaySetting;
use App\Models\LoveStoryMilestone;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class BirthdaySurpriseSeeder extends Seeder
{
    public function run(): void
    {
        if (! BirthdaySetting::query()->exists()) {
            BirthdaySetting::create([
                'girlfriend_name' => 'Pallabi',
                'nickname' => 'My Princess',
                'hero_heading' => 'Happy Birthday, My Beautiful Pallabi! ❤️',
                'hero_subtitle' => "Today isn't just another day. It's the day the world became more beautiful because you were born.",
                'music_title' => 'Our Birthday Melody',
                'forever_heading' => 'Pallabi, I Have One More Question for You...',
                'forever_question' => 'Will You Be Mine Forever? ❤️',
                'final_heading' => 'One Last Thing, Pallabi...',
                'final_message' => "Among all the beautiful things life has given me, getting to know you is one of my favourite chapters.\n\nI may not be perfect, but I promise to keep making beautiful memories with you.\n\nToday, tomorrow, and in all the little moments in between, I hope you always find reasons to smile.\n\nHappy Birthday, Pallabi! ❤️",
            ]);
        }

        if (! WebsiteSetting::query()->exists()) {
            WebsiteSetting::create([
                'site_title' => 'Happy Birthday, My Beautiful Pallabi! ❤️',
                'meta_description' => 'A personalized romantic birthday surprise experience crafted with love for Pallabi.',
                'theme_preset' => 'rose-gold-lavender',
                'primary_color' => '#EC4899',
                'secondary_color' => '#7E22CE',
                'accent_color' => '#D4AF7A',
                'enable_floating_hearts' => true,
                'enable_sparkles' => true,
                'enable_custom_cursor' => true,
                'enable_preloader' => true,
                'music_enabled' => true,
            ]);
        }

        if (! BirthdayMessage::query()->exists()) {
            BirthdayMessage::create([
                'title' => 'A Letter From My Heart',
                'salutation' => 'Dear Pallabi,',
                'body' => "I don't know how to put all my feelings into words, but today I just want to remind you how special you are to me.\n\nYour smile makes my ordinary days extraordinary. Your presence makes everything feel better.\n\nI hope your birthday brings you endless happiness, beautiful memories, success, and everything your heart wishes for.\n\nKeep smiling, keep shining, and never forget how precious you are.",
                'closing' => 'Happy Birthday, My Princess! ❤️',
                'section' => 'wishes',
                'is_primary' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]);

            BirthdayMessage::create([
                'title' => 'The Magic In Your Smile',
                'salutation' => 'For You,',
                'body' => 'Every time you laugh, the whole room feels brighter. Thank you for bringing warmth, kindness, and effortless joy into every moment we share.',
                'closing' => 'Always cheering for your happiness ✨',
                'section' => 'romantic_note',
                'is_primary' => false,
                'is_active' => true,
                'sort_order' => 2,
            ]);

            BirthdayMessage::create([
                'title' => 'My Birthday Wish For You',
                'salutation' => 'My Sweetest Wish,',
                'body' => 'May this new chapter give you serene mornings, bold dreams coming true, laughter that lingers, and love that always feels like home.',
                'closing' => 'With all my heart ❤️',
                'section' => 'romantic_note',
                'is_primary' => false,
                'is_active' => true,
                'sort_order' => 3,
            ]);
        }

        if (! LoveStoryMilestone::query()->exists()) {
            $milestones = [
                [
                    'title' => 'The Day We First Met',
                    'date_label' => 'Editable Date • Chapter I',
                    'caption' => 'Add the real date, place, and story of the very first time our paths crossed in the Admin Dashboard.',
                    'icon' => 'sparkles',
                    'sort_order' => 1,
                ],
                [
                    'title' => 'The First Conversation',
                    'date_label' => 'Editable Date • Chapter II',
                    'caption' => 'Update this card with the memory of our first long conversation and what made us smile.',
                    'icon' => 'message-circle-heart',
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Our First Special Memory',
                    'date_label' => 'Editable Date • Chapter III',
                    'caption' => 'Attach a real photo and caption of our first unforgettable outing or special moment together.',
                    'icon' => 'camera',
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Our Happiest Moments',
                    'date_label' => 'Editable Date • Chapter IV',
                    'caption' => 'Write about the little inside jokes, favorite hangouts, and happiest memories we keep close.',
                    'icon' => 'heart',
                    'sort_order' => 4,
                ],
                [
                    'title' => 'Today – Celebrating Your Birthday',
                    'date_label' => 'Today • Your Special Day ❤️',
                    'caption' => 'Celebrating you, Pallabi — your kindness, your beauty, your laughter, and every chapter still ahead of us.',
                    'icon' => 'cake',
                    'sort_order' => 5,
                ],
            ];

            foreach ($milestones as $milestone) {
                LoveStoryMilestone::create($milestone + ['is_active' => true]);
            }
        }
    }
}
