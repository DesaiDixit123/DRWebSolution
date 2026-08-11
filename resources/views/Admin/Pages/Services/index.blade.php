@extends('Admin.layouts.app')

@section('contentAdmin')

  <div class="container-fluid">
    <div class="row g-4">
      <div class="col-12">
        <div class="card ">
          <div class="card-body card-breadcrumb">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="mb-0">Services</h4>
              <div class="page-title-right">
                <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                  <li class="breadcrumb-item active">All Services</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Service Table -->
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="card-title d-flex align-items-center justify-content-between mb-4">
              <h4 class="mb-0">All Service List</h4>
              <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="bx bx-plus me-1"></i> Add New Service
              </a>
            </div>

            <table id="datatable" class="table table-bordered dt-responsive nowrap data-table-area">
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Service Name</th>
                  <th>Price</th>
                  <th>Icon</th>
                  <th>Description</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>

              <tbody>
                @forelse($services as $service)
                  <tr>
                    <td>
                      @if($service->image)
                        <img src="{{ asset($service->image) }}" alt="Service Image" width="60" height="60" class="rounded object-fit-cover">
                      @else
                        <img class="shop-img" src="{{ asset('default.png') }}" alt="No Image" width="60" height="60">
                      @endif
                    </td>
                    <td class="fw-bold">{{ $service->service_name }}</td>
                    <td>{{ $service->price ? '₹'.number_format($service->price, 2) : '-' }}</td>
                    <td><i class="{{ $service->icon }} fs-4 text-primary"></i></td>
                    <td>{{ \Illuminate\Support\Str::limit($service->description, 30) }}</td>
                    <td>
                      @if($service->status == '1')
                        <form action="{{ route('services.toggleStatus', $service->id) }}" method="POST"
                          style="display:inline;">
                          @csrf
                          <button type="submit" class="badge text-bg-success border-0" style="cursor:pointer;">
                            Active
                          </button>
                        </form>
                      @else
                        <form action="{{ route('services.toggleStatus', $service->id) }}" method="POST"
                          style="display:inline;">
                          @csrf
                          <button type="submit" class="badge text-bg-danger border-0" style="cursor:pointer;">
                            Inactive
                          </button>
                        </form>
                      @endif
                    </td>
                    <td class="order-btn">
                      <a href="{{ route('services.show', $service->id) }}"> <i class="bx bx-bullseye"></i></a>
                      <a href="{{ route('services.edit', $service->id) }}"> <i class="bx bxs-edit"></i></a>
                      <form action="{{ route('services.destroy', $service->id) }}" method="POST"
                        style="display:inline-block;"
                        onsubmit="return confirm('Are you sure you want to delete this Service?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="border: none; background: none;">
                          <i class="bx bx-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center text-danger">🚫 No Services Found</td>
                  </tr>
                @endforelse
              </tbody>

            </table>

            <!-- Pagination -->
            <div class="mt-3">
              {{ $services->links() }}
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

@endsection