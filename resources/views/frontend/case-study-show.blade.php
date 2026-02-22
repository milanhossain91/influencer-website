@extends('layouts.app')

@section('title', ($study->title ?? $study->brand_name) . ' — Case Study — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $study->excerpt ?? '')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <a href="{{ route('work') }}" class="section-label fade-up" style="text-decoration: none;">
        <i class="bi bi-arrow-left"></i> Back to Work
      </a>
      @if($study->tags && count($study->tags) > 0)
      <div class="d-flex gap-2 mt-3 fade-up">
        @foreach($study->tags as $index => $tag)
        <span class="work-card tag {{ $index > 0 ? 'alt' : '' }}">{{ $tag->name }}</span>
        @endforeach
      </div>
      @endif
      <h1 class="page-header-title fade-up stagger-1 mt-3">{{ $study->title ?? $study->brand_name }}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $study->excerpt }}</p>
    </div>
  </section>

  <!-- HERO BANNER -->
  <section class="section-padding-sm" style="padding-top: 0;">
    <div class="container">
      <div style="height: 360px; background: linear-gradient(135deg, {{ $study->gradient_from }} 0%, {{ $study->gradient_to }} 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; overflow: hidden;">
        @if($study->featured_image)
        <img src="{{ asset('storage/' . $study->featured_image) }}" alt="{{ $study->brand_name }}" style="width: 100%; height: 100%; object-fit: cover;">
        @else
        <span style="font-family: var(--font-heading); font-weight: 800; font-size: 4rem; opacity: 0.15; color: #fff;">{{ $study->brand_name }}</span>
        @endif
      </div>
    </div>
  </section>

  <!-- METRICS -->
  <section class="section-padding-sm stats-section">
    <div class="container">
      <div class="row">
        @foreach($study->metrics as $metric)
        <div class="col-6 col-md-{{ 12 / count($study->metrics) }}">
          <div class="stat-item">
            <div class="stat-number" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">{{ $metric->metric_value }}</div>
            <div class="stat-label">{{ $metric->metric_label }}</div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- CASE STUDY BODY -->
  <section class="section-padding">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          @if($study->challenge)
          <div class="mb-5 fade-up">
            <span class="section-label">The Challenge</span>
            <div class="content-body mt-3">
              {!! $study->challenge !!}
            </div>
          </div>
          @endif

          @if($study->solution)
          <div class="mb-5 fade-up">
            <span class="section-label">The Solution</span>
            <div class="content-body mt-3">
              {!! $study->solution !!}
            </div>
          </div>
          @endif

          @if($study->results)
          <div class="mb-5 fade-up">
            <span class="section-label">The Results</span>
            <div class="content-body mt-3">
              {!! $study->results !!}
            </div>
          </div>
          @endif

          @if($study->body && !$study->challenge && !$study->solution && !$study->results)
          <div class="fade-up content-body">
            {!! $study->body !!}
          </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="about-highlight-box text-center">
        <h2 class="section-heading fade-up">Want results like these?</h2>
        <p class="section-subheading mx-auto fade-up stagger-1">Let's talk about how we can drive similar performance for your brand.</p>
        <a href="{{ route('contact') }}" class="btn-primary-custom mt-3 fade-up stagger-2">Get in touch</a>
      </div>
    </div>
  </section>

  <!-- RELATED CASE STUDIES -->
  @if(isset($relatedStudies) && count($relatedStudies) > 0)
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">More Work</span>
        <h2 class="section-heading fade-up stagger-1">Related case studies</h2>
      </div>
      <div class="row g-4">
        @foreach($relatedStudies as $related)
        <div class="col-lg-6 fade-up stagger-{{ $loop->iteration }}">
          <a href="{{ route('work.show', $related->slug) }}" style="text-decoration: none; color: inherit;">
            <div class="case-study-card">
              <div style="height: 220px; background: linear-gradient(135deg, {{ $related->gradient_from }} 0%, {{ $related->gradient_to }} 100%); display: flex; align-items: center; justify-content: center;">
                <span style="font-family: var(--font-heading); font-weight: 800; font-size: 2rem; opacity: 0.3; color: #fff;">{{ $related->brand_name }}</span>
              </div>
              <div class="card-body">
                <h4 class="brand-name">{{ $related->title ?? $related->brand_name }}</h4>
                <div class="row">
                  @foreach($related->metrics as $metric)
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
        @endforeach
      </div>
    </div>
  </section>
  @endif
@endsection
