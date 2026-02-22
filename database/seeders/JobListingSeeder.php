<?php

namespace Database\Seeders;

use App\Models\JobListing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobListingSeeder extends Seeder
{
    /**
     * Seed the job listings.
     */
    public function run(): void
    {
        $jobs = [
            // Engineering
            [
                'title' => 'Senior Full-Stack Engineer',
                'slug' => 'senior-full-stack-engineer',
                'department' => 'Engineering',
                'location' => 'London',
                'type' => 'Full-time',
                'work_mode' => 'Hybrid',
                'description' => 'We are looking for a Senior Full-Stack Engineer to join our engineering team in London. You will work on our proprietary Waves platform, building features that power creator marketing campaigns at scale. You will collaborate closely with product, design and data teams to deliver exceptional user experiences.',
                'requirements' => "5+ years experience in full-stack development\nProficiency in React, TypeScript, and Node.js\nExperience with cloud services (AWS/GCP)\nStrong understanding of RESTful APIs and microservices\nExperience with relational and NoSQL databases\nExcellent problem-solving and communication skills",
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Data Engineer',
                'slug' => 'data-engineer',
                'department' => 'Engineering',
                'location' => 'London',
                'type' => 'Full-time',
                'work_mode' => 'Hybrid',
                'description' => 'Join our data team to build and maintain the data infrastructure that powers our creator marketing platform. You will design data pipelines, optimise data warehousing solutions, and enable data-driven decision making across the organisation.',
                'requirements' => "3+ years experience in data engineering\nProficiency in Python and SQL\nExperience with ETL/ELT pipelines and orchestration tools\nKnowledge of data warehousing solutions (BigQuery, Snowflake, or Redshift)\nExperience with streaming data processing\nFamiliarity with dbt or similar transformation tools",
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Frontend Developer React',
                'slug' => 'frontend-developer-react',
                'department' => 'Engineering',
                'location' => 'Remote',
                'type' => 'Full-time',
                'work_mode' => 'Remote',
                'description' => 'We are seeking a talented Frontend Developer to build beautiful, performant user interfaces for our Waves platform. You will work remotely with our distributed engineering team to create intuitive experiences for both brands and creators.',
                'requirements' => "3+ years experience with React and modern JavaScript\nStrong TypeScript skills\nExperience with state management (Redux, Zustand, or similar)\nProficiency in CSS-in-JS, Tailwind, or similar styling approaches\nExperience with testing frameworks (Jest, React Testing Library)\nEye for design and attention to detail",
                'sort_order' => 3,
                'is_active' => true,
            ],
            // Marketing & Creative
            [
                'title' => 'Campaign Manager',
                'slug' => 'campaign-manager',
                'department' => 'Marketing & Creative',
                'location' => 'New York',
                'type' => 'Full-time',
                'work_mode' => 'Hybrid',
                'description' => 'We are looking for an experienced Campaign Manager to lead creator marketing campaigns for some of the world\'s biggest brands. Based in our New York office, you will manage end-to-end campaign delivery from strategy and creator selection to execution and reporting.',
                'requirements' => "3+ years experience in influencer/creator marketing\nProven track record of managing large-scale campaigns\nStrong project management and organisational skills\nExcellent communication and client relationship skills\nDeep understanding of social media platforms and trends\nExperience with campaign analytics and reporting",
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Senior Strategist',
                'slug' => 'senior-strategist',
                'department' => 'Marketing & Creative',
                'location' => 'London',
                'type' => 'Full-time',
                'work_mode' => 'On-site',
                'description' => 'Join our strategy team in London to develop innovative creator marketing strategies for global brands. You will lead strategic planning, identify opportunities for creator-led campaigns, and shape the future of how brands engage with audiences through creators.',
                'requirements' => "5+ years experience in marketing strategy or planning\nDeep knowledge of the creator economy and social platforms\nStrong analytical and strategic thinking skills\nExcellent presentation and storytelling abilities\nExperience working with major brands and agencies\nAbility to translate data insights into actionable strategies",
                'sort_order' => 5,
                'is_active' => true,
            ],
            // Sales & Partnerships
            [
                'title' => 'Business Development Director',
                'slug' => 'business-development-director',
                'department' => 'Sales & Partnerships',
                'location' => 'Dubai',
                'type' => 'Full-time',
                'work_mode' => 'On-site',
                'description' => 'Lead our business development efforts in the MENA region from our Dubai office. You will identify and close new business opportunities, build relationships with brands and agencies, and drive revenue growth in one of our fastest-growing markets.',
                'requirements' => "7+ years experience in business development or sales\nEstablished network in the MENA advertising/marketing industry\nProven track record of exceeding revenue targets\nExperience with complex enterprise sales cycles\nStrong negotiation and relationship-building skills\nFluency in English; Arabic language skills a plus",
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Account Executive',
                'slug' => 'account-executive',
                'department' => 'Sales & Partnerships',
                'location' => 'Berlin',
                'type' => 'Full-time',
                'work_mode' => 'Hybrid',
                'description' => 'Join our Berlin team as an Account Executive to drive new business across the DACH region. You will prospect, pitch, and close deals with brands and agencies, becoming their trusted partner for creator marketing solutions.',
                'requirements' => "2+ years experience in B2B sales or account management\nExperience in digital marketing, advertising, or media sales\nStrong communication and presentation skills\nSelf-motivated with a results-driven mindset\nFluency in English and German\nExperience with CRM tools (Salesforce, HubSpot)",
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($jobs as $job) {
            JobListing::updateOrCreate(
                ['slug' => $job['slug']],
                $job
            );
        }
    }
}
