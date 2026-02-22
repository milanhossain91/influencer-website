@extends('layouts.app')

@section('title', ($page->title ?? 'Our Work') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? '6,000+ campaigns delivered. 90,000+ creators contracted. 92% client retention.')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <span class="section-label fade-up">{{ $page->header_label ?? 'Our Work' }}</span>
      <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'Where <span class="highlight">scale</span> meets substance' !!}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? '6,000+ campaigns delivered. 90,000+ creators contracted. 92% client retention — and we\'re only just getting started.' }}</p>
    </div>
  </section>

  <!-- FILTER TABS -->
  @if(isset($tags) && $tags->count() > 0)
  <section class="section-padding-sm">
    <div class="container">
      <div class="d-flex flex-wrap gap-2 mb-5 fade-up">
        <span class="solution-pill" style="border-color: var(--primary); color: var(--primary); background: var(--primary-light);">All</span>
        @foreach($tags as $tag)
        <span class="solution-pill">{{ $tag->name }}</span>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- CASE STUDIES GRID -->
  <section class="section-padding" style="padding-top: 0;">
    <div class="container">
      <div class="row g-4">
        @forelse($caseStudies as $study)
        <div class="col-lg-6 fade-up stagger-{{ $loop->iteration % 2 == 1 ? '1' : '2' }}">
          <a href="{{ route('work.show', $study->slug) }}" class="d-block" style="text-decoration: none; color: inherit;">
            <div class="case-study-card">
              <div style="height: 240px; background: linear-gradient(135deg, {{ $study->gradient_from }} 0%, {{ $study->gradient_to }} 100%); display: flex; align-items: center; justify-content: center;">
                <span style="font-family: var(--font-heading); font-weight: 800; font-size: 2.5rem; opacity: 0.2; color: #fff;">{{ $study->brand_name }}</span>
              </div>
              <div class="card-body">
                @if($study->tags && count($study->tags) > 0)
                <div class="d-flex gap-2 mb-3">
                  @foreach($study->tags as $index => $tag)
                  <span class="work-card tag {{ $index > 0 ? 'alt' : '' }}">{{ $tag }}</span>
                  @endforeach
                </div>
                @endif
                <h4 class="brand-name">{{ $study->title ?? $study->brand_name }}</h4>
                @if($study->excerpt)
                <p style="color: var(--gray-500); font-size: 0.9rem; margin-bottom: 20px;">{{ $study->excerpt }}</p>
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
          <p class="text-muted">No case studies added yet. Add them from the admin panel.</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
