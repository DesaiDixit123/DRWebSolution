@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid py-4">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" class="text-decoration-none">Clients</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Client: {{ $client->name }}</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom p-4 rounded-top-4">
                <h4 class="mb-0 fw-bold">Edit Client Details</h4>
                <p class="text-muted mb-0 small mt-1">Update the client information below.</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data" id="editClientForm" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        <!-- Row 1: Name & Company -->
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-medium">Client Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" value="{{ old('name', $client->name) }}" placeholder="Enter Full Name" required>
                            <div class="invalid-feedback">Please enter client name.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="company_name" class="form-label fw-medium">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="company_name" name="company_name" value="{{ old('company_name', $client->company_name) }}" placeholder="Enter Company Name" required>
                            <div class="invalid-feedback">Please enter company name.</div>
                        </div>

                        <!-- Row 2: Email & Phone -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-lg fs-6" id="email" name="email" value="{{ old('email', $client->email) }}" placeholder="example@company.com" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="phone" name="phone" value="{{ old('phone', $client->phone) }}" placeholder="9876543210" required pattern="[0-9]{10,12}" maxlength="12">
                            <div class="invalid-feedback">Please enter a valid phone number.</div>
                        </div>

                        <!-- Row 3: Address -->
                        <div class="col-12">
                            <label for="address" class="form-label fw-medium">Address</label>
                            <textarea class="form-control form-control-lg fs-6" id="address" name="address" rows="3" placeholder="Enter full address...">{{ old('address', $client->address) }}</textarea>
                        </div>

                        <!-- Row 4: Status & Photo -->
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg fs-6" id="status" name="status" required>
                                <option value="1" {{ $client->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $client->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="client_photo" class="form-label fw-medium">Client Photo</label>
                            <input type="file" class="form-control form-control-lg fs-6" id="client_photo" name="client_photo" accept="image/*">
                            <div class="form-text">Allowed formats: JPG, JPEG, PNG. Max size: 2MB.</div>
                            @if($client->client_photo)
                                <div class="mt-2 text-muted small">Current Photo:</div>
                                <img src="{{ asset($client->client_photo) }}" alt="Current Photo" class="img-thumbnail mt-1" width="80">
                            @endif
                        </div>

                        <!-- Row 5: Notes -->
                        <div class="col-12">
                            <label for="notes" class="form-label fw-medium">Notes</label>
                            <textarea class="form-control form-control-lg fs-6" id="notes" name="notes" rows="3" placeholder="Additional notes...">{{ old('notes', $client->notes) }}</textarea>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="col-12 mt-5">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('clients.index') }}" class="btn btn-light btn-lg fs-6 px-4 border">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-lg fs-6 px-5 shadow-sm">
                                    <i class="bx bx-check-circle me-2"></i> Update Client
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editClientForm');

            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
            
            // Real-time phone validation
            const phoneInput = document.getElementById('phone');
            phoneInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length > 12) {
                    this.value = this.value.slice(0, 12);
                }
            });
        });
    </script>
@endsection