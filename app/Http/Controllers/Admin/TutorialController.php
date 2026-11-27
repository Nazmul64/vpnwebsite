<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tutorial;

class TutorialController extends Controller
{
    public function index()
    {
        $tutorials = Tutorial::orderBy('step_order', 'asc')->get();
        return view('admin.tutorials.index', compact('tutorials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'video_url' => 'nullable|url',
            'thumbnail_url' => 'nullable|url',
            'step_order' => 'required|numeric',
        ]);

        Tutorial::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'video_url' => $request->input('video_url'),
            'thumbnail_url' => $request->input('thumbnail_url'),
            'step_order' => (int) $request->input('step_order', 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.tutorials.index')
            ->with('success', 'Tutorial step created successfully.');
    }

    public function update(Request $request, Tutorial $tutorial)
    {
        $tutorial->update($request->all());
        return redirect()->route('admin.tutorials.index')
            ->with('success', 'Tutorial updated successfully.');
    }

    public function destroy(Tutorial $tutorial)
    {
        $tutorial->delete();
        return redirect()->route('admin.tutorials.index')
            ->with('success', 'Tutorial deleted successfully.');
    }
}
