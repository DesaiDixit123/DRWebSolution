@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4>Edit SubService</h4>

                        <form action="{{ route('subservices.update', $subservice->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')


                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="service_id" class="form-label">Service</label>
                                    <select name="service_id" id="service_id" class="form-control">
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ $service->id == $subservice->service_id ? 'selected' : '' }}>
                                                {{ $service->service_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="subservice_name" class="form-label">SubService Name</label>
                                    <input type="text" name="subservice_name" id="subservice_name" class="form-control"
                                        value="{{ $subservice->subservice_name }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-control" value="{{ $subservice->slug }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="number" step="0.01" name="price" id="price" class="form-control" value="{{ $subservice->price }}">
                                </div>

                                <div class="col-md-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" rows="4"
                                        class="form-control">{{ $subservice->description }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="1" {{ $subservice->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $subservice->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label for="image" class="form-label">Image</label>
                                    @if($subservice->image)
                                        <div class="mb-2">
                                            <img src="{{ asset($subservice->image) }}" width="80" class="rounded border">
                                        </div>
                                    @endif
                                    <input type="file" name="image" id="image" class="form-control">
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">SEO Settings</h5>
                                
                                <div class="col-md-12">
                                    <label for="seo_title" class="form-label">SEO Title</label>
                                    <input type="text" class="form-control" id="seo_title" name="seo_title" value="{{ $subservice->seo_title }}">
                                </div>

                                <div class="col-md-12">
                                    <label for="seo_description" class="form-label">SEO Description</label>
                                    <textarea class="form-control" id="seo_description" name="seo_description" rows="2">{{ $subservice->seo_description }}</textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary">Update SubService</button>
                                    <a href="{{ route('subservices.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection