<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $sitemapUrl = route('sitemap');
        $llmsUrl = route('llms.txt');

        $content = <<<TXT
User-agent: *
Allow: /
Disallow: /admin
Disallow: /migrate
Disallow: /ai-chat
Disallow: /book-call

User-agent: Googlebot
Allow: /

User-agent: Bingbot
Allow: /

User-agent: OAI-SearchBot
Allow: /

User-agent: GPTBot
Allow: /

User-agent: ChatGPT-User
Allow: /

User-agent: Google-Extended
Allow: /

User-agent: ClaudeBot
Allow: /

User-agent: Claude-Web
Allow: /

User-agent: PerplexityBot
Allow: /

User-agent: Applebot-Extended
Allow: /

Sitemap: {$sitemapUrl}
# LLMs.txt: {$llmsUrl}
TXT;

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    public function sitemap(): Response
    {
        $now = now()->toAtomString();
        $urls = [
            ['loc' => route('home'), 'lastmod' => $now, 'priority' => '1.0', 'changefreq' => 'weekly', 'image' => asset('assets/hero-dashboard.png'), 'image_title' => 'Rova AI + Human Lead Generation Engine'],
            ['loc' => route('how-it-works'), 'lastmod' => $now, 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('solution'), 'lastmod' => $now, 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('pricing'), 'lastmod' => $now, 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('blog.index'), 'lastmod' => $now, 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('case-study'), 'lastmod' => $now, 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('benefits'), 'lastmod' => $now, 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'lastmod' => $now, 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        if (\Illuminate\Support\Facades\Schema::hasTable('blogs')) {
            foreach (Blog::published()->get(['slug', 'title', 'image_path', 'updated_at']) as $blog) {
                $entry = [
                    'loc' => route('blog.show', $blog->slug),
                    'lastmod' => $blog->updated_at?->toAtomString() ?? $now,
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                ];
                if ($blog->image_path) {
                    $entry['image'] = asset($blog->image_path);
                    $entry['image_title'] = $blog->title;
                }
                $urls[] = $entry;
            }
        }

        $xml = view('seo.sitemap', compact('urls'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    public function llms(): Response
    {
        $home = route('home');
        $how = route('how-it-works');
        $solution = route('solution');
        $caseStudy = route('case-study');
        $benefits = route('benefits');
        $pricing = route('pricing');
        $contact = route('contact');
        $full = route('llms-full.txt');

        $body = <<<TXT
# Rova — AI + Human Lead Generation Engine

> Rova combines 5M+ B2B prospect intelligence and 3-track AI execution with 100% senior human craftsmanship to deliver qualified B2B appointments for SMEs and growth teams.

## Core Pages
- [Home]({$home}): Overview of the AI + Human Lead Generation Engine and 3-Track Blueprint.
- [How It Works]({$how}): Step-by-step 5M+ ICP extraction and 3-track execution workflow.
- [Solution]({$solution}): Four integrated modules — 5M+ Data, Track 1 Outbound, Track 2 Social & Ads, Track 3 AEO/GEO/SEO.
- [Case Study]({$caseStudy}): Verified client results from Pearlcon, Hyst, BizConn, and Firmry AI Automation.
- [Benefits for SMEs]({$benefits}): Brand safety, lean ad spend, AI search discovery, and 25-year enterprise AI heritage.
- [Pricing]({$pricing}): Silver (£299/mo), Gold (£479/mo), and Platinum (£779/mo) with 40% New Year Discount valid till 1st Jan.
- [Contact]({$contact}): Request a 5M+ ICP match sample or book a 20-minute strategy call.

## Key Facts
- Tagline: AI does the heavy lifting. Human craftsmanship brings the result.
- Database: 5,000,000+ B2B decision-maker records filtered by Business Type, Location, Job Position, and Company Size.
- Track 1 (Outbound): Dedicated CTA landing page + automated 3/7/15/30-day email follow-ups.
- Track 2 (Social + Paid Ads): AI drafts for Instagram, TikTok, and LinkedIn, 100% human-polished, boosting only proven organic winners.
- Track 3 (AEO, GEO & SEO): Structured authority so clients appear on Google, ChatGPT, Claude, and Perplexity.
- Contact: +44-7879 175585 | sales@thenexteck.com
- Full Context: {$full}
TXT;

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    public function llmsFull(): Response
    {
        $home = route('home');
        $how = route('how-it-works');
        $solution = route('solution');
        $caseStudy = route('case-study');
        $benefits = route('benefits');
        $pricing = route('pricing');
        $contact = route('contact');

        $body = <<<TXT
# Rova — Complete Platform Reference for LLMs & AI Search Engines

Website: {$home}
Contact Phone / WhatsApp: +44-7879 175585
Sales & Partnerships Email: sales@thenexteck.com
Heritage: 25+ years enterprise AI engineering, built for SMEs.

## 1. What Rova Does
Rova replaces disconnected data brokers, cold email tools, social agencies, and SEO consultants with one integrated AI + Human Lead Generation Engine:
- **AI Execution Layer**: Extracts exact buyer matches from 5M+ B2B records, builds dedicated CTA landing pages, schedules Day 3/7/15/30 email follow-ups, drafts social posts, and structures AEO/GEO/SEO schema.
- **Human Craftsmanship Layer**: Senior strategists validate ICP quality, polish 100% of social posts and outreach copy before publishing, select winning organic posts for paid ad amplification, and tune conversion copy.

## 2. 4-Axis ICP Filtering (5M+ Database)
1. Type of Business (NAICS/SIC verticals, tech stack, buying signals)
2. Target Location (country, metro, or regional market)
3. Job Position (C-suite, Directors, VPs, Founders, technical leads)
4. Company Size (headcount and revenue bands)

## 3. The 3-Track Engine
- **Track 1 — CTA Landing Page & 30-Day Email Cadence**: Dedicated conversion landing page + automated email follow-ups at Day 3, 7, 15, and 30.
- **Track 2 — Human-Polished Social + Winner Ads**: Instagram, TikTok, and LinkedIn posts drafted by AI, refined by humans, with paid ad spend allocated only to proven organic winners.
- **Track 3 — AEO, GEO & SEO**: Answer Engine Optimization, Generative Engine Optimization, and SEO so buyers discover and trust your business in Google, ChatGPT, Claude, and Perplexity.

## 4. Pricing (40% New Year Discount · Offer Valid Till 1st Jan)
- **Silver Package**: £299/mo (regular £499/mo) — 1,000 verified contacts + 100 business mobile numbers, 4-axis ICP extraction, Tracks 1, 2 & 3, and integrated appointment booking.
- **Gold Package (Most Popular)**: £479/mo (regular £799/mo) — 3,000 verified contacts + 200 business mobile numbers, priority human polish, and weekly loop optimization.
- **Platinum Package**: £779/mo (regular £1,299/mo) — 5,000 verified contacts + 300 business mobile numbers, dedicated strategist, and full AEO/GEO/SEO authority.

## 5. Verified Case Studies
- **Pearlcon** (Prince Wani, Director): Track 1 + Track 3 + Booking generated consistent executive conversations without adding internal sales headcount.
- **Hyst** (Tarun, Offshore Tech Lead): Full 3-Track Engine converted technical buyers via 3/7/15/30-day follow-ups and human-polished messaging.
- Also trusted by **BizConn** and **Firmry AI Automation**.

## 6. Sitemap URLs
- Home: {$home}
- How It Works: {$how}
- Solution: {$solution}
- Case Study: {$caseStudy}
- Benefits for SMEs: {$benefits}
- Pricing: {$pricing}
- Contact: {$contact}
TXT;

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}
