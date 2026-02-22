<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index()
    {
        $posts = BlogPost::where('is_active', true)
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $featuredPost = BlogPost::where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->first();

        $page = Page::where('slug', 'resources')->first();

        return view('frontend.resources', compact('posts', 'featuredPost', 'page'));
    }

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)->firstOrFail();

        return view('frontend.blog-show', compact('post'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        NewsletterSubscriber::create([
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Successfully subscribed to our newsletter!');
    }
}
