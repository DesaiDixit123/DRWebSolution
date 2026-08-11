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
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          $services = Services::latest()->get();
          $subservices = Subservice::latest()->get();
          $clients = Client::latest()->get();
        return View('Admin.Completed_Projects.Add_Completed_Projects',compact('services','subservices','clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        // Validation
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

        // Slug generate if not provided
        $slug = $request->slug ?? Str::slug($request->title);

        // Upload image
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('projects/images', 'public')
            : null;

        // Upload video
        $videoPath = $request->hasFile('video')
            ? $request->file('video')->store('projects/videos', 'public')
            : null;

        // Create Project
        $project = CompletedProject::create([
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
            'technologies'      => $request->technologies ? json_encode($request->technologies) : null,
            'status'            => $request->status,
        ]);

        return redirect()->back()->with('success', 'Completed Project added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CompletedProject $completedProject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CompletedProject $completedProject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CompletedProject $completedProject)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CompletedProject $completedProject)
    {
        //
    }

    public function frontendIndex()
    {
        $dbProjects = \App\Models\Project::with(['service', 'client'])->latest()->get();
        $projects = collect();

        foreach ($dbProjects as $proj) {
            $projImg = $proj->file_path;
            if ($projImg && !str_starts_with($projImg, 'http://') && !str_starts_with($projImg, 'https://')) {
                $projImg = str_starts_with($projImg, 'storage/') ? asset($projImg) : asset('storage/' . $projImg);
            }

            $projects->push((object)[
                'id' => $proj->id,
                'title' => $proj->name,
                'tag' => $proj->service ? $proj->service->service_name : 'Digital Solution',
                'image' => $projImg ?? asset('images/services/default.jpg'),
                'description' => $proj->description ?? '',
            ]);
        }

        return view('projects', compact('projects'));
    }

    public function frontendShow($id)
    {
        $project = \App\Models\Project::with(['service', 'client'])->find($id);

        if (!$project) {
            abort(404);
        }

        $tech = [];
        if ($project->technologies) {
            $tech = explode(',', $project->technologies);
            $tech = array_map('trim', $tech);
        }
        if (empty($tech)) {
            $tech = ['Laravel', 'React', 'Tailwind CSS'];
        }

        $paragraphs = preg_split('/\n+/', trim($project->description ?? ''));
        $challenge = $paragraphs[0] ?? 'The client needed a scalable, high-performance solution to replace their legacy infrastructure and eliminate performance bottlenecks.';
        $solution = $paragraphs[1] ?? 'We built a modern web application leveraging cloud-native microservices, optimizing the query performance, and securing authentication workflows.';
        $outcome = $paragraphs[2] ?? 'An enterprise-grade system boasting sub-second page loads, 99.9% uptime, and significant reductions in maintenance overhead.';
        if (count($paragraphs) > 3) {
            $outcome = implode("\n\n", array_slice($paragraphs, 2));
        }

        $projectImg = $project->file_path;
        if ($projectImg) {
            if (!str_starts_with($projectImg, 'http://') && !str_starts_with($projectImg, 'https://')) {
                $projectImg = str_starts_with($projectImg, 'storage/') ? asset($projectImg) : asset('storage/' . $projectImg);
            }
        } else {
            $projectImg = asset('images/services/default.jpg');
        }

        $projectObj = (object)[
            'id' => $project->id,
            'title' => $project->name,
            'tag' => $project->service ? $project->service->service_name : 'Digital Solution',
            'image' => $projectImg,
            'client' => $project->client ? $project->client->name : 'Confidential Client',
            'duration' => '6 Months',
            'tech' => $tech,
            'short_description' => $project->description ?? 'A high-performance digital solution custom-tailored for our client.',
            'challenge' => $challenge,
            'solution' => $solution,
            'outcome' => $outcome,
        ];

        // Get other projects as suggestions
        $dbOthers = \App\Models\Project::where('id', '!=', $id)->latest()->take(3)->get();
        $others = collect();
        foreach ($dbOthers as $other) {
            $otherImg = $other->file_path;
            if ($otherImg && !str_starts_with($otherImg, 'http://') && !str_starts_with($otherImg, 'https://')) {
                $otherImg = str_starts_with($otherImg, 'storage/') ? asset($otherImg) : asset('storage/' . $otherImg);
            }
            $others->push([
                'id' => $other->id,
                'title' => $other->name,
                'tag' => $other->service ? $other->service->service_name : 'Digital Solution',
                'image' => $otherImg ?? asset('images/services/default.jpg'),
                'description' => $other->description ?? ''
            ]);
        }

        return view('projects_show', ['project' => $projectObj, 'others' => $others]);
    }
}
