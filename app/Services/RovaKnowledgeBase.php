<?php

namespace App\Services;

use App\Models\AppointmentSlot;
use Illuminate\Support\Facades\Http;

class RovaKnowledgeBase
{
    public function answer(string $question): array
    {
        $q = mb_strtolower(trim($question));
        $availableSlots = AppointmentSlot::available()->pluck('label')->values()->all();

        // Optional Gemini API upgrade if GEMINI_API_KEY is configured in .env
        $geminiKey = env('GEMINI_API_KEY');
        if (!empty($geminiKey)) {
            $aiReply = $this->askGemini($question, $availableSlots, $geminiKey);
            if ($aiReply !== null) {
                return [
                    'reply' => $aiReply,
                    'actions' => $this->suggestActions($q),
                    'source' => 'gemini',
                ];
            }
        }

        // Deterministic, full-website-grounded Rova Knowledge Engine
        return [
            'reply' => $this->matchWebsiteKnowledge($q, $availableSlots),
            'actions' => $this->suggestActions($q),
            'source' => 'knowledge_base',
        ];
    }

    private function matchWebsiteKnowledge(string $q, array $slots): string
    {
        $slotList = count($slots) > 0
            ? implode(', ', array_slice($slots, 0, 4))
            : 'No open slots right now (you can send an inquiry on the Contact page for a custom slot)';

        // Greetings
        if (preg_match('/^(hi|hello|hey|hii|namaste|salam|good morning|good afternoon|good evening)\b/i', $q)) {
            return "Hi! I'm **Rova AI**, your guide to Rova's AI + Human Lead Generation Engine.\n\nYou can ask me about:\n• **Pricing & 40% New Year Discount** (Silver £299, Gold £479, Platinum £779)\n• **How It Works & the 3-Track Engine** (5M+ B2B data, Email, Social + Ads, AEO/GEO/SEO)\n• **Case Studies** (Pearlcon, Hyst, BizConn, Firmry AI Automation)\n• **Available Strategy Call Slots** & **Contact Details**\n\nWhat would you like to know?";
        }

        // Pricing / Discount / Packages
        if (preg_match('/(price|pricing|cost|package|plan|silver|gold|platinum|discount|offer|month|kitna|paisa|rate|fee)/i', $q)) {
            return "**Rova Pricing (40% New Year Discount · Valid till 1st Jan):**\n\n"
                . "• **Silver Package — £299/mo** (was £499/mo): 1,000 verified contacts + 100 direct mobile numbers, 4-axis ICP extraction, Tracks 1, 2 & 3 + Appointment Booking.\n"
                . "• **Gold Package (Most Popular) — £479/mo** (was £799/mo): 3,000 verified contacts + 200 mobile numbers, priority human polish & weekly loop optimization.\n"
                . "• **Platinum Package — £779/mo** (was £1,299/mo): 5,000 verified contacts + 300 mobile numbers, dedicated strategist & full AEO/GEO/SEO authority.\n\n"
                . "Every plan includes 5M+ B2B data extraction, human craftsmanship, and end-to-end appointment booking.";
        }

        // Booking / Slots / Calendar / Appointment
        if (preg_match('/(slot|book|appointment|call|meeting|schedule|calendar|available|timing|time)/i', $q)) {
            return "**Book a 20-Minute Strategy Call:**\n"
                . "We review your ICP criteria, run a live 5M+ database match count, and map your 3-Track launch plan.\n\n"
                . "**Currently Available Slots:**\n• {$slotList}\n\n"
                . "Click **Book Strategy Call** below to reserve your slot immediately (booked slots are automatically hidden).";
        }

        // 3-Track / How it works / Tracks / Email / Social / SEO / AEO / GEO
        if (preg_match('/(how|work|track|engine|email|cadence|social|tiktok|instagram|linkedin|ads|seo|aeo|geo|chatgpt|claude|google|process|workflow)/i', $q)) {
            return "**How Rova Works — 5M+ Data + 3-Track AI & Human Engine:**\n\n"
                . "• **Core Data (5M+ Records):** AI filters decision-makers by Business Type (NAICS/SIC), Location, Job Role, and Company Size; human strategists validate list quality.\n"
                . "• **Track 1 (Outbound):** Dedicated CTA landing page + automated email follow-ups at **Day 3, 7, 15, and 30** with human peer-level tone.\n"
                . "• **Track 2 (Social + Paid Ads):** AI drafts posts for **Instagram, TikTok & LinkedIn**, humans polish 100% of posts before publishing, and paid ad spend only boosts proven organic winners.\n"
                . "• **Track 3 (AEO, GEO & SEO):** Your landing page is structured so buyers find and trust you on **Google, ChatGPT, and Claude**.";
        }

        // Case Studies / Clients / Proof / Results
        if (preg_match('/(case|study|studies|client|proof|result|pearlcon|hyst|bizconn|firmry|example|review|testimonial)/i', $q)) {
            return "**Verified Client Case Studies:**\n\n"
                . "• **Pearlcon** (Prince Wani, Director): Used 5M+ data extraction, Track 1 (3/7/15/30d email + CTA page), Track 3, and booking to generate steady executive conversations without adding sales headcount.\n"
                . "• **Hyst** (Tarun, Offshore Tech Lead): Deployed the Full 3-Track Engine to convert technical buyers via automated follow-ups and human-polished social/landing messaging.\n"
                . "• **BizConn & Firmry AI Automation:** Also trust Rova's AI + human workflow for predictable B2B pipeline.";
        }

        // Benefits / SME / Why Rova / Spam / Brand Safety
        if (preg_match('/(benefit|sme|why|safe|safety|spam|roi|trust|advantage|different|enterprise|heritage|25 year)/i', $q)) {
            return "**Why SMEs Choose Rova (4 Core Pillars):**\n\n"
                . "1. **Zero Unreviewed AI Spam:** Humans polish every social post, landing page, and outreach sequence before it represents your brand.\n"
                . "2. **Lean Ad Spend:** Organic social is tested first on IG, TikTok & LinkedIn—paid ads only boost proven winners.\n"
                . "3. **AI Discovery (AEO/GEO/SEO):** Found on Google as well as AI assistants like ChatGPT and Claude.\n"
                . "4. **25-Year Enterprise AI Heritage:** Enterprise-grade execution without enterprise retainers.";
        }

        // Solution / Modules
        if (preg_match('/(solution|module|feature|service|offer|kya|details|about|rova)/i', $q)) {
            return "**Rova Solution Suite (4 Integrated Modules):**\n\n"
                . "1. **5M+ B2B Prospect Intelligence:** Exact ICP filtering & human validation.\n"
                . "2. **Track 1 — CTA Landing Page & 30-Day Email Cadence:** Automated 3/7/15/30-day follow-ups.\n"
                . "3. **Track 2 — Human-Polished Social & Winner Ads:** IG, TikTok & LinkedIn content + targeted ad amplification.\n"
                . "4. **Track 3 — AEO, GEO & SEO + Appointment Booking:** Search & AI visibility leading directly to booked calls.";
        }

        // Contact / Phone / Email / WhatsApp
        if (preg_match('/(contact|phone|number|email|mail|whatsapp|reach|support|address|talk|strategist)/i', $q)) {
            return "**Contact Rova Senior Strategists:**\n\n"
                . "• **Phone / WhatsApp:** +44-7879 175585\n"
                . "• **Email:** sales@thenexteck.com\n"
                . "• **Response Time:** Within 1 business day (24h)\n\n"
                . "You can submit your target ICP on our **Contact** page for a free 5M+ match count, or book a strategy call directly.";
        }

        // Default helpful summary
        return "**Rova — AI + Human Lead Generation Engine**\n"
            . "AI does the heavy lifting (5M+ B2B prospect extraction, 3/7/15/30-day email cadence, social drafting, AEO/GEO/SEO), and human strategists polish every message and ad until appointments land on your calendar.\n\n"
            . "• **Plans (40% Off till 1st Jan):** Silver £299/mo · Gold £479/mo · Platinum £779/mo\n"
            . "• **Contact:** +44-7879 175585 · sales@thenexteck.com\n"
            . "• **Live Open Slots:** {$slotList}\n\n"
            . "Ask me specifically about **Pricing**, **How 3-Track Works**, **Case Studies**, **SME Benefits**, or **Booking a Call**!";
    }

