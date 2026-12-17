<?php

namespace Database\Seeders;

use App\Models\AppointmentSlot;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rova.nexteck.uk'],
            [
                'name' => 'Rova Admin',
                'password' => Hash::make('RovaAdmin@2026'),
                'email_verified_at' => now(),
            ]
        );

        if (AppointmentSlot::count() === 0) {
            $slots = [
                ['label' => 'Tomorrow · 10:00 AM', 'slot_date' => now()->addDay()->toDateString(), 'slot_time' => '10:00 AM', 'sort_order' => 1],
                ['label' => 'Tomorrow · 2:30 PM', 'slot_date' => now()->addDay()->toDateString(), 'slot_time' => '2:30 PM', 'sort_order' => 2],
                ['label' => 'Thursday · 11:00 AM', 'slot_date' => now()->addDays(2)->toDateString(), 'slot_time' => '11:00 AM', 'sort_order' => 3],
                ['label' => 'Friday · 4:00 PM', 'slot_date' => now()->addDays(3)->toDateString(), 'slot_time' => '4:00 PM', 'sort_order' => 4],
                ['label' => 'Monday · 10:30 AM', 'slot_date' => now()->addDays(5)->toDateString(), 'slot_time' => '10:30 AM', 'sort_order' => 5],
                ['label' => 'Tuesday · 3:00 PM', 'slot_date' => now()->addDays(6)->toDateString(), 'slot_time' => '3:00 PM', 'sort_order' => 6],
            ];

            foreach ($slots as $slot) {
                AppointmentSlot::create(array_merge($slot, [
                    'is_active' => true,
                    'is_booked' => false,
                ]));
            }
        }

        if (Blog::count() === 0) {
            Blog::create([
                'title' => 'Why AI + Human Craftsmanship Beats Automated Cold Spam in 2026',
                'slug' => 'why-ai-human-craftsmanship-beats-cold-spam',
                'excerpt' => 'How combining 5M+ B2B prospect intelligence with senior human editorial polish doubles executive reply rates.',
                'content' => '<p>Most B2B teams fail with outbound because they rely 100% on generic AI templates. Decision-makers spot automated spam in seconds.</p><h3>The 2-Layer Rova Approach</h3><p>At Rova, AI handles the heavy lifting—filtering <strong>5M+ B2B records</strong> by business type, location, job role, and company size—while senior human strategists refine every email, landing page CTA, and social post before it goes live.</p><ul><li><strong>Track 1:</strong> Dedicated CTA landing page + Day 3, 7, 15, and 30 email cadence.</li><li><strong>Track 2:</strong> Human-polished Instagram, TikTok, and LinkedIn posts with paid ads only behind proven winners.</li><li><strong>Track 3:</strong> AEO, GEO &amp; SEO so buyers find you on Google, ChatGPT, and Claude.</li></ul>',
                'author_name' => 'Rova Editorial',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ]);

            Blog::create([
                'title' => 'AEO, GEO & SEO: Getting Recommended by ChatGPT, Claude & Google',
                'slug' => 'aeo-geo-seo-getting-recommended-by-ai-assistants',
                'excerpt' => 'Modern B2B buyers ask AI assistants before they ever click a search ad. Here is how Track 3 structures your authority.',
                'content' => '<p>Search behaviour has shifted. Decision-makers now ask <strong>ChatGPT, Claude, and Perplexity</strong> to shortlist vendors before visiting a website.</p><h3>Structuring Your Pages for AI Discovery</h3><p>Rova embeds clean Schema.org JSON-LD, clear problem-solution copy, and verifiable case studies so both traditional search engines and generative AI models cite your business accurately.</p>',
                'author_name' => 'Rova Editorial',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
        }
    }
}
