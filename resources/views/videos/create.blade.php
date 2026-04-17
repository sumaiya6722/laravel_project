{{-- resources/views/videos/create.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Video</title>
</head>
<body>

<h1>Add New Video</h1>

<form action="{{ route('videos.store') }}" method="POST">
    @csrf
    <label for="video_name">Video Name:</label>
    <input type="text" name="video_name" required>
    <br>
    <label for="video_link">Video Link:</label>
    <input type="url" name="video_link" required>
    <br>
    <button type="submit">Add Video</button>
</form>

</body>
</html>
