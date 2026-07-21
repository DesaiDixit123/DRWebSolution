@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Enquiry Details</h4>
                            <a href="{{ route('enquiries.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="card shadow-none border">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary mb-3">Message</h5>
                                        <div class="mb-3">
                                            <strong>From:</strong> {{ $enquiry->name }} <span class="text-muted">&lt;{{ $enquiry->email }}&gt;</span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Subject:</strong> {{ $enquiry->subject }}
                                        </div>
                                        <div class="mb-3">
                                            <strong>Date:</strong> {{ $enquiry->created_at->format('d M Y h:i A') }}
                                        </div>
                                        <hr>
                                        <div class="p-3 bg-light rounded">
                                            {!! nl2br(e($enquiry->message)) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card shadow-none border">
                                    <div class="card-body">
                                        <h5 class="card-title text-secondary mb-3">Actions</h5>

                                        <!-- Update Status -->
                                        <form action="{{ route('enquiries.update', $enquiry->id) }}" method="POST" class="mb-3">
                                            @csrf
                                            @method('PUT')
                                            <label class="form-label">Update Status</label>
                                            <div class="input-group">
                                                <select name="status" class="form-select">
                                                    <option value="pending" {{ $enquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="reviewed" {{ $enquiry->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                    <option value="replied" {{ $enquiry->status == 'replied' ? 'selected' : '' }}>Replied</option>
                                                    <option value="converted" {{ $enquiry->status == 'converted' ? 'selected' : '' }}>Converted</option>
                                                </select>
                                                <button class="btn btn-primary" type="submit">Update</button>
                                            </div>
                                        </form>

                                        <hr>

                                        <!-- Convert to Client -->
                                        @if($existingClient)
                                            <div class="alert alert-success">
                                                <i class="bx bx-check-circle"></i> Client already exists.
                                                <a href="{{ route('clients.show', $existingClient->id) }}" class="fw-bold">View Client</a>
                                            </div>
                                        @else
                                            <div class="d-grid">
                                                <a href="{{ route('clients.create', ['name' => $enquiry->name, 'email' => $enquiry->email]) }}" class="btn btn-success">
                                                    <i class="bx bx-user-plus"></i> Convert to Client
                                                </a>
                                                <small class="text-muted text-center mt-2">Create a new client profile from this enquiry.</small>
                                            </div>
                                        @endif
                                        
                                        <hr>
                                         <div class="d-grid">
                                            <a href="mailto:{{ $enquiry->email }}?subject=Re: {{ $enquiry->subject }}" class="btn btn-info text-white">
                                                <i class="bx bx-envelope"></i> Reply via Email
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
