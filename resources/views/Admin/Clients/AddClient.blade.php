@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid py-4">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" class="text-decoration-none">Clients</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add New Client</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom p-4 rounded-top-4">
                <h4 class="mb-0 fw-bold">Add New Client</h4>
                <p class="text-muted mb-0 small mt-1">Fill in the details below to register a new client.</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data" id="addClientForm" novalidate>
                    @csrf
                    
                    <div class="row g-4">
                        <!-- Row 1: Name & Company -->
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-medium">Client Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" placeholder="Enter Full Name" required>
                            <div class="invalid-feedback">Please enter client name.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="company_name" class="form-label fw-medium">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="company_name" name="company_name" placeholder="Enter Company Name" required>
                            <div class="invalid-feedback">Please enter company name.</div>
                        </div>

                        <!-- Row 2: Email & Phone -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-lg fs-6" id="email" name="email" placeholder="example@company.com" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="phone" name="phone" placeholder="9876543210" required pattern="[0-9]{10}" maxlength="10">
                            <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                        </div>

                        <!-- Row 3: Address -->
                        <div class="col-12">
                            <label for="address" class="form-label fw-medium">Address</label>
                            <textarea class="form-control form-control-lg fs-6" id="address" name="address" rows="3" placeholder="Enter full address..."></textarea>
                        </div>

                        <!-- Row 4: Status & Photo -->
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg fs-6" id="status" name="status" required>
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="client_photo" class="form-label fw-medium">Client Photo</label>
                            <input type="file" class="form-control form-control-lg fs-6" id="client_photo" name="client_photo" accept="image/*">
                            <div class="form-text">Allowed formats: JPG, JPEG, PNG. Max size: 2MB.</div>
                        </div>

                         <!-- Row 5: Notes -->
                         <div class="col-12">
                            <label for="notes" class="form-label fw-medium">Notes</label>
                            <textarea class="form-control form-control-lg fs-6" id="notes" name="notes" rows="3" placeholder="Additional notes..."></textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-12 mt-5">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('clients.index') }}" class="btn btn-light btn-lg fs-6 px-4 border">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-lg fs-6 px-5 shadow-sm">
                                    <i class="bx bx-check-circle me-2"></i> Save Client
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
            const form = document.getElementById('addClientForm');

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
                if (this.value.length > 10) {
                    this.value = this.value.slice(0, 10);
                }
            });
        });
    </script>
@endsection
