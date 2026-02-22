@extends('layouts.app')

@section('title', ($page->title ?? 'Contact') . ' — ' . ($settings['site_name'] ?? 'INFLUENCER'))
@section('meta_description', $page->meta_description ?? 'Ready to take your creator marketing to the next level? Get in touch and our team will be in contact within 24 hours.')

@section('no_cta', true)

@section('content')
  <!-- CONTACT SECTION -->
  <section class="page-header contact-section">
    <div class="container">
      <div class="row g-5 align-items-center">
        <div class="col-lg-6">
          <span class="section-label fade-up">{{ $page->header_label ?? 'Contact' }}</span>
          <h1 class="page-header-title fade-up stagger-1">{!! $page->header_title ?? 'Let\'s <span class="highlight">work</span><br>together' !!}</h1>
          <p class="page-header-sub fade-up stagger-2">{{ $page->header_subtitle ?? 'Ready to take your creator marketing to the next level? Get in touch and our team will be in contact within 24 hours.' }}</p>

          <div class="mt-5">
            <div class="d-flex align-items-start gap-3 mb-4 fade-up stagger-3">
              <div class="icon-wrap green-bg flex-shrink-0"><i class="bi bi-envelope"></i></div>
              <div>
                <h6>Email</h6>
                <p class="mb-0">{{ $settings['contact_email'] ?? 'hello@influencer.com' }}</p>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3 mb-4 fade-up stagger-4">
              <div class="icon-wrap blue-bg flex-shrink-0"><i class="bi bi-geo-alt"></i></div>
              <div>
                <h6>London HQ</h6>
                <p class="mb-0">{{ $settings['contact_address'] ?? 'Shoreditch, London, UK' }}</p>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3 fade-up">
              <div class="icon-wrap green-bg flex-shrink-0"><i class="bi bi-instagram"></i></div>
              <div>
                <h6>Social</h6>
                <p class="mb-0">{{ $settings['contact_social'] ?? '@influencer' }}</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 fade-up stagger-2">
          <div class="about-highlight-box" style="padding: 40px;">
            <h3 class="mb-4">{{ $settings['contact_form_heading'] ?? 'Get in touch' }}</h3>

            @if(session('success'))
            <div style="background: var(--primary-light); border: 1px solid var(--primary); border-radius: var(--radius-sm); padding: 16px; margin-bottom: 20px; color: var(--primary);">
              {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}">
              @csrf
              <div class="mb-3">
                <label class="form-label-custom">Full Name *</label>
                <input type="text" name="full_name" class="form-control form-control-custom @error('full_name') is-invalid @enderror" placeholder="Your full name" value="{{ old('full_name') }}" required>
                @error('full_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label class="form-label-custom">Work Email *</label>
                <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror" placeholder="name@company.com" value="{{ old('email') }}" required>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label class="form-label-custom">Company *</label>
                <input type="text" name="company" class="form-control form-control-custom @error('company') is-invalid @enderror" placeholder="Your company name" value="{{ old('company') }}" required>
                @error('company')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label class="form-label-custom">Job Title</label>
                <input type="text" name="job_title" class="form-control form-control-custom @error('job_title') is-invalid @enderror" placeholder="Your role" value="{{ old('job_title') }}">
                @error('job_title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-3">
                <label class="form-label-custom">What are you interested in?</label>
                <select name="interest" class="form-control form-control-custom @error('interest') is-invalid @enderror">
                  <option value="" disabled {{ old('interest') ? '' : 'selected' }}>Select an option</option>
                  <option value="Creator Campaigns" {{ old('interest') == 'Creator Campaigns' ? 'selected' : '' }}>Creator Campaigns</option>
                  <option value="Media & Amplification" {{ old('interest') == 'Media & Amplification' ? 'selected' : '' }}>Media & Amplification</option>
                  <option value="Creator Commerce" {{ old('interest') == 'Creator Commerce' ? 'selected' : '' }}>Creator Commerce</option>
                  <option value="Platform Demo (Waves)" {{ old('interest') == 'Platform Demo (Waves)' ? 'selected' : '' }}>Platform Demo (Waves)</option>
                  <option value="Partnership Enquiry" {{ old('interest') == 'Partnership Enquiry' ? 'selected' : '' }}>Partnership Enquiry</option>
                  <option value="Other" {{ old('interest') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('interest')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-4">
                <label class="form-label-custom">Message</label>
                <textarea name="message" class="form-control form-control-custom @error('message') is-invalid @enderror" rows="4" placeholder="Tell us about your project...">{{ old('message') }}</textarea>
                @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <button type="submit" class="btn-primary-custom w-100 justify-content-center">Send message</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- OFFICES -->
  <section class="section-padding bg-dark-light">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label fade-up">{{ $settings['contact_offices_label'] ?? 'Our Offices' }}</span>
        <h2 class="section-heading fade-up stagger-1">{{ $settings['contact_offices_heading'] ?? 'Find us globally' }}</h2>
      </div>
      <div class="row g-4">
        @forelse($offices as $office)
        <div class="col-md-6 col-lg-4 fade-up stagger-{{ (($loop->index % 3) + 1) }}">
          <div class="service-card">
            <div style="font-size: 2rem; margin-bottom: 12px;">{{ $office->flag_emoji }}</div>
            <h5>{{ $office->city }}</h5>
            <p>{{ $office->address }}<br>{{ $office->country }}</p>
            @if($office->header_label)
            <p class="stat-label mt-2">{{ $office->header_label }}</p>
            @endif
          </div>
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
