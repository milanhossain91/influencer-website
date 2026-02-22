@extends('layouts.admin')

@section('title', 'Case Studies')
@section('page_title', 'Case Studies')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Case Studies</h4>
    <a href="{{ route('admin.case-studies.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Case Study</a>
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
                <th>Brand</th>
                <th>Title</th>
                <th>Featured</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($caseStudies as $caseStudy)
                <tr>
                    <td>{{ $caseStudy->sort_order }}</td>
                    <td>{{ $caseStudy->brand_name }}</td>
                    <td>{{ $caseStudy->title }}</td>
                    <td>
                        @if($caseStudy->is_featured)
                            <span class="badge bg-info">Featured</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($caseStudy->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.case-studies.edit', $caseStudy) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.case-studies.destroy', $caseStudy) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No case studies found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $caseStudies->links() }}
@endsection
