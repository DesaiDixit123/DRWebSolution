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
                                <h4 class="mb-0">Add New Completed Project</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <form class="row g-3" 
                                  method="POST" 
                                  action="{{ route('completed-projects.store') }}" 
                                  enctype="multipart/form-data">
                                @csrf

                                <!-- Service -->
                                <div class="col-md-4">
                                    <label for="service_id" class="form-label">Select Service</label>
                                    <select class="form-select" id="service_id" name="service_id">
                                        <option value="">-- Select Service --</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Sub Service -->
                                <div class="col-md-4">
                                    <label for="sub_service_id" class="form-label">Select Sub Service</label>
                                    <select class="form-select" id="sub_service_id" name="sub_service_id">
                                        <option value="">-- Select Sub Service --</option>
                                        @foreach($subservices as $sub)
                                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Client -->
                                <div class="col-md-4">
                                    <label for="client_id" class="form-label">Select Client</label>
                                    <select class="form-select" id="client_id" name="client_id">
                                        <option value="">-- Select Client --</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Project Title -->
                                <div class="col-md-6">
                                    <label for="title" class="form-label">Project Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>

                                <!-- Slug -->
                                <div class="col-md-6">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug" readonly>
                                </div>

                                <!-- Project URL -->
                                <div class="col-md-6">
                                    <label for="project_url" class="form-label">Project URL</label>
                                    <input type="url" class="form-control" id="project_url" name="project_url">
                                </div>

                                <!-- GitHub URL -->
                                <div class="col-md-6">
                                    <label for="github_url" class="form-label">GitHub URL</label>
                                    <input type="url" class="form-control" id="github_url" name="github_url">
                                </div>

                                <!-- Image -->
                                <div class="col-md-6">
                                    <label for="image" class="form-label">Project Image</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>

                                <!-- Video -->
                                <div class="col-md-6">
                                    <label for="video" class="form-label">Project Video</label>
                                    <input type="file" class="form-control" id="video" name="video">
                                </div>

                                <!-- Short Description -->
                                <div class="col-md-12">
                                    <label for="short_description" class="form-label">Short Description</label>
                                    <textarea class="form-control" id="short_description" name="short_description" rows="2"></textarea>
                                </div>

                                <!-- Long Description -->
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Full Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                                </div>

                                <!-- Technologies -->
                                <div class="col-md-12">
                                    <label for="technologies" class="form-label">Technologies Used</label>
                                    <input type="text" class="form-control" id="technologies" name="technologies" placeholder='e.g. ["Laravel","React","MySQL"]'>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="completed">Completed</option>
                                        <option value="ongoing">Ongoing</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                </div>

                                <!-- Submit -->
                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Save Completed Project</button>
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

@push('scripts')
<script>
    // Auto-generate slug
    document.getElementById('title').addEventListener('input', function() {
        let slug = this.value.toLowerCase().replace(/ /g,'-').replace(/[^\w-]+/g,'');
        document.getElementById('slug').value = slug;
    });
</script>
@endpush
