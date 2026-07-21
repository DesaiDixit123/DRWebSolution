<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Technology;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::all();
        return view('technologies.index', compact('technologies'));
     
    }
    public function create()
    {
        $technologies = Technology::all();
        return view('Admin.Client_Project_History.Add_Technology', compact('technologies'));
     
    }

    // Store new technology
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:technologies,name|max:255'
        ]);

        Technology::create([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Technology added successfully.');
      
    }
}
