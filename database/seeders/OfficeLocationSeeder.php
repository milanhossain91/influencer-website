<?php

namespace Database\Seeders;

use App\Models\OfficeLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OfficeLocationSeeder extends Seeder
{
    /**
     * Seed the office locations.
     */
    public function run(): void
    {
        $offices = [
            [
                'city' => 'London',
                'country' => 'United Kingdom',
                'address' => 'Shoreditch, London, United Kingdom',
                'flag_emoji' => "\u{1F1EC}\u{1F1E7}",
                'label' => 'Headquarters',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'city' => 'New York',
                'country' => 'United States',
                'address' => 'Manhattan, New York, United States',
                'flag_emoji' => "\u{1F1FA}\u{1F1F8}",
                'label' => 'Americas HQ',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'city' => 'Berlin',
                'country' => 'Germany',
                'address' => 'Mitte, Berlin, Germany',
                'flag_emoji' => "\u{1F1E9}\u{1F1EA}",
                'label' => 'EMEA Office',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'city' => 'Dubai',
                'country' => 'United Arab Emirates',
                'address' => 'Dubai, United Arab Emirates',
                'flag_emoji' => "\u{1F1E6}\u{1F1EA}",
                'label' => 'MENA Office',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'city' => 'Singapore',
                'country' => 'Singapore',
                'address' => 'Singapore',
                'flag_emoji' => "\u{1F1F8}\u{1F1EC}",
                'label' => 'APAC Office',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($offices as $office) {
            OfficeLocation::updateOrCreate(
                ['city' => $office['city']],
                $office
            );
        }
    }
}
