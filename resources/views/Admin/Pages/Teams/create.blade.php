@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Add Team Member</h4>

                        <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 needs-validation" novalidate>
                            @csrf

                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" required>
                                <div class="invalid-feedback">Please enter name.</div>
                            </div>

                            <!-- Designation -->
                            <div class="col-md-6">
                                <label for="designation" class="form-label">Designation <span class="text-danger">*</span></label>
                                <input type="text" name="designation" id="designation" class="form-control" required>
                                <div class="invalid-feedback">Please enter designation.</div>
                            </div>

                            <!-- Image -->
                            <div class="col-md-6">
                                <label for="image" class="form-label">Photo</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            </div>

                            <!-- Order & Status -->
                            <div class="col-md-3">
                                <label for="order_index" class="form-label">Display Order</label>
                                <input type="number" name="order_index" id="order_index" class="form-control" value="0">
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <hr class="my-4">
                            <h5 class="mb-3">Social Links</h5>

                            <div class="col-md-6">
                                <label class="form-label"><i class="bx bxl-facebook-square text-primary"></i> Facebook URL</label>
                                <input type="url" name="social_links[facebook]" class="form-control" placeholder="https://facebook.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bx bxl-twitter text-info"></i> Twitter/X URL</label>
                                <input type="url" name="social_links[twitter]" class="form-control" placeholder="https://twitter.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bx bxl-linkedin-square text-primary"></i> LinkedIn URL</label>
                                <input type="url" name="social_links[linkedin]" class="form-control" placeholder="https://linkedin.com/in/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bx bxl-instagram text-danger"></i> Instagram URL</label>
                                <input type="url" name="social_links[instagram]" class="form-control" placeholder="https://instagram.com/...">
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-4">Save Team Member</button>
                                <a href="{{ route('teams.index') }}" class="btn btn-light border px-4">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
