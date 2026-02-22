@extends('layouts.admin')

@section('title', 'Edit Case Study')
@section('page_title', 'Edit Case Study')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.case-studies.update', $caseStudy) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $caseStudy->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $caseStudy->slug) }}">
            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="brand_name" class="form-label">Brand Name</label>
            <input type="text" name="brand_name" id="brand_name" class="form-control @error('brand_name') is-invalid @enderror" value="{{ old('brand_name', $caseStudy->brand_name) }}" required>
            @error('brand_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Short Description</label>
            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $caseStudy->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="excerpt" class="form-label">Excerpt</label>
            <textarea name="excerpt" id="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror" placeholder="Brief summary shown on cards">{{ old('excerpt', $caseStudy->excerpt) }}</textarea>
            @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <hr class="my-4">
        <h5 class="mb-3">Case Study Content</h5>

        <div class="mb-3">
            <label for="challenge" class="form-label">The Challenge</label>
            <textarea name="challenge" id="challenge" rows="6" class="form-control rich-editor @error('challenge') is-invalid @enderror">{{ old('challenge', $caseStudy->challenge) }}</textarea>
            @error('challenge') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="solution" class="form-label">The Solution</label>
            <textarea name="solution" id="solution" rows="6" class="form-control rich-editor @error('solution') is-invalid @enderror">{{ old('solution', $caseStudy->solution) }}</textarea>
            @error('solution') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="results" class="form-label">The Results</label>
            <textarea name="results" id="results" rows="6" class="form-control rich-editor @error('results') is-invalid @enderror">{{ old('results', $caseStudy->results) }}</textarea>
            @error('results') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Full Body <small class="text-muted">(used if Challenge/Solution/Results are empty)</small></label>
            <textarea name="body" id="body" rows="8" class="form-control rich-editor @error('body') is-invalid @enderror">{{ old('body', $caseStudy->body) }}</textarea>
            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <hr class="my-4">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="gradient_from" class="form-label">Gradient From</label>
                <input type="color" name="gradient_from" id="gradient_from" class="form-control form-control-color @error('gradient_from') is-invalid @enderror" value="{{ old('gradient_from', $caseStudy->gradient_from ?? '#000000') }}">
                @error('gradient_from') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="gradient_to" class="form-label">Gradient To</label>
                <input type="color" name="gradient_to" id="gradient_to" class="form-control form-control-color @error('gradient_to') is-invalid @enderror" value="{{ old('gradient_to', $caseStudy->gradient_to ?? '#333333') }}">
                @error('gradient_to') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="featured_image" class="form-label">Featured Image</label>
            @if($caseStudy->featured_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $caseStudy->featured_image) }}" alt="{{ $caseStudy->title }}" class="img-thumbnail" style="max-height:150px">
                </div>
            @endif
            <input type="file" name="featured_image" id="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
            @error('featured_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input" value="1" {{ old('is_featured', $caseStudy->is_featured) ? 'checked' : '' }}>
            <label for="is_featured" class="form-check-label">Featured</label>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $caseStudy->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Active</label>
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $caseStudy->sort_order) }}">
            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Tags --}}
        @if(isset($tags) && $tags->count())
        <div class="mb-3">
            <label class="form-label">Tags</label>
            <div class="row">
                @foreach($tags as $tag)
                    <div class="col-md-3 mb-2">
                        <div class="form-check">
                            <input type="checkbox" name="tags[]" id="tag_{{ $tag->id }}" class="form-check-input" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $caseStudy->tags->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <label for="tag_{{ $tag->id }}" class="form-check-label">{{ $tag->name }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Metrics --}}
        <div class="mb-3">
            <label class="form-label">Metrics</label>
            <div id="metrics-container">
                @php
                    $existingMetrics = old('metrics', $caseStudy->metrics ?? []);
                    if ($existingMetrics instanceof \Illuminate\Database\Eloquent\Collection) {
                        $existingMetrics = $existingMetrics->toArray();
                    }
                @endphp
                @foreach($existingMetrics as $index => $metric)
                    <div class="row mb-2 metric-row">
                        <div class="col-md-4">
                            <input type="text" name="metrics[{{ $index }}][value]" class="form-control" placeholder="Value (e.g. 250%)" value="{{ is_array($metric) ? ($metric['value'] ?? $metric['metric_value'] ?? '') : ($metric->metric_value ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="metrics[{{ $index }}][label]" class="form-control" placeholder="Label (e.g. Engagement Growth)" value="{{ is_array($metric) ? ($metric['label'] ?? $metric['metric_label'] ?? '') : ($metric->metric_label ?? '') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-metric"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-metric"><i class="bi bi-plus-lg me-1"></i> Add Metric</button>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Save</button>
            <a href="{{ route('admin.case-studies.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.5/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '.rich-editor',
        height: 300,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | code',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px }'
    });

    document.addEventListener('DOMContentLoaded', function() {
        let metricIndex = document.querySelectorAll('.metric-row').length;
        const container = document.getElementById('metrics-container');

        document.getElementById('add-metric').addEventListener('click', function() {
            const row = document.createElement('div');
            row.className = 'row mb-2 metric-row';
            row.innerHTML = `
                <div class="col-md-4">
                    <input type="text" name="metrics[${metricIndex}][value]" class="form-control" placeholder="Value (e.g. 250%)">
                </div>
                <div class="col-md-6">
                    <input type="text" name="metrics[${metricIndex}][label]" class="form-control" placeholder="Label (e.g. Engagement Growth)">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-metric"><i class="bi bi-trash"></i></button>
                </div>
            `;
            container.appendChild(row);
            metricIndex++;
        });

        container.addEventListener('click', function(e) {
            if (e.target.closest('.remove-metric')) {
                e.target.closest('.metric-row').remove();
            }
        });
    });
</script>
@endpush
