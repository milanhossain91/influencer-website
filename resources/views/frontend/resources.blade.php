@extends('layouts.app')

@section('title', ($page->title ?? 'Resources') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? 'Stay ahead with the latest trends, guides, and thought leadership in creator marketing.')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <span class="section-label fade-up">{{ $page->header_label ?? 'Knowledge Hub' }}</span>
      <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'Resources & <span class="highlight">insights</span>' !!}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? 'Stay ahead with the latest trends, guides, and thought leadership in creator marketing.' }}</p>
    </div>
  </section>

  <!-- FEATURED -->
  @if(isset($featuredPost) && $featuredPost)
  <section class="section-padding" style="padding-top: 0;">
    <div class="container">
      <div class="about-highlight-box fade-up" style="padding: 0; overflow: hidden;">
        <div class="row g-0">
          <div class="col-lg-6">
            @if($featuredPost->featured_image)
            <img src="{{ asset('storage/' . $featuredPost->featured_image) }}" alt="{{ $featuredPost->title }}" style="width: 100%; height: 100%; object-fit: cover; min-height: 320px;">
            @else
            <div class="video-placeholder" style="min-height: 320px;">
              <i class="bi bi-journal-richtext"></i>
            </div>
            @endif
          </div>
          <div class="col-lg-6 p-5 d-flex flex-column justify-content-center">
            <span class="section-label">{{ $featuredPost->category ?? 'Featured Report' }}</span>
            <h3 class="mt-2">{{ $featuredPost->title }}</h3>
            <p class="section-subheading mt-3">{{ $featuredPost->excerpt }}</p>
            <a href="{{ route('resources.show', $featuredPost->slug) }}" class="btn-primary-custom mt-3" style="width: fit-content;">Read more</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- ARTICLES GRID -->
  <section class="section-padding">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
        <div>
          <span class="section-label fade-up">{{ $settings['resources_articles_label'] ?? 'Latest Articles' }}</span>
          <h2 class="section-heading fade-up stagger-1">{{ $settings['resources_articles_heading'] ?? 'From the knowledge hub' }}</h2>
        </div>
        <div class="d-flex gap-2 fade-up stagger-2">
          <span class="solution-pill" style="border-color: var(--primary); color: var(--primary); background: var(--primary-light);">All</span>
          <span class="solution-pill">Guides</span>
          <span class="solution-pill">Reports</span>
          <span class="solution-pill">Industry</span>
          <span class="solution-pill">Trends</span>
        </div>
      </div>

      <div class="row g-4">
        @forelse($posts as $post)
        <div class="col-md-6 col-lg-4 fade-up stagger-{{ (($loop->index % 3) + 1) }}">
          <a href="{{ route('resources.show', $post->slug) }}" style="text-decoration: none; color: inherit;">
            <div class="blog-card">
              @if($post->featured_image)
              <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
              @else
              <div class="video-placeholder">
                <i class="bi bi-journal-text"></i>
              </div>
              @endif
              <div class="card-body">
                <span class="category">{{ $post->category }}</span>
                <h5>{{ $post->title }}</h5>
                <p class="meta">{{ $post->published_at->format('M d, Y') }} &middot; {{ $post->read_time }} min read</p>
              </div>
            </div>
          </a>
        </div>
        @empty
        <div class="col-12 text-center py-4">
          <p class="text-muted">No articles published yet. Add blog posts from the admin panel.</p>
        </div>
        @endforelse
      </div>

      @if(isset($posts) && $posts instanceof \Illuminate\Pagination\LengthAwarePaginator && $posts->hasMorePages())
      <div class="text-center mt-5 fade-up">
        <a href="{{ $posts->nextPageUrl() }}" class="btn-outline-custom">Load more articles &rarr;</a>
      </div>
      @endif
    </div>
  </section>

  <!-- NEWSLETTER -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="about-highlight-box text-center" style="max-width: 700px; margin: 0 auto;">
        <span class="section-label fade-up">{{ $settings['resources_newsletter_label'] ?? 'Newsletter' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['resources_newsletter_heading'] ?? 'Stay in the loop' }}</h2>
        <p class="section-subheading mx-auto fade-up stagger-2">{{ $settings['resources_newsletter_text'] ?? 'Get the latest creator marketing insights delivered straight to your inbox.' }}</p>
        <form method="POST" action="{{ route('newsletter.subscribe') }}" class="d-flex gap-2 justify-content-center mt-4 flex-wrap fade-up stagger-3">
          @csrf
          <input type="email" name="email" class="form-control-custom" placeholder="Enter your email" style="max-width: 320px;" required>
          <button type="submit" class="btn-primary-custom">Subscribe</button>
        </form>
        @if(session('newsletter_success'))
        <p style="color: var(--primary); margin-top: 12px; font-size: 0.9rem;">{{ session('newsletter_success') }}</p>
        @endif
        @error('email')
        <p style="color: #e50914; margin-top: 12px; font-size: 0.9rem;">{{ $message }}</p>
        @enderror
      </div>
    </div>
  </section>
@endsection
