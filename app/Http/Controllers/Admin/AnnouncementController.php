<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
            'type' => 'required|string',
            'media' => 'nullable|file|mimes:jpg,png,mp4|max:20480'
        ]);

        if ($request->hasFile('media')) {
            $data['media_path'] = $request->file('media')->store('uploads/announcements', 'public');
        }

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement created successfully!');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'nullable|string',
            'type' => 'required|string',
            'media' => 'nullable|file|mimes:jpg,png,mp4|max:20480'
        ]);

        if ($request->hasFile('media')) {
            if ($announcement->media_path) {
                Storage::disk('public')->delete($announcement->media_path);
            }
            $data['media_path'] = $request->file('media')->store('uploads/announcements', 'public');
        }

        $announcement->update($data);
        return redirect()->route('admin.announcements.index')->with('success', 'Updated successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->media_path) {
            Storage::disk('public')->delete($announcement->media_path);
        }
        $announcement->delete();
        return redirect()->back()->with('success', 'Deleted successfully!');
    }
}
