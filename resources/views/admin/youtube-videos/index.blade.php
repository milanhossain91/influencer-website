@extends('layouts.admin')

@section('title', 'YouTube Videos')
@section('page_title', 'YouTube Videos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700">YouTube Videos</h4>
    <a href="{{ route('admin.youtube-videos.create') }}" class="btn btn-admin-primary"><i class="bi bi-plus-lg me-1"></i> Add Video</a>
</div>

<div class="admin-table">
    <table class="table">
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Title</th>
                <th>Category</th>
                <th>Published</th>
                <th>Featured</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($youtubeVideos as $video)
                <tr>
                    <td>
                        @if($video->thumbnail)
                            <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="{{ $video->title }}" class="img-thumbnail" style="width:80px;height:45px;object-fit:cover;border-radius:6px">
                        @elseif($video->video_id)
                            <img src="https://img.youtube.com/vi/{{ $video->video_id }}/mqdefault.jpg" alt="{{ $video->title }}" style="width:80px;height:45px;object-fit:cover;border-radius:6px">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600">{{ $video->title }}</div>
                        <a href="{{ $video->youtube_url }}" target="_blank" class="text-muted" style="font-size:0.75rem">
                            <i class="bi bi-youtube"></i> Open on YouTube
                        </a>
                    </td>
                    <td>{{ $video->category ?? '—' }}</td>
                    <td>{{ $video->published_at ? $video->published_at->format('M d, Y') : '—' }}</td>
                    <td>
                        @if($video->is_featured)
                            <span class="badge bg-warning text-dark">Featured</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if($video->is_active)
                            <span class="badge-active">Active</span>
                        @else
                            <span class="badge-inactive">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.youtube-videos.edit', $video) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.youtube-videos.destroy', $video) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this video?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No YouTube videos found. Add your first one!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $youtubeVideos->links() }}
@endsection
