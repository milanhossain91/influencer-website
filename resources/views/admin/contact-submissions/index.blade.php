@extends('layouts.admin')

@section('title', 'Contact Submissions')
@section('page_title', 'Contact Submissions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Contact Submissions</h4>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter Links --}}
<div class="mb-3">
    <a href="{{ route('admin.contact-submissions.index') }}" class="btn btn-sm {{ !request('filter') ? 'btn-admin-primary' : 'btn-outline-secondary' }}">All</a>
    <a href="{{ route('admin.contact-submissions.index', ['filter' => 'unread']) }}" class="btn btn-sm {{ request('filter') == 'unread' ? 'btn-admin-primary' : 'btn-outline-secondary' }}">Unread</a>
    <a href="{{ route('admin.contact-submissions.index', ['filter' => 'read']) }}" class="btn btn-sm {{ request('filter') == 'read' ? 'btn-admin-primary' : 'btn-outline-secondary' }}">Read</a>
</div>

<div class="admin-table">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Company</th>
                <th>Interest</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($submissions as $submission)
                <tr{!! !$submission->is_read ? ' style="font-weight:bold"' : '' !!}>
                    <td>{{ $submission->name }}</td>
                    <td>{{ $submission->email }}</td>
                    <td>{{ $submission->company ?? '-' }}</td>
                    <td>{{ $submission->interest ?? '-' }}</td>
                    <td>{{ $submission->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($submission->is_read)
                            <span class="badge bg-secondary">Read</span>
                        @else
                            <span class="badge bg-warning text-dark">Unread</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.contact-submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i></a>
                        <form action="{{ route('admin.contact-submissions.destroy', $submission) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No contact submissions found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $submissions->links() }}
@endsection
