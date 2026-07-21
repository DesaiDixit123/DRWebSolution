@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Card -->
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-light text-dark fw-bold rounded-top-4">
                        <h4 class="mb-0">Subservice Details</h4>
                    </div>

                    <div class="card-body p-4">

                        <!-- Title -->
                        <h3 class="fw-semibold mb-3">{{ $subservice->subservice_name }}</h3>

                        <!-- Service -->
                        <p class="mb-2">
                            <span class="fw-bold text-muted">Service:</span>
                            <span class="text-dark">{{ $subservice->service->service_name ?? 'N/A' }}</span>
                        </p>

                         <div class="description">
                            <ul>
                                @foreach(explode("\n", $subservice->description) as $point)
                                   <li class="mb-2">{{ $point }}</li>

                                @endforeach
                            </ul>
                        </div>
                      

                        <!-- Status -->
                        <p class="mb-2">
                            <span class="fw-bold text-muted">Status:</span>
                            @if($subservice->status == 1)
                                <span class="badge rounded-pill bg-success px-3 py-2">Active</span>
                            @else
                                <span class="badge rounded-pill bg-danger px-3 py-2">Inactive</span>
                            @endif
                        </p>

                        <!-- Image -->
                        @if($subservice->image)
                            <div class="mt-4">
                                <span class="fw-bold text-muted d-block mb-2">Image:</span>
                                <img src="{{ asset('storage/' . $subservice->image) }}" class="img-fluid w-100 rounded shadow-sm">
                            </div>
                        @endif

                    </div>

                    <!-- Footer -->
                    <div class="card-footer bg-light rounded-bottom-4 text-end">
                        <a href="{{ route('subservices.create') }}" class="btn btn-outline-secondary px-4">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection