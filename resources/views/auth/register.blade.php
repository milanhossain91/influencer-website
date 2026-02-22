@extends('layouts.app')
@section('title', 'Create Account — INFLUENCER')

@section('no_cta', true)

@section('content')
<section class="page-header contact-section">
    <div class="container">
        <div class="row g-5 align-items-center justify-content-center">
            <div class="col-lg-5">
                <span class="section-label fade-up">Get Started</span>
                <h1 class="page-header-title fade-up stagger-1">Create <span class="highlight">account</span></h1>
                <p class="page-header-sub fade-up stagger-2">Join our platform to launch campaigns, connect with creators, and grow your brand.</p>
            </div>
            <div class="col-lg-5 fade-up stagger-2">
                <div class="about-highlight-box" style="padding:40px">
                    <h3 style="font-family:var(--font-heading);font-weight:700;font-size:1.3rem;margin-bottom:28px">Create Account</h3>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-custom">Name *</label>
                            <input type="text" name="name" class="form-control form-control-custom @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Your full name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Email *</label>
                            <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@company.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Password *</label>
                            <input type="password" name="password" class="form-control form-control-custom @error('password') is-invalid @enderror" placeholder="Create a password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label-custom">Confirm Password *</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="Confirm your password" required>
                        </div>
                        <button type="submit" class="btn-primary-custom w-100 justify-content-center">Create Account</button>
                    </form>
                    <p style="text-align:center;margin-top:20px;font-size:0.88rem;color:var(--gray)">
                        Already have an account? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
