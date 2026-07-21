@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body card-breadcrumb">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Projects</h4>
                            <div class="page-title-right">
                                <a href="{{ route('projects.create') }}" class="btn btn-primary">Add New Project</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Filters -->
                         <form action="{{ route('projects.index') }}" method="GET" class="row g-3 mb-4">
                            <div class="col-md-3">
                                <select name="client_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Clients</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Statuses</option>
                                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Ongoing" {{ request('status') == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="On Hold" {{ request('status') == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                                    <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="Search projects..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>Project Name</th>
                                        <th>Client</th>
                                        <th>Service</th>
                                        <th>Dates</th>
                                        <th>Budget / Due</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($projects as $project)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $project->name }}</div>
                                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($project->description, 30) }}</small>
                                            </td>
                                            <td>{{ $project->client ? $project->client->name : 'N/A' }}</td>
                                            <td>{{ $project->service ? $project->service->service_name : '-' }}</td>
                                            <td>
                                                Start: {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '-' }}<br>
                                                End: {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : '-' }}
                                            </td>
                                            <td>
                                                <div>Budget: ₹{{ number_format($project->budget, 2) }}</div>
                                                <div class="text-danger small">Due: ₹{{ number_format($project->pending_amount, 2) }}</div>
                                            </td>
                                            <td>
                                                <span class="badge @if($project->status == 'Completed') bg-success 
                                                    @elseif($project->status == 'Ongoing') bg-info 
                                                    @elseif($project->status == 'Pending') bg-warning 
                                                    @elseif($project->status == 'On Hold') bg-secondary 
                                                    @else bg-dark @endif">
                                                    {{ $project->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-info text-white"><i class="bx bx-show"></i></a>
                                                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning text-white"><i class="bx bx-edit"></i></a>
                                                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No projects found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $projects->withQueryString()->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
