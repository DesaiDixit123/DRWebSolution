@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid py-4">
        
        <!-- Header -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px; font-size: 32px; font-weight: bold;">
                            @if($client->client_photo)
                                <img src="{{ asset($client->client_photo) }}" class="rounded-circle w-100 h-100 object-fit-cover" alt="">
                            @else
                                {{ strtoupper(substr($client->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1">{{ $client->name }}</h2>
                            <div class="d-flex align-items-center gap-3 opacity-75">
                                <span><i class="bx bx-buildings"></i> {{ $client->company_name ?? 'No Company' }}</span>
                                <span><i class="bx bx-envelope"></i> {{ $client->email }}</span>
                                <span><i class="bx bx-phone"></i> {{ $client->phone }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-light text-primary fw-medium shadow-sm"><i class="bx bx-edit"></i> Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-pills mb-4 gap-2" id="clientTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-3 px-4 fw-medium" id="overview-tab" data-bs-toggle="pill" data-bs-target="#overview" type="button" role="tab" aria-selected="true">Overview</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-3 px-4 fw-medium" id="projects-tab" data-bs-toggle="pill" data-bs-target="#projects" type="button" role="tab" aria-selected="false">Projects ({{ $totalProjects }})</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-3 px-4 fw-medium" id="payments-tab" data-bs-toggle="pill" data-bs-target="#payments" type="button" role="tab" aria-selected="false">Payments</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-3 px-4 fw-medium" id="notes-tab" data-bs-toggle="pill" data-bs-target="#notes" type="button" role="tab" aria-selected="false">Notes</button>
            </li>
        </ul>

        <div class="tab-content" id="clientTabsContent">
            
            <!-- Overview Tab -->
            <div class="tab-pane fade show active" id="overview" role="tabpanel">
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2"><i class="bx bx-briefcase fs-4"></i></div>
                                    <h6 class="text-muted mb-0">Total Projects</h6>
                                </div>
                                <h3 class="fw-bold mb-0">{{ $totalProjects }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-2"><i class="bx bx-rupee fs-4"></i></div>
                                    <h6 class="text-muted mb-0">Total Revenue</h6>
                                </div>
                                <h3 class="fw-bold mb-0">₹{{ number_format($totalRevenue, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2"><i class="bx bx-time fs-4"></i></div>
                                    <h6 class="text-muted mb-0">Last Payment</h6>
                                </div>
                                <h4 class="fw-bold mb-0">{{ $lastPayment ? \Carbon\Carbon::parse($lastPayment)->format('d M, Y') : 'N/A' }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-2"><i class="bx bx-calendar fs-4"></i></div>
                                    <h6 class="text-muted mb-0">Client Since</h6>
                                </div>
                                <h4 class="fw-bold mb-0">{{ $client->created_at->format('M Y') }}</h4>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Address & More Info -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="fw-bold mb-0">Address Details</h6>
                            </div>
                            <div class="card-body p-4">
                                <p class="mb-1 text-muted">Address</p>
                                <p class="fw-medium">{{ $client->address ?? 'N/A' }}</p>
                                <div class="row mt-3">
                                    <div class="col-6">
                                        <p class="mb-1 text-muted">City</p>
                                        <p class="fw-medium">{{ $client->city ?? '-' }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1 text-muted">State</p>
                                        <p class="fw-medium">{{ $client->state ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects Tab -->
            <div class="tab-pane fade" id="projects" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <table class="table custom-table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="p-3">Project Name</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Budget</th>
                                    <th class="p-3">Start Date</th>
                                    <th class="p-3">End Date</th>
                                    <th class="p-3 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($client->projects as $project)
                                    <tr>
                                        <td class="p-3 fw-medium">{{ $project->project_name }}</td>
                                        <td class="p-3"><span class="badge bg-secondary">{{ $project->status }}</span></td>
                                        <td class="p-3">₹{{ number_format($project->budget, 2) }}</td>
                                        <td class="p-3">{{ $project->start_date }}</td>
                                        <td class="p-3">{{ $project->end_date }}</td>
                                        <td class="p-3 text-end">
                                            <a href="{{ route('project-history.show', $project->id) }}" class="btn btn-sm btn-light text-primary"><i class="bx bx-show"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="p-4 text-center text-muted">No projects found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Payments Tab -->
            <div class="tab-pane fade" id="payments" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                         <table class="table custom-table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="p-3">Project</th>
                                    <th class="p-3">Amount</th>
                                    <th class="p-3">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($client->projects as $project)
                                    @foreach($project->payments as $payment)
                                        <tr>
                                            <td class="p-3">{{ $project->project_name }}</td>
                                            <td class="p-3 text-success fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                                            <td class="p-3">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M, Y') }}</td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr><td colspan="3" class="p-4 text-center text-muted">No payments found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Notes Tab -->
            <div class="tab-pane fade" id="notes" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <form action="{{ route('clients.update', $client->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="name" value="{{ $client->name }}">
                            <input type="hidden" name="email" value="{{ $client->email }}">
                            <input type="hidden" name="phone" value="{{ $client->phone }}">
                            <input type="hidden" name="company_name" value="{{ $client->company_name }}">
                            <input type="hidden" name="status" value="{{ $client->status }}">
                            
                            <label class="form-label fw-bold">Client Notes</label>
                            <textarea class="form-control" name="notes" rows="6" placeholder="Add notes here...">{{ $client->notes }}</textarea>
                            <div class="mt-3 text-end">
                                <button type="submit" class="btn btn-primary">Update Notes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection