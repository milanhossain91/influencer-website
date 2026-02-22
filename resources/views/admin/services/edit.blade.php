@extends('layouts.admin')

@section('title', 'Edit Service')
@section('page_title', 'Edit Service')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $service->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $service->slug) }}">
            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="icon_class" class="form-label">Icon Class</label>
            <input type="text" name="icon_class" id="icon_class" class="form-control @error('icon_class') is-invalid @enderror" value="{{ old('icon_class', $service->icon_class) }}" placeholder="e.g. bi bi-megaphone">
            @error('icon_class') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="short_description" class="form-label">Short Description</label>
            <textarea name="short_description" id="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $service->short_description) }}</textarea>
            @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="full_description" class="form-label">Full Description</label>
            <textarea name="full_description" id="full_description" rows="6" class="form-control @error('full_description') is-invalid @enderror">{{ old('full_description', $service->full_description) }}</textarea>
            @error('full_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="stat_value" class="form-label">Stat Value</label>
                <input type="text" name="stat_value" id="stat_value" class="form-control @error('stat_value') is-invalid @enderror" value="{{ old('stat_value', $service->stat_value) }}">
                @error('stat_value') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="stat_label" class="form-label">Stat Label</label>
                <input type="text" name="stat_label" id="stat_label" class="form-control @error('stat_label') is-invalid @enderror" value="{{ old('stat_label', $service->stat_label) }}">
                @error('stat_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="stat_value_2" class="form-label">Stat Value 2</label>
                <input type="text" name="stat_value_2" id="stat_value_2" class="form-control @error('stat_value_2') is-invalid @enderror" value="{{ old('stat_value_2', $service->stat_value_2) }}">
                @error('stat_value_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="stat_label_2" class="form-label">Stat Label 2</label>
                <input type="text" name="stat_label_2" id="stat_label_2" class="form-control @error('stat_label_2') is-invalid @enderror" value="{{ old('stat_label_2', $service->stat_label_2) }}">
                @error('stat_label_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="icon_color_class" class="form-label">Icon Color Class</label>
            <select name="icon_color_class" id="icon_color_class" class="form-select @error('icon_color_class') is-invalid @enderror">
                <option value="">Select Color</option>
                <option value="green" {{ old('icon_color_class', $service->icon_color_class) == 'green' ? 'selected' : '' }}>Green</option>
                <option value="blue" {{ old('icon_color_class', $service->icon_color_class) == 'blue' ? 'selected' : '' }}>Blue</option>
                <option value="pink" {{ old('icon_color_class', $service->icon_color_class) == 'pink' ? 'selected' : '' }}>Pink</option>
            </select>
            @error('icon_color_class') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $service->sort_order) }}">
            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Active</label>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            @if($service->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="img-thumbnail" style="max-height:150px">
                </div>
            @endif
            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Save</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection
