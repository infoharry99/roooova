<?php

namespace Tests\Feature;

use App\Models\AppointmentSlot;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RovaRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_pages_render_successfully(): void
    {
        foreach (['/', '/how-it-works', '/solution', '/case-study', '/benefits', '/pricing', '/contact'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('Rova');
            $response->assertSee('id="mobile-nav"', false);
        }
    }

    public function test_booking_a_slot_hides_it_from_available_slots_and_prevents_double_booking(): void
    {
        $slot = AppointmentSlot::available()->firstOrFail();

        $this->get('/slots')
            ->assertStatus(200)
            ->assertJsonFragment(['id' => $slot->id, 'label' => $slot->label]);

        $bookResponse = $this->postJson('/book-call', [
            'slot_id' => $slot->id,
            'name' => 'Prince Wani',
            'email' => 'prince@pearlcon.co.uk',
            'phone' => '+44 7879 175585',
            'company' => 'Pearlcon Ltd',
            'plan' => 'Gold Package',
        ]);

        $bookResponse->assertStatus(200)
            ->assertJson(['ok' => true])
            ->assertJsonMissing(['id' => $slot->id]);

        $this->assertDatabaseHas('appointment_slots', [
            'id' => $slot->id,
            'is_booked' => true,
        ]);

        $this->assertDatabaseHas('bookings', [
            'appointment_slot_id' => $slot->id,
            'email' => 'prince@pearlcon.co.uk',
            'status' => 'scheduled',
        ]);

        // Second booking on same slot must fail with 409
        $this->postJson('/book-call', [
            'slot_id' => $slot->id,
            'name' => 'Another Person',
            'email' => 'other@example.com',
        ])->assertStatus(409);

        // Booked slot must not appear in GET /slots
        $this->get('/slots')
            ->assertStatus(200)
            ->assertJsonMissing(['id' => $slot->id]);
    }

    public function test_contact_form_captures_lead_and_session_details(): void
    {
        $this->get('/?utm_source=linkedin&utm_medium=social&utm_campaign=q4');

        $response = $this->post('/contact', [
            'fullName' => 'Prince Wani',
            'workEmail' => 'prince@pearlcon.co.uk',
            'companyName' => 'Pearlcon Ltd',
            'phoneNumber' => '+44 7879 175585',
            'targetIcp' => 'UK B2B SaaS Directors',
            'trackFocus' => 'all',
            'message' => 'Looking for 15+ booked calls/month.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('leads', [
            'work_email' => 'prince@pearlcon.co.uk',
            'status' => 'new',
            'utm_source' => 'linkedin',
            'utm_medium' => 'social',
            'utm_campaign' => 'q4',
        ]);
    }

    public function test_admin_panel_requires_auth_and_manages_slots_and_leads(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@rova.nexteck.uk')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Operations Dashboard');

        $this->actingAs($admin)
            ->post('/admin/slots', [
                'label' => 'Wednesday · 5:00 PM',
                'slot_time' => '5:00 PM',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('appointment_slots', [
            'label' => 'Wednesday · 5:00 PM',
            'is_booked' => false,
            'is_active' => true,
        ]);

        $lead = Lead::create([
            'full_name' => 'Test Lead',
            'work_email' => 'lead@example.com',
            'company_name' => 'Acme Ltd',
            'target_icp' => 'UK Manufacturing',
            'track_focus' => 'track1',
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->patch("/admin/leads/{$lead->id}", [
                'status' => 'qualified',
                'admin_notes' => 'Strong ICP fit',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'status' => 'qualified',
            'admin_notes' => 'Strong ICP fit',
        ]);
    }

    public function test_migrate_route_requires_valid_key_and_runs_migrations(): void
    {
        $this->get('/migrate')->assertStatus(403);
        $this->get('/migrate?key=wrong-key')->assertStatus(403);

        $this->get('/migrate?key=rova-migrate-2026')
            ->assertStatus(200)
            ->assertJson(['ok' => true]);
    }

    public function test_ai_chatbot_answers_website_questions_accurately(): void
    {
        $res = $this->postJson('/ai-chat', ['message' => 'What is the pricing?'])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $reply = (string) $res->json('reply');
        $this->assertStringContainsString('£299/mo', $reply);
        $this->assertStringContainsString('£479/mo', $reply);
        $this->assertStringContainsString('£779/mo', $reply);

        $slot = AppointmentSlot::available()->firstOrFail();

        $slotRes = $this->postJson('/ai-chat', ['message' => 'Which slots are available?'])
            ->assertStatus(200);
        $this->assertStringContainsString($slot->label, (string) $slotRes->json('reply'));

        $contactRes = $this->postJson('/ai-chat', ['message' => 'how can i contact owner'])
            ->assertStatus(200);
        $this->assertStringContainsString('sales@thenexteck.com', (string) $contactRes->json('reply'));
        $this->assertStringContainsString('+44-7879 175585', (string) $contactRes->json('reply'));
    }

    public function test_seo_sitemap_llms_and_structured_data_render_properly(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('hreflang="en-gb"', false)
            ->assertSee('name="bingbot"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('ContactPoint', false)
            ->assertSee('FAQPage', false)
            ->assertSee('og-share.jpg', false)
            ->assertSee('llms.txt', false);

        $this->get('/pricing')
            ->assertStatus(200)
            ->assertSee('OfferCatalog', false)
            ->assertSee('priceValidUntil', false)
            ->assertSee('BreadcrumbList', false);

        $this->get('/solution')->assertStatus(200)->assertSee('Service', false);
        $this->get('/case-study')->assertStatus(200)->assertSee('Review', false);
        $this->get('/benefits')->assertStatus(200)->assertSee('FAQPage', false);
        $this->get('/contact')->assertStatus(200)->assertSee('ContactPage', false);

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('OAI-SearchBot')
            ->assertSee('PerplexityBot')
            ->assertSee('ClaudeBot')
            ->assertSee('Google-Extended')
            ->assertSee('Bingbot')
            ->assertSee('Sitemap: http');

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<urlset', false)
            ->assertSee('xmlns:image', false)
            ->assertSee('/pricing', false);

        $this->get('/llms.txt')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertSee('Rova — AI + Human Lead Generation Engine');

        $this->get('/llms-full.txt')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertSee('Silver Package');
    }

    public function test_public_and_admin_blogs_work_end_to_end(): void
    {
        $this->get('/blog')
            ->assertStatus(200)
            ->assertSee('Why AI + Human Craftsmanship Beats Automated Cold Spam');

        $this->get('/blog/why-ai-human-craftsmanship-beats-cold-spam')
            ->assertStatus(200)
            ->assertSee('BlogPosting', false);

        $admin = User::where('email', 'admin@rova.nexteck.uk')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/blogs', [
                'title' => 'How SMEs Book 15 Calls a Month',
                'excerpt' => 'Step-by-step outbound + social playbook.',
                'content' => '<p>Rich formatted <strong>blog content</strong> here.</p>',
                'author_name' => 'Rova Team',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.blogs.index'));

        $this->get('/blog/how-smes-book-15-calls-a-month')
            ->assertStatus(200)
            ->assertSee('How SMEs Book 15 Calls a Month')
            ->assertSee('Rich formatted <strong>blog content</strong> here.', false);

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('/blog/how-smes-book-15-calls-a-month');
    }

    public function test_visitor_analytics_tracks_sessions_page_views_and_admin_dashboard(): void
    {
        $this->get('/?utm_source=google&utm_medium=cpc&utm_campaign=uk_leads')->assertStatus(200);
        $this->get('/pricing')->assertStatus(200);
        $this->get('/blog')->assertStatus(200);

        $this->assertDatabaseHas('visitor_sessions', [
            'traffic_channel' => 'Campaign',
            'utm_source' => 'google',
            'utm_medium' => 'cpc',
            'pages_count' => 1,
        ]);

        $this->assertDatabaseHas('page_views', ['path' => '/']);
        $this->assertDatabaseHas('page_views', ['path' => '/pricing']);
        $this->assertDatabaseHas('page_views', ['path' => '/blog']);

        $admin = User::where('email', 'admin@rova.nexteck.uk')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/analytics')
            ->assertStatus(200)
            ->assertSee('Visitor &amp; Traffic Analytics', false)
            ->assertSee('/pricing')
            ->assertSee('/blog');
    }
}
