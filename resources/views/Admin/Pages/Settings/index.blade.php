@extends('Admin.layouts.app')

@section('contentAdmin')
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">General Settings</h4>

                        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                            @csrf
                            @method('POST')

                            <h5 class="mb-3 text-primary">Site Information</h5>
                            
                            <!-- Site Title -->
                            <div class="col-md-6">
                                <label for="site_title" class="form-label">Site Title</label>
                                <input type="text" name="site_title" id="site_title" class="form-control" value="{{ $settings['site_title'] ?? '' }}">
                            </div>

                             <!-- Site Email -->
                             <div class="col-md-6">
                                <label for="site_email" class="form-label">Contact Email</label>
                                <input type="email" name="site_email" id="site_email" class="form-control" value="{{ $settings['site_email'] ?? '' }}">
                            </div>

                            <!-- Site Description -->
                            <div class="col-md-12">
                                <label for="site_description" class="form-label">Site Description (SEO)</label>
                                <textarea name="site_description" id="site_description" rows="3" class="form-control">{{ $settings['site_description'] ?? '' }}</textarea>
                            </div>

                            <!-- Logo -->
                            <div class="col-md-6">
                                <label for="site_logo" class="form-label">Site Logo</label>
                                @if(isset($settings['site_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset($settings['site_logo']) }}" height="50" class="d-block">
                                    </div>
                                @endif
                                <input type="file" name="site_logo" id="site_logo" class="form-control" accept="image/*">
                            </div>

                             <!-- Phone & Address -->
                             <div class="col-md-6">
                                <label for="site_phone" class="form-label">Contact Phone</label>
                                <input type="text" name="site_phone" id="site_phone" class="form-control" value="{{ $settings['site_phone'] ?? '' }}">
                            </div>
                            <div class="col-md-12">
                                <label for="site_address" class="form-label">Address</label>
                                <textarea name="site_address" id="site_address" rows="2" class="form-control">{{ $settings['site_address'] ?? '' }}</textarea>
                            </div>

                            <hr class="my-4">
                            <h5 class="mb-3 text-primary">Company Stats (Homepage CMS)</h5>

                            <div class="col-md-6">
                                <label for="years_experience" class="form-label">Years of Experience</label>
                                <input type="text" name="years_experience" id="years_experience" class="form-control" placeholder="e.g. 2.5+" value="{{ $settings['years_experience'] ?? '2.5+' }}">
                                <small class="text-muted">Shown on the homepage (e.g. 2.5+ Years).</small>
                            </div>
                            <div class="col-md-6">
                                <label for="projects_completed_override" class="form-label">Completed Projects Override (Optional)</label>
                                <input type="text" name="projects_completed_override" id="projects_completed_override" class="form-control" placeholder="Leave blank for live auto-count" value="{{ $settings['projects_completed_override'] ?? '' }}">
                                <small class="text-muted">Leave blank to automatically show the exact count from Completed Projects.</small>
                            </div>

                            <hr class="my-4">
                            <h5 class="mb-3 text-primary">Social Media Links</h5>

                            <div class="col-md-6">
                                <label class="form-label">Facebook URL</label>
                                <input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Twitter Example</label>
                                <input type="url" name="twitter_url" class="form-control" value="{{ $settings['twitter_url'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Instagram URL</label>
                                <input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="form-control" value="{{ $settings['linkedin_url'] ?? '' }}">
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary px-4">Save Settings</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
