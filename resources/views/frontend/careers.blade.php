@extends('layouts.app')

@section('title', ($page->title ?? 'Careers') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? 'Join the future of creator marketing. Come be part of the team shaping how brands and creators connect.')

@section('no_cta', true)

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <span class="section-label fade-up">{{ $page->header_label ?? 'Careers' }}</span>
      <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'Join the <span class="highlight">future</span> of<br>creator marketing' !!}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? 'We\'re building something special. Come be part of the team shaping how brands and creators connect.' }}</p>
    </div>
  </section>

  <!-- CULTURE -->
  <section class="section-padding">
    <div class="container">
      <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3 fade-up stagger-1">
          <div class="service-card text-center">
            <div class="culture-emoji">{!! $settings['careers_culture1_emoji'] ?? '&#128640;' !!}</div>
            <h3>{{ $settings['careers_culture1_title'] ?? 'Growth' }}</h3>
            <p>{{ $settings['careers_culture1_text'] ?? 'Fast-paced environment where your impact is visible and celebrated.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up stagger-2">
          <div class="service-card text-center">
            <div class="culture-emoji">{!! $settings['careers_culture2_emoji'] ?? '&#127757;' !!}</div>
            <h3>{{ $settings['careers_culture2_title'] ?? 'Global' }}</h3>
            <p>{{ $settings['careers_culture2_text'] ?? 'Work with teams across London, New York, Berlin, Dubai, and beyond.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up stagger-3">
          <div class="service-card text-center">
            <div class="culture-emoji">{!! $settings['careers_culture3_emoji'] ?? '&#127912;' !!}</div>
            <h3>{{ $settings['careers_culture3_title'] ?? 'Creative' }}</h3>
            <p>{{ $settings['careers_culture3_text'] ?? 'We live at the intersection of creativity, culture, and technology.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up stagger-4">
          <div class="service-card text-center">
            <div class="culture-emoji">{!! $settings['careers_culture4_emoji'] ?? '&#128154;' !!}</div>
            <h3>{{ $settings['careers_culture4_title'] ?? 'Wellbeing' }}</h3>
            <p>{{ $settings['careers_culture4_text'] ?? 'Mental health support, flexible working, and generous benefits.' }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- OPEN ROLES -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['careers_roles_label'] ?? 'Open Positions' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['careers_roles_heading'] ?? 'Current opportunities' }}</h2>
      </div>

      @forelse($jobsByDepartment as $department => $jobs)
      <h5 class="mb-3 mt-4 fade-up">{{ $department }}</h5>
      @foreach($jobs as $job)
      <a href="{{ route('careers.show', $job->slug) }}" class="job-card fade-up">
        <div>
          <h6 class="mb-1">{{ $job->title }}</h6>
          <div class="d-flex gap-2">
            @if($job->location)
            <span class="job-tag">{{ $job->location }}</span>
            @endif
            @if($job->type)
            <span class="job-tag">{{ $job->type }}</span>
            @endif
            @if($job->work_mode)
            <span class="job-tag">{{ $job->work_mode }}</span>
            @endif
          </div>
        </div>
        <i class="bi bi-arrow-right" style="font-size: 1.2rem; color: var(--primary);"></i>
      </a>
      @endforeach
      @empty
      <div class="text-center py-4">
        <p class="text-muted">No open positions at the moment. Check back soon!</p>
      </div>
      @endforelse
    </div>
  </section>

  <!-- DON'T SEE ROLE -->
  <section class="section-padding">
    <div class="container">
      <div class="about-highlight-box text-center">
        <h2 class="section-heading fade-up">{{ $settings['careers_cta_heading'] ?? "Don't see the right role?" }}</h2>
        <p class="section-subheading mx-auto fade-up stagger-1">{{ $settings['careers_cta_text'] ?? "We're always looking for exceptional talent. Send us your CV and tell us what excites you about Influencer." }}</p>
        <a href="{{ route('contact') }}" class="btn-primary-custom mt-3 fade-up stagger-2">Get in touch</a>
      </div>
    </div>
  </section>
@endsection
