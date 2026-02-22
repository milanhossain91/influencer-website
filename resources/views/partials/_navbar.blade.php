<nav class="navbar navbar-expand-lg navbar-custom fixed-top" style="top: {{ ($settings['alert_bar_active'] ?? '0') === '1' ? '38px' : '0' }};">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">{{ $settings['site_name'] ?? 'INFLUENCER' }}<span>.</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <i class="bi bi-list" style="font-size: 1.3rem; color: var(--gray-700);"></i>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('technology') ? 'active' : '' }}" href="{{ route('technology') }}">Technology</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('work') ? 'active' : '' }}" href="{{ route('work') }}">Work</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('resources') ? 'active' : '' }}" href="{{ route('resources') }}">Resources</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('videos') ? 'active' : '' }}" href="{{ route('videos') }}">Videos</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('careers') ? 'active' : '' }}" href="{{ route('careers') }}">Careers</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn-dark-custom">Sign In</a>
                @endguest
                @auth
                    @if(auth()->user()->is_admin ?? false)
                        <a href="{{ route('admin.dashboard') }}" class="btn-dark-custom">Dashboard</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn-dark-custom">My Account</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-dark-custom" style="border: none; cursor: pointer;">Sign Out</button>
                    </form>
                @endauth
                <a href="{{ route('contact') }}" class="btn-primary-custom">Get in touch</a>
            </div>
        </div>
    </div>
</nav>
