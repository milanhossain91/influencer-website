@extends('layouts.admin')

@section('title', 'Tags')
@section('page_title', 'Tags')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Tags</h4>
    <a href="{{ route('admin.tags.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Tag</a>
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
                <th>Name</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tags as $tag)
                <tr>
                    <td>{{ $tag->name }}</td>
                    <td>{{ $tag->type }}</td>
                    <td>
                        <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">No tags found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $tags->links() }}
@endsection
