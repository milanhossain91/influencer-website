<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\CaseStudyMetric;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CaseStudySeeder extends Seeder
{
    /**
     * Seed the case studies.
     */
    public function run(): void
    {
        $caseStudies = [
            [
                'title' => 'Spotify — Wrapped 2024 VIP',
                'slug' => 'spotify-wrapped-2024-vip',
                'brand_name' => 'Spotify',
                'description' => 'We partnered with Spotify to bring their iconic Wrapped campaign to life through an exclusive VIP creator experience, generating massive earned media value and social buzz.',
                'gradient_from' => '#1DB954',
                'gradient_to' => '#0d4a22',
                'is_featured' => true,
                'sort_order' => 1,
                'is_active' => true,
                'tags' => ['Music', 'Creative'],
                'metrics' => [
                    ['metric_value' => '$2M+', 'metric_label' => 'Earned talent value', 'sort_order' => 1],
                    ['metric_value' => '37M', 'metric_label' => 'Views', 'sort_order' => 2],
                    ['metric_value' => '90%', 'metric_label' => 'Post rate', 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'Coca-Cola — Real Magic Creators',
                'slug' => 'coca-cola-real-magic-creators',
                'brand_name' => 'Coca-Cola',
                'description' => 'We activated a diverse roster of creators across multiple markets to bring Coca-Cola\'s Real Magic platform to life, driving massive reach and authentic engagement.',
                'gradient_from' => '#e50914',
                'gradient_to' => '#5c0409',
                'is_featured' => true,
                'sort_order' => 2,
                'is_active' => true,
                'tags' => ['Food & Drink', 'Media'],
                'metrics' => [
                    ['metric_value' => '33', 'metric_label' => 'Creators', 'sort_order' => 1],
                    ['metric_value' => '836', 'metric_label' => 'Assets', 'sort_order' => 2],
                    ['metric_value' => '34.5M', 'metric_label' => 'Impressions', 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'ASOS — Creator Commerce Program',
                'slug' => 'asos-creator-commerce-program',
                'brand_name' => 'ASOS',
                'description' => 'We built a full-funnel creator commerce program for ASOS, connecting authentic creator content directly to purchase and driving exceptional conversion rates and ROAS.',
                'gradient_from' => '#2d2d2d',
                'gradient_to' => '#111111',
                'is_featured' => true,
                'sort_order' => 3,
                'is_active' => true,
                'tags' => ['Fashion', 'Commerce'],
                'metrics' => [
                    ['metric_value' => '56%', 'metric_label' => 'Conversion rate', 'sort_order' => 1],
                    ['metric_value' => '202%', 'metric_label' => 'Uplift ROAS', 'sort_order' => 2],
                    ['metric_value' => '68M', 'metric_label' => 'Reach', 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'Monzo — Creator-Led Brand Campaign',
                'slug' => 'monzo-creator-led-brand-campaign',
                'brand_name' => 'Monzo',
                'description' => 'We helped Monzo leverage creator voices to build brand trust and drive engagement among younger audiences, resulting in outstanding view counts and engagement metrics.',
                'gradient_from' => '#ff5c57',
                'gradient_to' => '#6b1e1c',
                'is_featured' => true,
                'sort_order' => 4,
                'is_active' => true,
                'tags' => ['Finance', 'Creative'],
                'metrics' => [
                    ['metric_value' => '12', 'metric_label' => 'Creators', 'sort_order' => 1],
                    ['metric_value' => '12.8M', 'metric_label' => 'Views', 'sort_order' => 2],
                    ['metric_value' => '98.8K', 'metric_label' => 'Engagements', 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'Samsung — Galaxy Creator Series',
                'slug' => 'samsung-galaxy-creator-series',
                'brand_name' => 'Samsung',
                'description' => 'We partnered with Samsung to showcase their Galaxy devices through a creator-led content series, driving massive impressions and strong engagement across platforms.',
                'gradient_from' => '#1428a0',
                'gradient_to' => '#0a1450',
                'is_featured' => false,
                'sort_order' => 5,
                'is_active' => true,
                'tags' => ['Tech', 'Media'],
                'metrics' => [
                    ['metric_value' => '45', 'metric_label' => 'Creators', 'sort_order' => 1],
                    ['metric_value' => '52M', 'metric_label' => 'Impressions', 'sort_order' => 2],
                    ['metric_value' => '4.2%', 'metric_label' => 'Engagement rate', 'sort_order' => 3],
                ],
            ],
            [
                'title' => 'Nike — Move With Us Campaign',
                'slug' => 'nike-move-with-us-campaign',
                'brand_name' => 'Nike',
                'description' => 'We brought Nike\'s "Move With Us" vision to life through a diverse group of fitness and lifestyle creators, generating exceptional views and engagement across social platforms.',
                'gradient_from' => '#f57c00',
                'gradient_to' => '#7a3e00',
                'is_featured' => false,
                'sort_order' => 6,
                'is_active' => true,
                'tags' => ['Sports', 'Creative'],
                'metrics' => [
                    ['metric_value' => '28', 'metric_label' => 'Creators', 'sort_order' => 1],
                    ['metric_value' => '41M', 'metric_label' => 'Views', 'sort_order' => 2],
                    ['metric_value' => '5.1%', 'metric_label' => 'Engagement rate', 'sort_order' => 3],
                ],
            ],
        ];

        foreach ($caseStudies as $data) {
            $tags = $data['tags'];
            $metrics = $data['metrics'];
            unset($data['tags'], $data['metrics']);

            $caseStudy = CaseStudy::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Attach tags
            $tagIds = Tag::where('type', 'case_study')
                ->whereIn('name', $tags)
                ->pluck('id')
                ->toArray();
            $caseStudy->tags()->sync($tagIds);

            // Seed metrics
            $caseStudy->metrics()->delete();
            foreach ($metrics as $metric) {
                $caseStudy->metrics()->create($metric);
            }
        }
    }
}
