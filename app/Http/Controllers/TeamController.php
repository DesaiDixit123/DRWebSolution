<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::orderBy('order_index', 'asc')->orderBy('created_at', 'desc')->paginate(10);
        return view('Admin.Pages.Teams.index', compact('teams'));
    }

    public function create()
    {
        return view('Admin.Pages.Teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|boolean',
            'order_index' => 'nullable|integer',
            'social_links' => 'nullable|array',
            'social_links.*' => 'nullable|url',
        ]);

        $team = new Team();
        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->status = $request->status;
        $team->order_index = $request->order_index ?? 0;
        $team->social_links = $request->social_links;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/teams');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $team->image = 'storage/teams/' . $imageName;
        }

        $team->save();

        return redirect()->route('teams.index')->with('success', 'Team member added successfully.');
    }

    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('Admin.Pages.Teams.edit', compact('team'));
    }

    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|boolean',
            'order_index' => 'nullable|integer',
            'social_links' => 'nullable|array',
            'social_links.*' => 'nullable|url',
        ]);

        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->status = $request->status;
        $team->order_index = $request->order_index ?? $team->order_index;
        $team->social_links = $request->social_links;

        if ($request->hasFile('image')) {
            if (!empty($team->image) && file_exists(public_path($team->image))) {
                @unlink(public_path($team->image));
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/teams');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $team->image = 'storage/teams/' . $imageName;
        }

        $team->save();

        return redirect()->route('teams.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        if (!empty($team->image) && file_exists(public_path($team->image))) {
            @unlink(public_path($team->image));
        }
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Team member deleted successfully.');
    }

    public function frontendIndex()
    {
        $teamMembers = Team::where('status', true)->orderBy('order_index', 'asc')->get();
        return view('insights', compact('teamMembers'));
    }

    public function frontendShow($id)
    {
        $member = Team::findOrFail($id);
        $others = Team::where('status', true)->where('id', '!=', $id)->orderBy('order_index')->limit(3)->get();
        return view('team_show', compact('member', 'others'));
    }
}
