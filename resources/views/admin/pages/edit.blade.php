@extends('layouts.admin')

@section('title', 'Edit Page')
@section('page_title', 'Edit Page')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="admin-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" id="slug" class="form-control" value="{{ $page->slug }}" disabled readonly>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $page->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="meta_title" class="form-label">Meta Title</label>
            <input type="text" name="meta_title" id="meta_title" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $page->meta_title) }}">
            @error('meta_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="meta_description" class="form-label">Meta Description</label>
            <textarea name="meta_description" id="meta_description" rows="3" class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description', $page->meta_description) }}</textarea>
            @error('meta_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="header_label" class="form-label">Header Label</label>
            <input type="text" name="header_label" id="header_label" class="form-control @error('header_label') is-invalid @enderror" value="{{ old('header_label', $page->header_label) }}">
            @error('header_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="header_title" class="form-label">Header Title</label>
            <input type="text" name="header_title" id="header_title" class="form-control @error('header_title') is-invalid @enderror" value="{{ old('header_title', $page->header_title) }}">
            @error('header_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="header_subtitle" class="form-label">Header Subtitle</label>
            <textarea name="header_subtitle" id="header_subtitle" rows="3" class="form-control @error('header_subtitle') is-invalid @enderror">{{ old('header_subtitle', $page->header_subtitle) }}</textarea>
            @error('header_subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Save</button>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection
