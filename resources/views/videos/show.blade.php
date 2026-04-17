{{-- resources/views/videos/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Tutorials</title>
        <link rel="stylesheet" href="{{ asset('css/video.css') }}">
</head>
<body>

<div class="video-container">
    <h1>Video Tutorials</h1>

    {{-- Show "Add New Video" link for everyone --}}
    <a href="{{ route('videos.create') }}" class="btn-add-video">Add New Video</a>

    {{-- List of videos --}}
    <h2>Available Videos</h2>
    <ul class="video-list">
        @foreach ($videos as $video)
            <li class="video-item">
                <a href="{{ $video->video_link }}" target="_blank" class="video-link">{{ $video->video_name }}</a>
                <div class="video-actions">
                    <a href="{{ route('videos.edit', $video->id) }}" class="btn-edit">Edit</a>
                    <form action="{{ route('videos.destroy', $video->id) }}" method="POST" class="form-delete">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this video?');">Delete</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>

    @if (session('success'))
        <p class="success-message">{{ session('success') }}</p>
    @endif
</div>

</body>
</html>
