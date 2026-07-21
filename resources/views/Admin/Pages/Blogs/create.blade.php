@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Add New Blog Post</h4>

                        <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 needs-validation" novalidate>
                            @csrf

                            <!-- Title -->
                            <div class="col-md-12">
                                <label for="title" class="form-label">Blog Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" required>
                                <div class="invalid-feedback">Please enter a title.</div>
                            </div>

                            <!-- Slug -->
                            <div class="col-md-12">
                                <label for="slug" class="form-label">Slug (Optional)</label>
                                <input type="text" name="slug" id="slug" class="form-control" placeholder="Auto-generated from title">
                            </div>

                            <!-- Content -->
                            <div class="col-md-12">
                                <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                                <textarea name="content" id="content" rows="10" class="form-control" required></textarea>
                                <div class="invalid-feedback">Please enter content.</div>
                            </div>

                            <!-- Image -->
                            <div class="col-md-6">
                                <label for="image" class="form-label">Feature Image</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="1" selected>Published</option>
                                    <option value="0">Draft</option>
                                </select>
                            </div>

                            <hr class="my-4">
                            <h5 class="mb-3">SEO Settings</h5>

                            <!-- SEO Title -->
                            <div class="col-md-12">
                                <label for="seo_title" class="form-label">SEO Title</label>
                                <input type="text" name="seo_title" id="seo_title" class="form-control">
                            </div>

                            <!-- SEO Description -->
                            <div class="col-md-12">
                                <label for="seo_description" class="form-label">SEO Description</label>
                                <textarea name="seo_description" id="seo_description" rows="2" class="form-control"></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-4">Publish Post</button>
                                <a href="{{ route('blogs.index') }}" class="btn btn-light border px-4">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
