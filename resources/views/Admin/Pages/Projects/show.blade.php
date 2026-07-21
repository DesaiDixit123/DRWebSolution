@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Project Details: {{ $project->name }}</h4>
                            <div>
                                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning text-white"><i class="bx bx-edit"></i> Edit</a>
                                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Project Info -->
                            <div class="col-md-8">
                                <div class="card shadow-none border">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary mb-3">Information</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <th style="width: 150px;">Client:</th>
                                                <td>{{ $project->client ? $project->client->name : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Service:</th>
                                                <td>{{ $project->service ? $project->service->service_name : '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Status:</th>
                                                <td><span class="badge bg-secondary">{{ $project->status }}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Dates:</th>
                                                <td>
                                                    {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '?' }} 
                                                    to 
                                                    {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : '?' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Description:</th>
                                                <td>{{ $project->description }}</td>
                                            </tr>
                                            @if($project->file_path)
                                            <tr>
                                                <th>File:</th>
                                                <td><a href="{{ asset($project->file_path) }}" target="_blank">Download/View</a></td>
                                            </tr>
                                            @endif
                                            @if($project->notes)
                                            <tr>
                                                <th>Notes:</th>
                                                <td>{{ $project->notes }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Financials -->
                            <div class="col-md-4">
                                <div class="card shadow-none border">
                                    <div class="card-body">
                                        <h5 class="card-title text-success mb-3">Financial Overview</h5>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Total Budget:</span>
                                                <span class="fw-bold fs-5">₹{{ number_format($project->budget, 2) }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Total Received:</span>
                                                <span class="text-success">₹{{ number_format($project->received_amount, 2) }}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Pending Amount:</span>
                                                <span class="text-danger fw-bold">₹{{ number_format($project->pending_amount, 2) }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payments Section (Future Linkage) -->
                        <div class="mt-4">
                            <h5>Payments & History</h5>
                            <p class="text-muted">Payment history implementation pending (Phase 6).</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
