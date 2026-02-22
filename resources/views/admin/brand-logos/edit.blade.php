@extends('layouts.admin')

@section('title', 'Edit Brand Logo')
@section('page_title', 'Edit Brand Logo')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.brand-logos.update', $brandLogo) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $brandLogo->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="logo_image" class="form-label">Logo Image</label>
            @if($brandLogo->logo_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $brandLogo->logo_image) }}" alt="{{ $brandLogo->name }}" class="img-thumbnail" style="max-height:80px">
                </div>
            @endif
            <input type="file" name="logo_image" id="logo_image" class="form-control @error('logo_image') is-invalid @enderror" accept="image/*">
            @error('logo_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="url" class="form-label">URL</label>
            <input type="url" name="url" id="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url', $brandLogo->url) }}" placeholder="https://">
            @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $brandLogo->sort_order) }}">
            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $brandLogo->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Active</label>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Save</button>
            <a href="{{ route('admin.brand-logos.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection
