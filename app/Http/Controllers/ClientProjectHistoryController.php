<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientProjectHistory;
use App\Models\Client;

class ClientProjectHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ClientProjectHistory::with(['client', 'technology'])
            ->withFinancials(); // adds payments_sum_amount

        if ($request->status)
            $query->where('status', $request->status);
        if ($request->client_id)
            $query->where('client_id', $request->client_id);
        if ($request->search)
            $query->where('project_name', 'like', '%' . $request->search . '%');

        $projects = $query->orderByDesc('id')->paginate(10);

        return view('Admin.Client_Project_History.Client_Project_History_List', compact('projects'));
    }


    public function create()
    {
        $clients = Client::all();
        return view('Admin.Client_Project_History.Add_Client_Project_History', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'project_name' => 'required|string|max:255',
            'project_description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:Pending,Ongoing,Completed,On Hold',
            'budget' => 'nullable|numeric|min:0',
            'amount_received' => 'nullable|numeric|min:0|max:' . $request->budget,
            'assigned_team' => 'nullable|string|max:255',
            'technologies_used' => 'nullable|string|max:255',
            'feedback' => 'nullable|string',
        ]);

        ClientProjectHistory::create($request->all());

        return redirect()->route('project-history.index')->with('success', 'Project added successfully');
    }


    public function edit($id)
    {
        $project = ClientProjectHistory::findOrFail($id);
        $clients = Client::all();
        return view('Admin.Client_Project_History.edit', compact('project', 'clients'));
    }
    public function show($id)
    {
        $project = ClientProjectHistory::with('payments', 'client')->findOrFail($id);
        $clients = Client::all();

        // Calculate pending amount dynamically
        $totalPaid = $project->payments->sum('amount');
        $pendingAmount = max($project->budget - $totalPaid, 0); // negative avoid

        return view('Admin.Client_Project_History.show', compact('project', 'clients', 'pendingAmount'));
    }


    public function update(Request $request, $id)
    {
        $project = ClientProjectHistory::findOrFail($id);
        $project->update($request->all());

        return redirect()->route('project-history.index')->with('success', 'Project updated successfully');
    }

    public function destroy($id)
    {
        ClientProjectHistory::findOrFail($id)->delete();
        return back()->with('success', 'Project deleted successfully');
    }
}
