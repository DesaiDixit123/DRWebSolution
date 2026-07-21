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
}
