@extends('Admin.layouts.app')

@section('contentAdmin')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Media Manager</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                
                <!-- Toolbar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                    <div class="d-flex gap-2 mb-2 mb-md-0">
                        <!-- Breadcrumbs -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 align-items-center">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('media.index') }}"><i class="fas fa-home"></i> Home</a>
                                </li>
                                @foreach($breadcrumbs as $bc)
                                    <li class="breadcrumb-item"><a href="{{ route('media.index', ['folder' => $bc->id]) }}">{{ $bc->original_name }}</a></li>
                                @endforeach
                            </ol>
                        </nav>
                    </div>

                    <div class="d-flex gap-2">
                        <form action="{{ route('media.index') }}" method="GET" class="d-flex gap-2">
                            @if($currentFolder)
                                <input type="hidden" name="folder" value="{{ $currentFolder->id }}">
                            @endif
                            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Types</option>
                                <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>Images</option>
                                <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Videos</option>
                                <option value="document" {{ request('type') == 'document' ? 'selected' : '' }}>Documents</option>
                            </select>
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ request('search') }}">
                        </form>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newFolderModal"><i class="fas fa-folder-plus"></i> New Folder</button>
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal"><i class="fas fa-cloud-upload-alt"></i> Upload</button>
                    </div>
                </div>

                <!-- Media Grid -->
                <div class="row">
                    @forelse($media as $item)
                        <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                            <div class="card h-100 border shadow-none media-card position-relative group">
                                <div class="card-body p-2 text-center d-flex flex-column justify-content-center">
                                    
                                    <!-- Delete Button (Hover) -->
                                    <form action="{{ route('media.destroy', $item->id) }}" method="POST" class="position-absolute top-0 end-0 p-1 delete-btn" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm p-0 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 10px;"><i class="fas fa-times"></i></button>
                                    </form>

                                    @if($item->file_type === 'folder')
                                        <a href="{{ route('media.index', ['folder' => $item->id]) }}" class="text-decoration-none text-dark">
                                            <i class="fas fa-folder text-warning fa-3x mb-2"></i>
                                            <p class="mb-0 text-truncate font-size-12 fw-bold" title="{{ $item->original_name }}">{{ $item->original_name }}</p>
                                            <small class="text-muted">Folder</small>
                                        </a>
                                    @else
                                        <div class="file-preview mb-2" style="height: 80px; display: flex; align-items: center; justify-content: center; cursor: pointer;" onclick="showMediaDetails({{json_encode($item)}})">
                                            @if(in_array(strtolower($item->file_type), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                <img src="{{ asset($item->file_path) }}" class="img-fluid" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                            @elseif(in_array(strtolower($item->file_type), ['mp4', 'mov', 'avi']))
                                                <i class="fas fa-file-video text-danger fa-3x"></i>
                                            @elseif(in_array(strtolower($item->file_type), ['pdf']))
                                                <i class="fas fa-file-pdf text-danger fa-3x"></i>
                                            @elseif(in_array(strtolower($item->file_type), ['doc', 'docx']))
                                                <i class="fas fa-file-word text-primary fa-3x"></i>
                                            @elseif(in_array(strtolower($item->file_type), ['zip', 'rar']))
                                                <i class="fas fa-file-archive text-warning fa-3x"></i>
                                            @else
                                                <i class="fas fa-file text-secondary fa-3x"></i>
                                            @endif
                                        </div>
                                        <p class="mb-0 text-truncate font-size-12" title="{{ $item->original_name }}">{{ $item->original_name }}</p>
                                        <small class="text-muted">{{ $item->formatted_size }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-cloud-upload-alt fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No files found</h5>
                            <p class="text-muted">Upload file or create a folder to get started.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $media->links('pagination::bootstrap-4') }}
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white">
            <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Files</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="folder" value="{{ $currentFolder->id ?? '' }}">
                    <div class="mb-3">
                        <label for="files" class="form-label">Select Files (Max 50MB each)</label>
                        <input type="file" class="form-control" name="files[]" id="files" multiple required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- New Folder Modal -->
<div class="modal fade" id="newFolderModal" tabindex="-1" aria-labelledby="newFolderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white">
            <form action="{{ route('media.createFolder') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="newFolderModalLabel">New Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="parent_id" value="{{ $currentFolder->id ?? '' }}">
                    <div class="mb-3">
                        <label for="folderName" class="form-label">Folder Name</label>
                        <input type="text" class="form-control" name="name" id="folderName" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- File Details Modal -->
<div class="modal fade" id="fileDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-white">
            <div class="modal-header">
                <h5 class="modal-title" id="fileDetailTitle">File Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 text-center bg-light d-flex align-items-center justify-content-center p-3" id="filePreviewContainer" style="min-height: 300px;">
                        <!-- Preview injected via JS -->
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>Name:</th>
                                <td id="fileName" class="text-break"></td>
                            </tr>
                            <tr>
                                <th>Type:</th>
                                <td id="fileType"></td>
                            </tr>
                            <tr>
                                <th>Size:</th>
                                <td id="fileSize"></td>
                            </tr>
                            <tr>
                                <th>Last Modified:</th>
                                <td id="fileDate"></td>
                            </tr>
                            <tr>
                                <th>Public URL:</th>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" id="fileUrl" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyUrl()">Copy</button>
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <div class="mt-3">
                             <a href="#" id="downloadLink" class="btn btn-primary w-100" download><i class="fas fa-download"></i> Download</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showMediaDetails(item) {
        document.getElementById('fileName').innerText = item.original_name;
        document.getElementById('fileType').innerText = item.file_type;
        document.getElementById('fileSize').innerText = item.formatted_size; // Need to ensure accessor is serialized? Check model.
        // Assuming formatted_size is appended or calculated in JS.
        // Since I didn't append it in Model $appends, it won't be in JSON.
        // Let's rely on item.file_size (bytes) and format in JS for safety or just show raw bytes for now if accessor not sent.
        
        let size = item.file_size;
        let formattedSize = '';
        if (size >= 1073741824) formattedSize = (size / 1073741824).toFixed(2) + ' GB';
        else if (size >= 1048576) formattedSize = (size / 1048576).toFixed(2) + ' MB';
        else if (size >= 1024) formattedSize = (size / 1024).toFixed(2) + ' KB';
        else formattedSize = size + ' bytes';
        document.getElementById('fileSize').innerText = formattedSize;

        document.getElementById('fileDate').innerText = new Date(item.updated_at).toLocaleString();
        
        let url = "{{ asset('') }}" + item.file_path;
        document.getElementById('fileUrl').value = url;
        document.getElementById('downloadLink').href = url;

        let previewContainer = document.getElementById('filePreviewContainer');
        previewContainer.innerHTML = '';
        
        let ext = item.file_type.toLowerCase();
        if(['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
            previewContainer.innerHTML = `<img src="${url}" class="img-fluid" style="max-height: 300px;">`;
        } else if(['mp4', 'mov', 'avi'].includes(ext)) {
             previewContainer.innerHTML = `<video controls class="img-fluid" style="max-height: 300px;"><source src="${url}" type="video/${ext === 'mov' ? 'quicktime' : 'mp4'}"></video>`;
        } else {
             previewContainer.innerHTML = `<div class="text-center"><i class="fas fa-file fa-5x text-secondary"></i><p class="mt-2">Preview not available</p></div>`;
        }

        var myModal = new bootstrap.Modal(document.getElementById('fileDetailModal'));
        myModal.show();
    }

    function copyUrl() {
        var copyText = document.getElementById("fileUrl");
        copyText.select();
        copyText.setSelectionRange(0, 99999); 
        navigator.clipboard.writeText(copyText.value);
        alert("URL Copied to clipboard");
    }
</script>

<style>
    .media-card:hover {
        border-color: #556ee6 !important;
        background-color: #f8f9fa;
    }
    .delete-btn {
        display: none;
    }
    .media-card:hover .delete-btn {
        display: block;
    }
    /* Fix for Modal Z-Index Issue */
    .modal-backdrop {
        z-index: 1040 !important;
    }
    .modal {
        z-index: 1050 !important;
    }
</style>
@endsection
