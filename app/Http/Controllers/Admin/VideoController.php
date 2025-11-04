<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->paginate(10);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'youtube_url' => 'required|url'
        ]);

        Video::create($data);
        return redirect()->route('admin.videos.index')->with('success', 'Video added!');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'youtube_url' => 'required|url'
        ]);

        $video->update($data);
        return redirect()->route('admin.videos.index')->with('success', 'Video updated!');
    }

    public function destroy(Video $video)
    {
        $video->delete();
        return redirect()->back()->with('success', 'Video deleted!');
    }
}
