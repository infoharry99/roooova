<?php

namespace App\Providers;

use App\Models\AppointmentSlot;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('partials.booking-modal', function ($view): void {
            $slots = Schema::hasTable('appointment_slots')
                ? AppointmentSlot::available()->get(['id', 'label', 'slot_date', 'slot_time'])
                : collect();

            $view->with('availableSlots', $slots);
        });
    }
}
