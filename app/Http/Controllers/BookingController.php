<?php

namespace App\Http\Controllers;

use App\Models\AppointmentSlot;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function availableSlots(): JsonResponse
    {
        $slots = AppointmentSlot::available()
            ->get(['id', 'label', 'slot_date', 'slot_time']);

        return response()->json([
            'slots' => $slots,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'slot_id' => ['required', 'integer', 'exists:appointment_slots,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'plan' => ['nullable', 'string', 'max:120'],
        ]);

        $meta = $request->session()->get('visitor_meta', []);

        $result = DB::transaction(function () use ($validated, $request, $meta) {
            $slot = AppointmentSlot::whereKey($validated['slot_id'])
                ->lockForUpdate()
                ->first();

            if (!$slot || !$slot->is_active || $slot->is_booked) {
                return null;
            }

            $slot->update(['is_booked' => true]);

            return Booking::create([
                'appointment_slot_id' => $slot->id,
                'slot_label' => $slot->label,
                'plan' => $validated['plan'] ?? null,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'company' => $validated['company'] ?? null,
                'status' => 'scheduled',
                'session_id' => $request->session()->getId(),
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
                'referrer' => $meta['referrer'] ?? ($request->headers->get('referer') ?: null),
                'landing_page' => $meta['landing_page'] ?? $request->fullUrl(),
                'utm_source' => $meta['utm_source'] ?? $request->query('utm_source'),
                'utm_medium' => $meta['utm_medium'] ?? $request->query('utm_medium'),
                'utm_campaign' => $meta['utm_campaign'] ?? $request->query('utm_campaign'),
            ]);
        });

        if (!$result) {
            return response()->json([
                'ok' => false,
                'message' => 'This slot was just booked by someone else. Please choose another remaining slot.',
                'slots' => AppointmentSlot::available()->get(['id', 'label', 'slot_date', 'slot_time']),
            ], 409);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Appointment reserved for ' . $result->slot_label . '. Calendar invite sent to ' . $result->email . '.',
            'slots' => AppointmentSlot::available()->get(['id', 'label', 'slot_date', 'slot_time']),
        ]);
    }
}
