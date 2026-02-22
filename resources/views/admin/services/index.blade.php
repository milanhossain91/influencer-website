@extends('layouts.admin')

@section('title', 'Services')
@section('page_title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Services</h4>
    <a href="{{ route('admin.services.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Service</a>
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
                <th>Sort</th>
                <th>Icon</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td>{{ $service->sort_order }}</td>
                    <td><i class="{{ $service->icon_class }}"></i></td>
                    <td>{{ $service->title }}</td>
                    <td>
                        @if($service->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No services found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $services->links() }}
@endsection
