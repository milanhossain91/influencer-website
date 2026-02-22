<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YoutubeVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'youtube_url',
        'description',
        'thumbnail',
        'category',
        'is_featured',
        'is_active',
        'published_at',
        'sort_order',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Extract the YouTube video ID from the URL for embedding.
     */
    public function getVideoIdAttribute(): ?string
    {
        $url = $this->youtube_url;

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        $videoId = $this->video_id;

        return $videoId ? "https://www.youtube.com/embed/{$videoId}" : null;
    }
}
