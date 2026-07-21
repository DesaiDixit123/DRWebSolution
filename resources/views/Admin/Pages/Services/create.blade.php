@extends('Admin.layouts.app')

@section('contentAdmin')

    <!-- Main Content Area -->
    <div class="main-content">
        <div class="content-wraper-area">
            <div class="container-fluid">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card ">
                            <div class="card-body card-breadcrumb">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Add New Service</h4>
                                   
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title">
                                    <h4>Add a new service</h4>
                                </div>

                                <form class="row g-3 needs-validation" method="POST" action="{{ route('services.store') }}" enctype="multipart/form-data" novalidate>
                                    @csrf

                                    <!-- Service Name -->
                                    <div class="col-md-6">
                                        <label for="service_name" class="form-label">Service Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="service_name" name="service_name" required>
                                        <div class="invalid-feedback">Please enter a service name.</div>
                                    </div>

                                    <!-- Slug (Optional, auto-generated) -->
                                    <div class="col-md-6">
                                        <label for="slug" class="form-label">Slug (Optional)</label>
                                        <input type="text" class="form-control" id="slug" name="slug" placeholder="Auto-generated if empty">
                                    </div>

                                    <!-- Price -->
                                    <div class="col-md-4">
                                        <label for="price" class="form-label">Price (Starting from)</label>
                                        <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="0.00">
                                    </div>

                                    <!-- Icon Class -->
                                    <div class="col-md-4">
                                        <label for="icon" class="form-label">Icon Class (e.g. bx bx-home)</label>
                                        <input type="text" class="form-control" id="icon" name="icon" placeholder="bx bx-layer">
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-4">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="1" selected>Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                    </div>

                                    <!-- Image -->
                                    <div class="col-12">
                                        <label for="image" class="form-label">Service Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    </div>

                                    <hr class="my-4">
                                    <h5 class="mb-3">SEO Settings</h5>

                                    <!-- SEO Title -->
                                    <div class="col-md-12">
                                        <label for="seo_title" class="form-label">SEO Title</label>
                                        <input type="text" class="form-control" id="seo_title" name="seo_title">
                                    </div>

                                    <!-- SEO Description -->
                                    <div class="col-md-12">
                                        <label for="seo_description" class="form-label">SEO Description</label>
                                        <textarea class="form-control" id="seo_description" name="seo_description" rows="2"></textarea>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button class="btn btn-primary px-4" type="submit">Save Service</button>
                                        <a href="{{ route('services.index') }}" class="btn btn-light border px-4">Cancel</a>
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
