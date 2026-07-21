@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body card-breadcrumb">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Team Members</h4>
                            <div class="page-title-right">
                                <a href="{{ route('teams.create') }}" class="btn btn-primary">Add New Member</a>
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
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Social Links</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($teams as $team)
                                        <tr>
                                            <td style="width: 70px;">
                                                @if($team->image)
                                                    <img src="{{ asset($team->image) }}" alt="Team Photo" width="50" height="50" class="rounded object-fit-cover">
                                                @else
                                                    <div class="avatar-xs rounded bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                        <i class="bx bx-user fs-4"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="fw-bold">{{ $team->name }}</td>
                                            <td>{{ $team->designation }}</td>
                                            <td>
                                                @if(is_array($team->social_links))
                                                    @foreach($team->social_links as $platform => $link)
                                                        @if($link)
                                                            <a href="{{ $link }}" target="_blank" class="me-1 text-muted"><i class="bx bxl-{{ $platform }} fs-5"></i></a>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $team->order_index }}</td>
                                            <td>
                                                @if($team->status)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-sm btn-warning text-white"><i class="bx bx-edit"></i></a>
                                                    <form action="{{ route('teams.destroy', $team->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No team members found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $teams->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
