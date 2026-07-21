@extends('Admin.layouts.app')

@section('contentAdmin')

<div class="main-content">
    <div class="content-wraper-area">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body card-breadcrumb">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">Add New Project History</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title">
                                <h4>Add a new project for client</h4>
                            </div>

                            <form class="row g-3 needs-validation" 
                                  method="POST" 
                                  action="{{ route('project-history.store') }}" 
                                  novalidate>
                                @csrf

                                <!-- Client Select -->
                                <div class="col-md-6">
                                    <label for="client_id" class="form-label">Select Client <span class="text-danger">*</span></label>
                                    <select class="form-select" id="client_id" name="client_id" required>
                                        <option value="">-- Select Client --</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select client.</div>
                                </div>

                                <!-- Project Name -->
                                <div class="col-md-6">
                                    <label for="project_name" class="form-label">Project Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="project_name" name="project_name" required>
                                    <div class="invalid-feedback">Please enter project name.</div>
                                </div>

                                <!-- Project Description -->
                                <div class="col-md-12">
                                    <label for="project_description" class="form-label">Project Description</label>
                                    <textarea class="form-control" id="project_description" name="project_description" rows="3"></textarea>
                                </div>

                                <!-- Start Date -->
                                <div class="col-md-4">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date">
                                </div>

                                <!-- End Date -->
                                <div class="col-md-4">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date">
                                </div>

                                <!-- Status -->
                                <div class="col-md-4">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="Pending">Pending</option>
                                        <option value="Ongoing">Ongoing</option>
                                        <option value="Completed">Completed</option>
                                        <option value="On Hold">On Hold</option>
                                    </select>
                                    <div class="invalid-feedback">Please select status.</div>
                                </div>

                                <!-- Budget -->
                                <div class="col-md-4">
                                    <label for="budget" class="form-label">Budget</label>
                                    <input type="number" step="0.01" class="form-control" id="budget" name="budget">
                                </div>

                                <!-- Amount Received -->
                                <div class="col-md-4">
                                    <label for="amount_received" class="form-label">Amount Received</label>
                                    <input type="number" step="0.01" class="form-control" id="amount_received" name="amount_received">
                                </div>

                                <!-- Assigned Team -->
                                <div class="col-md-4">
                                    <label for="assigned_team" class="form-label">Assigned Team / Developer</label>
                                    <input type="text" class="form-control" id="assigned_team" name="assigned_team">
                                </div>

                                <!-- Technologies Used -->
                                <div class="col-md-6">
                                    <label for="technologies_used" class="form-label">Technologies Used</label>
                                    <input type="text" class="form-control" id="technologies_used" name="technologies_used" placeholder="e.g. Laravel, React, MySQL">
                                </div>

                                <!-- Feedback -->
                                <div class="col-md-6">
                                    <label for="feedback" class="form-label">Client Feedback</label>
                                    <textarea class="form-control" id="feedback" name="feedback" rows="2"></textarea>
                                </div>

                                <!-- Submit -->
                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Add Project History</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
