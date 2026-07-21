<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // Client List with Pagination + Search + Filter
    // Client List with Pagination + Search + Filter
    public function index(Request $request)
    {
        $query = Client::query()->withCount('projects');
        
        // Eager load projects to sum payments manually or use subquery
        // For simplicity, we can load projects and their payments sum
        // But doing it in query is better. 
        // Let's use withSum if available or just get clients and calculate in view or use a closure.
        
        // Better:
        $query->with(['projects' => function($q) {
            $q->withSum('payments', 'amount');
        }]);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%$search%")
                    ->orWhere('company_name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%")
                    ->orWhere('phone', 'LIKE', "%$search%");
            });
        }

        if ($request->has('status') && $request->status !== null) {
             $query->where('status', $request->status);
        }

        $clients = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('Admin.Clients.ClientList', compact('clients'));
    }

    // Show Create Form
    public function create()
    {
        return view('Admin.Clients.AddClient');
    }

    // Add Client
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|digits:10',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:0,1',
            'client_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes' => 'nullable|string',
        ]);

        $client = new Client();
        $client->name = $request->name;
        $client->company_name = $request->company_name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->address = $request->address;
        $client->status = $request->status;
        $client->notes = $request->notes;
        $client->created_by = auth()->id();

        if ($request->hasFile('client_photo')) {
            $image = $request->file('client_photo');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/clients');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $client->client_photo = 'storage/clients/' . $imageName;
        }

        $client->save();

        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }


    // Show Client with Relations (Projects, Invoices, Contacts)
    public function show($id)
    {
        $client = Client::with(['projects.payments', 'projects.updates'])->findOrFail($id);
        
        // Calculate totals for overview
        $totalProjects = $client->projects->count();
        $totalRevenue = $client->projects->sum(function($project) {
            return $project->payments->sum('amount');
        });
        
        $lastPayment = \App\Models\ProjectPayment::whereIn('project_id', $client->projects->pluck('id'))
                        ->max('payment_date');

        return view('Admin.Clients.ClientView', compact('client', 'totalProjects', 'totalRevenue', 'lastPayment'));
    }

    // Show Edit Form
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('Admin.Clients.ClientEdit', compact('client'));
    }

    // Update Client
    // Update Client
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'required|digits:10',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:0,1',
            'notes' => 'nullable|string',
        ]);

        $client->name = $request->name;
        $client->company_name = $request->company_name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->address = $request->address;
        $client->status = $request->status;
        $client->notes = $request->notes;
        $client->updated_by = auth()->id();

        if ($request->hasFile('client_photo')) {
            $image = $request->file('client_photo');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/clients');
             if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $client->client_photo = 'storage/clients/' . $imageName;
        }

        $client->save();

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    // Soft Delete
    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }

    // Restore Deleted Client
    public function restore($id)
    {
        $client = Client::withTrashed()->findOrFail($id);
        $client->restore();

        return redirect()->route('clients.index')->with('success', 'Client restored successfully.');
    }

    // Toggle Status
    public function toggleStatus($id)
    {
        $client = Client::findOrFail($id);
        $client->status = $client->status ? 0 : 1;
        $client->save();

        return redirect()->route('clients.index')->with('success', 'Client status updated.');
    }
}
