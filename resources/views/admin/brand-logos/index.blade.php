@extends('layouts.admin')

@section('title', 'Brand Logos')
@section('page_title', 'Brand Logos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Brand Logos</h4>
    <a href="{{ route('admin.brand-logos.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Brand Logo</a>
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
                <th>Logo</th>
                <th>Name</th>
                <th>Sort</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brandLogos as $logo)
                <tr>
                    <td>
                        @if($logo->logo_image)
                            <img src="{{ asset('storage/' . $logo->logo_image) }}" alt="{{ $logo->name }}" class="img-thumbnail" style="max-height:40px">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $logo->name }}</td>
                    <td>{{ $logo->sort_order }}</td>
                    <td>
                        @if($logo->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.brand-logos.edit', $logo) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.brand-logos.destroy', $logo) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No brand logos found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $brandLogos->links() }}
@endsection
