@extends('layouts.admin')

@section('title', 'Admin — Dashboard')
@section('page_title', 'Overview')

@section('content')
    <div class="container-fluid">
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-light text-primary"><i class="bi bi-people-fill"></i></div>
                    <div class="stat-value">{{ $usersCount ?? 0 }}</div>
                    <div class="stat-label">Users</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-light text-primary"><i class="bi bi-journal-text"></i></div>
                    <div class="stat-value">{{ $postsCount ?? 0 }}</div>
                    <div class="stat-label">Blog Posts</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-light text-primary"><i class="bi bi-briefcase-fill"></i></div>
                    <div class="stat-value">{{ $caseStudiesCount ?? 0 }}</div>
                    <div class="stat-label">Case Studies</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-light text-primary"><i class="bi bi-chat-left-dots-fill"></i></div>
                    <div class="stat-value">{{ $messagesCount ?? 0 }}</div>
                    <div class="stat-label">Contact Messages</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="admin-card">
                    <h6 class="mb-3">Recent Users</h6>
                    <div class="admin-table">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers ?? [] as $u)
                                    <tr>
                                        <td>{{ $u->name }}</td>
                                        <td>{{ $u->email }}</td>
                                        <td>{{ $u->role }}</td>
                                        <td>{{ $u->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                @endforeach
                                @if(empty($recentUsers ?? []))
                                    <tr><td colspan="4" class="text-muted">No recent users.</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="admin-card mb-3">
                    <h6>Quick Actions</h6>
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-admin-primary">Manage Users</a>
                        <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-outline-secondary">Create Post</a>
                    </div>
                </div>

                <div class="admin-card">
                    <h6>Site Status</h6>
                    <p class="mb-0 text-muted">All systems operational.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
{{-- Stat Cards Row --}}
<div class="row g-3 mb-4">
    {{-- Contacts --}}
    <div class="col-md-4 col-lg-2">
        <div class="stat-card{{ ($unreadContacts ?? 0) > 0 ? ' border-warning' : '' }}">
            <div class="stat-card-icon"><i class="bi bi-envelope"></i></div>
            <div class="stat-card-value">{{ $contactCount ?? 0 }}</div>
            <div class="stat-card-label">Contacts</div>
            @if(($unreadContacts ?? 0) > 0)
                <span class="badge bg-warning text-dark mt-1">{{ $unreadContacts }} unread</span>
            @endif
        </div>
    </div>

    {{-- Blog Posts --}}
    <div class="col-md-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-card-icon"><i class="bi bi-file-earmark-text"></i></div>
            <div class="stat-card-value">{{ $blogPostCount ?? 0 }}</div>
            <div class="stat-card-label">Blog Posts</div>
        </div>
    </div>

    {{-- Case Studies --}}
    <div class="col-md-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-card-icon"><i class="bi bi-briefcase"></i></div>
            <div class="stat-card-value">{{ $caseStudyCount ?? 0 }}</div>
            <div class="stat-card-label">Case Studies</div>
        </div>
    </div>

    {{-- Jobs --}}
    <div class="col-md-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-card-icon"><i class="bi bi-megaphone"></i></div>
            <div class="stat-card-value">{{ $jobCount ?? 0 }}</div>
            <div class="stat-card-label">Jobs</div>
        </div>
    </div>

    {{-- Newsletter --}}
    <div class="col-md-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-card-icon"><i class="bi bi-newspaper"></i></div>
            <div class="stat-card-value">{{ $newsletterCount ?? 0 }}</div>
            <div class="stat-card-label">Newsletter</div>
        </div>
    </div>

    {{-- Users --}}
    <div class="col-md-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-card-icon"><i class="bi bi-people"></i></div>
            <div class="stat-card-value">{{ $userCount ?? 0 }}</div>
            <div class="stat-card-label">Users</div>
        </div>
    </div>
</div>

{{-- Recent Tables --}}
<div class="row g-4">
    {{-- Recent Contacts --}}
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 style="font-family:'Syne',sans-serif;font-weight:700" class="mb-3">Recent Contacts</h5>
            <div class="admin-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Interest</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($recentContacts ?? []) as $contact)
                            <tr{!! !$contact->is_read ? ' style="font-weight:bold"' : '' !!}>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->interest }}</td>
                                <td>{{ $contact->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No recent contacts</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('admin.contact-submissions.index') }}" class="btn btn-sm btn-outline-secondary mt-2">View All</a>
        </div>
    </div>

    {{-- Recent Posts --}}
    <div class="col-lg-6">
        <div class="admin-card">
            <h5 style="font-family:'Syne',sans-serif;font-weight:700" class="mb-3">Recent Posts</h5>
            <div class="admin-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($recentPosts ?? []) as $post)
                            <tr>
                                <td>{{ $post->title }}</td>
                                <td>{{ $post->category }}</td>
                                <td>
                                    @if($post->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $post->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No recent posts</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-sm btn-outline-secondary mt-2">View All</a>
        </div>
    </div>
</div>
@endsection
