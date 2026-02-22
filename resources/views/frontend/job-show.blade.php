@extends('layouts.app')

@section('title', $job->title . ' — Careers — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', 'Join our team as ' . $job->title . ' at ' . ($settings['site_name'] ?? 'INFLUENCER'))

@section('no_cta', true)

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <a href="{{ route('careers') }}" class="section-label fade-up" style="text-decoration: none;">
            <i class="bi bi-arrow-left"></i> Back to Careers
          </a>
          <h1 class="page-header-title fade-up stagger-1 mt-3">{{ $job->title }}</h1>
          <div class="d-flex gap-2 mt-3 fade-up stagger-2">
            @if($job->location)
            <span class="job-tag">{{ $job->location }}</span>
            @endif
            @if($job->type)
            <span class="job-tag">{{ $job->type }}</span>
            @endif
            @if($job->work_mode)
            <span class="job-tag">{{ $job->work_mode }}</span>
            @endif
            @if($job->department)
            <span class="job-tag">{{ $job->department }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- JOB CONTENT -->
  <section class="section-padding" style="padding-top: 0;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          @if($job->description)
          <div class="mb-5 fade-up">
            <h3 class="mb-3">About the Role</h3>
            <div class="content-body">
              {!! $job->description !!}
            </div>
          </div>
          @endif

          @if($job->requirements)
          <div class="mb-5 fade-up">
            <h3 class="mb-3">Requirements</h3>
            <div class="content-body">
              {!! $job->requirements !!}
            </div>
          </div>
          @endif

          @if($job->benefits)
          <div class="mb-5 fade-up">
            <h3 class="mb-3">What We Offer</h3>
            <div class="content-body">
              {!! $job->benefits !!}
            </div>
          </div>
          @endif

          <!-- Apply Button -->
          <div class="fade-up share-section">
            @if($job->apply_url)
            <a href="{{ $job->apply_url }}" target="_blank" class="btn-primary-custom">Apply for this role</a>
            @else
            <a href="{{ route('contact') }}?role={{ urlencode($job->title) }}" class="btn-primary-custom">Apply for this role</a>
            @endif
            <p class="stat-label mt-3">Or send your CV to <a href="mailto:{{ $settings['careers_email'] ?? 'careers@influencer.com' }}" style="color: var(--primary);">{{ $settings['careers_email'] ?? 'careers@influencer.com' }}</a></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- OTHER ROLES -->
  @if(isset($relatedJobs) && count($relatedJobs) > 0)
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">More Openings</span>
        <h2 class="section-heading fade-up stagger-1">Other roles you might like</h2>
      </div>
      @foreach($relatedJobs as $relatedJob)
      <a href="{{ route('careers.show', $relatedJob->slug) }}" class="job-card fade-up">
        <div>
          <h6 class="mb-1">{{ $relatedJob->title }}</h6>
          <div class="d-flex gap-2">
            @if($relatedJob->location)
            <span class="job-tag">{{ $relatedJob->location }}</span>
            @endif
            @if($relatedJob->type)
            <span class="job-tag">{{ $relatedJob->type }}</span>
            @endif
            @if($relatedJob->work_mode)
            <span class="job-tag">{{ $relatedJob->work_mode }}</span>
            @endif
          </div>
        </div>
        <i class="bi bi-arrow-right" style="font-size: 1.2rem; color: var(--primary);"></i>
      </a>
      @endforeach
    </div>
  </section>
  @endif

  <!-- DON'T SEE ROLE -->
  <section class="section-padding">
    <div class="container">
      <div class="about-highlight-box text-center">
        <h2 class="section-heading fade-up">Don't see the right role?</h2>
        <p class="section-subheading mx-auto fade-up stagger-1">We're always looking for exceptional talent. Send us your CV and tell us what excites you about Influencer.</p>
        <a href="{{ route('contact') }}" class="btn-primary-custom mt-3 fade-up stagger-2">Get in touch</a>
      </div>
    </div>
  </section>
@endsection
