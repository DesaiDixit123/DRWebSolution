@extends('Admin.layouts.app')

@section('contentAdmin')
    <style>
        .custom-project-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            background: #fff;
            box-shadow: 0 6px 20px rgba(25, 35, 50, 0.05);
            border-radius: 12px;
            overflow: hidden;
        }
        .custom-project-table thead th {
            background: #f8fafc;
            color: #44566c;
            font-weight: 600;
            font-size: 14px;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(200, 210, 220, 0.6);
            text-align: left;
        }
        .custom-project-table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
            font-size: 14px;
            color: #3b4754;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
            max-width: 180px;
        }
        .custom-progress {
            background: #eef2f6;
            border-radius: 10px;
            height: 8px;
            width: 120px;
            overflow: hidden;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
        }
        .custom-progress .bar {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #06b6d4);
            width: 0%;
            transition: width 600ms ease;
        }
        .small-muted { color: #6b7280; font-size: 13px; }
        .table-action-btns a, .table-action-btns button {
            display: inline-block;
            margin-right: 6px;
            padding: 6px 8px;
            border-radius: 6px;
            font-size: 13px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-view { background: #06b6d4; color: #fff; }
        .btn-edit { background: #5b21b6; color: #fff; }
        .btn-del { background: #ef4444; color: #fff; }
        .table-responsive-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 8px;
        }
        @media (max-width:768px) {
            .custom-project-table thead { display: none; }
            .custom-project-table tbody td {
                display: block;
                width: 100%;
                white-space: normal;
                max-width: none;
                padding: 10px 12px;
                border-bottom: 1px solid rgba(230, 235, 240, 0.7);
            }
            .custom-project-table tbody tr { margin-bottom: 10px; display: block; }
        }
    </style>

    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body card-breadcrumb">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Project History</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active">All Project Histories</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project History Table -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex justify-content-between align-items-center">
                            <h4>All Project History List</h4>
                            <a href="{{ route('project-history.create') }}" class="btn btn-primary">+ Add New Project</a>
                        </div>

                        <!-- Search + Filter -->
                        <form method="GET" action="{{ route('project-history.index') }}" class="row g-2 mb-3">
                            <div class="col-md-4">
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by Project Name">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Ongoing" {{ request('status') == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="On Hold" {{ request('status') == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="client_id" class="form-select">
                                    <option value="">All Clients</option>
                                    @foreach(\App\Models\Client::all() as $client)
                                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success">Filter</button>
                            </div>
                        </form>

                        <!-- Table Wrapper -->
                        <div class="table-responsive-wrapper">
                            <table class="table table-striped table-hover align-middle custom-project-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th style="white-space: nowrap;">Client Name</th>
                                        <th style="white-space: nowrap;">Project Name</th>
                                        <th>Status</th>
                                        <th style="white-space: nowrap;">Start Date</th>
                                        <th style="white-space: nowrap;">End Date</th>
                                        <th>Budget</th>
                                        <th style="white-space: nowrap;">Amount Received</th>
                                        <th>Pending</th>
                                        <th>Progress</th>
                                        <th>Technologies</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($projects as $index => $project)
                                        <tr>
                                            <td>{{ $projects->firstItem() + $index }}</td>
                                            <td>{{ $project->client?->name ?? 'N/A' }}</td>
                                            <td>{{ $project->project_name }}</td>
                                            <td>
                                                @php $status = $project->status; @endphp
                                                <span class="badge 
                                                    @if($status == 'Completed') bg-success 
                                                    @elseif($status == 'Ongoing') bg-primary 
                                                    @elseif($status == 'Pending') bg-warning 
                                                    @else bg-secondary @endif">
                                                    {{ $status }}
                                                </span>
                                            </td>
                                            <td>{{ $project->start_date }}</td>
                                            <td>{{ $project->end_date }}</td>
                                            <td>₹{{ number_format($project->budget, 2) }}</td>
                                            <td>₹{{ number_format($project->amount_received, 2) }}</td>
                                            <td>₹{{ number_format(($project->budget - $project->amount_received), 2) }}</td>
                                            <td style="white-space: nowrap;">
                                                <div class="custom-progress">
                                                    <div class="bar" style="width: {{ $project->progress_percent ?? 0 }}%;"></div>
                                                </div>
                                                <small class="small-muted">{{ $project->progress_percent ?? 0 }}%</small>
                                            </td>
                                            <td>{{ $project->technologies_used }}</td>
                                            <td class="table-action-btns">
                                                <a href="{{ route('project-history.show', $project->id) }}" class="btn-view">View</a>
                                                <a href="{{ route('project-history.edit',$project->id ) }}"  class="btn-edit">Edit</a>
                                                <form action="{{ route('project-history.destroy', $project->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-del">Del</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-danger">🚫 No Project History Found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $projects->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
