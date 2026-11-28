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
        // Only seed real DnrCodex articles if database is completely empty
        if (Blog::count() === 0) {
            $defaults = [
                [
                    'title' => 'Building a 3-App Ride-Booking Ecosystem with Flutter: Lessons from BamBam Cabs',
                    'slug' => 'building-3-app-ride-booking-ecosystem-bambam-cabs',
                    'content' => '<p>Shipping a single mobile app is straightforward; orchestrating three synchronized production apps — User, Partner, and Driver — under one reliable backend is where real engineering discipline matters. For BamBam Cabs, DnrCodex designed a unified Flutter &amp; REST API architecture that handles city-to-city bookings, vendor fleet assignment, and live driver trip states without race conditions.</p><p>By sharing core UI components, authentication layers, and real-time notification pipelines across all three apps, we reduced maintenance overhead while keeping each role\'s interface fast, focused, and easy to use on everyday Android devices.</p>',
                    'image' => 'https://res.cloudinary.com/dvappeqip/image/upload/v1795760022/Project-Portfolio/flutter/bambam_user_1.png',
                    'status' => true,
                    'seo_title' => 'Building a 3-App Ride-Booking Ecosystem with Flutter | DnrCodex',
                    'seo_description' => 'How DnrCodex engineered the BamBam Cabs User, Partner, and Driver Flutter apps.',
                    'created_by' => 1,
                ],
                [
                    'title' => 'Real-Time Messaging & HD Calling in Flutter: Inside ChatNest Mobile App',
                    'slug' => 'real-time-messaging-hd-calling-flutter-chatnest',
                    'content' => '<p>Modern communication apps are judged within seconds by message delivery speed, call stability, and battery efficiency. While building ChatNest Mobile App, our team focused on low-latency socket messaging, reliable push notifications when apps are backgrounded, and clean OTP-based onboarding.</p><p>We paired an optimized Flutter frontend with scalable backend APIs so 1-to-1 chats, group conversations, and HD audio/video calls stay responsive even on fluctuating mobile networks.</p>',
                    'image' => 'https://res.cloudinary.com/dvappeqip/image/upload/v1795760016/Project-Portfolio/flutter/chatnest_1.jpg',
                    'status' => true,
                    'seo_title' => 'Real-Time Messaging & HD Calling in Flutter | DnrCodex',
                    'seo_description' => 'Engineering architecture behind ChatNest Mobile App built by DnrCodex.',
                    'created_by' => 1,
                ],
                [
                    'title' => 'Multilingual Digital Media at Scale: How We Engineered Khushi Times',
                    'slug' => 'multilingual-digital-media-flutter-khushi-times',
                    'content' => '<p>Publishing breaking news in Gujarati, Hindi, and English alongside video highlights and a Daily E-Paper requires careful typography, caching, and fast image delivery. For Khushi Times, DnrCodex built a clean Flutter reader experience with OTP sign-in, category-based feeds, and smooth E-Paper viewing.</p><p>Caching frequent headlines and optimizing media payloads cut load times dramatically, allowing readers to switch languages and browse daily editions effortlessly.</p>',
                    'image' => 'https://res.cloudinary.com/dvappeqip/image/upload/v1795760017/Project-Portfolio/flutter/khushitimes_1.png',
                    'status' => true,
                    'seo_title' => 'Multilingual News & E-Paper App Engineering | DnrCodex',
                    'seo_description' => 'How DnrCodex engineered the Khushi Times multilingual Flutter news app.',
                    'created_by' => 1,
                ],
            ];

            foreach ($defaults as $data) {
                Blog::create($data);
            }
        }

        $blogs = Blog::where('status', true)->latest()->get();
        return view('insights', compact('blogs'));
    }

    public function frontendShow($slug)
    {
        if (ctype_digit((string) $slug)) {
            $byId = Blog::findOrFail($slug);
            if (!empty($byId->slug)) {
                return redirect()->route('insights.show', $byId->slug, 301);
            }
            $blog = $byId;
        } else {
            $blog = Blog::where('slug', $slug)->firstOrFail();
        }
        $others = Blog::where('status', true)->where('id', '!=', $blog->id)->latest()->limit(3)->get();
        return view('insights_show', compact('blog', 'others'));
    }
}
