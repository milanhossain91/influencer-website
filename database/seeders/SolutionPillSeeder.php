<?php

namespace Database\Seeders;

use App\Models\SolutionPill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SolutionPillSeeder extends Seeder
{
    /**
     * Seed the solution pills.
     */
    public function run(): void
    {
        $pills = [
            [
                'label' => 'Creator shortlisting',
                'icon_class' => 'bi-people',
                'color_class' => 'green',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'label' => 'Creator contracting',
                'icon_class' => 'bi-file-earmark-text',
                'color_class' => 'blue',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'label' => 'Content feedback',
                'icon_class' => 'bi-chat-square-text',
                'color_class' => 'green',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'label' => 'Live campaign reporting',
                'icon_class' => 'bi-graph-up',
                'color_class' => 'blue',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'label' => 'Creator payments',
                'icon_class' => 'bi-credit-card',
                'color_class' => 'green',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'label' => 'Creator affiliate',
                'icon_class' => 'bi-link-45deg',
                'color_class' => 'blue',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'label' => 'Content production',
                'icon_class' => 'bi-camera-video',
                'color_class' => 'green',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'label' => 'Creator amplification',
                'icon_class' => 'bi-megaphone',
                'color_class' => 'blue',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'label' => 'Campaign measurement',
                'icon_class' => 'bi-bar-chart',
                'color_class' => 'green',
                'sort_order' => 9,
                'is_active' => true,
            ],
        ];

        foreach ($pills as $pill) {
            SolutionPill::updateOrCreate(
                ['label' => $pill['label']],
                $pill
            );
        }
    }
}
