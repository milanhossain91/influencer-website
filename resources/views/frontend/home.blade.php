@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'INFLUENCER') . ' — Global Creator Marketing Agency')

@section('content')
  <!-- HERO SECTION -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <p class="hero-label fade-up">{{ $settings['hero_label'] ?? 'Global Creator Marketing Agency' }}</p>
          <h1 class="hero-title fade-up stagger-1">
            {!! $settings['hero_title'] ?? 'We <span class="highlight">humanize</span> brands' !!}
          </h1>
          <p class="hero-subtitle fade-up stagger-2">
            {{ $settings['hero_subtitle'] ?? 'Founded by creators, we are a global marketing agency with creators at its core — built for creative, media & commerce.' }}
          </p>
          <div class="d-flex align-items-center gap-3 fade-up stagger-3">
            <a href="{{ route('contact') }}" class="btn-primary-custom">{{ $settings['hero_cta_primary'] ?? 'Get in touch' }}</a>
            <a href="{{ route('work') }}" class="btn-outline-custom">{{ $settings['hero_cta_secondary'] ?? 'View our work' }}</a>
          </div>

          <div class="social-media-links fade-up stagger-4">
            <div class="d-flex gap-2">
              @if(!empty($settings['social_instagram_url']) && $settings['social_instagram_url'] !== '#')
              <a href="{{ $settings['social_instagram_url'] }}" class="social-icon" target="_blank"><i class="bi bi-instagram"></i></a>
              @endif
              @if(!empty($settings['social_youtube_url']) && $settings['social_youtube_url'] !== '#')
              <a href="{{ $settings['social_youtube_url'] }}" class="social-icon" target="_blank"><i class="bi bi-youtube"></i></a>
              @endif
              @if(!empty($settings['social_twitter_url']) && $settings['social_twitter_url'] !== '#')
              <a href="{{ $settings['social_twitter_url'] }}" class="social-icon" target="_blank"><i class="bi bi-twitter-x"></i></a>
              @endif
              @if(!empty($settings['social_tiktok_url']) && $settings['social_tiktok_url'] !== '#')
              <a href="{{ $settings['social_tiktok_url'] }}" class="social-icon" target="_blank"><i class="bi bi-tiktok"></i></a>
              @endif
              @if(!empty($settings['social_linkedin_url']) && $settings['social_linkedin_url'] !== '#')
              <a href="{{ $settings['social_linkedin_url'] }}" class="social-icon" target="_blank"><i class="bi bi-linkedin"></i></a>
              @endif
              @if(!empty($settings['social_snapchat_url']) && $settings['social_snapchat_url'] !== '#')
              <a href="{{ $settings['social_snapchat_url'] }}" class="social-icon" target="_blank"><i class="bi bi-snapchat"></i></a>
              @endif
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          @php
            $heroGradients = [
              'linear-gradient(135deg, #1DB954, #0d7a35)',
              'linear-gradient(135deg, #667eea, #764ba2)',
              'linear-gradient(135deg, #f093fb, #f5576c)',
              'linear-gradient(135deg, #4facfe, #00f2fe)',
            ];
          @endphp
          <div class="hero-images-grid fade-up stagger-2">
            @for($i = 1; $i <= 4; $i++)
              @php $heroImg = $settings['hero_image_' . $i] ?? ''; @endphp
              <div class="hero-image-item" style="@if($heroImg) background-image: url('{{ asset('storage/' . $heroImg) }}'); @else background: {{ $heroGradients[$i - 1] }}; @endif"></div>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BRAND LOGOS -->
  <section class="brand-scroll-section">
    <div class="container">
      <div class="d-flex align-items-center gap-4">
        <span class="brand-scroll-label flex-shrink-0">{{ $settings['home_brands_label'] ?? "We've worked with:" }}</span>
        <div style="overflow: hidden; flex: 1;">
          <div class="brand-logos">
            @forelse($brandLogos as $logo)
              @if($logo->logo_image)
                <span class="brand-logo-img-wrap"><img src="{{ asset('storage/' . $logo->logo_image) }}" alt="{{ $logo->name }}" class="brand-logo-img"></span>
              @else
                <span>{{ $logo->name }}</span>
              @endif
            @empty
              <span>No brand logos added yet</span>
            @endforelse
            @foreach($brandLogos as $logo)
              @if($logo->logo_image)
                <span class="brand-logo-img-wrap"><img src="{{ asset('storage/' . $logo->logo_image) }}" alt="{{ $logo->name }}" class="brand-logo-img"></span>
              @else
                <span>{{ $logo->name }}</span>
              @endif
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['home_services_label'] ?? 'What We Do' }}</span>
        <h2 class="section-heading fade-up stagger-1">{!! $settings['home_services_heading'] ?? 'From concept to content, we put creators<br>at the heart of everything' !!}</h2>
        <p class="section-subheading mx-auto fade-up stagger-2">{{ $settings['home_services_subheading'] ?? 'Creativity, media, and commerce — driving performance across the funnel.' }}</p>
      </div>
      <div class="row g-4">
        @forelse($services as $service)
        <div class="col-lg-4 fade-up stagger-{{ $loop->iteration }}">
          <div class="service-card">
            @if($service->image)
              <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="service-card-img">
            @endif
            <div class="service-card-icon"><i class="{{ $service->icon_class }}"></i></div>
            <h3>{{ $service->title }}</h3>
            <p>{{ $service->short_description }}</p>
            @if($service->stat_value)
            <div class="service-stat">
              <span class="service-stat-value">{{ $service->stat_value }}</span>
              <span class="service-stat-label">{{ $service->stat_label }}</span>
            </div>
            @endif
          </div>
        </div>
        @empty
        <div class="col-12 text-center py-4">
          <p style="color: var(--gray-400);">No services added yet. Add them from the admin panel.</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- SOLUTIONS -->
  <section class="section-padding solutions-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <span class="section-label fade-up">{{ $settings['home_solutions_label'] ?? 'Our Solutions' }}</span>
          <h2 class="section-heading fade-up stagger-1">{{ $settings['home_solutions_heading'] ?? 'Bespoke creator-led solutions' }}</h2>
          <p class="section-subheading fade-up stagger-2">
            {{ $settings['home_solutions_subheading'] ?? 'Elevating the impact of creator marketing through our suite of creator-first solutions — all powered by partnerships, technology, and instinct.' }}
          </p>
          <a href="{{ route('services') }}" class="btn-primary-custom mt-3 fade-up stagger-3">{{ $settings['home_solutions_cta'] ?? 'Explore services' }}</a>
        </div>
        <div class="col-lg-7">
          <div class="d-flex flex-wrap justify-content-center gap-2 fade-up stagger-2">
            @forelse($solutionPills as $pill)
            <span class="solution-pill"><span class="pill-icon {{ $pill->icon_color ?? 'green' }}"><i class="{{ $pill->icon_class }}"></i></span> {{ $pill->label }}</span>
            @empty
            <p style="color: var(--gray-400);">No solutions added yet.</p>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- STATS -->
  <section class="section-padding-sm stats-section">
    <div class="container">
      <div class="row">
        @forelse($stats as $stat)
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <div class="stat-number" data-count="{{ $stat->value }}" data-suffix="{{ $stat->suffix }}">0{{ $stat->suffix }}</div>
            <div class="stat-label">{{ $stat->label }}</div>
          </div>
        </div>
        @empty
        <div class="col-12 text-center py-4">
          <p style="color: var(--gray-400);">No stats added yet. Add them from the admin panel.</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- CASE STUDIES -->
  <section class="section-padding">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
        <div>
          <span class="section-label fade-up">{{ $settings['home_casestudies_label'] ?? 'Case Studies' }}</span>
          <h2 class="section-heading fade-up stagger-1">{{ $settings['home_casestudies_heading'] ?? 'Where scale meets substance' }}</h2>
        </div>
        <a href="{{ route('work') }}" class="btn-outline-custom fade-up stagger-2">{{ $settings['home_casestudies_cta'] ?? 'View all work' }} &rarr;</a>
      </div>
      <div class="row g-4">
        @forelse($caseStudies as $study)
        <div class="col-lg-6 fade-up stagger-{{ $loop->iteration % 2 == 1 ? '1' : '2' }}">
          <a href="{{ route('work.show', $study->slug) }}" class="case-study-card-link">
            <div class="case-study-card">
              <div class="case-study-card-hero" style="background: linear-gradient(135deg, {{ $study->gradient_from ?? '#667eea' }} 0%, {{ $study->gradient_to ?? '#764ba2' }} 100%); @if($study->featured_image) background-image: url('{{ asset('storage/' . $study->featured_image) }}'); background-size: cover; background-position: center; @endif">
                @if(!$study->featured_image)
                  <span style="font-family: var(--font-heading); font-weight: 800; font-size: 2rem; opacity: 0.2; color: #fff;">{{ $study->brand_name }}</span>
                @endif
              </div>
              <div class="card-body">
                <h4 class="brand-name">{{ $study->brand_name }}</h4>
                @if($study->excerpt || $study->description)
                  <p class="case-study-excerpt">{{ Str::limit($study->excerpt ?: $study->description, 120) }}</p>
                @endif
                <div class="row">
                  @foreach($study->metrics as $metric)
                  <div class="col-4">
                    <div class="metric">
                      <div class="metric-value">{{ $metric->metric_value }}</div>
                      <div class="metric-label">{{ $metric->metric_label }}</div>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
            </div>
          </a>
        </div>
        @empty
        <div class="col-12 text-center py-4">
          <p style="color: var(--gray-400);">No case studies added yet. Add them from the admin panel.</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- PERFORMANCE -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="about-highlight-box text-center">
        <span class="section-label fade-up">{{ $settings['home_performance_label'] ?? 'Performance' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['home_performance_heading'] ?? 'Number 1 for recall & memory' }}</h2>
        <p class="section-subheading mx-auto fade-up stagger-2">
          {{ $settings['home_performance_subheading'] ?? 'Our creator-led campaigns outperform industry benchmarks — delivering higher recall on Instagram and TikTok, plus significant lifts in long-term memory associations.' }}
        </p>
        <div class="row mt-5">
          <div class="col-md-4 fade-up stagger-1">
            <div class="stat-number" style="font-size: 2.5rem;">{{ $settings['home_perf_stat1_value'] ?? '+16%' }}</div>
            <div class="stat-label">{{ $settings['home_perf_stat1_label'] ?? 'Higher recall on Instagram' }}</div>
          </div>
          <div class="col-md-4 fade-up stagger-2">
            <div class="stat-number" style="font-size: 2.5rem;">{{ $settings['home_perf_stat2_value'] ?? '+20%' }}</div>
            <div class="stat-label">{{ $settings['home_perf_stat2_label'] ?? 'Higher recall on TikTok' }}</div>
          </div>
          <div class="col-md-4 fade-up stagger-3">
            <div class="stat-number" style="font-size: 2.5rem;">{{ $settings['home_perf_stat3_value'] ?? '50%' }}</div>
            <div class="stat-label">{{ $settings['home_perf_stat3_label'] ?? 'Lift in memory associations' }}</div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
