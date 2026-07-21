@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4>Edit Service</h4>

                        <form action="{{ route('services.update', $services->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <!-- Service Name -->
                                <div class="col-md-6">
                                    <label for="service_name" class="form-label">Service Name</label>
                                    <input type="text" name="service_name" id="service_name" class="form-control"
                                        value="{{ $service->service_name }}" required>
                                </div>

                                <!-- Slug -->
                                <div class="col-md-6">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-control"
                                        value="{{ $service->slug }}">
                                </div>

                                <!-- Price -->
                                <div class="col-md-4">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="number" step="0.01" name="price" id="price" class="form-control"
                                        value="{{ $service->price }}">
                                </div>

                                <!-- Icon -->
                                <div class="col-md-4">
                                    <label for="icon" class="form-label">Icon Class</label>
                                    <input type="text" name="icon" id="icon" class="form-control"
                                        value="{{ $service->icon }}">
                                </div>

                                <!-- Status -->
                                <div class="col-md-4">
                                   <label for="status" class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="1" {{ $service->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $service->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <!-- Description -->
                                <div class="col-12">
                                  <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" rows="4"
                                        class="form-control">{{ $service->description }}</textarea>
                                </div>

                                <!-- Image -->
                                <div class="col-12">
                                    <label for="image" class="form-label">Image</label>
                                    @if($service->image)
                                        <div class="mb-2">
                                            <img src="{{ asset($service->image) }}" width="80" class="rounded border">
                                        </div>
                                    @endif
                                    <input type="file" name="image" id="image" class="form-control">
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">SEO Settings</h5>

                                <!-- SEO Title -->
                                <div class="col-md-12">
                                    <label for="seo_title" class="form-label">SEO Title</label>
                                    <input type="text" class="form-control" id="seo_title" name="seo_title" value="{{ $service->seo_title }}">
                                </div>

                                <!-- SEO Description -->
                                <div class="col-md-12">
                                    <label for="seo_description" class="form-label">SEO Description</label>
                                    <textarea class="form-control" id="seo_description" name="seo_description" rows="2">{{ $service->seo_description }}</textarea>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary">Update Service</button>
                                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection