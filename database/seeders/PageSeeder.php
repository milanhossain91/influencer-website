<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed the pages.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'header_label' => null,
                'header_title' => null,
                'header_subtitle' => null,
                'meta_title' => 'INFLUENCER - Global Creator Marketing Agency',
                'meta_description' => 'INFLUENCER - Global Creator Marketing Agency. Creator-first solutions for creative, media & commerce.',
            ],
            [
                'slug' => 'about',
                'title' => 'About',
                'header_label' => 'About Us',
                'header_title' => 'The world\'s largest independent creator marketing specialist',
                'header_subtitle' => null,
                'meta_title' => 'About - INFLUENCER',
                'meta_description' => 'Learn about INFLUENCER, the world\'s largest independent creator marketing specialist.',
            ],
            [
                'slug' => 'services',
                'title' => 'Services',
                'header_label' => 'Our Services',
                'header_title' => 'Creator-first solutions for creative, media & commerce',
                'header_subtitle' => null,
                'meta_title' => 'Services - INFLUENCER',
                'meta_description' => 'Explore our creator-first solutions for creative, media & commerce.',
            ],
            [
                'slug' => 'technology',
                'title' => 'Technology',
                'header_label' => 'Technology',
                'header_title' => 'Powered by Waves',
                'header_subtitle' => null,
                'meta_title' => 'Technology - INFLUENCER',
                'meta_description' => 'Discover Waves, the proprietary technology platform that powers INFLUENCER.',
            ],
            [
                'slug' => 'work',
                'title' => 'Work',
                'header_label' => 'Our Work',
                'header_title' => 'Where scale meets substance',
                'header_subtitle' => null,
                'meta_title' => 'Our Work - INFLUENCER',
                'meta_description' => 'See our case studies and the results we deliver for the world\'s biggest brands.',
            ],
            [
                'slug' => 'resources',
                'title' => 'Resources',
                'header_label' => 'Knowledge Hub',
                'header_title' => 'Resources & insights',
                'header_subtitle' => null,
                'meta_title' => 'Resources - INFLUENCER',
                'meta_description' => 'Creator marketing resources, insights, guides and industry reports.',
            ],
            [
                'slug' => 'careers',
                'title' => 'Careers',
                'header_label' => 'Careers',
                'header_title' => 'Join the future of creator marketing',
                'header_subtitle' => null,
                'meta_title' => 'Careers - INFLUENCER',
                'meta_description' => 'Join the INFLUENCER team and shape the future of creator marketing.',
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact',
                'header_label' => 'Contact',
                'header_title' => 'Let\'s work together',
                'header_subtitle' => null,
                'meta_title' => 'Contact - INFLUENCER',
                'meta_description' => 'Get in touch with the INFLUENCER team to discuss your creator marketing needs.',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
