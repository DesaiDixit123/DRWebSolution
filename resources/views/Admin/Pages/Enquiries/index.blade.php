@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body card-breadcrumb">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">All Enquiries</h4>
                            <!-- Export Button? Phase 12 -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Filters -->
                         <form action="{{ route('enquiries.index') }}" method="GET" class="row g-3 mb-4">
                            <div class="col-md-3">
                                <select name="status" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                    <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Replied</option>
                                    <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="search" class="form-control" placeholder="Search by name, email or subject..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($enquiries as $enquiry)
                                        <tr class="{{ $enquiry->status == 'pending' ? 'fw-bold bg-light' : '' }}">
                                            <td>{{ $enquiry->created_at->format('d M Y h:i A') }}</td>
                                            <td>
                                                <div>{{ $enquiry->name }}</div>
                                                <small class="text-muted">{{ $enquiry->email }}</small>
                                            </td>
                                            <td>{{ \Illuminate\Support\Str::limit($enquiry->subject, 50) }}</td>
                                            <td>
                                                <span class="badge @if($enquiry->status == 'converted') bg-success 
                                                    @elseif($enquiry->status == 'replied') bg-info 
                                                    @elseif($enquiry->status == 'reviewed') bg-secondary 
                                                    @else bg-warning @endif">
                                                    {{ ucfirst($enquiry->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('enquiries.show', $enquiry->id) }}" class="btn btn-sm btn-info text-white"><i class="bx bx-show"></i> View</a>
                                                    <form action="{{ route('enquiries.destroy', $enquiry->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No enquiries found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $enquiries->withQueryString()->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
