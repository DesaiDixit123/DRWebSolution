@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Edit Project: {{ $project->name }}</h4>

                        <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                            @csrf
                            @method('PUT')

                            <!-- Client -->
                            <div class="col-md-6">
                                <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                <select name="client_id" id="client_id" class="form-select" required>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ $project->client_id == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Service -->
                            <div class="col-md-6">
                                <label for="service_id" class="form-label">Service</label>
                                <select name="service_id" id="service_id" class="form-select">
                                    <option value="">-- Select Service --</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ $project->service_id == $service->id ? 'selected' : '' }}>
                                            {{ $service->service_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Project Name -->
                            <div class="col-md-12">
                                <label for="name" class="form-label">Project Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ $project->name }}" required>
                            </div>

                            <!-- Description -->
                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="3" class="form-control">{{ $project->description }}</textarea>
                            </div>

                            <!-- Dates -->
                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $project->start_date }}">
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $project->end_date }}">
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select" required>
                                    @foreach(['Pending', 'Ongoing', 'Completed', 'On Hold', 'Cancelled'] as $status)
                                        <option value="{{ $status }}" {{ $project->status == $status ? 'selected' : '' }}>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Budget -->
                            <div class="col-md-6">
                                <label for="budget" class="form-label">Budget</label>
                                <input type="number" step="0.01" name="budget" id="budget" class="form-control" value="{{ $project->budget }}">
                            </div>

                            <!-- File Upload -->
                            <div class="col-md-6">
                                <label for="file_path" class="form-label">Project File/Attachment</label>
                                @if($project->file_path)
                                    <div class="mb-2">
                                        <a href="{{ asset($project->file_path) }}" target="_blank" class="badge bg-info text-decoration-none">View Current File</a>
                                    </div>
                                @endif
                                <input type="file" name="file_path" id="file_path" class="form-control">
                            </div>

                            <!-- Notes -->
                            <div class="col-md-12">
                                <label for="notes" class="form-label">Internal Notes</label>
                                <textarea name="notes" id="notes" rows="2" class="form-control">{{ $project->notes }}</textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-4">Update Project</button>
                                <a href="{{ route('projects.index') }}" class="btn btn-light border px-4">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
