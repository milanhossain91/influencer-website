@extends('layouts.admin')

@section('title', 'Edit YouTube Video')
@section('page_title', 'Edit YouTube Video')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.youtube-videos.update', $youtubeVideo) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $youtubeVideo->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $youtubeVideo->slug) }}">
            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="youtube_url" class="form-label">YouTube URL <span class="text-danger">*</span></label>
            <input type="url" name="youtube_url" id="youtube_url" class="form-control @error('youtube_url') is-invalid @enderror" value="{{ old('youtube_url', $youtubeVideo->youtube_url) }}" required>
            @error('youtube_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            @if($youtubeVideo->video_id)
                <div class="mt-2">
                    <small class="text-muted">Preview:</small>
                    <div class="ratio ratio-16x9 mt-1" style="max-width:320px;border-radius:8px;overflow:hidden">
                        <iframe src="{{ $youtubeVideo->embed_url }}" allowfullscreen></iframe>
                    </div>
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="10" class="form-control rich-editor @error('description') is-invalid @enderror">{{ old('description', $youtubeVideo->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="thumbnail" class="form-label">Custom Thumbnail</label>
            @if($youtubeVideo->thumbnail)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $youtubeVideo->thumbnail) }}" alt="{{ $youtubeVideo->title }}" class="img-thumbnail" style="max-height:120px;border-radius:8px">
                </div>
            @endif
            <input type="file" name="thumbnail" id="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/*">
            <small class="text-muted">Optional. Leave empty to keep the current thumbnail.</small>
            @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                <option value="">Select Category</option>
                <option value="Tutorial" {{ old('category', $youtubeVideo->category) == 'Tutorial' ? 'selected' : '' }}>Tutorial</option>
                <option value="Interview" {{ old('category', $youtubeVideo->category) == 'Interview' ? 'selected' : '' }}>Interview</option>
                <option value="Behind the Scenes" {{ old('category', $youtubeVideo->category) == 'Behind the Scenes' ? 'selected' : '' }}>Behind the Scenes</option>
                <option value="Campaign" {{ old('category', $youtubeVideo->category) == 'Campaign' ? 'selected' : '' }}>Campaign</option>
            </select>
            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="sort_order" class="form-label">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $youtubeVideo->sort_order) }}">
                @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="published_at" class="form-label">Published At</label>
                <input type="datetime-local" name="published_at" id="published_at" class="form-control @error('published_at') is-invalid @enderror" value="{{ old('published_at', $youtubeVideo->published_at ? $youtubeVideo->published_at->format('Y-m-d\TH:i') : '') }}">
                @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input" value="1" {{ old('is_featured', $youtubeVideo->is_featured) ? 'checked' : '' }}>
            <label for="is_featured" class="form-check-label">Featured</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $youtubeVideo->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Active</label>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Update Video</button>
            <a href="{{ route('admin.youtube-videos.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.5/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '.rich-editor',
        height: 350,
        menubar: true,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px }'
    });
</script>
@endpush
