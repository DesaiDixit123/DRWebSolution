<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('order_index', 'asc')->orderBy('created_at', 'desc')->paginate(10);
        return view('Admin.Pages.Testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('Admin.Pages.Testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|boolean',
            'order_index' => 'nullable|integer',
        ]);

        $testimonial = new Testimonial();
        $testimonial->name = $request->name;
        $testimonial->designation = $request->designation;
        $testimonial->review = $request->review;
        $testimonial->rating = $request->rating;
        $testimonial->status = $request->status;
        $testimonial->order_index = $request->order_index ?? 0;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/testimonials');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $testimonial->image = 'storage/testimonials/' . $imageName;
        }

        $testimonial->save();

        return redirect()->route('testimonials.index')->with('success', 'Testimonial created successfully.');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('Admin.Pages.Testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|boolean',
            'order_index' => 'nullable|integer',
        ]);

        $testimonial->name = $request->name;
        $testimonial->designation = $request->designation;
        $testimonial->review = $request->review;
        $testimonial->rating = $request->rating;
        $testimonial->status = $request->status;
        $testimonial->order_index = $request->order_index ?? $testimonial->order_index;

        if ($request->hasFile('image')) {
            if (!empty($testimonial->image) && file_exists(public_path($testimonial->image))) {
                @unlink(public_path($testimonial->image));
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/testimonials');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $testimonial->image = 'storage/testimonials/' . $imageName;
        }

        $testimonial->save();

        return redirect()->route('testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        if (!empty($testimonial->image) && file_exists(public_path($testimonial->image))) {
            @unlink(public_path($testimonial->image));
        }
        $testimonial->delete();
        return redirect()->route('testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
