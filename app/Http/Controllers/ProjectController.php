<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['client', 'service']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(10);
        $clients = Client::orderBy('name')->get();

        return view('Admin.Pages.Projects.index', compact('projects', 'clients'));
    }

    public function create()
    {
        $clients = Client::where('status', '1')->orderBy('name')->get();
        $services = Services::where('status', '1')->orderBy('service_name')->get();
        return view('Admin.Pages.Projects.create', compact('clients', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'service_id' => 'nullable|exists:services,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Pending,Ongoing,Completed,On Hold,Cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'file_path' => 'nullable|file|max:10240', // 10MB
            'notes' => 'nullable|string',
        ]);

        $project = new Project();
        $project->client_id = $request->client_id;
        $project->service_id = $request->service_id;
        $project->name = $request->name;
        $project->description = $request->description;
        $project->status = $request->status;
        $project->start_date = $request->start_date;
        $project->end_date = $request->end_date;
        $project->budget = $request->budget;
        $project->notes = $request->notes;
        $project->created_by = auth()->guard('admin')->id();

        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('storage/projects');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $fileName);
            $project->file_path = 'storage/projects/' . $fileName;
        }

        $project->save();

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show($id)
    {
        $project = Project::with(['client', 'service', 'payments'])->findOrFail($id);
        return view('Admin.Pages.Projects.show', compact('project'));
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $clients = Client::where('status', '1')->orderBy('name')->get();
        $services = Services::where('status', '1')->orderBy('service_name')->get();
        return view('Admin.Pages.Projects.edit', compact('project', 'clients', 'services'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'service_id' => 'nullable|exists:services,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Pending,Ongoing,Completed,On Hold,Cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'file_path' => 'nullable|file|max:10240',
            'notes' => 'nullable|string',
        ]);

        $project->client_id = $request->client_id;
        $project->service_id = $request->service_id;
        $project->name = $request->name;
        $project->description = $request->description;
        $project->status = $request->status;
        $project->start_date = $request->start_date;
        $project->end_date = $request->end_date;
        $project->budget = $request->budget;
        $project->notes = $request->notes;
        $project->updated_by = auth()->guard('admin')->id();

        if ($request->hasFile('file_path')) {
            if (!empty($project->file_path) && file_exists(public_path($project->file_path))) {
                @unlink(public_path($project->file_path));
            }
            $file = $request->file('file_path');
            $fileName = time() . '_' . $file->getClientOriginalName();
             $destinationPath = public_path('storage/projects');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $fileName);
            $project->file_path = 'storage/projects/' . $fileName;
        }

        $project->save();

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        if (!empty($project->file_path) && file_exists(public_path($project->file_path))) {
            @unlink(public_path($project->file_path));
        }
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
