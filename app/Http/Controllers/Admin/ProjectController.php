<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::ordered()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'required|string|max:500',
            'long_description' => 'nullable|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'tech_stack'       => 'nullable|string',
            'demo_url'         => 'nullable|url',
            'github_url'       => 'nullable|url',
            'category'         => 'required|in:web,mobile,desktop,other',
            'is_featured'      => 'boolean',
            'sort_order'       => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        if (!empty($validated['tech_stack'])) {
            $validated['tech_stack'] = array_filter(array_map('trim', explode(',', $validated['tech_stack'])));
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil ditambahkan!');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'required|string|max:500',
            'long_description' => 'nullable|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'tech_stack'       => 'nullable|string',
            'demo_url'         => 'nullable|url',
            'github_url'       => 'nullable|url',
            'category'         => 'required|in:web,mobile,desktop,other',
            'is_featured'      => 'boolean',
            'sort_order'       => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        if (!empty($validated['tech_stack'])) {
            $validated['tech_stack'] = array_filter(array_map('trim', explode(',', $validated['tech_stack'])));
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil diperbarui!');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dihapus!');
    }
}
