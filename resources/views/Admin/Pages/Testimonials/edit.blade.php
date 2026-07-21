@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Edit Testimonial</h4>

                        <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" class="row g-3 needs-validation" novalidate>
                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label">Client Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ $testimonial->name }}" required>
                                <div class="invalid-feedback">Please enter client name.</div>
                            </div>

                            <!-- Designation -->
                            <div class="col-md-6">
                                <label for="designation" class="form-label">Designation / Company</label>
                                <input type="text" name="designation" id="designation" class="form-control" value="{{ $testimonial->designation }}">
                            </div>

                            <!-- Review -->
                            <div class="col-md-12">
                                <label for="review" class="form-label">Review / Feedback <span class="text-danger">*</span></label>
                                <textarea name="review" id="review" rows="4" class="form-control" required>{{ $testimonial->review }}</textarea>
                                <div class="invalid-feedback">Please enter the review.</div>
                            </div>

                            <!-- Rating -->
                            <div class="col-md-4">
                                <label for="rating" class="form-label">Rating (1-5)</label>
                                <select name="rating" id="rating" class="form-select">
                                    @for($i=5; $i>=1; $i--)
                                        <option value="{{ $i }}" {{ $testimonial->rating == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Order -->
                            <div class="col-md-4">
                                <label for="order_index" class="form-label">Display Order</label>
                                <input type="number" name="order_index" id="order_index" class="form-control" value="{{ $testimonial->order_index }}">
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="1" {{ $testimonial->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $testimonial->status == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <!-- Image -->
                            <div class="col-md-6">
                                <label for="image" class="form-label">Client Photo</label>
                                @if($testimonial->image)
                                    <div class="mb-2">
                                        <img src="{{ asset($testimonial->image) }}" width="60" height="60" class="rounded-circle object-fit-cover">
                                    </div>
                                @endif
                                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-4">Update Testimonial</button>
                                <a href="{{ route('testimonials.index') }}" class="btn btn-light border px-4">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
