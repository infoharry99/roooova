<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fullName' => ['required', 'string', 'max:120'],
            'workEmail' => ['required', 'email', 'max:160'],
            'companyName' => ['required', 'string', 'max:160'],
            'phoneNumber' => ['nullable', 'string', 'max:40'],
            'targetIcp' => ['required', 'string', 'max:300'],
            'trackFocus' => ['required', 'string', 'in:all,track1,track2,track3'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $meta = $request->session()->get('visitor_meta', []);

        Lead::create([
            'full_name' => $validated['fullName'],
            'work_email' => $validated['workEmail'],
            'company_name' => $validated['companyName'],
            'phone_number' => $validated['phoneNumber'] ?? null,
            'target_icp' => $validated['targetIcp'],
            'track_focus' => $validated['trackFocus'],
            'message' => $validated['message'] ?? null,
            'status' => 'new',
            'session_id' => $request->session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'referrer' => $meta['referrer'] ?? ($request->headers->get('referer') ?: null),
            'landing_page' => $meta['landing_page'] ?? $request->fullUrl(),
            'utm_source' => $meta['utm_source'] ?? $request->query('utm_source'),
            'utm_medium' => $meta['utm_medium'] ?? $request->query('utm_medium'),
            'utm_campaign' => $meta['utm_campaign'] ?? $request->query('utm_campaign'),
        ]);

        return back()->with(
            'contact_success',
            'Thank you. Your inquiry has been routed to our senior team at sales@thenexteck.com. We will follow up with your 5M+ ICP match preview shortly.'
        );
    }
}
