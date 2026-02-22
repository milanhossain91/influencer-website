@extends('layouts.app')

@section('title', ($page->title ?? 'Videos') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? 'Watch our latest influencer marketing videos, tutorials, interviews and behind-the-scenes content.')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <span class="section-label fade-up">{{ $page->header_label ?? 'Video Hub' }}</span>
      <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'Videos & <span class="highlight">content</span>' !!}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? 'Watch our latest influencer marketing videos, tutorials, and behind-the-scenes content.' }}</p>
    </div>
  </section>

  <!-- FEATURED VIDEO -->
  @if(isset($featuredVideo) && $featuredVideo)
  <section class="section-padding" style="padding-top: 0;">
    <div class="container">
      <div class="about-highlight-box fade-up" style="padding: 0; overflow: hidden;">
        <div class="row g-0">
          <div class="col-lg-7">
            <div class="ratio ratio-16x9" style="height: 100%; min-height: 320px;">
              <iframe src="{{ $featuredVideo->embed_url }}" title="{{ $featuredVideo->title }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
          </div>
          <div class="col-lg-5 p-5 d-flex flex-column justify-content-center">
            <span class="section-label">{{ $featuredVideo->category ?? 'Featured Video' }}</span>
            <h3 class="mt-2">{{ $featuredVideo->title }}</h3>
            @if($featuredVideo->description)
            <p class="section-subheading mt-3">{!! Str::limit(strip_tags($featuredVideo->description), 180) !!}</p>
            @endif
            <a href="{{ route('videos.show', $featuredVideo->slug) }}" class="btn-primary-custom mt-3" style="width: fit-content;">Watch now</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- VIDEOS GRID -->
  <section class="section-padding">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
        <div>
          <span class="section-label fade-up">All Videos</span>
          <h2 class="section-heading fade-up stagger-1">Latest from our channel</h2>
        </div>
      </div>

      <div class="row g-4">
        @forelse($videos as $video)
        <div class="col-md-6 col-lg-4 fade-up stagger-{{ (($loop->index % 3) + 1) }}">
          <a href="{{ route('videos.show', $video->slug) }}" style="text-decoration: none; color: inherit;">
            <div class="blog-card">
              <div style="position: relative;">
                @if($video->thumbnail)
                  <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="{{ $video->title }}" class="video-thumbnail">
                @elseif($video->video_id)
                  <img src="https://img.youtube.com/vi/{{ $video->video_id }}/hqdefault.jpg" alt="{{ $video->title }}" class="video-thumbnail">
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
                <span class="category">{{ $video->category ?? 'Video' }}</span>
                <h5>{{ $video->title }}</h5>
                @if($video->published_at)
                <p class="meta">{{ $video->published_at->format('M d, Y') }}</p>
                @endif
              </div>
            </div>
          </a>
        </div>
        @empty
        <div class="col-12 text-center py-5">
          <div class="video-placeholder" style="height: auto; background: none; padding: 40px;">
            <i class="bi bi-youtube"></i>
          </div>
          <p class="text-muted mt-2">No videos available yet. Check back soon!</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
