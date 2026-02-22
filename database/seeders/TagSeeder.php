<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * Seed the tags.
     */
    public function run(): void
    {
        $caseStudyTags = ['Music', 'Food & Drink', 'Fashion', 'Finance', 'Tech', 'Sports', 'Creative', 'Media', 'Commerce'];
        $blogTags = ['Trends', 'Guide', 'Industry', 'Report'];

        foreach ($caseStudyTags as $tag) {
            Tag::updateOrCreate(
                ['slug' => Str::slug($tag), 'type' => 'case_study'],
                [
                    'name' => $tag,
                    'slug' => Str::slug($tag),
                    'type' => 'case_study',
                ]
            );
        }

        foreach ($blogTags as $tag) {
            Tag::updateOrCreate(
                ['slug' => Str::slug($tag), 'type' => 'blog'],
                [
                    'name' => $tag,
                    'slug' => Str::slug($tag),
                    'type' => 'blog',
                ]
            );
        }
    }
}
