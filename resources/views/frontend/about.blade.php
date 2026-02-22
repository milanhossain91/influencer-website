@extends('layouts.app')

@section('title', ($page->title ?? 'About') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? 'Learn about the world\'s largest independent creator marketing specialist.')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <span class="section-label fade-up">{{ $page->header_label ?? 'About Us' }}</span>
      <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'The world\'s largest independent<br>creator marketing <span class="highlight">specialist</span>' !!}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? 'We know the hustle, ingenuity, and creativity it takes to earn attention. Founded by creators, for brands that believe in authentic connection.' }}</p>
    </div>
  </section>

  <!-- MISSION -->
  <section class="section-padding">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 fade-up">
          @if(!empty($settings['about_mission_image']))
            <img src="{{ asset('storage/' . $settings['about_mission_image']) }}" alt="{{ $settings['about_mission_heading'] ?? 'Our Mission' }}" class="about-mission-img">
          @else
            <div class="about-highlight-box media-placeholder">
              <div>
                <i class="bi bi-play-circle"></i>
                <p>Our Story Video</p>
              </div>
            </div>
          @endif
        </div>
        <div class="col-lg-6">
          <span class="section-label fade-up">{{ $settings['about_mission_label'] ?? 'Our Mission' }}</span>
          <h2 class="section-heading fade-up stagger-1">{{ $settings['about_mission_heading'] ?? 'We humanize brands through the power of creators' }}</h2>
          <p class="section-subheading fade-up stagger-2">{{ $settings['about_mission_text1'] ?? 'Born from the creator community, we understand authenticity can\'t be faked. Our team bridges the gap between brands and audiences, building campaigns that feel natural, resonate deeply, and drive measurable results.' }}</p>
          <p class="section-subheading fade-up stagger-3 mt-3">{{ $settings['about_mission_text2'] ?? 'With offices worldwide and a network of 90,000+ creators, we operate at the intersection of culture and commerce — scaling impact without losing the human touch.' }}</p>
        </div>
      </div>
    </div>
  </section>

  <!-- STATS -->
  @if(isset($stats) && $stats->count())
  <section class="section-padding-sm stats-section">
    <div class="container">
      <div class="row">
        @foreach($stats as $stat)
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <div class="stat-number" data-count="{{ $stat->value }}" data-suffix="{{ $stat->suffix }}">0{{ $stat->suffix }}</div>
            <div class="stat-label">{{ $stat->label }}</div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- VALUES -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['about_values_label'] ?? 'Our Values' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['about_values_heading'] ?? 'What drives us' }}</h2>
      </div>
      @php
        $valueDefaults = [
          1 => ['icon' => 'bi bi-heart', 'title' => 'Creator-First', 'text' => 'Creators are at our core. Every decision starts with the creator experience.'],
          2 => ['icon' => 'bi bi-lightbulb', 'title' => 'Innovation', 'text' => 'We push boundaries with technology and creative thinking to stay ahead.'],
          3 => ['icon' => 'bi bi-globe2', 'title' => 'Global Reach', 'text' => 'Operating across 15+ markets, we bring local insight to global campaigns.'],
          4 => ['icon' => 'bi bi-bar-chart-line', 'title' => 'Results-Driven', 'text' => 'Every campaign is designed to drive measurable performance and ROI.'],
        ];
      @endphp
      <div class="row g-4">
        @for($i = 1; $i <= 4; $i++)
        <div class="col-md-6 col-lg-3 fade-up stagger-{{ $i }}">
          <div class="service-card text-center">
            <div class="service-card-icon {{ $i % 2 == 0 ? 'alt' : '' }} mx-auto"><i class="{{ $settings['about_value'.$i.'_icon'] ?? $valueDefaults[$i]['icon'] }}"></i></div>
            <h3>{{ $settings['about_value'.$i.'_title'] ?? $valueDefaults[$i]['title'] }}</h3>
            <p>{{ $settings['about_value'.$i.'_text'] ?? $valueDefaults[$i]['text'] }}</p>
          </div>
        </div>
        @endfor
      </div>
    </div>
  </section>

  <!-- LEADERSHIP TEAM -->
  <section class="section-padding">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['about_team_label'] ?? 'Leadership' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['about_team_heading'] ?? 'Meet the team' }}</h2>
        <p class="section-subheading mx-auto fade-up stagger-2">{{ $settings['about_team_subheading'] ?? 'Industry veterans and creative minds driving the future of creator marketing.' }}</p>
      </div>
      <div class="row g-4">
        @forelse($teamMembers as $member)
        <div class="col-md-6 col-lg-3 fade-up stagger-{{ (($loop->index % 4) + 1) }}">
          <div class="team-card">
            @if($member->photo)
            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}">
            @else
            <div class="video-placeholder" style="height: 280px;">
              <i class="bi bi-person"></i>
            </div>
            @endif
            <div class="card-body">
              <h5>{{ $member->name }}</h5>
              <p class="team-position">{{ $member->position }}</p>
              @if($member->bio)
                <p class="team-bio">{{ Str::limit($member->bio, 100) }}</p>
              @endif
              @if($member->linkedin_url)
                <a href="{{ $member->linkedin_url }}" target="_blank" class="team-linkedin"><i class="bi bi-linkedin"></i></a>
              @endif
            </div>
          </div>
        </div>
        @empty
        <div class="col-12 text-center py-4">
          <p class="text-muted">No team members added yet. Add them from the admin panel.</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- GLOBAL OFFICES -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['about_offices_label'] ?? 'Global Presence' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['about_offices_heading'] ?? 'Operating worldwide' }}</h2>
      </div>
      <div class="row g-4 justify-content-center">
        @forelse($offices as $office)
        <div class="col-6 col-md-4 col-lg-2 text-center fade-up stagger-{{ (($loop->index % 4) + 1) }}">
          <div class="stat-number" style="font-size: 1.5rem;">{{ $office->flag_emoji }}</div>
          <p class="stat-label" style="margin-bottom: 2px;">{{ $office->city }}</p>
          @if($office->country)
            <small style="color: var(--gray-400); font-size: 0.75rem;">{{ $office->country }}</small>
          @endif
        </div>
        @empty
        <div class="col-12 text-center py-4">
          <p class="text-muted">No offices added yet. Add them from the admin panel.</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
