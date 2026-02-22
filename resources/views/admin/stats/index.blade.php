@extends('layouts.admin')

@section('title', 'Stats')
@section('page_title', 'Stats')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Stats</h4>
    <a href="{{ route('admin.stats.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Stat</a>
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
                <th>Value</th>
                <th>Label</th>
                <th>Suffix</th>
                <th>Page</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stats as $stat)
                <tr>
                    <td>{{ $stat->value }}</td>
                    <td>{{ $stat->label }}</td>
                    <td>{{ $stat->suffix ?? '-' }}</td>
                    <td>{{ $stat->display_page }}</td>
                    <td>
                        @if($stat->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.stats.edit', $stat) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.stats.destroy', $stat) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No stats found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $stats->links() }}
@endsection
