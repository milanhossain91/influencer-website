<?php

namespace Database\Seeders;

use App\Models\Stat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatSeeder extends Seeder
{
    /**
     * Seed the stats.
     */
    public function run(): void
    {
        $stats = [
            [
                'value' => 6000,
                'suffix' => '+',
                'label' => 'Campaigns delivered',
                'display_page' => 'home',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'value' => 90000,
                'suffix' => '+',
                'label' => 'Creators contracted',
                'display_page' => 'home',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'value' => 92,
                'suffix' => '%',
                'label' => 'Client retention',
                'display_page' => 'home',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'value' => 15,
                'suffix' => '+',
                'label' => 'Global markets',
                'display_page' => 'home',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($stats as $stat) {
            Stat::updateOrCreate(
                ['label' => $stat['label'], 'display_page' => $stat['display_page']],
                $stat
            );
        }
    }
}
