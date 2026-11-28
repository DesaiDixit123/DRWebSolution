<?php

namespace App\Http\Controllers;

use App\Models\Services;
use App\Models\Subservice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SubserviceController extends Controller
{
    public function index()
    {
        $subservices = Subservice::with('service')
            ->orderBy('order_index', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('Admin.Pages.SubServices.index', compact('subservices'));
    }

    public function create()
    {
        $services = Services::where('status', '1')->orderBy('service_name', 'asc')->get();
        return view('Admin.Pages.SubServices.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'subservice_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:subservices,slug',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:1,0',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);

        $subservice = new Subservice();
        $subservice->service_id = $request->service_id;
        $subservice->subservice_name = $request->subservice_name;
        $subservice->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->subservice_name);
        $subservice->description = $request->description;
        $subservice->price = $request->price;
        $subservice->status = $request->status;
        $subservice->seo_title = $request->seo_title;
        $subservice->seo_description = $request->seo_description;

        // Auto-increment order
        $maxOrder = Subservice::where('service_id', $request->service_id)->max('order_index');
        $subservice->order_index = $maxOrder ? $maxOrder + 1 : 0;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/subservices');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $subservice->image = 'storage/subservices/' . $imageName;
        }

        $subservice->save();

        return redirect()->route('subservices.index')->with('success', 'Subservice added successfully');
    }

    public function show($id)
    {
        $subservice = Subservice::with('service')->findOrFail($id);
        return view('Admin.Pages.SubServices.show', compact('subservice'));
    }

    public function edit($id)
    {
        $subservice = Subservice::findOrFail($id);
        $services = Services::where('status', '1')->orderBy('service_name', 'asc')->get();
        return view('Admin.Pages.SubServices.edit', compact('subservice', 'services'));
    }

    public function update(Request $request, $id)
    {
        $subservice = Subservice::findOrFail($id);

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'subservice_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:subservices,slug,' . $id,
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:1,0',
            'image' => 'nullable|image|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);

        $subservice->service_id = $request->service_id;
        $subservice->subservice_name = $request->subservice_name;
        
        if ($request->filled('slug')) {
            $subservice->slug = Str::slug($request->slug);
        } else {
             if (empty($subservice->slug)) {
                 $subservice->slug = Str::slug($request->subservice_name);
             }
        }

        $subservice->description = $request->description;
        $subservice->price = $request->price;
        $subservice->status = $request->status;
        $subservice->seo_title = $request->seo_title;
        $subservice->seo_description = $request->seo_description;

        if ($request->hasFile('image')) {
            if (!empty($subservice->image) && file_exists(public_path($subservice->image))) {
                @unlink(public_path($subservice->image));
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/subservices');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $subservice->image = 'storage/subservices/' . $imageName;
        }

        $subservice->save();

        return redirect()->route('subservices.index')->with('success', 'Subservice updated successfully');
    }

    public function destroy($id)
    {
        $subservice = Subservice::findOrFail($id);
        if (!empty($subservice->image) && file_exists(public_path($subservice->image))) {
            @unlink(public_path($subservice->image));
        }
        $subservice->delete();
        return redirect()->route('subservices.index')->with('success', 'Subservice deleted successfully');
    }

    public function toggleStatus($id)
    {
        $subservice = Subservice::findOrFail($id);
        $subservice->status = $subservice->status == 1 ? 0 : 1;
        $subservice->save();

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function subServicesFrontend($slug)
    {
        if (ctype_digit((string) $slug)) {
            $byId = Subservice::with('service')->findOrFail($slug);
            if (!empty($byId->slug)) {
                return redirect()->route('SubServicesFront.show', $byId->slug, 301);
            }
            $subservices = $byId;
        } else {
            $subservices = Subservice::with('service')->where('slug', $slug)->firstOrFail();
        }
        $siblingSubservices = Subservice::where('service_id', $subservices->service_id)
            ->where('id', '!=', $subservices->id)
            ->where('status', '1')
            ->orderBy('id', 'asc')
            ->get();

        // 1. Direct sub_service_id match
        $projects = \App\Models\CompletedProject::with('service')
            ->where('sub_service_id', $subservices->id)
            ->orderBy('id', 'asc')
            ->get();

        // 2. Smart tech / keyword match based on sub-service name
        if ($projects->isEmpty()) {
            $subName = strtolower($subservices->subservice_name ?? '');
            $all = \App\Models\CompletedProject::with('service')->orderBy('id', 'asc')->get();

            $matched = $all->filter(function ($proj) use ($subName) {
                $haystack = strtolower(
                    ($proj->title ?? '') . ' ' .
                    ($proj->short_description ?? '') . ' ' .
                    strip_tags($proj->description ?? '') . ' ' .
                    implode(' ', is_array($proj->technologies) ? $proj->technologies : [])
                );

                if (str_contains($subName, 'multi-app')) {
                    return is_array($proj->apps_data) && count($proj->apps_data) > 1;
                }
                if (str_contains($subName, 'flutter') || str_contains($subName, 'play store')) {
                    return str_contains($haystack, 'flutter') || (is_array($proj->apps_data) && count($proj->apps_data) > 0);
                }
                if (str_contains($subName, 'django') || str_contains($subName, 'python')) {
                    return str_contains($haystack, 'django') || str_contains($haystack, 'python');
                }
                if (str_contains($subName, 'mern') || str_contains($subName, 'react')) {
                    return str_contains($haystack, 'react') || str_contains($haystack, 'mern') || str_contains($haystack, 'node');
                }
                if (str_contains($subName, 'laravel') || str_contains($subName, 'php')) {
                    return str_contains($haystack, 'laravel') || str_contains($haystack, 'php');
                }
                if (str_contains($subName, 'hrms') || str_contains($subName, 'workforce')) {
                    return str_contains($haystack, 'hrms') || str_contains($haystack, 'worknest');
                }
                if (str_contains($subName, 'ecommerce') || str_contains($subName, 'storefront') || str_contains($subName, 'marketplace') || str_contains($subName, 'cart')) {
                    return str_contains($haystack, 'ecommerce') || str_contains($haystack, 'book') || str_contains($haystack, 'shop') || str_contains($haystack, 'store');
                }
                if (str_contains($subName, 'crm') || str_contains($subName, 'erp')) {
                    return str_contains($haystack, 'policy') || str_contains($haystack, 'worknest') || str_contains($haystack, 'bambam');
                }

                return false;
            })->values();

            if ($matched->isNotEmpty()) {
                $projects = $matched;
            } else {
                // 3. Fallback to parent service's projects
                $projects = $all->where('service_id', $subservices->service_id)->values();
                if ($projects->isEmpty()) {
                    $projects = $all->take(6)->values();
                }
            }
        }

        return view('sub-services-details', compact('subservices', 'siblingSubservices', 'projects'));
    }
}
