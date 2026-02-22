@extends('layouts.app')

@section('title', ($page->title ?? 'Services') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? 'Creator-first solutions for creative, media & commerce.')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <span class="section-label fade-up">{{ $page->header_label ?? 'Our Services' }}</span>
      <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'Creator-first solutions for<br><span class="highlight">creative, media & commerce</span>' !!}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? 'End-to-end creator marketing that drives real performance across the funnel.' }}</p>
    </div>
  </section>

  @forelse($services as $service)
  <!-- SERVICE {{ $loop->iteration }} -->
  <section class="section-padding {{ $loop->iteration % 2 == 0 ? 'bg-dark-light' : '' }}">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 {{ $loop->iteration % 2 == 0 ? 'order-lg-2' : '' }} fade-up">
          <span class="section-label">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
          <h2 class="section-heading">{{ $service->title }}</h2>
          <p class="section-subheading">{{ $service->description }}</p>
          @if($service->stats && count($service->stats) > 0)
          <div class="row mt-4">
            @foreach($service->stats as $stat)
            <div class="col-6">
              <div class="stat-number" style="font-size: 2rem;">{{ $stat['value'] }}</div>
              <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
          </div>
          @endif
          @if($service->pills && count($service->pills) > 0)
          <div class="mt-4">
            @foreach($service->pills as $pill)
            <span class="solution-pill"><span class="pill-icon {{ $pill['color'] ?? 'green' }}"><i class="{{ $pill['icon'] }}"></i></span> {{ $pill['label'] }}</span>
            @endforeach
          </div>
          @endif
        </div>
        <div class="col-lg-6 {{ $loop->iteration % 2 == 0 ? 'order-lg-1' : '' }} fade-up stagger-2">
          <div class="about-highlight-box media-placeholder">
            <div>
              <i class="{{ $service->detail_icon ?? 'bi bi-palette2' }}"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @empty
  <section class="section-padding">
    <div class="container text-center py-4">
      <p class="text-muted">No services added yet. Add them from the admin panel.</p>
    </div>
  </section>
  @endforelse

  <!-- HOW WE WORK (PROCESS STEPS) -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['services_process_label'] ?? 'End-to-End' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['services_process_heading'] ?? 'How we work' }}</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 fade-up stagger-1">
          <div class="service-card text-center">
            <div class="service-card-icon mx-auto"><i class="bi bi-search"></i></div>
            <h3>{{ $settings['services_step1_title'] ?? 'Discovery' }}</h3>
            <p>{{ $settings['services_step1_text'] ?? 'Deep brand immersion to understand objectives, audience, and competitive landscape.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up stagger-2">
          <div class="service-card text-center">
            <div class="service-card-icon alt mx-auto"><i class="bi bi-people"></i></div>
            <h3>{{ $settings['services_step2_title'] ?? 'Creator Matching' }}</h3>
            <p>{{ $settings['services_step2_text'] ?? 'AI-powered creator shortlisting based on audience fit, engagement quality, and brand alignment.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up stagger-3">
          <div class="service-card text-center">
            <div class="service-card-icon mx-auto"><i class="bi bi-rocket-takeoff"></i></div>
            <h3>{{ $settings['services_step3_title'] ?? 'Execution' }}</h3>
            <p>{{ $settings['services_step3_text'] ?? 'Campaign management from briefing and content production to review and publishing.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 fade-up stagger-4">
          <div class="service-card text-center">
            <div class="service-card-icon alt mx-auto"><i class="bi bi-clipboard-data"></i></div>
            <h3>{{ $settings['services_step4_title'] ?? 'Reporting' }}</h3>
            <p>{{ $settings['services_step4_text'] ?? 'Real-time analytics and post-campaign reporting with actionable insights.' }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
