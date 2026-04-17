{{-- resources/views/videos/edit.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video</title>
</head>
<body>

<h1>Edit Video</h1>

<form action="{{ route('videos.update', $video->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="video_name">Video Name:</label>
    <input type="text" name="video_name" value="{{ $video->video_name }}" required>
    <br>
    <label for="video_link">Video Link:</label>
    <input type="url" name="video_link" value="{{ $video->video_link }}" required>
    <br>
    <button type="submit">Update Video</button>
</form>

</body>
</html>
