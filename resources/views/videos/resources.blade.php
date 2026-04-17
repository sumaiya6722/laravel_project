{{-- resources/views/videos/resources.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources</title>
</head>
<body>

<h1>Resources</h1>

{{-- Display a list of videos --}}
<h2>Available Video Tutorials</h2>
<ul>
    @foreach ($videos as $video)
        <li>
            <a href="{{ $video->video_link }}" target="_blank">{{ $video->video_name }}</a>
        </li>
    @endforeach
</ul>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

</body>
</html>
