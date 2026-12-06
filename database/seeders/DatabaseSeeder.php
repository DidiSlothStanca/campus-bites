<?php

namespace Database\Seeders;

use App\Models\Canteen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $canteens = [
            [
                'name' => 'Kantin Pojok',
                'location' => 'West Corner, Near Lab Building',
                'open_hours' => '07:00 - 16:30',
                'badge_label' => 'Spicy & Savory Specialty',
                'description' => 'Known for bold, spicy seasoning and generous rice portions for hungry students.',
            ],
            [
                'name' => 'Kantin Bu Lilik',
                'location' => 'Central Food Court, Stall 02',
                'open_hours' => '06:30 - 15:30',
                'badge_label' => 'Homestyle Taste',
                'description' => 'Authentic comforting home-cooked flavors with rich traditional spices.',
            ],
            [
                'name' => 'Kantin Family',
                'location' => 'East Campus Plaza, Stall 04',
                'open_hours' => '07:30 - 17:00',
                'badge_label' => 'Fastest Service',
                'description' => 'Quick serving, balanced sweet-savory taste, ideal for short class breaks.',
            ],
            [
                'name' => 'Kantin Pakde',
                'location' => 'Main Student Center, Stall 01',
                'open_hours' => '07:00 - 17:00',
                'badge_label' => 'Pioneer of Chicken Katsu',
                'description' => 'The campus pioneer of crispy Chicken Katsu and Chicken Fillet with special chili sambal.',
            ],
        ];

        foreach ($canteens as $canteenData) {
            Canteen::updateOrCreate(
                ['slug' => Str::slug($canteenData['name'])],
                [
                    ...$canteenData,
                    'owner_username' => Str::slug($canteenData['name']),
                    'owner_password' => Hash::make('canteen123'),
                    'is_open' => true,
                ]
            );
        }

        $this->call(PickupSlotSeeder::class);
        $this->call(MenuCatalogSeeder::class);
        $this->call(MenuMediaSeeder::class);
    }
}
