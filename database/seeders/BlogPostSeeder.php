<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    /**
     * Seed the blog posts.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@influencer.com')->first();
        $authorId = $admin ? $admin->id : 1;

        $posts = [
            [
                'title' => 'TikTok Creator Trends to Watch in 2025',
                'slug' => 'tiktok-creator-trends-to-watch-in-2025',
                'excerpt' => 'From AI-powered content tools to the rise of micro-communities, discover the key TikTok creator trends that will shape influencer marketing in 2025.',
                'body' => '<p>The TikTok landscape is evolving rapidly, and 2025 promises to bring even more innovation to the creator economy. As brands look to stay ahead of the curve, understanding these emerging trends is crucial for developing effective creator marketing strategies.</p>

<h2>1. AI-Enhanced Content Creation</h2>
<p>Creators are increasingly leveraging AI tools to streamline their content production workflows. From automated video editing to AI-generated captions and thumbnails, these tools are enabling creators to produce higher-quality content at scale while maintaining their authentic voice.</p>

<h2>2. The Rise of Micro-Communities</h2>
<p>Rather than chasing viral moments, successful creators in 2025 are building dedicated micro-communities around niche interests. These highly engaged audiences offer brands more targeted and authentic partnership opportunities with stronger conversion potential.</p>

<h2>3. Long-Form Content Renaissance</h2>
<p>While short-form content remains dominant, there is a growing appetite for longer, more in-depth creator content on TikTok. Creators who master the balance between snackable and substantive content will have a competitive edge.</p>

<h2>4. Creator-Led Commerce</h2>
<p>TikTok Shop and live shopping continue to mature, with creators becoming full-fledged commerce partners. Expect to see more sophisticated affiliate and revenue-sharing models as the platform doubles down on social commerce.</p>

<p>Brands that embrace these trends and partner with forward-thinking creators will be well-positioned to capture attention and drive results in the evolving TikTok ecosystem.</p>',
                'category' => 'Trends',
                'is_featured' => true,
                'read_time_minutes' => 5,
                'author_id' => $authorId,
                'published_at' => '2025-01-15 09:00:00',
                'is_active' => true,
            ],
            [
                'title' => 'Measuring Creator ROI: The Complete Framework',
                'slug' => 'measuring-creator-roi-the-complete-framework',
                'excerpt' => 'A comprehensive guide to measuring the return on investment of your creator marketing campaigns, from awareness metrics to conversion tracking.',
                'body' => '<p>One of the biggest challenges in influencer marketing is accurately measuring return on investment. As creator campaigns become more sophisticated, brands need a robust framework for evaluating performance across the full funnel.</p>

<h2>The Three Pillars of Creator ROI</h2>

<h3>1. Awareness Metrics</h3>
<p>Start with top-of-funnel metrics that indicate how effectively your creator content is reaching new audiences. Key metrics include impressions, reach, video views, and share of voice. Track these against your media spend to calculate cost-per-thousand impressions (CPM) and compare against other digital channels.</p>

<h3>2. Engagement Metrics</h3>
<p>Engagement metrics tell you how well the content resonates with audiences. Look at engagement rate, comment sentiment, saves, shares, and click-through rate. High engagement signals authentic connection between the creator\'s audience and your brand message.</p>

<h3>3. Conversion Metrics</h3>
<p>The bottom line: track direct conversions through unique links, promo codes, and pixel-based attribution. Calculate cost-per-acquisition (CPA) and return on ad spend (ROAS) to understand the true commercial impact of your creator partnerships.</p>

<h2>Building Your Measurement Stack</h2>
<p>Effective measurement requires the right combination of platform analytics, UTM tracking, affiliate platforms, and brand lift studies. We recommend implementing a multi-touch attribution model that accounts for both direct and assisted conversions from creator content.</p>

<p>Remember, the best measurement frameworks evolve over time. Start with clear objectives, establish benchmarks, and continuously refine your approach based on learnings from each campaign.</p>',
                'category' => 'Guide',
                'is_featured' => false,
                'read_time_minutes' => 8,
                'author_id' => $authorId,
                'published_at' => '2025-01-08 09:00:00',
                'is_active' => true,
            ],
            [
                'title' => 'The Rise of Creator Commerce: What Brands Need to Know',
                'slug' => 'the-rise-of-creator-commerce-what-brands-need-to-know',
                'excerpt' => 'Creator commerce is transforming how consumers discover and purchase products. Learn how brands can tap into this growing channel for measurable sales results.',
                'body' => '<p>Creator commerce represents one of the most significant shifts in digital retail. As social platforms invest heavily in shopping features and creators become powerful sales channels, brands that embrace this trend stand to gain a significant competitive advantage.</p>

<h2>What Is Creator Commerce?</h2>
<p>Creator commerce encompasses any transaction that is influenced or facilitated by a content creator. This includes affiliate marketing, social shopping, live commerce, creator-curated storefronts, and collaborative product lines. The key differentiator is that the creator serves as both the marketing channel and the trusted recommendation engine.</p>

<h2>Why Creator Commerce Works</h2>
<p>Traditional advertising faces growing skepticism from consumers. Creators, on the other hand, have built genuine trust with their audiences. When a creator genuinely recommends a product, their audience responds with higher intent and conversion rates than traditional advertising can deliver.</p>

<h2>Key Strategies for Brands</h2>
<ul>
<li><strong>Affiliate Programs:</strong> Build scalable creator affiliate programs with competitive commission structures that incentivize genuine promotion.</li>
<li><strong>Live Shopping:</strong> Partner with creators for live shopping events that combine entertainment with commerce.</li>
<li><strong>Creator Storefronts:</strong> Enable creators to curate branded storefronts featuring their favourite products.</li>
<li><strong>Performance Partnerships:</strong> Move beyond flat-fee sponsorships to performance-based models that align creator and brand incentives.</li>
</ul>

<p>The brands that will win in creator commerce are those that treat creators as genuine partners and invest in long-term relationships rather than one-off transactions.</p>',
                'category' => 'Industry',
                'is_featured' => false,
                'read_time_minutes' => 6,
                'author_id' => $authorId,
                'published_at' => '2024-12-20 09:00:00',
                'is_active' => true,
            ],
            [
                'title' => 'YouTube Shorts vs Reels vs TikTok: Platform Comparison',
                'slug' => 'youtube-shorts-vs-reels-vs-tiktok-platform-comparison',
                'excerpt' => 'An in-depth comparison of the three major short-form video platforms, helping brands decide where to invest their creator marketing budgets.',
                'body' => '<p>Short-form video has become the dominant content format in social media, but not all platforms are created equal. Each offers distinct advantages for creator marketing campaigns. Here is our comprehensive comparison to help you make informed decisions about platform allocation.</p>

<h2>TikTok</h2>
<p>TikTok remains the cultural epicentre of short-form video. Its algorithm excels at surfacing content to new audiences, making it the best platform for discovery and viral reach. The platform skews younger (18-34) and is ideal for trend-driven, entertainment-first content. TikTok Shop is rapidly growing as a commerce channel.</p>
<p><strong>Best for:</strong> Awareness campaigns, trend activation, reaching Gen Z, social commerce.</p>

<h2>Instagram Reels</h2>
<p>Reels benefits from Instagram\'s massive existing user base and robust advertising infrastructure. The platform offers strong demographic targeting, seamless integration with Stories and Feed, and a more polished content aesthetic. Reels tends to deliver higher engagement from slightly older demographics (25-44).</p>
<p><strong>Best for:</strong> Brand campaigns, lifestyle content, cross-format storytelling, polished aesthetics.</p>

<h2>YouTube Shorts</h2>
<p>Shorts leverages YouTube\'s unmatched search and recommendation engine. Content has a longer shelf life and can drive viewers to long-form content. The platform offers the strongest monetisation for creators and is increasingly important for SEO-driven discovery.</p>
<p><strong>Best for:</strong> Evergreen content, search-driven discovery, funnel-building to long-form, diverse demographics.</p>

<h2>Our Recommendation</h2>
<p>Rather than choosing a single platform, we recommend a multi-platform approach that adapts content for each platform\'s unique strengths. Start with where your target audience is most active, then expand based on performance data.</p>',
                'category' => 'Guide',
                'is_featured' => false,
                'read_time_minutes' => 7,
                'author_id' => $authorId,
                'published_at' => '2024-12-12 09:00:00',
                'is_active' => true,
            ],
            [
                'title' => 'Brand Safety in Influencer Marketing: Best Practices',
                'slug' => 'brand-safety-in-influencer-marketing-best-practices',
                'excerpt' => 'Protect your brand reputation while leveraging the power of creator partnerships. Our guide covers vetting, contracts, and monitoring best practices.',
                'body' => '<p>Brand safety is a critical concern for any organisation investing in influencer marketing. While creator partnerships offer unparalleled authenticity and engagement, they also require careful management to protect brand reputation.</p>

<h2>Creator Vetting</h2>
<p>Thorough vetting is your first line of defence. Beyond follower counts and engagement rates, evaluate creators\' content history, audience demographics, brand alignment, and past partnership performance. Use technology tools to scan for potentially problematic content and assess audience authenticity.</p>

<h2>Clear Contractual Frameworks</h2>
<p>Robust contracts protect both brands and creators. Key elements include content approval processes, usage rights, exclusivity clauses, disclosure requirements, and clear guidelines on what constitutes a breach. Ensure contracts are fair and collaborative rather than overly restrictive.</p>

<h2>Content Review Processes</h2>
<p>Establish clear content review workflows that balance brand safety with creative freedom. Provide creators with detailed briefs and brand guidelines, but avoid micromanaging their creative process. The most effective content feels authentic to the creator\'s voice.</p>

<h2>Real-Time Monitoring</h2>
<p>Monitor live campaigns in real-time to quickly identify and address any issues. Use social listening tools to track sentiment around your brand mentions and creator content. Have a crisis response plan in place for worst-case scenarios.</p>

<p>Brand safety is not about avoiding risk entirely, but about managing it intelligently while preserving the authenticity that makes creator marketing so effective.</p>',
                'category' => 'Industry',
                'is_featured' => false,
                'read_time_minutes' => 4,
                'author_id' => $authorId,
                'published_at' => '2024-12-05 09:00:00',
                'is_active' => true,
            ],
            [
                'title' => 'How AI is Transforming Creator Campaign Management',
                'slug' => 'how-ai-is-transforming-creator-campaign-management',
                'excerpt' => 'Artificial intelligence is revolutionising how brands discover, manage, and measure creator partnerships. Explore the key AI applications in influencer marketing.',
                'body' => '<p>Artificial intelligence is fundamentally changing how creator marketing campaigns are planned, executed, and measured. From creator discovery to performance prediction, AI is enabling brands to work smarter and achieve better results at scale.</p>

<h2>AI-Powered Creator Discovery</h2>
<p>Finding the right creators for your brand used to be a manual, time-intensive process. AI algorithms can now analyse millions of creator profiles across platforms, evaluating content quality, audience demographics, brand affinity, and predicted performance to surface the best matches for your specific campaign objectives.</p>

<h2>Predictive Performance Modelling</h2>
<p>Machine learning models trained on historical campaign data can predict the likely performance of creator partnerships before you commit budget. These models consider factors like creator engagement trends, audience overlap, content format, and seasonal patterns to forecast views, engagement, and conversions.</p>

<h2>Content Optimisation</h2>
<p>AI tools can analyse top-performing creator content to identify patterns and provide data-driven creative recommendations. From optimal posting times and content length to trending audio and visual styles, these insights help creators produce content that is more likely to resonate.</p>

<h2>Automated Reporting and Attribution</h2>
<p>AI streamlines campaign reporting by automatically collecting, normalising, and analysing performance data across platforms. Advanced attribution models use machine learning to accurately assign credit to creator touchpoints across the customer journey.</p>

<h2>The Human Element Remains Essential</h2>
<p>While AI dramatically improves efficiency and insight, the human element remains essential. Creative strategy, relationship management, and cultural nuance are areas where experienced professionals add irreplaceable value. The most successful approaches combine AI-powered tools with human expertise.</p>',
                'category' => 'Trends',
                'is_featured' => false,
                'read_time_minutes' => 6,
                'author_id' => $authorId,
                'published_at' => '2024-11-28 09:00:00',
                'is_active' => true,
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }
}
