<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RunningText;
use Illuminate\Http\Request;

class RunningTextController extends Controller
{
    public function index()
    {
        $texts = RunningText::latest()->paginate(10);
        return view('admin.running_texts.index', compact('texts'));
    }

    public function store(Request $request)
    {
        $request->validate(['content' => 'required|string']);
        RunningText::create(['content' => $request->content]);
        return back()->with('success', 'Added!');
    }

    public function destroy(RunningText $runningText)
    {
        $runningText->delete();
        return back()->with('success', 'Deleted!');
    }
}
