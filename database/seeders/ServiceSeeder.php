<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Seed the services.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Creative',
                'slug' => 'creative',
                'icon_class' => 'bi-palette',
                'short_description' => 'From creator-led campaigns to full-service content production, we help brands tell authentic stories through the voices audiences trust most.',
                'full_description' => 'Our creative team pairs data-driven insights with creator expertise to develop campaigns that resonate. We handle everything from ideation and creator matching to content production and optimization, ensuring every piece of content drives meaningful engagement and brand affinity.',
                'stat_value' => '91%',
                'stat_label' => 'Higher 6s view-through rate',
                'stat_value_2' => '2x',
                'stat_label_2' => 'Engagement vs brand content',
                'icon_color_class' => 'green',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Media',
                'slug' => 'media',
                'icon_class' => 'bi-broadcast',
                'short_description' => 'We amplify creator content across paid, social and programmatic channels — turning authentic stories into high-performing media campaigns.',
                'full_description' => 'Our media team leverages proprietary technology and deep platform relationships to amplify creator content at scale. From paid social and programmatic to connected TV, we ensure your creator campaigns reach the right audiences with maximum efficiency and impact.',
                'stat_value' => '70%',
                'stat_label' => 'Higher click-through rate',
                'stat_value_2' => '3x',
                'stat_label_2' => 'More efficient CPM',
                'icon_color_class' => 'blue',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Commerce',
                'slug' => 'commerce',
                'icon_class' => 'bi-cart3',
                'short_description' => 'We turn creator influence into measurable sales — connecting authentic content with commerce to drive conversions and revenue.',
                'full_description' => 'Our commerce solutions connect creator content directly to the point of purchase. Through affiliate programs, social commerce integrations and performance-driven campaigns, we help brands turn creator influence into measurable, attributable revenue.',
                'stat_value' => '3.3x',
                'stat_label' => 'Higher ROI vs digital ads',
                'stat_value_2' => '56%',
                'stat_label_2' => 'Average conversion rate',
                'icon_color_class' => 'green',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
