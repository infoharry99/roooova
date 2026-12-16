<?php

namespace Database\Seeders;

use App\Models\AppointmentSlot;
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
    }
}
