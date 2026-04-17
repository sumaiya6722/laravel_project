@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manage Videos</h1>
    <a href="{{ route('videos.create') }}" class="btn btn-primary">Add Video</a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>Video Name</th>
                <th>Video Link</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($videos as $video)
            <tr>
                <td>{{ $video->video_name }}</td>
                <td><a href="{{ $video->video_link }}" target="_blank">{{ $video->video_link }}</a></td>
                <td>
                    <a href="{{ route('videos.edit', $video->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('videos.destroy', $video->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

