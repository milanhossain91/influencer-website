<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\YoutubeVideo;

class VideoController extends Controller
{
    public function index()
    {
        $videos = YoutubeVideo::where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $featuredVideo = YoutubeVideo::where('is_active', true)
            ->where('is_featured', true)
            ->first();

        $page = Page::where('slug', 'videos')->first();

        return view('frontend.videos', compact('videos', 'featuredVideo', 'page'));
    }

    public function show(string $slug)
    {
        $video = YoutubeVideo::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedVideos = YoutubeVideo::where('is_active', true)
            ->where('id', '!=', $video->id)
            ->limit(3)
            ->latest()
            ->get();

        return view('frontend.video-show', compact('video', 'relatedVideos'));
    }
}
