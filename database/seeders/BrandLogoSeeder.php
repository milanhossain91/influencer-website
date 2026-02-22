<?php

namespace Database\Seeders;

use App\Models\BrandLogo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandLogoSeeder extends Seeder
{
    /**
     * Seed the brand logos.
     */
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Spotify',
                'logo_image' => 'brands/spotify.svg',
                'url' => 'https://www.spotify.com',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Coca-Cola',
                'logo_image' => 'brands/coca-cola.svg',
                'url' => 'https://www.coca-cola.com',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'ASOS',
                'logo_image' => 'brands/asos.svg',
                'url' => 'https://www.asos.com',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Monzo',
                'logo_image' => 'brands/monzo.svg',
                'url' => 'https://www.monzo.com',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Samsung',
                'logo_image' => 'brands/samsung.svg',
                'url' => 'https://www.samsung.com',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Nike',
                'logo_image' => 'brands/nike.svg',
                'url' => 'https://www.nike.com',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Amazon',
                'logo_image' => 'brands/amazon.svg',
                'url' => 'https://www.amazon.com',
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($brands as $brand) {
            BrandLogo::updateOrCreate(
                ['name' => $brand['name']],
                $brand
            );
        }
    }
}
