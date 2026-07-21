<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Services;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Home()
    {
        $services = Services::where('status', '1')->orderBy('order_index', 'asc')->get();
        
        // Fetch dynamic data for other sections
        $projects = \App\Models\Project::with(['client', 'service'])
            ->where('status', 'Completed')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
            
        $testimonials = \App\Models\Testimonial::where('status', '1')
            ->orderBy('order_index', 'asc')
            ->get();
            
        $clients = \App\Models\Client::where('status', '1')
            ->whereNotNull('client_photo')
            ->limit(10)
            ->get();
            
        // Stats
        $stats = [
            'projects_done' => \App\Models\Project::where('status', 'Completed')->count(),
            'happy_clients' => \App\Models\Client::count(),
            'experience' => 10, // Static for now or can be calculated
            'team_members' => \App\Models\Team::count(),
        ];

        return view('home', compact('services', 'projects', 'testimonials', 'clients', 'stats'));
    }

    public function index()
    {
        $services = Services::orderBy('order_index', 'asc')->orderBy('created_at', 'desc')->paginate(10);
        return view("Admin.Pages.Services.index", compact("services"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("Admin.Pages.Services.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug', // Auto-generated if empty
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'icon' => 'nullable|string|max:100', // e.g., bx bx-home
            'status' => 'required|in:1,0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);

        $service = new Services();
        $service->service_name = $request->service_name;
        $service->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->service_name);
        $service->description = $request->description;
        $service->price = $request->price;
        $service->icon = $request->icon;
        $service->status = $request->status;
        $service->seo_title = $request->seo_title;
        $service->seo_description = $request->seo_description;

        // Auto-increment order
        $maxOrder = Services::max('order_index');
        $service->order_index = $maxOrder ? $maxOrder + 1 : 0;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . "." . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/services');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $service->image = 'storage/services/' . $imageName;
        }

        $service->save();

        return redirect()->route('services.index')->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $service = Services::findOrFail($id);
        return view('Admin.Pages.Services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $services = Services::findOrFail($id); // keeping variable name $services to match view if needed, but confusing. Let's fix view too.
        // Actually, let's use singular $service
        $service = $services;
        return view('Admin.Pages.Services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $service = Services::findOrFail($id);

        $request->validate([
            'service_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $id,
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'icon' => 'nullable|string|max:100',
            'status' => 'required|in:1,0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);

        $service->service_name = $request->service_name;
        if ($request->filled('slug')) {
            $service->slug = Str::slug($request->slug);
        } else {
             // If slug is empty but name changed, maybe update slug? Better to keep existing unless explicitly changed or if it was empty.
             if (empty($service->slug)) {
                 $service->slug = Str::slug($request->service_name);
             }
        }
        
        $service->description = $request->description;
        $service->price = $request->price;
        $service->icon = $request->icon;
        $service->status = $request->status;
        $service->seo_title = $request->seo_title;
        $service->seo_description = $request->seo_description;

        if ($request->hasFile('image')) {
            // Delete old image
            if (!empty($service->image) && file_exists(public_path($service->image))) {
                @unlink(public_path($service->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/services');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $service->image = 'storage/services/' . $imageName;
        }

        $service->save();

        return redirect()->route('services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $service = Services::findOrFail($id);
        if (!empty($service->image) && file_exists(public_path($service->image))) {
            @unlink(public_path($service->image));
        }
        $service->delete();
        
        return redirect()->route('services.index')->with('success', 'Service deleted successfully');
    }

    public function toggleStatus($id)
    {
        $service = Services::findOrFail($id);
        $service->status = $service->status == 1 ? 0 : 1;
        $service->save();

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function serviceFrontend()
    {
        $services = Services::where('status', '1')->orderBy('order_index', 'asc')->get();
        return view('services', compact('services'));
    }

    public function frontendShow($id)
    {
        $service = Services::where('status', '1')->findOrFail($id);
        $relatedServices = Services::where('status', '1')->where('id', '!=', $id)->limit(5)->get();
        return view('service-details', compact('service', 'relatedServices'));
    }
}
