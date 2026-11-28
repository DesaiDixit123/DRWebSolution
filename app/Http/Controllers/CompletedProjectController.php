<?php

namespace App\Http\Controllers;

use App\Models\CompletedProject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Services;
use App\Models\Subservice;
use App\Models\Client;

class CompletedProjectController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        $services = Services::latest()->get();
        $subservices = Subservice::latest()->get();
        $clients = Client::latest()->get();
        return View('Admin.Completed_Projects.Add_Completed_Projects', compact('services', 'subservices', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:completedProjects,slug',
            'service_id'        => 'nullable|exists:services,id',
            'sub_service_id'    => 'nullable|exists:subservices,id',
            'client_id'         => 'nullable|exists:clients,id',
            'project_url'       => 'nullable|url',
            'github_url'        => 'nullable|url',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'video'             => 'nullable|mimetypes:video/mp4,video/mpeg,video/quicktime|max:20000',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'technologies'      => 'nullable|array',
            'technologies.*'    => 'string',
            'status'            => 'required|in:completed,ongoing,pending',
        ]);

        $slug = $request->slug ?? Str::slug($request->title);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('projects/images', 'public')
            : null;

        $videoPath = $request->hasFile('video')
            ? $request->file('video')->store('projects/videos', 'public')
            : null;

        CompletedProject::create([
            'title'             => $request->title,
            'slug'              => $slug,
            'service_id'        => $request->service_id,
            'sub_service_id'    => $request->sub_service_id,
            'client_id'         => $request->client_id,
            'project_url'       => $request->project_url,
            'github_url'        => $request->github_url,
            'image'             => $imagePath,
            'video'             => $videoPath,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'technologies'      => $request->technologies ?: [],
            'status'            => $request->status,
        ]);

        return redirect()->back()->with('success', 'Completed Project added successfully!');
    }

    public function show(CompletedProject $completedProject) {}
    public function edit(CompletedProject $completedProject) {}
    public function update(Request $request, CompletedProject $completedProject) {}
    public function destroy(CompletedProject $completedProject) {}

    public function frontendIndex()
    {
        $projects = CompletedProject::with('service')
            ->orderBy('id', 'asc')
            ->get();

        $categories = $projects
            ->map(fn ($p) => $p->service->service_name ?? 'Web Development')
            ->unique()
            ->values();

        return view('projects', compact('projects', 'categories'));
    }

    public function frontendShow($slug)
    {
        if (ctype_digit((string) $slug)) {
            $byId = CompletedProject::with(['service', 'client'])->findOrFail($slug);
            if (!empty($byId->slug)) {
                return redirect()->route('projects.show', $byId->slug, 301);
            }
            $project = $byId;
        } else {
            $project = CompletedProject::with(['service', 'client'])->where('slug', $slug)->firstOrFail();
        }

        $others = CompletedProject::with('service')
            ->where('id', '!=', $project->id)
            ->orderBy('id', 'asc')
            ->limit(3)
            ->get();

        return view('projects_show', compact('project', 'others'));
    }
}
