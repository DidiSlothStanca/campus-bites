<?php

namespace Database\Seeders;

use App\Models\PickupSlot;
use Illuminate\Database\Seeder;

class PickupSlotSeeder extends Seeder
{
    /**
     * Seed the default pickup windows used at checkout.
     */
    public function run(): void
    {
        $slots = [
            ['11:30', '12:00', 30],
            ['12:00', '12:30', 30],
            ['12:30', '13:00', 30],
            ['13:00', '13:30', 30],
            ['16:00', '16:30', 30],
        ];

        foreach ($slots as [$start, $end, $capacity]) {
            PickupSlot::updateOrCreate(
                [
                    'start_time' => $start,
                    'end_time' => $end,
                ],
                [
                    'label' => $start . ' – ' . $end,
                    'capacity' => $capacity,
                    'is_active' => true,
                ]
            );
        }
    }
}
