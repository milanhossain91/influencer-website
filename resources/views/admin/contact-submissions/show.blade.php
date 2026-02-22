@extends('layouts.admin')

@section('title', 'View Contact Submission')
@section('page_title', 'View Contact Submission')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.contact-submissions.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to Submissions</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="admin-card">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <h5 style="font-family:'Syne',sans-serif;font-weight:700">Contact from {{ $submission->name }}</h5>
        <div>
            <form action="{{ route('admin.contact-submissions.toggle-read', $submission->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                @if($submission->is_read)
                    <button type="submit" class="btn btn-sm btn-outline-warning"><i class="bi bi-envelope me-1"></i> Mark as Unread</button>
                @else
                    <button type="submit" class="btn btn-sm btn-outline-success"><i class="bi bi-envelope-open me-1"></i> Mark as Read</button>
                @endif
            </form>

            <form action="{{ route('admin.contact-submissions.destroy', $submission) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('Are you sure you want to delete this submission?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i> Delete</button>
            </form>
        </div>
    </div>

    <table class="table table-borderless">
        <tbody>
            <tr>
                <th style="width:150px" class="text-muted">Name</th>
                <td>{{ $submission->name }}</td>
            </tr>
            <tr>
                <th class="text-muted">Email</th>
                <td><a href="mailto:{{ $submission->email }}">{{ $submission->email }}</a></td>
            </tr>
            @if($submission->phone)
            <tr>
                <th class="text-muted">Phone</th>
                <td>{{ $submission->phone }}</td>
            </tr>
            @endif
            @if($submission->company)
            <tr>
                <th class="text-muted">Company</th>
                <td>{{ $submission->company }}</td>
            </tr>
            @endif
            @if($submission->interest)
            <tr>
                <th class="text-muted">Interest</th>
                <td>{{ $submission->interest }}</td>
            </tr>
            @endif
            @if($submission->budget)
            <tr>
                <th class="text-muted">Budget</th>
                <td>{{ $submission->budget }}</td>
            </tr>
            @endif
            <tr>
                <th class="text-muted">Date</th>
                <td>{{ $submission->created_at->format('M d, Y \a\t h:i A') }}</td>
            </tr>
            <tr>
                <th class="text-muted">Status</th>
                <td>
                    @if($submission->is_read)
                        <span class="badge bg-secondary">Read</span>
                    @else
                        <span class="badge bg-warning text-dark">Unread</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <hr>

    <h6 class="text-muted mb-2">Message</h6>
    <div class="p-3 bg-light rounded">
        {!! nl2br(e($submission->message)) !!}
    </div>
</div>
@endsection
