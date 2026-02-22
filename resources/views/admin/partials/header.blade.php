@php
    $userInitials = collect(explode(' ', Auth::user()->name ?? 'A'))->map(fn($w) => strtoupper($w[0]))->take(2)->implode('');
    $unreadCount = \App\Models\ContactSubmission::where('is_read', false)->count();
@endphp

<header class="admin-header">
    {{-- Left Side --}}
    <div class="header-left">
        <button class="header-toggle" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
            <i class="bi bi-list" style="font-size:1.2rem"></i>
        </button>

        <div class="header-title-group">
            <div class="header-breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Admin</a>
                <span class="separator"><i class="bi bi-chevron-right"></i></span>
                <span>@yield('page_title', 'Dashboard')</span>
            </div>
            <h5 class="page-title">@yield('page_title', 'Dashboard')</h5>
        </div>
    </div>

    {{-- Center: Search (visible on xl+) --}}
    <div class="header-search">
        <i class="bi bi-search header-search-icon"></i>
        <input type="text" class="header-search-input" placeholder="Search anything…" aria-label="Search">
        <span class="header-search-shortcut">⌘K</span>
    </div>

    {{-- Right Side --}}
    <div class="header-right">
        {{-- View Site --}}
        <a href="{{ route('home') }}" target="_blank" class="header-icon-btn" title="View Website">
            <i class="bi bi-box-arrow-up-right"></i>
        </a>

        {{-- Notifications --}}
        <a href="{{ route('admin.contact-submissions.index') }}" class="header-icon-btn" title="Messages">
            <i class="bi bi-bell"></i>
            @if($unreadCount > 0)
                <span class="notification-dot"></span>
            @endif
        </a>

        <div class="header-divider"></div>

        {{-- User Dropdown --}}
        <div class="dropdown">
            <button class="header-user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="header-user-avatar">{{ $userInitials }}</div>
                <div class="header-user-info">
                    <div class="header-user-name">{{ Auth::user()->name }}</div>
                    <div class="header-user-role">Administrator</div>
                </div>
                <i class="bi bi-chevron-down header-user-chevron"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end header-dropdown">
                <li>
                    <a href="{{ route('admin.users.index') }}" class="dropdown-item">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.index') }}" class="dropdown-item">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">
                            <i class="bi bi-box-arrow-left"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
