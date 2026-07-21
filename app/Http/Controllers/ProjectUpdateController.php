<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientProjectHistory;
class ProjectUpdateController extends Controller
{
    // ProjectUpdateController.php
    public function store(Request $request, ClientProjectHistory $project)
    {
        $request->validate([
            'status' => 'required|in:Pending,Ongoing,Completed,On Hold',
            'progress_percent' => 'required|integer|min:0|max:100',
            'expected_end_date' => 'nullable|date|after_or_equal:today',
            'comment' => 'nullable|string'
        ]);

        $project->updates()->create($request->only('status', 'progress_percent', 'expected_end_date', 'comment'));

        // keep master status in sync
        $project->update(['status' => $request->status]);

        return back()->with('success', 'Progress updated.');
    }

}
