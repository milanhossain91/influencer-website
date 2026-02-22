<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DynamicContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── General / Global ──
            ['key' => 'site_name', 'value' => 'INFLUENCER', 'group_name' => 'general', 'type' => 'text', 'label' => 'Site Name'],
            ['key' => 'footer_description', 'value' => 'The world\'s largest independent creator marketing specialist.', 'group_name' => 'general', 'type' => 'textarea', 'label' => 'Footer Description'],
            ['key' => 'copyright_text', 'value' => 'Influencer. All rights reserved.', 'group_name' => 'general', 'type' => 'text', 'label' => 'Copyright Text'],
            ['key' => 'alert_bar_active', 'value' => '0', 'group_name' => 'general', 'type' => 'boolean', 'label' => 'Alert Bar Active'],
            ['key' => 'alert_bar_text', 'value' => 'We\'re hiring! Check out our open positions.', 'group_name' => 'general', 'type' => 'text', 'label' => 'Alert Bar Text'],

            // ── Social Links ──
            ['key' => 'social_instagram_url', 'value' => '#', 'group_name' => 'social', 'type' => 'text', 'label' => 'Instagram URL'],
            ['key' => 'social_youtube_url', 'value' => '#', 'group_name' => 'social', 'type' => 'text', 'label' => 'YouTube URL'],
            ['key' => 'social_twitter_url', 'value' => '#', 'group_name' => 'social', 'type' => 'text', 'label' => 'Twitter / X URL'],
            ['key' => 'social_tiktok_url', 'value' => '#', 'group_name' => 'social', 'type' => 'text', 'label' => 'TikTok URL'],
            ['key' => 'social_linkedin_url', 'value' => '#', 'group_name' => 'social', 'type' => 'text', 'label' => 'LinkedIn URL'],
            ['key' => 'social_snapchat_url', 'value' => '#', 'group_name' => 'social', 'type' => 'text', 'label' => 'Snapchat URL'],

            // ── Home Page ──
            ['key' => 'hero_label', 'value' => 'Global Creator Marketing Agency', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Hero Label'],
            ['key' => 'hero_title', 'value' => 'We <span class="highlight">humanize</span> brands', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Hero Title (HTML allowed)'],
            ['key' => 'hero_subtitle', 'value' => 'Founded by creators, we are a global marketing agency with creators at its core — built for creative, media & commerce.', 'group_name' => 'home_page', 'type' => 'textarea', 'label' => 'Hero Subtitle'],
            ['key' => 'home_brands_label', 'value' => "We've worked with:", 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Brands Scroll Label'],
            ['key' => 'home_services_label', 'value' => 'What We Do', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Services Section Label'],
            ['key' => 'home_services_heading', 'value' => 'From concept to content, we put creators<br>at the heart of everything', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Services Section Heading'],
            ['key' => 'home_services_subheading', 'value' => 'Creativity, media, and commerce — driving performance across the funnel.', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Services Section Subheading'],
            ['key' => 'home_solutions_label', 'value' => 'Our Solutions', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Solutions Section Label'],
            ['key' => 'home_solutions_heading', 'value' => 'Bespoke creator-led solutions', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Solutions Section Heading'],
            ['key' => 'home_solutions_subheading', 'value' => 'Elevating the impact of creator marketing through our suite of creator-first solutions — all powered by partnerships, technology, and instinct. Our AI-driven OS, Waves, streamlines every step.', 'group_name' => 'home_page', 'type' => 'textarea', 'label' => 'Solutions Section Subheading'],
            ['key' => 'home_casestudies_label', 'value' => 'Case Studies', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Case Studies Section Label'],
            ['key' => 'home_casestudies_heading', 'value' => 'Where scale meets substance', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Case Studies Section Heading'],
            ['key' => 'home_performance_label', 'value' => 'Performance', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Section Label'],
            ['key' => 'home_performance_heading', 'value' => 'Number 1 for recall & memory', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Section Heading'],
            ['key' => 'home_performance_subheading', 'value' => 'Our creator-led campaigns outperform industry benchmarks — delivering higher recall on Instagram and TikTok, plus significant lifts in long-term memory associations.', 'group_name' => 'home_page', 'type' => 'textarea', 'label' => 'Performance Section Subheading'],
            ['key' => 'home_perf_stat1_value', 'value' => '+16%', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Stat 1 Value'],
            ['key' => 'home_perf_stat1_label', 'value' => 'Higher recall on Instagram', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Stat 1 Label'],
            ['key' => 'home_perf_stat2_value', 'value' => '+20%', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Stat 2 Value'],
            ['key' => 'home_perf_stat2_label', 'value' => 'Higher recall on TikTok', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Stat 2 Label'],
            ['key' => 'home_perf_stat3_value', 'value' => '50%', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Stat 3 Value'],
            ['key' => 'home_perf_stat3_label', 'value' => 'Lift in memory associations', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Performance Stat 3 Label'],

            // Hero images
            ['key' => 'hero_image_1', 'value' => '', 'group_name' => 'home_page', 'type' => 'image', 'label' => 'Hero Image 1'],
            ['key' => 'hero_image_2', 'value' => '', 'group_name' => 'home_page', 'type' => 'image', 'label' => 'Hero Image 2'],
            ['key' => 'hero_image_3', 'value' => '', 'group_name' => 'home_page', 'type' => 'image', 'label' => 'Hero Image 3'],
            ['key' => 'hero_image_4', 'value' => '', 'group_name' => 'home_page', 'type' => 'image', 'label' => 'Hero Image 4'],

            // CTA button texts
            ['key' => 'hero_cta_primary', 'value' => 'Get in touch', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Hero Primary CTA Text'],
            ['key' => 'hero_cta_secondary', 'value' => 'View our work', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Hero Secondary CTA Text'],
            ['key' => 'home_solutions_cta', 'value' => 'Explore services', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Solutions Section CTA Text'],
            ['key' => 'home_casestudies_cta', 'value' => 'View all work', 'group_name' => 'home_page', 'type' => 'text', 'label' => 'Case Studies Section CTA Text'],

            // ── About Page ──
            ['key' => 'about_mission_image', 'value' => '', 'group_name' => 'about_page', 'type' => 'image', 'label' => 'Mission Section Image'],
            ['key' => 'about_mission_label', 'value' => 'Our Mission', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Mission Label'],
            ['key' => 'about_mission_heading', 'value' => 'We humanize brands through the power of creators', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Mission Heading'],
            ['key' => 'about_mission_text1', 'value' => 'Born from the creator community, we understand authenticity can\'t be faked. Our team bridges the gap between brands and audiences, building campaigns that feel natural, resonate deeply, and drive measurable results.', 'group_name' => 'about_page', 'type' => 'textarea', 'label' => 'Mission Text (Paragraph 1)'],
            ['key' => 'about_mission_text2', 'value' => 'With offices worldwide and a network of 90,000+ creators, we operate at the intersection of culture and commerce — scaling impact without losing the human touch.', 'group_name' => 'about_page', 'type' => 'textarea', 'label' => 'Mission Text (Paragraph 2)'],
            ['key' => 'about_values_label', 'value' => 'Our Values', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Values Section Label'],
            ['key' => 'about_values_heading', 'value' => 'What drives us', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Values Section Heading'],
            ['key' => 'about_value1_icon', 'value' => 'bi bi-heart', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 1 Icon Class'],
            ['key' => 'about_value1_title', 'value' => 'Creator-First', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 1 Title'],
            ['key' => 'about_value1_text', 'value' => 'Creators are at our core. Every decision starts with the creator experience.', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 1 Text'],
            ['key' => 'about_value2_icon', 'value' => 'bi bi-lightbulb', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 2 Icon Class'],
            ['key' => 'about_value2_title', 'value' => 'Innovation', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 2 Title'],
            ['key' => 'about_value2_text', 'value' => 'We push boundaries with technology and creative thinking to stay ahead.', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 2 Text'],
            ['key' => 'about_value3_icon', 'value' => 'bi bi-globe2', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 3 Icon Class'],
            ['key' => 'about_value3_title', 'value' => 'Global Reach', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 3 Title'],
            ['key' => 'about_value3_text', 'value' => 'Operating across 15+ markets, we bring local insight to global campaigns.', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 3 Text'],
            ['key' => 'about_value4_icon', 'value' => 'bi bi-bar-chart-line', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 4 Icon Class'],
            ['key' => 'about_value4_title', 'value' => 'Results-Driven', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 4 Title'],
            ['key' => 'about_value4_text', 'value' => 'Every campaign is designed to drive measurable performance and ROI.', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Value 4 Text'],
            ['key' => 'about_team_label', 'value' => 'Leadership', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Team Section Label'],
            ['key' => 'about_team_heading', 'value' => 'Meet the team', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Team Section Heading'],
            ['key' => 'about_team_subheading', 'value' => 'Industry veterans and creative minds driving the future of creator marketing.', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Team Section Subheading'],
            ['key' => 'about_offices_label', 'value' => 'Global Presence', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Offices Section Label'],
            ['key' => 'about_offices_heading', 'value' => 'Operating worldwide', 'group_name' => 'about_page', 'type' => 'text', 'label' => 'Offices Section Heading'],

            // ── Services Page ──
            ['key' => 'services_process_label', 'value' => 'End-to-End', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Process Section Label'],
            ['key' => 'services_process_heading', 'value' => 'How we work', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Process Section Heading'],
            ['key' => 'services_step1_title', 'value' => 'Discovery', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 1 Title'],
            ['key' => 'services_step1_text', 'value' => 'Deep brand immersion to understand objectives, audience, and competitive landscape.', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 1 Text'],
            ['key' => 'services_step2_title', 'value' => 'Creator Matching', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 2 Title'],
            ['key' => 'services_step2_text', 'value' => 'AI-powered creator shortlisting based on audience fit, engagement quality, and brand alignment.', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 2 Text'],
            ['key' => 'services_step3_title', 'value' => 'Execution', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 3 Title'],
            ['key' => 'services_step3_text', 'value' => 'Campaign management from briefing and content production to review and publishing.', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 3 Text'],
            ['key' => 'services_step4_title', 'value' => 'Reporting', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 4 Title'],
            ['key' => 'services_step4_text', 'value' => 'Real-time analytics and post-campaign reporting with actionable insights.', 'group_name' => 'services_page', 'type' => 'text', 'label' => 'Step 4 Text'],

            // ── Technology Page ──
            ['key' => 'tech_waves_label', 'value' => 'Waves OS', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Waves Label'],
            ['key' => 'tech_waves_heading', 'value' => 'The operating system for creator marketing', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Waves Heading'],
            ['key' => 'tech_waves_text', 'value' => 'Waves powers every campaign with intelligent automation, data-driven insights, and seamless workflows that connect brands and creators effortlessly.', 'group_name' => 'technology_page', 'type' => 'textarea', 'label' => 'Waves Description'],
            ['key' => 'tech_highlight1_title', 'value' => 'AI-Powered Matching', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Highlight 1 Title'],
            ['key' => 'tech_highlight1_text', 'value' => 'Smart algorithms match brands with the perfect creators based on audience, engagement, and brand safety.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Highlight 1 Text'],
            ['key' => 'tech_highlight2_title', 'value' => 'Real-Time Analytics', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Highlight 2 Title'],
            ['key' => 'tech_highlight2_text', 'value' => 'Live dashboards tracking every metric that matters, from impressions to conversions.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Highlight 2 Text'],
            ['key' => 'tech_highlight3_title', 'value' => 'Brand Safety', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Highlight 3 Title'],
            ['key' => 'tech_highlight3_text', 'value' => 'Built-in content review, compliance checks, and safety scoring ensure brand integrity.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Highlight 3 Text'],
            ['key' => 'tech_grid_label', 'value' => 'Platform Features', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Features Grid Label'],
            ['key' => 'tech_grid_heading', 'value' => 'Everything you need, in one place', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Features Grid Heading'],
            ['key' => 'tech_feature1_title', 'value' => 'Creator Shortlisting', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 1 Title'],
            ['key' => 'tech_feature1_text', 'value' => 'Search and filter from millions of creators. AI-powered recommendations based on your brief.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 1 Text'],
            ['key' => 'tech_feature2_title', 'value' => 'Creator Contracting', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 2 Title'],
            ['key' => 'tech_feature2_text', 'value' => 'Automated contract generation, negotiation tools, and digital signing — all in one flow.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 2 Text'],
            ['key' => 'tech_feature3_title', 'value' => 'Content Feedback', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 3 Title'],
            ['key' => 'tech_feature3_text', 'value' => 'Streamlined content review with inline comments, version tracking, and approval workflows.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 3 Text'],
            ['key' => 'tech_feature4_title', 'value' => 'Live Reporting', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 4 Title'],
            ['key' => 'tech_feature4_text', 'value' => 'Real-time campaign dashboards with custom KPIs, exportable reports, and benchmarking.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 4 Text'],
            ['key' => 'tech_feature5_title', 'value' => 'Creator Payments', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 5 Title'],
            ['key' => 'tech_feature5_text', 'value' => 'Automated global payments with multi-currency support and transparent tracking for creators.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 5 Text'],
            ['key' => 'tech_feature6_title', 'value' => 'Creator Affiliate', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 6 Title'],
            ['key' => 'tech_feature6_text', 'value' => 'Full affiliate program management with tracking links, commission structures, and conversion data.', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Feature 6 Text'],
            ['key' => 'tech_data_label', 'value' => 'Data & Intelligence', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Data Section Label'],
            ['key' => 'tech_data_heading', 'value' => 'Smarter decisions, powered by data', 'group_name' => 'technology_page', 'type' => 'text', 'label' => 'Data Section Heading'],
            ['key' => 'tech_data_text', 'value' => 'Our proprietary data engine processes billions of data points across social platforms, enabling predictive analytics that optimize every aspect of your campaign.', 'group_name' => 'technology_page', 'type' => 'textarea', 'label' => 'Data Section Text'],

            // ── Careers Page ──
            ['key' => 'careers_culture1_emoji', 'value' => '&#128640;', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 1 Emoji'],
            ['key' => 'careers_culture1_title', 'value' => 'Growth', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 1 Title'],
            ['key' => 'careers_culture1_text', 'value' => 'Fast-paced environment where your impact is visible and celebrated.', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 1 Text'],
            ['key' => 'careers_culture2_emoji', 'value' => '&#127757;', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 2 Emoji'],
            ['key' => 'careers_culture2_title', 'value' => 'Global', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 2 Title'],
            ['key' => 'careers_culture2_text', 'value' => 'Work with teams across London, New York, Berlin, Dubai, and beyond.', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 2 Text'],
            ['key' => 'careers_culture3_emoji', 'value' => '&#127912;', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 3 Emoji'],
            ['key' => 'careers_culture3_title', 'value' => 'Creative', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 3 Title'],
            ['key' => 'careers_culture3_text', 'value' => 'We live at the intersection of creativity, culture, and technology.', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 3 Text'],
            ['key' => 'careers_culture4_emoji', 'value' => '&#128154;', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 4 Emoji'],
            ['key' => 'careers_culture4_title', 'value' => 'Wellbeing', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 4 Title'],
            ['key' => 'careers_culture4_text', 'value' => 'Mental health support, flexible working, and generous benefits.', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Culture Card 4 Text'],
            ['key' => 'careers_roles_label', 'value' => 'Open Positions', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Roles Section Label'],
            ['key' => 'careers_roles_heading', 'value' => 'Current opportunities', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Roles Section Heading'],
            ['key' => 'careers_cta_heading', 'value' => "Don't see the right role?", 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'CTA Heading'],
            ['key' => 'careers_cta_text', 'value' => "We're always looking for exceptional talent. Send us your CV and tell us what excites you about Influencer.", 'group_name' => 'careers_page', 'type' => 'textarea', 'label' => 'CTA Text'],
            ['key' => 'careers_email', 'value' => 'careers@influencer.com', 'group_name' => 'careers_page', 'type' => 'text', 'label' => 'Careers Email'],

            // ── Resources Page ──
            ['key' => 'resources_articles_label', 'value' => 'Latest Articles', 'group_name' => 'resources_page', 'type' => 'text', 'label' => 'Articles Section Label'],
            ['key' => 'resources_articles_heading', 'value' => 'From the knowledge hub', 'group_name' => 'resources_page', 'type' => 'text', 'label' => 'Articles Section Heading'],
            ['key' => 'resources_newsletter_label', 'value' => 'Newsletter', 'group_name' => 'resources_page', 'type' => 'text', 'label' => 'Newsletter Section Label'],
            ['key' => 'resources_newsletter_heading', 'value' => 'Stay in the loop', 'group_name' => 'resources_page', 'type' => 'text', 'label' => 'Newsletter Section Heading'],
            ['key' => 'resources_newsletter_text', 'value' => 'Get the latest creator marketing insights delivered straight to your inbox.', 'group_name' => 'resources_page', 'type' => 'text', 'label' => 'Newsletter Section Subheading'],

            // ── Contact Page ──
            ['key' => 'contact_email', 'value' => 'hello@influencer.com', 'group_name' => 'contact_page', 'type' => 'text', 'label' => 'Contact Email'],
            ['key' => 'contact_address', 'value' => 'Shoreditch, London, UK', 'group_name' => 'contact_page', 'type' => 'text', 'label' => 'Contact Address'],
            ['key' => 'contact_social', 'value' => '@influencer', 'group_name' => 'contact_page', 'type' => 'text', 'label' => 'Contact Social Handle'],
            ['key' => 'contact_form_heading', 'value' => 'Get in touch', 'group_name' => 'contact_page', 'type' => 'text', 'label' => 'Form Heading'],
            ['key' => 'contact_offices_label', 'value' => 'Our Offices', 'group_name' => 'contact_page', 'type' => 'text', 'label' => 'Offices Section Label'],
            ['key' => 'contact_offices_heading', 'value' => 'Find us globally', 'group_name' => 'contact_page', 'type' => 'text', 'label' => 'Offices Section Heading'],

            // ── CTA Marquee ──
            ['key' => 'cta_marquee_text', 'value' => "Let's work together", 'group_name' => 'general', 'type' => 'text', 'label' => 'CTA Marquee Text'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
