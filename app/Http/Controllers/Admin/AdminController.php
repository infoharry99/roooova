<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppointmentSlot;
use App\Models\Booking;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_leads' => Lead::count(),
            'new_leads' => Lead::where('status', 'new')->count(),
            'qualified_leads' => Lead::whereIn('status', ['qualified', 'proposal_sent', 'converted'])->count(),
            'converted_leads' => Lead::where('status', 'converted')->count(),
            'total_slots' => AppointmentSlot::count(),
            'available_slots' => AppointmentSlot::where('is_active', true)->where('is_booked', false)->count(),
            'booked_slots' => AppointmentSlot::where('is_booked', true)->count(),
            'total_bookings' => Booking::count(),
        ];

        $recentLeads = Lead::latest()->take(6)->get();
        $recentBookings = Booking::latest()->take(6)->get();
        $remainingSlots = AppointmentSlot::available()->get();

        $leadStatusCounts = Lead::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact(
            'stats',
            'recentLeads',
            'recentBookings',
            'remainingSlots',
            'leadStatusCounts'
        ));
    }

    public function leads(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $leadsQuery = Lead::latest();
        if ($statusFilter !== 'all' && array_key_exists($statusFilter, Lead::STATUSES)) {
            $leadsQuery->where('status', $statusFilter);
        }
        if ($search !== '') {
            $leadsQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('work_email', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        $leads = $leadsQuery->paginate(15)->withQueryString();
        $bookings = Booking::latest()->paginate(15, ['*'], 'bookings_page')->withQueryString();

        return view('admin.leads', compact('leads', 'bookings', 'statusFilter', 'search'));
    }

    public function updateLead(Request $request, Lead $lead): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Lead::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $lead->update($validated);

        return back()->with('admin_success', "Lead #{$lead->id} ({$lead->full_name}) updated.");
    }

    public function updateBooking(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Booking::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking->update($validated);

        return back()->with('admin_success', "Booking #{$booking->id} ({$booking->name}) updated.");
    }

    public function slots(): View
    {
        $slots = AppointmentSlot::with('booking')
            ->orderBy('is_booked')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $summary = [
            'total' => $slots->count(),
            'remaining' => $slots->where('is_active', true)->where('is_booked', false)->count(),
            'booked' => $slots->where('is_booked', true)->count(),
            'inactive' => $slots->where('is_active', false)->where('is_booked', false)->count(),
        ];

        return view('admin.slots', compact('slots', 'summary'));
    }

    public function storeSlot(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'slot_date' => ['nullable', 'date'],
            'slot_time' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        AppointmentSlot::create([
            'label' => $validated['label'],
            'slot_date' => $validated['slot_date'] ?? null,
            'slot_time' => $validated['slot_time'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
            'is_booked' => false,
        ]);

        return back()->with('admin_success', "Slot \"{$validated['label']}\" added and live on booking modal.");
    }

    public function toggleSlot(AppointmentSlot $slot): RedirectResponse
    {
        $slot->update(['is_active' => !$slot->is_active]);

        return back()->with('admin_success', "Slot \"{$slot->label}\" visibility updated.");
    }

    public function releaseSlot(AppointmentSlot $slot): RedirectResponse
    {
        $slot->update([
            'is_booked' => false,
            'is_active' => true,
        ]);

        return back()->with('admin_success', "Slot \"{$slot->label}\" reopened and available for booking.");
    }

    public function destroySlot(AppointmentSlot $slot): RedirectResponse
    {
        $label = $slot->label;
        $slot->delete();

        return back()->with('admin_success', "Slot \"{$label}\" deleted.");
    }
}