    private function suggestActions(string $q): array
    {
        $actions = [];
        if (preg_match('/(price|pricing|package|silver|gold|platinum|discount)/i', $q)) {
            $actions[] = ['label' => 'View Pricing', 'url' => route('pricing')];
        }
        if (preg_match('/(slot|book|appointment|call|schedule)/i', $q)) {
            $actions[] = ['label' => 'Book Strategy Call', 'action' => 'openBookingModal'];
        }
        if (preg_match('/(contact|phone|email|whatsapp|icp)/i', $q)) {
            $actions[] = ['label' => 'Go to Contact', 'url' => route('contact')];
        }
        if (preg_match('/(case|pearlcon|hyst)/i', $q)) {
            $actions[] = ['label' => 'Read Case Studies', 'url' => route('case-study')];
        }
        if (empty($actions)) {
            $actions[] = ['label' => 'Book Strategy Call', 'action' => 'openBookingModal'];
            $actions[] = ['label' => 'View Pricing', 'url' => route('pricing')];
        }

        return $actions;
    }

    private function askGemini(string $question, array $slots, string $apiKey): ?string
    {
        $context = "You are Rova AI, the official website assistant for Rova (AI + Human Lead Generation Engine by Nexteck, +44-7879 175585, sales@thenexteck.com).\n"
            . "Answer ONLY using these verified website facts (be concise, helpful, and reply in the user's language/style):\n"
            . "- Tagline: AI does the heavy lifting. Human craftsmanship brings the result. 25 years enterprise AI heritage.\n"
            . "- Core Data: 5M+ B2B records filtered by Business Type, Location, Job Position, and Company Size.\n"
            . "- Track 1: Dedicated CTA landing page + automated 3/7/15/30-day email follow-ups.\n"
            . "- Track 2: AI social drafts for Instagram, TikTok, LinkedIn + 100% human polish + paid ads only on organic winners.\n"
            . "- Track 3: AEO, GEO & SEO so clients appear on Google, ChatGPT & Claude.\n"
            . "- Pricing (40% New Year Discount valid till 1st Jan): Silver £299/mo (was £499, 1,000 contacts + 100 mobiles), Gold £479/mo (was £799, 3,000 contacts + 200 mobiles, Most Popular), Platinum £779/mo (was £1,299, 5,000 contacts + 300 mobiles).\n"
            . "- Case Studies: Pearlcon (Prince Wani), Hyst (Tarun), BizConn, Firmry AI Automation.\n"
            . "- Currently Available Strategy Call Slots: " . (count($slots) ? implode(', ', $slots) : 'None open right now') . ".\n";

        try {
            $response = Http::timeout(8)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $context . "\nUser question: " . $question]]],
                    ],
                ]
            );

            if ($response->successful()) {
                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }
}
