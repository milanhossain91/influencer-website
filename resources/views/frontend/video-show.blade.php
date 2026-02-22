@extends('layouts.app')

@section('title', $video->title . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', Str::limit(strip_tags($video->description ?? ''), 160))

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <a href="{{ route('videos') }}" class="section-label fade-up" style="text-decoration: none;">
            <i class="bi bi-arrow-left"></i> Back to Videos
          </a>
          <span class="section-label fade-up d-block mt-3">{{ $video->category ?? 'Video' }}</span>
          <h1 class="page-header-title fade-up stagger-1">{{ $video->title }}</h1>
          @if($video->published_at)
          <div class="mt-3 fade-up stagger-2">
            <span class="stat-label">{{ $video->published_at->format('M d, Y') }}</span>
          </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- VIDEO EMBED -->
  <section class="section-padding-sm" style="padding-top: 0;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          @if($video->embed_url)
          <div class="ratio ratio-16x9 fade-up embed-frame">
            <iframe src="{{ $video->embed_url }}" title="{{ $video->title }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
          </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- DESCRIPTION -->
  @if($video->description)
  <section class="section-padding" style="padding-top: 0;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="fade-up content-body">
            {!! $video->description !!}
          </div>

          <!-- SHARE -->
          <div class="share-section">
            <p class="share-label">Share this video</p>
            <div class="d-flex gap-2">
              <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($video->title) }}" target="_blank" class="social-icon-sm"><i class="bi bi-twitter-x"></i></a>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" class="social-icon-sm"><i class="bi bi-linkedin"></i></a>
              <a href="{{ $video->youtube_url }}" target="_blank" class="social-icon-sm"><i class="bi bi-youtube"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- RELATED VIDEOS -->
  @if(isset($relatedVideos) && count($relatedVideos) > 0)
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">More Videos</span>
        <h2 class="section-heading fade-up stagger-1">Keep watching</h2>
      </div>
      <div class="row g-4">
        @foreach($relatedVideos as $related)
        <div class="col-md-6 col-lg-4 fade-up stagger-{{ $loop->iteration }}">
          <a href="{{ route('videos.show', $related->slug) }}" style="text-decoration: none; color: inherit;">
            <div class="blog-card">
              <div style="position: relative;">
                @if($related->thumbnail)
                  <img src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->title }}" class="video-thumbnail">
                @elseif($related->video_id)
                  <img src="https://img.youtube.com/vi/{{ $related->video_id }}/hqdefault.jpg" alt="{{ $related->title }}" class="video-thumbnail">
                @else
                  <div class="video-placeholder">
                    <i class="bi bi-youtube"></i>
                  </div>
                @endif
                <div class="video-play-overlay">
                  <div class="video-play-btn">
                    <i class="bi bi-play-fill"></i>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <span class="category">{{ $related->category ?? 'Video' }}</span>
                <h5>{{ $related->title }}</h5>
                @if($related->published_at)
                <p class="meta">{{ $related->published_at->format('M d, Y') }}</p>
                @endif
              </div>
            </div>
          </a>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif
@endsection
