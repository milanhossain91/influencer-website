<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\YoutubeVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class YoutubeVideoController extends Controller
{
    public function index()
    {
        $youtubeVideos = YoutubeVideo::with('author')->latest()->paginate(15);

        return view('admin.youtube-videos.index', compact('youtubeVideos'));
    }

    public function create()
    {
        return view('admin.youtube-videos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:youtube_videos,slug',
            'youtube_url'  => 'required|url|max:255',
            'description'  => 'nullable|string',
            'thumbnail'    => 'nullable|image|max:2048',
            'category'     => 'nullable|string|max:100',
            'is_featured'  => 'nullable|boolean',
            'is_active'    => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'sort_order'   => 'nullable|integer',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['author_id'] = Auth::id();
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('uploads/youtube-videos', 'public');
        }

        YoutubeVideo::create($validated);

        return redirect()->route('admin.youtube-videos.index')->with('success', 'YouTube video created successfully.');
    }

    public function edit(YoutubeVideo $youtubeVideo)
    {
        return view('admin.youtube-videos.edit', compact('youtubeVideo'));
    }

    public function update(Request $request, YoutubeVideo $youtubeVideo)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255|unique:youtube_videos,slug,' . $youtubeVideo->id,
            'youtube_url'  => 'required|url|max:255',
            'description'  => 'nullable|string',
            'thumbnail'    => 'nullable|image|max:2048',
            'category'     => 'nullable|string|max:100',
            'is_featured'  => 'nullable|boolean',
            'is_active'    => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'sort_order'   => 'nullable|integer',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('thumbnail')) {
            if ($youtubeVideo->thumbnail) {
                Storage::disk('public')->delete($youtubeVideo->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('uploads/youtube-videos', 'public');
        }

        $youtubeVideo->update($validated);

        return redirect()->route('admin.youtube-videos.index')->with('success', 'YouTube video updated successfully.');
    }

    public function destroy(YoutubeVideo $youtubeVideo)
    {
        if ($youtubeVideo->thumbnail) {
            Storage::disk('public')->delete($youtubeVideo->thumbnail);
        }

        $youtubeVideo->delete();

        return redirect()->route('admin.youtube-videos.index')->with('success', 'YouTube video deleted successfully.');
    }
}
