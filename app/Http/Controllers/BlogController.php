<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('Admin.Pages.Blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('Admin.Pages.Blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $blog->content = $request->content;
        $blog->status = $request->status;
        $blog->seo_title = $request->seo_title;
        $blog->seo_description = $request->seo_description;
        $blog->created_by = auth()->guard('admin')->check() ? auth()->guard('admin')->id() : null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/blogs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $blog->image = 'storage/blogs/' . $imageName;
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog post created successfully.');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('Admin.Pages.Blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $id,
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);

        $blog->title = $request->title;
        if ($request->filled('slug')) {
            $blog->slug = Str::slug($request->slug);
        } elseif (empty($blog->slug)) { // Only regenerate if empty
             $blog->slug = Str::slug($request->title);
        }
        
        $blog->content = $request->content;
        $blog->status = $request->status;
        $blog->seo_title = $request->seo_title;
        $blog->seo_description = $request->seo_description;

        if ($request->hasFile('image')) {
            if (!empty($blog->image) && file_exists(public_path($blog->image))) {
                @unlink(public_path($blog->image));
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('storage/blogs');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $blog->image = 'storage/blogs/' . $imageName;
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        if (!empty($blog->image) && file_exists(public_path($blog->image))) {
            @unlink(public_path($blog->image));
        }
        $blog->delete();
        return redirect()->route('blogs.index')->with('success', 'Blog post deleted successfully.');
    }

    public function frontendIndex()
    {
        // Auto-seed default blogs if database is empty
        if (Blog::count() === 0) {
            $defaults = [
                [
                    'title' => 'Designing Premium Dark Mode Interfaces',
                    'slug' => 'designing-premium-dark-mode-interfaces',
                    'content' => '<p>Creating a beautiful dark mode UI goes beyond simply converting white backgrounds to black. It requires a curated balance of contrast, color hierarchy, and subtle glows. In this guide, we dive into how to choose semantic background colors, manage text contrast ratios, and use modern CSS techniques like glassmorphism to create a premium, state-of-the-art aesthetic.</p><p>First, avoid pure black (#000000) for large background areas. Instead, use soft, rich off-blacks like zinc dark tones (#09090b or #121214) which reduce eye strain and give a much cleaner feel. Use thin, semi-transparent borders to separate components, and use gradient highlights to direct user attention to active calls-to-action.</p>',
                    'image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=800&q=80',
                    'status' => true,
                    'seo_title' => 'Designing Premium Dark Mode Interfaces',
                    'seo_description' => 'A guide to building dark mode UIs with perfect contrast and hierarchy.',
                    'created_by' => 1,
                ],
                [
                    'title' => 'Why Application Speed is Your Key Feature',
                    'slug' => 'why-application-speed-is-your-key-feature',
                    'content' => '<p>Page load speed is not just a technical metric — it is directly tied to user conversion and retention. Modern web users expect instant response times. Every 100ms of latency can cost up to 1% in user engagement. In this article, we explore optimization strategies including Redis caching, image lazy-loading, database query optimization, and client-side bundle reduction.</p><p>We will also look at how server-side rendering (SSR) frameworks and asset bundling tools can be leveraged to deliver static assets within milliseconds, keeping your user experience feeling smooth and responsive.</p>',
                    'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
                    'status' => true,
                    'seo_title' => 'Why Application Speed is Your Key Feature',
                    'seo_description' => 'Learn how page performance affects user conversion and how to optimize it.',
                    'created_by' => 2,
                ],
                [
                    'title' => 'Architecture Patterns for Scalable Laravel Apps',
                    'slug' => 'architecture-patterns-for-scalable-laravel-apps',
                    'content' => '<p>As application traffic grows, monolith codebases can become difficult to maintain and scale. In this deep dive, we explore architectural patterns to keep Laravel code clean, testable, and highly performant. We discuss the Repository Pattern, Service Layers, Job Queues, and Horizontal Scaling techniques.</p><p>Learn how to decouple database queries from controllers, distribute heavy workloads to background queues, and setup load balancers to distribute traffic across multiple nodes.</p>',
                    'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80',
                    'status' => true,
                    'seo_title' => 'Architecture Patterns for Scalable Laravel Apps',
                    'seo_description' => 'Modern architectural design patterns for enterprise Laravel systems.',
                    'created_by' => 3,
                ]
            ];

            foreach ($defaults as $data) {
                Blog::create($data);
            }
        }

        $blogs = Blog::where('status', true)->latest()->get();
        return view('insights', compact('blogs'));
    }

    public function frontendShow($id)
    {
        $blog = Blog::findOrFail($id);
        $others = Blog::where('status', true)->where('id', '!=', $id)->latest()->limit(3)->get();
        return view('insights_show', compact('blog', 'others'));
    }
}
