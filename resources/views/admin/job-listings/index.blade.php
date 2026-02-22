@extends('layouts.admin')

@section('title', 'Job Listings')
@section('page_title', 'Job Listings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Job Listings</h4>
    <a href="{{ route('admin.job-listings.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Job</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="admin-table">
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Department</th>
                <th>Location</th>
                <th>Type</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jobListings as $job)
                <tr>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->department }}</td>
                    <td>{{ $job->location }}</td>
                    <td>{{ $job->type }}</td>
                    <td>
                        @if($job->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.job-listings.edit', $job) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.job-listings.destroy', $job) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No job listings found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $jobListings->links() }}
@endsection
