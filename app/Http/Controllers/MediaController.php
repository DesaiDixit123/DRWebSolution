<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        // Folder Filtering
        if ($request->filled('folder')) {
             $query->where('folder', $request->folder);
             $currentFolder = Media::find($request->folder);
        } else {
             $query->whereNull('folder');
             $currentFolder = null;
        }

        // Search Filtering
        if ($request->filled('search')) {
            $query->where('original_name', 'like', '%' . $request->search . '%');
        }

        // Type Filtering
        if ($request->filled('type')) {
             if($request->type == 'image') {
                 $query->whereIn('file_type', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
             } elseif($request->type == 'document') {
                 $query->whereIn('file_type', ['pdf', 'doc', 'docx', 'txt']);
             } elseif($request->type == 'video') {
                 $query->whereIn('file_type', ['mp4', 'mov', 'avi']);
             }
        }

        $media = $query->latest()->paginate(24); // Grid view needs more items
        
        // Get Breadcrumbs if inside a folder
        $breadcrumbs = [];
        if($currentFolder) {
            $temp = $currentFolder;
            while($temp) {
                array_unshift($breadcrumbs, $temp);
                if($temp->folder) {
                    $temp = Media::find($temp->folder);
                } else {
                    $temp = null;
                }
            }
        }

        return view('Admin.Pages.Media.index', compact('media', 'currentFolder', 'breadcrumbs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|max:51200', // 50MB per file strict validation, but try chunking later if needed
            'folder' => 'nullable|exists:media,id'
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('media', $filename, 'public');

                Media::create([
                    'file_name' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => 'storage/' . $path,
                    'file_type' => $file->getClientOriginalExtension(),
                    'file_size' => $file->getSize(),
                    'folder' => $request->folder,
                    'uploaded_by' => auth()->guard('admin')->id(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Files uploaded successfully');
    }

    public function createFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:media,id'
        ]);

        Media::create([
            'file_name' => $request->name,
            'original_name' => $request->name,
            'file_path' => '', // Virtual folder
            'file_type' => 'folder',
            'file_size' => 0,
            'folder' => $request->parent_id,
            'uploaded_by' => auth()->guard('admin')->id(),
        ]);

        return redirect()->back()->with('success', 'Folder created successfully');
    }

    public function destroy($id)
    {
        $media = Media::findOrFail($id);

        if ($media->file_type === 'folder') {
            // Delete all contents recursively? or prevent?
            // For safety, let's delete only if empty or delete recursively.
            // Simple recursive delete:
            $this->deleteFolderContents($media->id);
            $media->delete();
        } else {
            if (file_exists(public_path($media->file_path))) {
                @unlink(public_path($media->file_path));
            }
            $media->delete();
        }

        return redirect()->back()->with('success', 'Item deleted successfully');
    }

    private function deleteFolderContents($folderId)
    {
        $items = Media::where('folder', $folderId)->get();
        foreach($items as $item) {
            if($item->file_type === 'folder') {
                $this->deleteFolderContents($item->id);
                $item->delete();
            } else {
                if (file_exists(public_path($item->file_path))) {
                    @unlink(public_path($item->file_path));
                }
                $item->delete();
            }
        }
    }
}
