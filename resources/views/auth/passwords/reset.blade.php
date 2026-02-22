@extends('layouts.app')
@section('title', 'Reset Password — INFLUENCER')

@section('no_cta', true)

@section('content')
<section class="page-header contact-section">
    <div class="container">
        <div class="row g-5 align-items-center justify-content-center">
            <div class="col-lg-5">
                <span class="section-label fade-up">Account Recovery</span>
                <h1 class="page-header-title fade-up stagger-1">New <span class="highlight">password</span></h1>
                <p class="page-header-sub fade-up stagger-2">Choose a new password for your account. Make it strong and unique.</p>
            </div>
            <div class="col-lg-5 fade-up stagger-2">
                <div class="about-highlight-box" style="padding:40px">
                    <h3 style="font-family:var(--font-heading);font-weight:700;font-size:1.3rem;margin-bottom:28px">Reset Password</h3>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label class="form-label-custom">Email *</label>
                            <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror" value="{{ $email ?? old('email') }}" placeholder="name@company.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">New Password *</label>
                            <input type="password" name="password" class="form-control form-control-custom @error('password') is-invalid @enderror" placeholder="Enter new password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label-custom">Confirm New Password *</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="Confirm new password" required>
                        </div>
                        <button type="submit" class="btn-primary-custom w-100 justify-content-center">Reset Password</button>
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
