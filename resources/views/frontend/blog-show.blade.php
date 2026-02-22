@extends('layouts.app')

@section('title', $post->title . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $post->excerpt ?? '')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <a href="{{ route('resources') }}" class="section-label fade-up" style="text-decoration: none;">
            <i class="bi bi-arrow-left"></i> Back to Resources
          </a>
          <span class="section-label fade-up d-block mt-3">{{ $post->category }}</span>
          <h1 class="page-header-title fade-up stagger-1">{{ $post->title }}</h1>
          <div class="d-flex align-items-center gap-3 mt-3 fade-up stagger-2">
            <span class="stat-label">{{ $post->published_at->format('M d, Y') }}</span>
            <span class="stat-label">&middot;</span>
            <span class="stat-label">{{ $post->read_time }} min read</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURED IMAGE -->
  @if($post->featured_image)
  <section class="section-padding-sm" style="padding-top: 0;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="embed-frame">
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" style="width: 100%; height: 400px; object-fit: cover;">
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- POST BODY -->
  <section class="section-padding" style="padding-top: 0;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="fade-up content-body">
            {!! $post->body !!}
          </div>

          <!-- TAGS -->
          @if($post->tags && count($post->tags) > 0)
          <div class="share-section">
            <div class="d-flex flex-wrap gap-2">
              @foreach($post->tags as $tag)
              <span class="solution-pill" style="font-size: 0.8rem; padding: 8px 16px;">{{ $tag }}</span>
              @endforeach
            </div>
          </div>
          @endif

          <!-- SHARE -->
          <div class="share-section">
            <p class="share-label">Share this article</p>
            <div class="d-flex gap-2">
              <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" target="_blank" class="social-icon-sm"><i class="bi bi-twitter-x"></i></a>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" class="social-icon-sm"><i class="bi bi-linkedin"></i></a>
              <a href="#" onclick="navigator.clipboard.writeText(window.location.href)" class="social-icon-sm"><i class="bi bi-link-45deg"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- RELATED POSTS -->
  @if(isset($relatedPosts) && count($relatedPosts) > 0)
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">More Articles</span>
        <h2 class="section-heading fade-up stagger-1">Related reading</h2>
      </div>
      <div class="row g-4">
        @foreach($relatedPosts as $related)
        <div class="col-md-6 col-lg-4 fade-up stagger-{{ $loop->iteration }}">
          <a href="{{ route('resources.show', $related->slug) }}" style="text-decoration: none; color: inherit;">
            <div class="blog-card">
              @if($related->featured_image)
              <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}">
              @else
              <div class="video-placeholder">
                <i class="bi bi-journal-text"></i>
              </div>
              @endif
              <div class="card-body">
                <span class="category">{{ $related->category }}</span>
                <h5>{{ $related->title }}</h5>
                <p class="meta">{{ $related->published_at->format('M d, Y') }} &middot; {{ $related->read_time }} min read</p>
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
