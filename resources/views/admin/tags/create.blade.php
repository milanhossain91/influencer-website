@extends('layouts.admin')

@section('title', 'Create Tag')
@section('page_title', 'Create Tag')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.tags.store') }}" method="POST" class="admin-form">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                <option value="">Select Type</option>
                <option value="case_study" {{ old('type') == 'case_study' ? 'selected' : '' }}>Case Study</option>
                <option value="blog" {{ old('type') == 'blog' ? 'selected' : '' }}>Blog</option>
            </select>
            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Save</button>
            <a href="{{ route('admin.tags.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection
