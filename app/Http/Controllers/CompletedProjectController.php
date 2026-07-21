<?php

namespace App\Http\Controllers;

use App\Models\CompletedProject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Services;
use App\Models\Subservice;
use App\Models\Client;

class CompletedProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          $services = Services::latest()->get();
          $subservices = Subservice::latest()->get();
          $clients = Client::latest()->get();
        return View('Admin.Completed_Projects.Add_Completed_Projects',compact('services','subservices','clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        // Validation
        $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:completedProjects,slug',
            'service_id'        => 'nullable|exists:services,id',
            'sub_service_id'    => 'nullable|exists:subservices,id',
            'client_id'         => 'nullable|exists:clients,id',
            'project_url'       => 'nullable|url',
            'github_url'        => 'nullable|url',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'video'             => 'nullable|mimetypes:video/mp4,video/mpeg,video/quicktime|max:20000',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'technologies'      => 'nullable|array',
            'technologies.*'    => 'string',
            'status'            => 'required|in:completed,ongoing,pending',
        ]);

        // Slug generate if not provided
        $slug = $request->slug ?? Str::slug($request->title);

        // Upload image
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('projects/images', 'public')
            : null;

        // Upload video
        $videoPath = $request->hasFile('video')
            ? $request->file('video')->store('projects/videos', 'public')
            : null;

        // Create Project
        $project = CompletedProject::create([
            'title'             => $request->title,
            'slug'              => $slug,
            'service_id'        => $request->service_id,
            'sub_service_id'    => $request->sub_service_id,
            'client_id'         => $request->client_id,
            'project_url'       => $request->project_url,
            'github_url'        => $request->github_url,
            'image'             => $imagePath,
            'video'             => $videoPath,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'technologies'      => $request->technologies ? json_encode($request->technologies) : null,
            'status'            => $request->status,
        ]);

        return redirect()->back()->with('success', 'Completed Project added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CompletedProject $completedProject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CompletedProject $completedProject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CompletedProject $completedProject)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CompletedProject $completedProject)
    {
        //
    }

    public function frontendShow($id)
    {
        $mockProjects = [
            1 => [
                'id' => 1,
                'title' => 'Enterprise SaaS Dashboard Platform',
                'tag' => 'Web Development',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=900&q=80',
                'client' => 'AeroOps Global',
                'duration' => '6 Months',
                'tech' => ['React.js', 'Laravel 11', 'WebSockets', 'Tailwind CSS', 'PostgreSQL', 'Redis'],
                'short_description' => 'A real-time data visualization and fleet management dashboard for global logistics operations.',
                'challenge' => 'The client needed a responsive, real-time dashboard to monitor over 10,000 active transport units simultaneously without interface lag or query bottlenecks.',
                'solution' => 'We implemented a decoupled React frontend communicating with a Laravel backend using Pusher WebSockets. We integrated a Redis caching layer to handle high read/write frequencies, reducing DB queries by 85%.',
                'outcome' => 'A high-performance SaaS dashboard with sub-100ms real-time updates and zero interface latency, enabling AeroOps to optimize routes by 12% in the first quarter.'
            ],
            2 => [
                'id' => 2,
                'title' => 'FinTech Mobile Banking App',
                'tag' => 'Mobile App',
                'image' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=700&q=80',
                'client' => 'PayWise Financial',
                'duration' => '8 Months',
                'tech' => ['Flutter', 'Node.js', 'Express', 'JWT Auth', 'MongoDB', 'Firebase'],
                'short_description' => 'A secure, biometric-enabled mobile banking and payment app with dynamic spending analytics.',
                'challenge' => 'Integrating biological security controls and delivering instant transaction data on weak mobile connections without drain on device battery.',
                'solution' => 'We built a cross-platform Flutter application using local encrypted SQLite caches for instant offline sync, utilizing Node.js microservices for processing backend transactions.',
                'outcome' => 'Shipped to iOS and Android app stores with 4.9-star ratings, enabling biometric login, instant transfers, and offline balance checks.'
            ],
            3 => [
                'id' => 3,
                'title' => 'Zero-Trust Security Framework',
                'tag' => 'Cybersecurity',
                'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=700&q=80',
                'client' => 'SecureShield Labs',
                'duration' => '4 Months',
                'tech' => ['Zero-Trust', 'Cloudflare Access', 'OAuth 2.0', 'Linux Security', 'Kube-Shield'],
                'short_description' => 'End-to-end security architecture audit and complete zero-trust access control setup.',
                'challenge' => 'The client had distributed remote engineering units with direct backend server SSH access, exposing the system to key-theft vulnerabilities.',
                'solution' => 'Implemented cloud-native proxy layers, Cloudflare Zero-Trust gateways, strict network segmentation, and hardware-key multi-factor auth.',
                'outcome' => 'Reduced vulnerable surface area to zero, resulting in 100% security compliance rating and safe remote connections.'
            ],
            4 => [
                'id' => 4,
                'title' => 'Multi-Vendor Marketplace Platform',
                'tag' => 'E-Commerce',
                'image' => 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=700&q=80',
                'client' => 'VibeCart Global',
                'duration' => '5 Months',
                'tech' => ['Laravel 11', 'Vue.js', 'MySQL', 'Stripe Connect', 'Tailwind CSS', 'Elasticsearch'],
                'short_description' => 'A highly scalable multi-merchant store setup supporting instant payouts and real-time inventory.',
                'challenge' => 'Handling over 500 merchants modifying products and checkout syncs concurrently during flash sales.',
                'solution' => 'Built with Laravel queue workers for async order processing, Stripe Connect integration for automatic vendor splits, and Elasticsearch for catalog lookups.',
                'outcome' => 'Successfully handles 40,000 daily active buyers with average page loading speeds under 1.2s.'
            ],
            5 => [
                'id' => 5,
                'title' => 'AI-Driven SEO & Analytics Suite',
                'tag' => 'Digital Marketing',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700&q=80',
                'client' => 'WebScale Marketing',
                'duration' => '7 Months',
                'tech' => ['Python', 'Django', 'React.js', 'OpenAI API', 'Elasticsearch', 'Redis'],
                'short_description' => 'A custom SaaS tool delivering automated marketing campaigns and keyword rank tracking.',
                'challenge' => 'Retrieving, storing, and parsing large volumes of search engine results page (SERP) data without getting IP blocked.',
                'solution' => 'Engineered a proxy-rotated scraping worker pool, cached keyword ranks using Redis, and integrated OpenAI API to generate direct SEO meta descriptions.',
                'outcome' => 'Enabled WebScale to automate 70% of initial marketing research, achieving 250k daily active keyword tracks.'
            ],
            6 => [
                'id' => 6,
                'title' => 'Healthcare Portal Redesign',
                'tag' => 'UI/UX Design',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=700&q=80',
                'client' => 'Sano Clinic Labs',
                'duration' => '3 Months',
                'tech' => ['Figma UI/UX', 'User Research', 'Interactive Prototype', 'WCAG Accessibility'],
                'short_description' => 'Complete overhaul of doctor-patient interface focusing on clarity and appointment management.',
                'challenge' => 'The old portal was hard to navigate for senior citizens, leading to high dropoff rates and overload on phone support teams.',
                'solution' => 'Conducted multi-user tests, designed high-contrast layouts conforming to WCAG accessibility, and simplified scheduling to a 3-click process.',
                'outcome' => 'Patient online appointment completions rose by 67%, leading to a 40% call volume drop for customer support teams.'
            ],
            7 => [
                'id' => 7,
                'title' => 'AWS Microservices Migration',
                'tag' => 'Cloud & DevOps',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=700&q=80',
                'client' => 'Vagabond Travel Co',
                'duration' => '6 Months',
                'tech' => ['AWS ECS', 'Docker', 'Terraform', 'CI/CD Pipelines', 'Redis', 'Nginx'],
                'short_description' => 'Migrating a legacy monolithic backend code to serverless containers with automated pipelines.',
                'challenge' => 'High server costs and deployment bottlenecks where a single bug in travel modules brought down the whole booking portal.',
                'solution' => 'Decomposed code into 22 separate Docker services deployed on AWS ECS using Terraform scripts and automated GitHub Actions CI/CD.',
                'outcome' => 'Infrastructure costs reduced by 40%, while deployment speed increased from once-a-week to multiple-times-a-day safely.'
            ],
            8 => [
                'id' => 8,
                'title' => 'Organic Growth Engine',
                'tag' => 'SEO & Growth',
                'image' => 'https://images.unsplash.com/photo-1559028012-481c04fa702d?w=700&q=80',
                'client' => 'Apex Real Estate',
                'duration' => '6 Months',
                'tech' => ['SEO Audits', 'Content Strategy', 'Backlink Campaigns', 'Google Search Console', 'Ahrefs API'],
                'short_description' => 'A full-funnel content marketing and SEO engine optimization to scale search rankings.',
                'challenge' => 'Zero organic leads, with a dependency on extremely expensive search ads to secure high-ticket property buyers.',
                'solution' => 'Constructed high-quality content hubs, optimized core web vitals, resolved crawl anomalies, and launched automated link acquisition scripts.',
                'outcome' => 'Grew organic clicks by 310% in six months, generating over 1,200 inbound hot leads without any ad spend.'
            ]
        ];

        if (array_key_exists($id, $mockProjects)) {
            $project = (object) $mockProjects[$id];
            $others = collect($mockProjects)->where('id', '!=', $id)->random(3);
            return view('projects_show', compact('project', 'others'));
        }

        abort(404);
    }
}
