<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    // User - Show Videos (Publicly accessible)
    public function show()
    {
        $videos = Video::all();
        return view('videos.show', compact('videos'));
    }

    // Show Form to Add a Video
    public function create()
    {
        return view('videos.create');
    }

    // Store New Video
    public function store(Request $request)
    {
        $request->validate([
            'video_name' => 'required|string|max:255',
            'video_link' => 'required|url'
        ]);

        Video::create($request->all());

        return redirect()->route('videos.show')->with('success', 'Video added successfully!');
    }

    // Show Form to Edit Video
    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('videos.edit', compact('video'));
    }

    // Update Video
    public function update(Request $request, $id)
    {
        $request->validate([
            'video_name' => 'required|string|max:255',
            'video_link' => 'required|url'
        ]);

        $video = Video::findOrFail($id);
        $video->update($request->all());

        return redirect()->route('videos.show')->with('success', 'Video updated successfully!');
    }

    // Delete Video
    public function destroy($id)
    {
        Video::findOrFail($id)->delete();
        return redirect()->route('videos.show')->with('success', 'Video deleted successfully!');
    }

    public function resources()
    {
        $videos = Video::all();
        return view('videos.resources', compact('videos'));
    }


}