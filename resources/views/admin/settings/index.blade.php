@extends('layouts.admin')

@section('title', 'Settings')
@section('page_title', 'Settings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">Settings</h4>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="admin-card">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        @php
            $grouped = $settings->groupBy('group_name');
        @endphp

        @foreach($grouped as $group => $groupSettings)
            <h5 class="mt-4 mb-3 pb-2 border-bottom" style="font-family:'Syne',sans-serif;font-weight:700">{{ ucwords(str_replace('_', ' ', $group)) }}</h5>

            @foreach($groupSettings as $setting)
                <div class="mb-3">
                    <label for="setting_{{ $setting->id }}" class="form-label">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>

                    @if($setting->type === 'textarea')
                        <textarea
                            name="settings[{{ $setting->key }}]"
                            id="setting_{{ $setting->id }}"
                            rows="3"
                            class="form-control @error('settings.' . $setting->key) is-invalid @enderror"
                        >{{ old('settings.' . $setting->key, $setting->value) }}</textarea>

                    @elseif($setting->type === 'boolean')
                        <select
                            name="settings[{{ $setting->key }}]"
                            id="setting_{{ $setting->id }}"
                            class="form-select @error('settings.' . $setting->key) is-invalid @enderror"
                        >
                            <option value="1" {{ old('settings.' . $setting->key, $setting->value) == '1' ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ old('settings.' . $setting->key, $setting->value) == '0' ? 'selected' : '' }}>No</option>
                        </select>

                    @elseif($setting->type === 'image')
                        @if($setting->value)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $setting->value) }}" alt="{{ $setting->key }}" class="img-thumbnail" style="max-height:100px">
                            </div>
                        @endif
                        <input
                            type="file"
                            name="settings_files[{{ $setting->key }}]"
                            id="setting_{{ $setting->id }}"
                            class="form-control @error('settings_files.' . $setting->key) is-invalid @enderror"
                            accept="image/*"
                        >

                    @else
                        <input
                            type="text"
                            name="settings[{{ $setting->key }}]"
                            id="setting_{{ $setting->id }}"
                            class="form-control @error('settings.' . $setting->key) is-invalid @enderror"
                            value="{{ old('settings.' . $setting->key, $setting->value) }}"
                        >
                    @endif

                    @error('settings.' . $setting->key)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        @endforeach

        <div class="mt-4">
            <button type="submit" class="btn btn-admin-primary">Save Settings</button>
        </div>
    </form>
</div>
@endsection
