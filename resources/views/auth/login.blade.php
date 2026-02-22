@extends('layouts.app')
@section('title', 'Sign In — INFLUENCER')

@section('no_cta', true)

@section('content')
<section class="page-header contact-section">
    <div class="container">
        <div class="row g-5 align-items-center justify-content-center">
            <div class="col-lg-5">
                <span class="section-label fade-up">Welcome Back</span>
                <h1 class="page-header-title fade-up stagger-1">Sign <span class="highlight">in</span></h1>
                <p class="page-header-sub fade-up stagger-2">Access your account to manage campaigns and track performance.</p>
            </div>
            <div class="col-lg-5 fade-up stagger-2">
                <div class="about-highlight-box" style="padding:40px">
                    <h3 style="font-family:var(--font-heading);font-weight:700;font-size:1.3rem;margin-bottom:28px">Sign In</h3>

                    @if(session('status'))
                        <div class="alert alert-success" style="background:rgba(29,185,84,0.1);border:1px solid rgba(29,185,84,0.2);color:#1DB954;border-radius:10px;font-size:0.9rem">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-custom">Email *</label>
                            <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@company.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Password *</label>
                            <input type="password" name="password" class="form-control form-control-custom @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember" style="font-size:0.85rem;color:var(--gray)">Remember me</label>
                            </div>
                            <a href="{{ route('password.request') }}" style="font-size:0.85rem;color:var(--primary);font-weight:500">Forgot password?</a>
                        </div>
                        <button type="submit" class="btn-primary-custom w-100 justify-content-center">Sign In</button>
                    </form>
                    <p style="text-align:center;margin-top:20px;font-size:0.88rem;color:var(--gray)">
                        Don't have an account? <a href="{{ route('register') }}" style="color:var(--primary);font-weight:600">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
