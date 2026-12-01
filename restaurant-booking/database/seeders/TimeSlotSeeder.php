<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            ['label' => '11:00 AM', 'time' => '11:00', 'max_capacity' => 50, 'is_active' => true],
            ['label' => '12:30 PM', 'time' => '12:30', 'max_capacity' => 50, 'is_active' => true],
            ['label' => '2:00 PM', 'time' => '14:00', 'max_capacity' => 40, 'is_active' => true],
            ['label' => '6:00 PM', 'time' => '18:00', 'max_capacity' => 60, 'is_active' => true],
            ['label' => '7:30 PM', 'time' => '19:30', 'max_capacity' => 60, 'is_active' => true],
            ['label' => '9:00 PM', 'time' => '21:00', 'max_capacity' => 40, 'is_active' => true],
        ];

        foreach ($slots as $slot) {
            TimeSlot::firstOrCreate(['time' => $slot['time']], $slot);
        }
    }
}
