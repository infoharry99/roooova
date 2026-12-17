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
                    'actions' => $this->suggestActions($this->detectIntent($q)),
                    'source' => 'gemini',
                ];
            }
        }

        $intent = $this->detectIntent($q);

        return [
            'reply' => $this->buildReply($intent, $availableSlots),
            'actions' => $this->suggestActions($intent),
            'source' => 'knowledge_base',
        ];
    }

    private function detectIntent(string $q): string
    {
        if (preg_match('/^(hi|hello|hey|hii|namaste|salam|good morning|good afternoon|good evening)[!.\s]*$/i', $q)) {
            return 'greeting';
        }

        $scores = [
            'contact' => $this->scoreKeywords($q, [
                'contact' => 4, 'owner' => 4, 'founder' => 3, 'phone' => 4, 'number' => 3,
                'email' => 3, 'mail' => 3, 'whatsapp' => 4, 'reach' => 3, 'speak' => 3,
                'talk to' => 4, 'support' => 3, 'sales@thenexteck' => 5, '7879' => 5,
                'strategist' => 2, 'baat' => 3, 'sampark' => 3, 'address' => 3,
            ]),
            'pricing' => $this->scoreKeywords($q, [
                'price' => 4, 'pricing' => 5, 'cost' => 4, 'how much' => 5, 'package' => 4,
                'plan' => 3, 'silver' => 5, 'gold' => 5, 'platinum' => 5, 'discount' => 4,
                'offer' => 3, '299' => 5, '479' => 5, '779' => 5, 'kitna' => 4, 'rate' => 3,
                'fee' => 3, 'monthly' => 3, 'budget' => 3,
            ]),
            'booking' => $this->scoreKeywords($q, [
                'slot' => 5, 'book' => 4, 'appointment' => 5, 'schedule' => 4, 'calendar' => 4,
                'available' => 3, 'meeting' => 4, 'strategy call' => 5, 'reserve' => 4,
                'timing' => 3, 'time' => 2, 'call' => 2,
            ]),
            'case_study' => $this->scoreKeywords($q, [
                'case study' => 5, 'case studies' => 5, 'pearlcon' => 5, 'hyst' => 5,
                'bizconn' => 5, 'firmry' => 5, 'client' => 4, 'proof' => 3, 'testimonial' => 4,
                'result' => 3, 'prince wani' => 5, 'tarun' => 5,
            ]),
            'benefits' => $this->scoreKeywords($q, [
                'benefit' => 5, 'sme' => 4, 'why rova' => 5, 'brand safety' => 5, 'spam' => 4,
                'roi' => 4, '25 year' => 4, 'heritage' => 4, 'advantage' => 3, 'trust' => 3,
                'safe' => 3,
            ]),
            'how_it_works' => $this->scoreKeywords($q, [
                'how it works' => 6, 'how does rova work' => 6, 'how rova works' => 6,
                '3-track' => 5, '3 track' => 5, 'track 1' => 5, 'track 2' => 5, 'track 3' => 5,
                'cadence' => 4, 'workflow' => 4, 'process' => 3, 'follow-up' => 3, 'followup' => 3,
                'instagram' => 4, 'tiktok' => 4, 'linkedin' => 4, 'social' => 3, 'ads' => 3,
                'seo' => 4, 'aeo' => 4, 'geo' => 4, 'chatgpt' => 4, 'claude' => 4, 'google' => 3,
            ]),
            'solution' => $this->scoreKeywords($q, [
                'solution' => 5, 'module' => 4, '5m' => 4, '5 million' => 4, 'database' => 4,
                'icp' => 4, 'prospect' => 3, 'what is rova' => 5, 'what do you do' => 5,
                'service' => 3, 'features' => 4, 'about rova' => 5, 'kya hai' => 4,
            ]),
        ];

        arsort($scores);
        $topIntent = array_key_first($scores);

        return ($scores[$topIntent] ?? 0) > 0 ? $topIntent : 'overview';
    }

    private function scoreKeywords(string $q, array $weights): int
    {
        $score = 0;
        foreach ($weights as $phrase => $weight) {
            if (str_contains($q, $phrase)) {
                $score += $weight;
            }
        }

        return $score;
    }

    private function buildReply(string $intent, array $slots): string
    {
        $slotList = count($slots) > 0
            ? implode(', ', array_slice($slots, 0, 4))
            : 'No open slots right now (you can send an inquiry on the Contact page for a custom slot)';

        return match ($intent) {
            'greeting' => "Hi! I'm **Rova AI**, your guide to Rova's AI + Human Lead Generation Engine.\n\n"
                . "You can ask me about:\n"
                . "• **Pricing & 40% New Year Discount** (Silver £299, Gold £479, Platinum £779)\n"
                . "• **How It Works & the 3-Track Engine** (5M+ B2B data, Email, Social + Ads, AEO/GEO/SEO)\n"
                . "• **Case Studies** (Pearlcon, Hyst, BizConn, Firmry AI Automation)\n"
                . "• **Available Strategy Call Slots** & **Contacting the Owner / Team**\n\n"
                . "What would you like to know?",

            'contact' => "**Contact the Rova Owner & Senior Strategists:**\n\n"
                . "• **Direct Phone / WhatsApp:** +44-7879 175585\n"
                . "• **Email:** sales@thenexteck.com\n"
                . "• **Response Time:** Within 1 business day (24 hours)\n\n"
                . "Every inquiry is reviewed directly by senior strategists—never dumped into an automated queue. You can also submit your target ICP on our **Contact** page or book a 20-minute Strategy Call directly.",

            'pricing' => "**Rova Pricing (40% New Year Discount · Valid till 1st Jan):**\n\n"
                . "• **Silver Package — £299/mo** (was £499/mo): 1,000 verified contacts + 100 direct mobile numbers, 4-axis ICP extraction, Tracks 1, 2 & 3 + Appointment Booking.\n"
                . "• **Gold Package (Most Popular) — £479/mo** (was £799/mo): 3,000 verified contacts + 200 mobile numbers, priority human polish & weekly loop optimization.\n"
                . "• **Platinum Package — £779/mo** (was £1,299/mo): 5,000 verified contacts + 300 mobile numbers, dedicated strategist & full AEO/GEO/SEO authority.\n\n"
                . "Every plan includes 5M+ B2B data extraction, human craftsmanship, and end-to-end appointment booking.",

            'booking' => "**Book a 20-Minute Strategy Call:**\n"
                . "We review your ICP criteria, run a live 5M+ database match count, and map your 3-Track launch plan.\n\n"
                . "**Currently Available Slots:**\n• {$slotList}\n\n"
                . "Click **Book Strategy Call** below to reserve your slot immediately (booked slots are automatically hidden).",

            'case_study' => "**Verified Client Case Studies:**\n\n"
                . "• **Pearlcon** (Prince Wani, Director): Used 5M+ data extraction, Track 1 (3/7/15/30d email + CTA page), Track 3, and booking to generate steady executive conversations without adding sales headcount.\n"
                . "• **Hyst** (Tarun, Offshore Tech Lead): Deployed the Full 3-Track Engine to convert technical buyers via automated follow-ups and human-polished social/landing messaging.\n"
                . "• **BizConn & Firmry AI Automation:** Also trust Rova's AI + human workflow for predictable B2B pipeline.",

            'benefits' => "**Why SMEs Choose Rova (4 Core Pillars):**\n\n"
                . "1. **Zero Unreviewed AI Spam:** Humans polish every social post, landing page, and outreach sequence before it represents your brand.\n"
                . "2. **Lean Ad Spend:** Organic social is tested first on IG, TikTok & LinkedIn—paid ads only boost proven winners.\n"
                . "3. **AI Discovery (AEO/GEO/SEO):** Found on Google as well as AI assistants like ChatGPT and Claude.\n"
                . "4. **25-Year Enterprise AI Heritage:** Enterprise-grade execution without enterprise retainers.",

            'how_it_works' => "**How Rova Works — 5M+ Data + 3-Track AI & Human Engine:**\n\n"
                . "• **Core Data (5M+ Records):** AI filters decision-makers by Business Type (NAICS/SIC), Location, Job Role, and Company Size; human strategists validate list quality.\n"
                . "• **Track 1 (Outbound):** Dedicated CTA landing page + automated email follow-ups at **Day 3, 7, 15, and 30** with human peer-level tone.\n"
                . "• **Track 2 (Social + Paid Ads):** AI drafts posts for **Instagram, TikTok & LinkedIn**, humans polish 100% of posts before publishing, and paid ad spend only boosts proven organic winners.\n"
                . "• **Track 3 (AEO, GEO & SEO):** Your landing page is structured so buyers find and trust you on **Google, ChatGPT, and Claude**.",

            'solution' => "**Rova Solution Suite (4 Integrated Modules):**\n\n"
                . "1. **5M+ B2B Prospect Intelligence:** Exact ICP filtering & human validation.\n"
                . "2. **Track 1 — CTA Landing Page & 30-Day Email Cadence:** Automated 3/7/15/30-day follow-ups.\n"
                . "3. **Track 2 — Human-Polished Social & Winner Ads:** IG, TikTok & LinkedIn content + targeted ad amplification.\n"
                . "4. **Track 3 — AEO, GEO & SEO + Appointment Booking:** Search & AI visibility leading directly to booked calls.",

            default => "**Rova — AI + Human Lead Generation Engine**\n"
                . "AI does the heavy lifting (5M+ B2B prospect extraction, 3/7/15/30-day email cadence, social drafting, AEO/GEO/SEO), and human strategists polish every message and ad until appointments land on your calendar.\n\n"
                . "• **Plans (40% Off till 1st Jan):** Silver £299/mo · Gold £479/mo · Platinum £779/mo\n"
                . "• **Contact:** +44-7879 175585 · sales@thenexteck.com\n"
                . "• **Live Open Slots:** {$slotList}\n\n"
                . "Ask me specifically about **Pricing**, **How 3-Track Works**, **Case Studies**, **SME Benefits**, or **Contacting the Team**!",
        };
    }

    private function suggestActions(string $intent): array
    {
        return match ($intent) {
            'pricing' => [
                ['label' => 'View Pricing', 'url' => route('pricing')],
                ['label' => 'Book Strategy Call', 'action' => 'openBookingModal'],
            ],
            'contact' => [
                ['label' => 'Go to Contact Page', 'url' => route('contact')],
                ['label' => 'Book Strategy Call', 'action' => 'openBookingModal'],
            ],
            'booking' => [
                ['label' => 'Book Strategy Call', 'action' => 'openBookingModal'],
                ['label' => 'Go to Contact', 'url' => route('contact')],
            ],
            'case_study' => [
                ['label' => 'Read Case Studies', 'url' => route('case-study')],
                ['label' => 'Book Strategy Call', 'action' => 'openBookingModal'],
            ],
            'how_it_works' => [
                ['label' => 'How It Works', 'url' => route('how-it-works')],
                ['label' => 'View Pricing', 'url' => route('pricing')],
            ],
            default => [
                ['label' => 'Book Strategy Call', 'action' => 'openBookingModal'],
                ['label' => 'View Pricing', 'url' => route('pricing')],
            ],
        };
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
