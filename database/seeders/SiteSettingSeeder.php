<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Seed the site settings.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'value' => 'INFLUENCER',
                'group_name' => 'general',
                'type' => 'text',
                'label' => 'Site Name',
            ],
            [
                'key' => 'tagline',
                'value' => 'Global Creator Marketing Agency',
                'group_name' => 'general',
                'type' => 'text',
                'label' => 'Tagline',
            ],
            [
                'key' => 'alert_bar_text',
                'value' => 'Our team will only ever reach out from our official @influencer.com email or @influencer Instagram handle.',
                'group_name' => 'general',
                'type' => 'text',
                'label' => 'Alert Bar Text',
            ],
            [
                'key' => 'alert_bar_active',
                'value' => '1',
                'group_name' => 'general',
                'type' => 'boolean',
                'label' => 'Alert Bar Active',
            ],
            [
                'key' => 'hero_label',
                'value' => 'Global Creator Marketing Agency',
                'group_name' => 'hero',
                'type' => 'text',
                'label' => 'Hero Label',
            ],
            [
                'key' => 'hero_title',
                'value' => 'We <span class="highlight">humanize</span> brands',
                'group_name' => 'hero',
                'type' => 'text',
                'label' => 'Hero Title',
            ],
            [
                'key' => 'hero_subtitle',
                'value' => 'Founded by creators, we are a global marketing agency with creators at its core — built for creative, media & commerce.',
                'group_name' => 'hero',
                'type' => 'text',
                'label' => 'Hero Subtitle',
            ],
            [
                'key' => 'contact_email',
                'value' => 'hello@influencer.com',
                'group_name' => 'contact',
                'type' => 'text',
                'label' => 'Contact Email',
            ],
            [
                'key' => 'contact_address',
                'value' => 'Shoreditch, London, UK',
                'group_name' => 'contact',
                'type' => 'text',
                'label' => 'Contact Address',
            ],
            [
                'key' => 'instagram_handle',
                'value' => '@influencer',
                'group_name' => 'social',
                'type' => 'text',
                'label' => 'Instagram Handle',
            ],
            [
                'key' => 'footer_text',
                'value' => "The world's largest independent creator marketing specialist.",
                'group_name' => 'general',
                'type' => 'text',
                'label' => 'Footer Text',
            ],
            [
                'key' => 'copyright_text',
                'value' => '2025 Influencer. All rights reserved.',
                'group_name' => 'general',
                'type' => 'text',
                'label' => 'Copyright Text',
            ],
            [
                'key' => 'meta_description',
                'value' => 'INFLUENCER - Global Creator Marketing Agency. Creator-first solutions for creative, media & commerce.',
                'group_name' => 'seo',
                'type' => 'text',
                'label' => 'Meta Description',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
