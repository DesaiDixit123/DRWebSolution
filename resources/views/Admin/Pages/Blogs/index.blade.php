@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body card-breadcrumb">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Blogs</h4>
                            <div class="page-title-right">
                                <a href="{{ route('blogs.create') }}" class="btn btn-primary">Add New Post</a>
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
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($blogs as $blog)
                                        <tr>
                                            <td style="width: 80px;">
                                                @if($blog->image)
                                                    <img src="{{ asset($blog->image) }}" alt="Blog Image" width="60" height="40" class="rounded object-fit-cover">
                                                @else
                                                    <img src="{{ asset('default.png') }}" alt="No Image" width="60" height="40" class="rounded">
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-bold">{{ \Illuminate\Support\Str::limit($blog->title, 50) }}</div>
                                                <small class="text-muted">/{{ $blog->slug }}</small>
                                            </td>
                                            <td>
                                                @if($blog->status)
                                                    <span class="badge bg-success">Published</span>
                                                @else
                                                    <span class="badge bg-secondary">Draft</span>
                                                @endif
                                            </td>
                                            <td>{{ $blog->created_at->format('d M Y') }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-sm btn-warning text-white"><i class="bx bx-edit"></i></a>
                                                    <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No blog posts found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $blogs->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
