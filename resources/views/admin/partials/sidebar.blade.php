@php
    $unreadCount = \App\Models\ContactSubmission::where('is_read', false)->count();
    $userInitials = collect(explode(' ', Auth::user()->name ?? 'A'))->map(fn($w) => strtoupper($w[0]))->take(2)->implode('');
@endphp

<aside class="admin-sidebar" id="adminSidebar">
    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="sidebar-brand-logo">IN</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-text">
            Influencer<span>.</span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">
        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        {{-- Content --}}
        <div class="sidebar-heading">Content</div>
        <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="bi bi-layers-fill"></i> Services
        </a>
        <a href="{{ route('admin.case-studies.index') }}" class="sidebar-link {{ request()->routeIs('admin.case-studies.*') ? 'active' : '' }}">
            <i class="bi bi-folder-fill"></i> Case Studies
        </a>
        <a href="{{ route('admin.blog-posts.index') }}" class="sidebar-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}">
            <i class="bi bi-pencil-square"></i> Blog Posts
        </a>
        <a href="{{ route('admin.youtube-videos.index') }}" class="sidebar-link {{ request()->routeIs('admin.youtube-videos.*') ? 'active' : '' }}">
            <i class="bi bi-youtube"></i> YouTube Videos
        </a>
        <a href="{{ route('admin.tags.index') }}" class="sidebar-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i> Tags
        </a>

        {{-- People --}}
        <div class="sidebar-heading">People</div>
        <a href="{{ route('admin.team-members.index') }}" class="sidebar-link {{ request()->routeIs('admin.team-members.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Team Members
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock-fill"></i> Users
        </a>

        {{-- Recruitment --}}
        <div class="sidebar-heading">Recruitment</div>
        <a href="{{ route('admin.job-listings.index') }}" class="sidebar-link {{ request()->routeIs('admin.job-listings.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase-fill"></i> Job Listings
        </a>

        {{-- Engagement --}}
        <div class="sidebar-heading">Engagement</div>
        <a href="{{ route('admin.contact-submissions.index') }}" class="sidebar-link {{ request()->routeIs('admin.contact-submissions.*') ? 'active' : '' }}">
            <i class="bi bi-chat-dots-fill"></i> Contact Messages
            @if($unreadCount > 0)
                <span class="sidebar-badge">{{ $unreadCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.newsletters.index') }}" class="sidebar-link {{ request()->routeIs('admin.newsletters.*') ? 'active' : '' }}">
            <i class="bi bi-envelope-paper-fill"></i> Newsletter
        </a>

        {{-- Configuration --}}
        <div class="sidebar-heading">Configuration</div>
        <a href="{{ route('admin.stats.index') }}" class="sidebar-link {{ request()->routeIs('admin.stats.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-fill"></i> Stats / Metrics
        </a>
        <a href="{{ route('admin.offices.index') }}" class="sidebar-link {{ request()->routeIs('admin.offices.*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt-fill"></i> Offices
        </a>
        <a href="{{ route('admin.brand-logos.index') }}" class="sidebar-link {{ request()->routeIs('admin.brand-logos.*') ? 'active' : '' }}">
            <i class="bi bi-image-fill"></i> Brand Logos
        </a>
        <a href="{{ route('admin.pages.index') }}" class="sidebar-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-fill"></i> Pages
        </a>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i> Site Settings
        </a>
    </nav>

    {{-- Footer with User Info --}}
    <div class="sidebar-footer">
        <div class="sidebar-footer-avatar">{{ $userInitials }}</div>
        <div class="sidebar-footer-info">
            <div class="sidebar-footer-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-footer-role">Administrator</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="sidebar-footer-btn" title="Logout">
                <i class="bi bi-box-arrow-left"></i>
            </button>
        </form>
    </div>
</aside>

{{-- Mobile Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>
