@extends('layouts.admin')

@section('title', 'Offices')
@section('page_title', 'Offices')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Offices</h4>
    <a href="{{ route('admin.offices.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Office</a>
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
                <th>Flag</th>
                <th>City</th>
                <th>Country</th>
                <th>Label</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($offices as $office)
                <tr>
                    <td>{{ $office->flag_emoji }}</td>
                    <td>{{ $office->city }}</td>
                    <td>{{ $office->country }}</td>
                    <td>{{ $office->label ?? '-' }}</td>
                    <td>
                        @if($office->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.offices.edit', $office) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.offices.destroy', $office) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No offices found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $offices->links() }}
@endsection
