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
                                    <h4 class="mb-0">Add New Subservice</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title">
                                    <h4>Add a new subservice</h4>
                                </div>

                                <form class="row g-3 needs-validation" 
                                      method="POST" 
                                      action="{{ route('subservices.store') }}" 
                                      enctype="multipart/form-data" 
                                      novalidate>
                                    @csrf

                                    <!-- Service Dropdown -->
                                    <div class="col-md-6">
                                        <label for="service_id" class="form-label">Select Service</label>
                                        <select class="form-select" id="service_id" name="service_id" required>
                                            <option value="">-- Select Service --</option>
                                            @foreach($services as $service)
                                                <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a parent service.
                                        </div>
                                    </div>

                                    <!-- Subservice Name -->
                                    <div class="col-md-6">
                                        <label for="subservice_name" class="form-label">Subservice Name</label>
                                        <input type="text" class="form-control" id="subservice_name" name="subservice_name" required>
                                        <div class="invalid-feedback">
                                            Please enter a subservice name.
                                        </div>
                                    </div>

                                    <!-- Slug (Optional) -->
                                    <div class="col-md-6">
                                        <label for="slug" class="form-label">Slug (Optional)</label>
                                        <input type="text" class="form-control" id="slug" name="slug" placeholder="Auto-generated if empty">
                                    </div>

                                    <!-- Price -->
                                    <div class="col-md-6">
                                        <label for="price" class="form-label">Price (Starting from)</label>
                                        <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="0.00">
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="1" selected>Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                    </div>

                                    <!-- Image -->
                                    <div class="col-12">
                                        <label for="image" class="form-label">Subservice Image</label>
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

                                    <div class="col-12">
                                        <button class="btn btn-primary" type="submit">Add Subservice</button>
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
