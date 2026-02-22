@extends('layouts.admin')

@section('title', 'Edit Stat')
@section('page_title', 'Edit Stat')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.stats.update', $stat) }}" method="POST" class="admin-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="label" class="form-label">Label <span class="text-danger">*</span></label>
            <input type="text" name="label" id="label" class="form-control @error('label') is-invalid @enderror" value="{{ old('label', $stat->label) }}" required>
            @error('label') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="value" class="form-label">Value <span class="text-danger">*</span></label>
            <input type="number" name="value" id="value" class="form-control @error('value') is-invalid @enderror" value="{{ old('value', $stat->value) }}" required>
            @error('value') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="suffix" class="form-label">Suffix</label>
                <input type="text" name="suffix" id="suffix" class="form-control @error('suffix') is-invalid @enderror" value="{{ old('suffix', $stat->suffix) }}" placeholder="e.g. +, %, K">
                @error('suffix') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="prefix" class="form-label">Prefix</label>
                <input type="text" name="prefix" id="prefix" class="form-control @error('prefix') is-invalid @enderror" value="{{ old('prefix', $stat->prefix) }}" placeholder="e.g. $, #">
                @error('prefix') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="display_page" class="form-label">Display Page <span class="text-danger">*</span></label>
            <select name="display_page" id="display_page" class="form-select @error('display_page') is-invalid @enderror" required>
                <option value="">Select Page</option>
                <option value="home" {{ old('display_page', $stat->display_page) == 'home' ? 'selected' : '' }}>Home</option>
                <option value="technology" {{ old('display_page', $stat->display_page) == 'technology' ? 'selected' : '' }}>Technology</option>
                <option value="about" {{ old('display_page', $stat->display_page) == 'about' ? 'selected' : '' }}>About</option>
            </select>
            @error('display_page') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $stat->sort_order) }}">
            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $stat->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Active</label>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Save</button>
            <a href="{{ route('admin.stats.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection
