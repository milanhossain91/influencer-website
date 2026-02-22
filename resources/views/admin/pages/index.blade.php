@extends('layouts.admin')

@section('title', 'Pages')
@section('page_title', 'Pages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Pages</h4>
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
                <th>Slug</th>
                <th>Title</th>
                <th>Meta Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
                <tr>
                    <td><code>{{ $page->slug }}</code></td>
                    <td>{{ $page->title }}</td>
                    <td>{{ $page->meta_title ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No pages found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $pages->links() }}
@endsection
