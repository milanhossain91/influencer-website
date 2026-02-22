@extends('layouts.app')

@section('title', ($page->title ?? 'Technology') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? 'Our AI-driven operating system Waves streamlines every step of the creator campaign experience.')

@section('content')
  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <span class="section-label fade-up">{{ $page->header_label ?? 'Technology' }}</span>
      <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'Powered by <span class="highlight">Waves</span>' !!}</h1>
      <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? 'Our AI-driven operating system streamlines every step of the client and creator experience — scaling the delivery and success of creator campaigns.' }}</p>
    </div>
  </section>

  <!-- WAVES OS OVERVIEW -->
  <section class="section-padding">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 fade-up">
          <div class="about-highlight-box media-placeholder" style="height: 420px;">
            <div>
              <div style="font-family: var(--font-heading); font-weight: 800; font-size: 3rem; color: var(--primary); opacity: 0.15;">WAVES</div>
              <p>Platform Interface Preview</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6 fade-up stagger-1">
          <span class="section-label">{{ $settings['tech_waves_label'] ?? 'Waves OS' }}</span>
          <h2 class="section-heading">{{ $settings['tech_waves_heading'] ?? 'The operating system for creator marketing' }}</h2>
          <p class="section-subheading">{{ $settings['tech_waves_text'] ?? 'Waves powers every campaign with intelligent automation, data-driven insights, and seamless workflows that connect brands and creators effortlessly.' }}</p>
          <div class="mt-4">
            <div class="d-flex align-items-start gap-3 mb-4">
              <div class="icon-wrap green-bg flex-shrink-0"><i class="bi bi-cpu"></i></div>
              <div>
                <h6>{{ $settings['tech_highlight1_title'] ?? 'AI-Powered Matching' }}</h6>
                <p class="mb-0" style="font-size: 0.9rem;">{{ $settings['tech_highlight1_text'] ?? 'Smart algorithms match brands with the perfect creators based on audience, engagement, and brand safety.' }}</p>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3 mb-4">
              <div class="icon-wrap blue-bg flex-shrink-0"><i class="bi bi-speedometer2"></i></div>
              <div>
                <h6>{{ $settings['tech_highlight2_title'] ?? 'Real-Time Analytics' }}</h6>
                <p class="mb-0" style="font-size: 0.9rem;">{{ $settings['tech_highlight2_text'] ?? 'Live dashboards tracking every metric that matters, from impressions to conversions.' }}</p>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3">
              <div class="icon-wrap green-bg flex-shrink-0"><i class="bi bi-shield-check"></i></div>
              <div>
                <h6>{{ $settings['tech_highlight3_title'] ?? 'Brand Safety' }}</h6>
                <p class="mb-0" style="font-size: 0.9rem;">{{ $settings['tech_highlight3_text'] ?? 'Built-in content review, compliance checks, and safety scoring ensure brand integrity.' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURES GRID -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['tech_grid_label'] ?? 'Platform Features' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['tech_grid_heading'] ?? 'Everything you need, in one place' }}</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4 fade-up stagger-1">
          <div class="tech-feature-card">
            <div class="icon-wrap green-bg"><i class="bi bi-people-fill"></i></div>
            <h5>{{ $settings['tech_feature1_title'] ?? 'Creator Shortlisting' }}</h5>
            <p>{{ $settings['tech_feature1_text'] ?? 'Search and filter from millions of creators. AI-powered recommendations based on your brief.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 fade-up stagger-2">
          <div class="tech-feature-card">
            <div class="icon-wrap blue-bg"><i class="bi bi-file-earmark-check"></i></div>
            <h5>{{ $settings['tech_feature2_title'] ?? 'Creator Contracting' }}</h5>
            <p>{{ $settings['tech_feature2_text'] ?? 'Automated contract generation, negotiation tools, and digital signing — all in one flow.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 fade-up stagger-3">
          <div class="tech-feature-card">
            <div class="icon-wrap green-bg"><i class="bi bi-chat-dots"></i></div>
            <h5>{{ $settings['tech_feature3_title'] ?? 'Content Feedback' }}</h5>
            <p>{{ $settings['tech_feature3_text'] ?? 'Streamlined content review with inline comments, version tracking, and approval workflows.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 fade-up stagger-1">
          <div class="tech-feature-card">
            <div class="icon-wrap blue-bg"><i class="bi bi-bar-chart-fill"></i></div>
            <h5>{{ $settings['tech_feature4_title'] ?? 'Live Reporting' }}</h5>
            <p>{{ $settings['tech_feature4_text'] ?? 'Real-time campaign dashboards with custom KPIs, exportable reports, and benchmarking.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 fade-up stagger-2">
          <div class="tech-feature-card">
            <div class="icon-wrap green-bg"><i class="bi bi-credit-card-2-front"></i></div>
            <h5>{{ $settings['tech_feature5_title'] ?? 'Creator Payments' }}</h5>
            <p>{{ $settings['tech_feature5_text'] ?? 'Automated global payments with multi-currency support and transparent tracking for creators.' }}</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 fade-up stagger-3">
          <div class="tech-feature-card">
            <div class="icon-wrap blue-bg"><i class="bi bi-link-45deg"></i></div>
            <h5>{{ $settings['tech_feature6_title'] ?? 'Creator Affiliate' }}</h5>
            <p>{{ $settings['tech_feature6_text'] ?? 'Full affiliate program management with tracking links, commission structures, and conversion data.' }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DATA SECTION -->
  <section class="section-padding">
    <div class="container">
      <div class="about-highlight-box">
        <div class="row align-items-center">
          <div class="col-lg-6 fade-up">
            <span class="section-label">{{ $settings['tech_data_label'] ?? 'Data & Intelligence' }}</span>
            <h2 class="section-heading">{{ $settings['tech_data_heading'] ?? 'Smarter decisions, powered by data' }}</h2>
            <p class="section-subheading">{{ $settings['tech_data_text'] ?? 'Our proprietary data engine processes billions of data points across social platforms, enabling predictive analytics that optimize every aspect of your campaign.' }}</p>
          </div>
          <div class="col-lg-6 fade-up stagger-2">
            <div class="row g-3">
              @forelse($stats as $stat)
              <div class="col-6">
                <div class="service-card text-center">
                  <div class="stat-number" style="font-size: 1.8rem;">{{ $stat->display_value ?? $stat->value . $stat->suffix }}</div>
                  <div class="stat-label">{{ $stat->header_label }}</div>
                </div>
              </div>
              @empty
              <div class="col-12 text-center py-4">
                <p class="text-muted">No stats added yet. Add them from the admin panel.</p>
              </div>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
