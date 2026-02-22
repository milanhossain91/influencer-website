@extends('layouts.app')
@section('title', 'Reset Password — INFLUENCER')

@section('no_cta', true)

@section('content')
<section class="page-header contact-section">
    <div class="container">
        <div class="row g-5 align-items-center justify-content-center">
            <div class="col-lg-5">
                <span class="section-label fade-up">Account Recovery</span>
                <h1 class="page-header-title fade-up stagger-1">Reset <span class="highlight">password</span></h1>
                <p class="page-header-sub fade-up stagger-2">Enter your email address and we'll send you a link to reset your password.</p>
            </div>
            <div class="col-lg-5 fade-up stagger-2">
                <div class="about-highlight-box" style="padding:40px">
                    <h3 style="font-family:var(--font-heading);font-weight:700;font-size:1.3rem;margin-bottom:28px">Forgot Password</h3>

                    @if(session('status'))
                        <div class="alert alert-success" style="background:rgba(29,185,84,0.1);border:1px solid rgba(29,185,84,0.2);color:#1DB954;border-radius:10px;font-size:0.9rem;padding:12px 16px;margin-bottom:20px">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label-custom">Email *</label>
                            <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@company.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn-primary-custom w-100 justify-content-center">Send Reset Link</button>
                    </form>
                    <p style="text-align:center;margin-top:20px;font-size:0.88rem;color:var(--gray)">
                        Remember your password? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
