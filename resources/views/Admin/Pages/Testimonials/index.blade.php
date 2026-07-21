@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body card-breadcrumb">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Testimonials</h4>
                            <div class="page-title-right">
                                <a href="{{ route('testimonials.create') }}" class="btn btn-primary">Add New Testimonial</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        
                        <div class="table-responsive">
                            <table class="table table-bordered dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Client Name</th>
                                        <th>Rating</th>
                                        <th>Review</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($testimonials as $testimonial)
                                        <tr>
                                            <td style="width: 70px;">
                                                @if($testimonial->image)
                                                    <img src="{{ asset($testimonial->image) }}" alt="Client Photo" width="50" height="50" class="rounded-circle object-fit-cover">
                                                @else
                                                    <div class="avatar-xs rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                        <span class="fs-4">{{ substr($testimonial->name, 0, 1) }}</span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-bold">{{ $testimonial->name }}</div>
                                                <small class="text-muted">{{ $testimonial->designation }}</small>
                                            </td>
                                            <td>
                                                @for($i=1; $i<=5; $i++)
                                                    @if($i <= $testimonial->rating)
                                                        <i class="bx bxs-star text-warning"></i>
                                                    @else
                                                        <i class="bx bx-star text-muted"></i>
                                                    @endif
                                                @endfor
                                            </td>
                                            <td>{{ \Illuminate\Support\Str::limit($testimonial->review, 50) }}</td>
                                            <td>{{ $testimonial->order_index }}</td>
                                            <td>
                                                @if($testimonial->status)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('testimonials.edit', $testimonial->id) }}" class="btn btn-sm btn-warning text-white"><i class="bx bx-edit"></i></a>
                                                    <form action="{{ route('testimonials.destroy', $testimonial->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No testimonials found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $testimonials->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
