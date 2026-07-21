@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Add New Project</h4>

                        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 needs-validation" novalidate>
                            @csrf

                            <!-- Client -->
                            <div class="col-md-6">
                                <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                <select name="client_id" id="client_id" class="form-select" required>
                                    <option value="">-- Select Client --</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->company_name ?? 'N/A' }})</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a client.</div>
                            </div>

                            <!-- Service -->
                            <div class="col-md-6">
                                <label for="service_id" class="form-label">Service</label>
                                <select name="service_id" id="service_id" class="form-select">
                                    <option value="">-- Select Service --</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Project Name -->
                            <div class="col-md-12">
                                <label for="name" class="form-label">Project Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" required placeholder="e.g. E-commerce Website Redesign">
                                <div class="invalid-feedback">Please enter a project name.</div>
                            </div>

                            <!-- Description -->
                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="3" class="form-control"></textarea>
                            </div>

                            <!-- Dates -->
                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control">
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Ongoing" selected>Ongoing</option>
                                    <option value="On Hold">On Hold</option>
                                    <option value="Completed">Completed</option>
                                    <option value="Cancelled">Cancelled</option>
                                </select>
                            </div>

                            <!-- Budget -->
                            <div class="col-md-6">
                                <label for="budget" class="form-label">Budget</label>
                                <input type="number" step="0.01" name="budget" id="budget" class="form-control" placeholder="0.00">
                            </div>

                            <!-- File Upload -->
                            <div class="col-md-6">
                                <label for="file_path" class="form-label">Project File/Attachment</label>
                                <input type="file" name="file_path" id="file_path" class="form-control">
                            </div>

                            <!-- Notes -->
                            <div class="col-md-12">
                                <label for="notes" class="form-label">Internal Notes</label>
                                <textarea name="notes" id="notes" rows="2" class="form-control"></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-4">Create Project</button>
                                <a href="{{ route('projects.index') }}" class="btn btn-light border px-4">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
