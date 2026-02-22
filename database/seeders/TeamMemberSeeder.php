<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Seed the team members.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Ben Jeffries',
                'position' => 'CEO & Co-Founder',
                'bio' => 'Ben co-founded Influencer at 21 and has grown it into the world\'s largest independent creator marketing agency. A passionate advocate for the creator economy, he leads the company\'s vision and strategy.',
                'linkedin_url' => 'https://linkedin.com/in/benjeffries',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Caspar Lee',
                'position' => 'Co-Founder',
                'bio' => 'Caspar is a creator-turned-entrepreneur who brings first-hand creator experience to the business. As co-founder, he ensures the creator perspective remains central to everything Influencer does.',
                'linkedin_url' => 'https://linkedin.com/in/casparlee',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Thompson',
                'position' => 'Chief Operating Officer',
                'bio' => 'Sarah oversees the day-to-day operations of Influencer, ensuring excellence in delivery across all markets. With deep experience in scaling digital businesses, she drives operational efficiency and client satisfaction.',
                'linkedin_url' => 'https://linkedin.com/in/sarahthompson',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'James Harper',
                'position' => 'Chief Technology Officer',
                'bio' => 'James leads the technology team behind Waves, Influencer\'s proprietary platform. He is passionate about using technology to solve complex challenges in the creator marketing space.',
                'linkedin_url' => 'https://linkedin.com/in/jamesharper',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(
                ['name' => $member['name']],
                $member
            );
        }
    }
}
