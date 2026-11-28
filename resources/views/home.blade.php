@extends('layouts.landing')

@section('title', 'DnrCodex | Software, Mobile App & Web Development Ahmedabad')
@section('meta_description', 'DnrCodex is an Ahmedabad-based software engineering & digital agency building scalable websites, Flutter mobile apps, custom CRM/ERP software, and SEO growth systems.')
@section('meta_keywords', 'DnrCodex, IT company in Ahmedabad, software development company Ahmedabad, website development Ahmedabad, Flutter mobile app developer India, Laravel web development, digital marketing SEO agency Ahmedabad')

@push('schema')
@php
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'What types of projects does DnrCodex build?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'We build responsive business websites, Laravel and React web applications, Flutter mobile apps (Android and iOS), custom CRM/ERP software, e-commerce platforms, and full digital marketing and SEO campaigns.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'How long does a typical website or app take?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Business websites typically launch in 2 to 4 weeks. Custom web applications, e-commerce stores, and mobile apps take 4 to 10 weeks depending on scope and integrations.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Do you offer ongoing maintenance and post-launch support?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Yes. We provide ongoing maintenance, security updates, cloud hosting management, performance monitoring, and feature enhancements after launch.',
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $serviceIcons = [
        'language',
        'smartphone',
        'campaign',
        'palette',
        'settings_applications',
        'shopping_cart',
        'cloud_done',
        'auto_awesome',
        'support_agent',
    ];

    $projectFilterCategories = collect($projects ?? [])
        ->map(fn ($p) => $p->service->service_name ?? 'Web Development')
        ->unique()
        ->take(5)
        ->values();
@endphp

<!-- 1. Hero Section (Stitch Concept 5 Clean Digital Agency) -->
<section id="home" class="border-b border-border-subtle bg-surface py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-6">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block border-l-2 border-primary pl-3">
                YOUR TRUSTED TECHNOLOGY PARTNER
            </span>
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface">
                Smart Digital Solutions for Modern Businesses.
            </h1>
            <p class="font-body text-body-lg text-text-secondary max-w-xl">
                DnrCodex builds scalable websites, mobile apps, custom software, and digital marketing systems that help startups and businesses grow with confidence.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ url('/contact') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-primary-action px-7 py-3.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                    <span>Start a Project</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ route('servicesFrontend.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-border-strong bg-surface-card px-7 py-3.5 font-label text-label-md text-on-surface hover:border-primary/60 hover:bg-surface-elevated transition-colors">
                    <span>Explore Our Services</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-card p-3">
                <img src="{{ asset('images/hero-workstation.jpg') }}"
                     alt="DnrCodex software engineering studio workstation"
                     class="h-[340px] sm:h-[410px] w-full rounded-xl object-cover">
            </div>
        </div>
    </div>
</section>

<!-- 2. Continuous Services Text Marquee (RTL) -->
<section aria-label="Services showcase marquee" class="marquee-wrapper border-b border-border-subtle bg-surface-secondary py-6 overflow-hidden">
    <div class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-8 bg-gradient-to-r from-surface-secondary to-transparent" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-8 bg-gradient-to-l from-surface-secondary to-transparent" aria-hidden="true"></div>
        <div class="marquee-track-rtl items-center">
            @for ($copy = 0; $copy < 2; $copy++)
                <div class="flex items-center gap-8 pr-8 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                    @foreach (['WEB DEVELOPMENT', 'MOBILE APPLICATIONS', 'DIGITAL MARKETING & SEO', 'CUSTOM SOFTWARE', 'UI/UX DESIGN', 'E-COMMERCE', 'CLOUD & DEVOPS', 'AI & AUTOMATION'] as $idx => $label)
                        <span class="font-headline text-headline-sm uppercase tracking-wider {{ $idx % 2 === 1 ? 'text-outline-white' : 'text-on-surface' }} whitespace-nowrap">{{ $label }}</span>
                        <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2L14.6 9.4L22 12L14.6 14.6L12 22L9.4 14.6L2 12L9.4 9.4L12 2Z"></path>
                        </svg>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>

<!-- 3. Our Services Auto-Slider Section (All Real Services & Sub-Services from MySQL) -->
<section id="services" class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block border-l-2 border-primary pl-3">OUR SERVICES</span>
                <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                    Digital Solutions Built for Real Growth
                </h2>
                <p class="mt-2 max-w-2xl font-body text-body-md text-text-secondary">
                    Explore our {{ count($services) }} core IT, software engineering, and digital marketing services with dedicated sub-services tailored to your business.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('servicesFrontend.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-full border border-border-strong bg-surface-card px-5 py-2.5 font-label text-label-md text-on-surface hover:border-primary hover:text-primary transition-colors">
                    <span>View All Services</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
                <button type="button" id="home-srv-prev" aria-label="Previous services"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-border-strong bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                </button>
                <button type="button" id="home-srv-next" aria-label="Next services"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-border-strong bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </button>
            </div>
        </div>

        <!-- Services Auto-Slider -->
        <div class="swiper home-services-swiper pb-10">
            <div class="swiper-wrapper">
                @foreach ($services as $idx => $service)
                    @php
                        $subs = \App\Models\Subservice::where('service_id', $service->id)
                            ->where('status', '1')
                            ->orderBy('id', 'asc')
                            ->limit(4)
                            ->get();
                    @endphp
                    <div class="swiper-slide h-auto">
                        <article class="group relative h-full overflow-hidden rounded-2xl border border-border-subtle bg-surface-card p-6 hover:border-primary/60 hover:bg-surface-elevated transition-all flex flex-col justify-between">
                            <!-- Top Azure Accent Bar -->
                            <div class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-[#00D8FF] via-[#0084F0] to-transparent opacity-60 group-hover:opacity-100 transition-opacity"></div>

                            <div>
                                <!-- Icon + Number + Sub-Service Count -->
                                <div class="mb-5 flex items-center justify-between gap-2">
                                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-tint text-primary border border-primary/25">
                                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">
                                            {{ $serviceIcons[$idx % count($serviceIcons)] }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if ($subs->count() > 0)
                                            <span class="rounded-full border border-primary/30 bg-primary-tint px-2.5 py-0.5 font-mono text-[11px] text-on-primary-tint">
                                                {{ $subs->count() }} Sub-Services
                                            </span>
                                        @endif
                                        <span class="font-mono text-mono-sm text-text-secondary">
                                            {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </div>
                                </div>

                                <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors mb-2">
                                    {{ $service->service_name }}
                                </h3>
                                <p class="font-body text-body-sm text-text-secondary line-clamp-2 mb-5">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 120) }}
                                </p>

                                <!-- Real Sub-Services List -->
                                @if ($subs->count() > 0)
                                    <div class="rounded-xl border border-border-subtle/80 bg-surface/60 p-3.5 space-y-2 mb-6">
                                        @foreach ($subs as $sub)
                                            <a href="{{ route('SubServicesFront.show', $sub->slug ?: $sub->id) }}"
                                               class="flex items-center gap-2 font-body text-[13px] text-text-secondary hover:text-primary transition-colors">
                                                <span class="material-symbols-outlined text-primary text-[15px] shrink-0" aria-hidden="true">check_circle</span>
                                                <span class="truncate">{{ $sub->subservice_name }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Card Footer Actions -->
                            <div class="pt-4 border-t border-border-subtle flex items-center justify-between gap-3">
                                <a href="{{ route('servicesFront.show', $service->slug ?: $service->id) }}"
                                   class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:text-on-surface transition-colors">
                                    <span>Explore Service</span>
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                </a>
                                <a href="{{ url('/contact') }}"
                                   class="font-mono text-mono-sm text-text-secondary hover:text-on-surface transition-colors">
                                    Get Quote
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <!-- Services Slider Pagination -->
            <div class="mt-6 flex justify-center">
                <div class="home-services-pagination !static !w-auto flex items-center gap-1.5"></div>
            </div>
        </div>
    </div>
</section>

<!-- 4. About Us Section (2-Column) -->
<section id="about" class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-card p-3">
                <img src="{{ asset('images/hero-workstation.jpg') }}"
                     alt="DnrCodex engineering team workspace in Ahmedabad"
                     class="h-[340px] w-full rounded-xl object-cover">
            </div>
        </div>
        <div class="lg:col-span-6 space-y-5">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">ABOUT DNRCODEX</span>
            <h2 class="font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                A Practical Engineering Partner Committed to Long-Term Quality.
            </h2>
            <p class="font-body text-body-md text-text-secondary">
                Based in Ahmedabad, Gujarat, DnrCodex partners with founders, SMEs, and growing enterprises to ship clean, maintainable web platforms, Flutter &amp; mobile applications, and performance-driven digital marketing campaigns.
            </p>
            <ul class="space-y-3 pt-1 font-body text-body-sm text-text-secondary">
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">check_circle</span>
                    <span>Direct communication with senior engineers from kickoff to launch</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">check_circle</span>
                    <span>Clean, documented codebases built for speed, SEO, and scalability</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">check_circle</span>
                    <span>Transparent milestones, on-time delivery, and reliable post-launch support</span>
                </li>
            </ul>
            <div class="pt-3">
                <a href="{{ url('/about') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-border-strong bg-surface-card px-6 py-3 font-label text-label-md text-on-surface hover:border-primary/60 hover:bg-surface-elevated transition-colors">
                    <span>More About Us</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 5. Featured Projects Auto-Slider Section (All Real MySQL Projects + Working Category Filter Tabs) -->
<section id="portfolio" class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">OUR PORTFOLIO</span>
                <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                    Featured Projects We&#39;ve Delivered
                </h2>
                <p class="mt-2 max-w-2xl font-body text-body-md text-text-secondary">
                    Real-world web applications, mobile apps, and digital platforms built for clients across industries.
                </p>
            </div>

            <!-- Category Filter Pills + Slider Controls -->
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter projects by category">
                <button type="button"
                        data-project-filter="all"
                        aria-selected="true"
                        class="project-filter-btn rounded-full border border-primary/50 bg-primary-tint px-4 py-2 font-label text-label-md text-on-primary-tint transition-colors">
                    All Projects ({{ $projects->count() }})
                </button>
                @foreach ($projectFilterCategories as $catName)
                    <button type="button"
                            data-project-filter="{{ \Illuminate\Support\Str::slug($catName) }}"
                            aria-selected="false"
                            class="project-filter-btn rounded-full border border-border-subtle bg-surface-card px-4 py-2 font-label text-label-md text-text-secondary hover:border-border-strong hover:text-on-surface transition-colors">
                        {{ $catName }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Auto-Slider Carousel -->
        <div class="relative">
            <div class="swiper home-projects-swiper pb-12">
                <div class="swiper-wrapper" id="home-projects-track">
                    @foreach ($projects as $proj)
                        @php
                            $catLabel = $proj->service->service_name ?? 'Web Development';
                            $catSlug = \Illuminate\Support\Str::slug($catLabel);
                            $imgSrc = $proj->image
                                ? (\Illuminate\Support\Str::startsWith($proj->image, ['http://', 'https://']) ? $proj->image : asset('storage/' . $proj->image))
                                : asset('images/hero-workstation.jpg');
                            $techs = is_array($proj->technologies) ? array_slice($proj->technologies, 0, 3) : [];
                            $appCount = is_array($proj->apps_data) ? count($proj->apps_data) : 0;
                        @endphp
                        <div class="swiper-slide h-auto" data-project-category="{{ $catSlug }}">
                            <article class="group h-full overflow-hidden rounded-xl border border-border-subtle bg-surface-card hover:border-primary/50 transition-all flex flex-col">
                                <!-- Full-Frame Screenshot Stage (Zero Cropping for Mobile Apps & Websites) -->
                                <div class="relative h-60 w-full overflow-hidden bg-[#030712] border-b border-border-subtle p-3 flex items-center justify-center">
                                    @if ($appCount > 1)
                                        <span class="absolute top-3 right-3 z-10 inline-flex items-center gap-1 rounded-full bg-primary-action px-3 py-1 font-mono text-[11px] font-semibold text-white">
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">apps</span>
                                            <span>{{ $appCount }} Apps</span>
                                        </span>
                                    @endif
                                    <img src="{{ $imgSrc }}"
                                         alt="{{ $proj->title }}"
                                         loading="lazy"
                                         class="max-h-full max-w-full w-auto h-auto rounded-lg object-contain group-hover:scale-[1.03] transition-transform duration-300">
                                </div>
                                <div class="p-6 flex flex-col flex-1 justify-between space-y-4">
                                    <div class="space-y-2.5">
                                        <span class="inline-block rounded bg-primary-tint px-2.5 py-1 font-mono text-mono-sm text-on-primary-tint">
                                            {{ $catLabel }}
                                        </span>
                                        <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors">
                                            {{ $proj->title }}
                                        </h3>
                                        <p class="font-body text-body-sm text-text-secondary line-clamp-2">
                                            {{ $proj->short_description ?: \Illuminate\Support\Str::limit(strip_tags($proj->description), 115) }}
                                        </p>
                                    </div>

                                    <div class="space-y-4">
                                        @if (count($techs))
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach ($techs as $t)
                                                    <span class="rounded border border-border-subtle bg-surface px-2.5 py-0.5 font-mono text-mono-sm text-text-secondary">{{ $t }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="pt-3 border-t border-border-subtle flex items-center justify-between">
                                            <a href="{{ route('projects.show', $proj->slug ?: $proj->id) }}"
                                               class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:text-on-surface transition-colors">
                                                <span>View Project</span>
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                            </a>
                                            @if (!empty($proj->project_url))
                                                <a href="{{ $proj->project_url }}" target="_blank" rel="noopener"
                                                   class="inline-flex items-center gap-1 font-mono text-mono-sm text-text-secondary hover:text-on-surface transition-colors">
                                                    <span>Live</span>
                                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">open_in_new</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <!-- Slider Controls & Pagination -->
                <div class="mt-6 flex items-center justify-between">
                    <div class="home-projects-pagination !static !w-auto flex items-center gap-1.5"></div>
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="home-proj-prev" aria-label="Previous projects"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-border-strong bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                        </button>
                        <button type="button" id="home-proj-next" aria-label="Next projects"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-border-strong bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary-action px-7 py-3.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                <span>View All {{ $projects->count() }} Projects</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</section>

<!-- 6. Dual-Row Technology Logo Marquee -->
@include('partials.tech_marquee')

<!-- 7. 4-Step Process Grid -->
<section class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-12 max-w-2xl">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">HOW WE WORK</span>
            <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                A Simple, Structured Delivery Process
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['step' => 'STEP 01', 'title' => 'Discovery & Scope', 'desc' => 'We clarify your business goals, user flows, technical requirements, and timeline upfront.'],
                ['step' => 'STEP 02', 'title' => 'UI/UX & Architecture', 'desc' => 'Clean wireframes, brand-aligned interfaces, and scalable database & API architecture.'],
                ['step' => 'STEP 03', 'title' => 'Agile Engineering', 'desc' => 'Iterative sprint builds with live staging previews, clean code, and thorough QA testing.'],
                ['step' => 'STEP 04', 'title' => 'Launch & Growth', 'desc' => 'Smooth cloud deployment, SEO optimization, analytics setup, and ongoing maintenance.'],
            ] as $item)
                <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-3">
                    <span class="font-mono text-mono-sm text-primary block">{{ $item['step'] }}</span>
                    <h3 class="font-title text-title-md text-on-surface">{{ $item['title'] }}</h3>
                    <p class="font-body text-body-sm text-text-secondary">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 8. Why Choose DnrCodex + Native FAQ Accordion (5:7 Split) -->
<section class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-5 space-y-5">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">WHY CHOOSE US</span>
            <h2 class="font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                Built for Clarity, Speed, and Reliability.
            </h2>
            <p class="font-body text-body-md text-text-secondary">
                No bloated agency layers or hidden costs — just dedicated engineering, responsive communication, and digital products that deliver measurable business results.
            </p>
            <div class="grid grid-cols-3 gap-3 pt-2">
                <div class="rounded-xl border border-border-subtle bg-surface-card p-4">
                    <p class="font-headline text-headline-sm text-primary">{{ $stats['projects_done'] ?? $projects->count() }}</p>
                    <p class="font-body text-xs sm:text-body-sm text-text-secondary mt-1">Completed Projects</p>
                </div>
                <div class="rounded-xl border border-border-subtle bg-surface-card p-4">
                    <p class="font-headline text-headline-sm text-on-surface">{{ $stats['experience'] ?? '2.5+' }} <span class="text-base font-semibold text-primary">Yrs</span></p>
                    <p class="font-body text-xs sm:text-body-sm text-text-secondary mt-1">Experience</p>
                </div>
                <div class="rounded-xl border border-border-subtle bg-surface-card p-4">
                    <p class="font-headline text-headline-sm text-on-surface">{{ count($services) }}</p>
                    <p class="font-body text-xs sm:text-body-sm text-text-secondary mt-1">Core Services</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-xl border border-border-subtle bg-surface-card px-6 py-2 divide-y divide-border-subtle">
            <details name="home-faq" open class="group py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between font-title text-title-sm text-on-surface">
                    <span>What types of projects does DnrCodex build?</span>
                    <span class="material-symbols-outlined text-text-secondary group-open:rotate-180 transition-transform" aria-hidden="true">expand_more</span>
                </summary>
                <p class="pt-2.5 font-body text-body-sm text-text-secondary">We build responsive business websites, Laravel &amp; React web applications, Flutter mobile apps (Android &amp; iOS), custom CRM/ERP software, e-commerce platforms, and run full digital marketing &amp; SEO campaigns.</p>
            </details>
            <details name="home-faq" class="group py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between font-title text-title-sm text-on-surface">
                    <span>How long does a typical website or app take?</span>
                    <span class="material-symbols-outlined text-text-secondary group-open:rotate-180 transition-transform" aria-hidden="true">expand_more</span>
                </summary>
                <p class="pt-2.5 font-body text-body-sm text-text-secondary">Business websites typically launch in 2 to 4 weeks. Custom web applications, e-commerce stores, and mobile apps take 4 to 10 weeks depending on scope and integrations.</p>
            </details>
            <details name="home-faq" class="group py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between font-title text-title-sm text-on-surface">
                    <span>Do you offer ongoing maintenance and post-launch support?</span>
                    <span class="material-symbols-outlined text-text-secondary group-open:rotate-180 transition-transform" aria-hidden="true">expand_more</span>
                </summary>
                <p class="pt-2.5 font-body text-body-sm text-text-secondary">Yes. We provide ongoing maintenance, security updates, cloud hosting management, performance monitoring, and feature enhancements after launch.</p>
            </details>
            <details name="home-faq" class="group py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between font-title text-title-sm text-on-surface">
                    <span>Can you redesign or modernize our existing website or software?</span>
                    <span class="material-symbols-outlined text-text-secondary group-open:rotate-180 transition-transform" aria-hidden="true">expand_more</span>
                </summary>
                <p class="pt-2.5 font-body text-body-sm text-text-secondary">Absolutely. We audit your current platform, upgrade the UI/UX and backend architecture, and migrate your live data safely without disrupting daily operations.</p>
            </details>
        </div>
    </div>
</section>

<!-- 9. Reverse Direction Engineering Values Marquee (LTR) -->
<section aria-label="Core engineering values marquee" class="marquee-wrapper border-b border-border-subtle bg-surface-secondary py-7 overflow-hidden">
    <div class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-8 bg-gradient-to-r from-surface-secondary to-transparent" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-8 bg-gradient-to-l from-surface-secondary to-transparent" aria-hidden="true"></div>
        <div class="marquee-track-ltr items-center">
            @for ($copy = 0; $copy < 2; $copy++)
                <div class="flex items-center gap-8 pr-8 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                    @foreach (['INNOVATION', 'QUALITY', 'PERFORMANCE', 'SCALABILITY', 'SECURITY', 'RELIABILITY', 'DIGITAL GROWTH'] as $idx => $word)
                        <span class="font-headline text-headline-sm uppercase tracking-wider {{ $idx % 2 === 1 ? 'text-outline-white' : 'text-on-surface' }} whitespace-nowrap">{{ $word }}</span>
                        <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2L14.6 9.4L22 12L14.6 14.6L12 22L9.4 14.6L2 12L9.4 9.4L12 2Z"></path>
                        </svg>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>

<!-- 10. Real Client Testimonials Auto-Slider -->
@if (isset($testimonials) && $testimonials->count() > 0)
<section class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block border-l-2 border-primary pl-3">CLIENT FEEDBACK</span>
                <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                    Trusted by Growing Businesses
                </h2>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ url('/testimonials') }}"
                   class="inline-flex items-center gap-1.5 rounded-full border border-border-strong bg-surface-card px-5 py-2.5 font-label text-label-md text-on-surface hover:border-primary hover:text-primary transition-colors">
                    <span>All Testimonials</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
                <button type="button" id="home-test-prev" aria-label="Previous testimonial"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-border-strong bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                </button>
                <button type="button" id="home-test-next" aria-label="Next testimonial"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-border-strong bg-surface-card text-on-surface hover:border-primary hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </button>
            </div>
        </div>

        <div class="swiper home-testimonials-swiper pb-10">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $t)
                    @php
                        $tImg = $t->image
                            ? (\Illuminate\Support\Str::startsWith($t->image, ['http://', 'https://']) ? $t->image : asset($t->image))
                            : null;
                        $initials = collect(explode(' ', trim($t->name ?? 'DC')))
                            ->filter()
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->take(2)
                            ->implode('');
                    @endphp
                    <div class="swiper-slide h-auto">
                        <article class="h-full rounded-2xl border border-border-subtle bg-surface-card p-6 hover:border-primary/50 transition-colors flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-0.5 text-primary">
                                        @for ($s = 0; $s < ($t->rating ?? 5); $s++)
                                            <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                                        @endfor
                                    </div>
                                    <span class="material-symbols-outlined text-primary/30 text-[28px]" aria-hidden="true">format_quote</span>
                                </div>
                                <p class="font-body text-body-sm text-text-secondary leading-relaxed">
                                    “{{ $t->review }}”
                                </p>
                            </div>
                            <div class="pt-4 border-t border-border-subtle flex items-center gap-3.5">
                                @if ($tImg)
                                    <img src="{{ $tImg }}" alt="{{ $t->name }}" loading="lazy"
                                         class="h-11 w-11 rounded-full object-cover border border-primary/35 shrink-0">
                                @else
                                    <div class="h-11 w-11 rounded-full bg-primary-tint border border-primary/35 text-primary font-headline text-sm font-bold flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-title text-title-sm text-on-surface truncate">{{ $t->name }}</p>
                                    <p class="font-mono text-mono-sm text-text-secondary truncate">{{ $t->designation }}</p>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-center">
                <div class="home-testimonials-pagination !static !w-auto flex items-center gap-1.5"></div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- 11. Contact & CTA Section (Working Laravel Form + Real Ahmedabad Details) -->
<section id="contact" class="bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-5 space-y-5">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">START A CONVERSATION</span>
            <h2 class="font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                Let&#39;s Talk About Your Project.
            </h2>
            <p class="font-body text-body-md text-text-secondary">
                Share your goals, timeline, or technical questions. Our team in Ahmedabad will respond within one business day with practical next steps.
            </p>
            <div class="pt-2 space-y-3 font-body text-body-sm text-text-secondary">
                <a href="mailto:info@dnrcodex.in" class="flex items-center gap-3 hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">mail</span>
                    <span>info@dnrcodex.in</span>
                </a>
                <a href="tel:+919737080195" class="flex items-center gap-3 hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">call</span>
                    <span>+91 97370 80195</span>
                </a>
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px] mt-0.5" aria-hidden="true">location_on</span>
                    <span>Nikol Naroda Road, Ahmedabad, Gujarat, India</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-xl border border-border-subtle bg-surface-card p-8">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-primary/45 bg-primary-tint p-4 space-y-3">
                    <p class="font-body text-body-sm text-on-primary-tint m-0">{{ session('success') }}</p>
                    @if (session('whatsapp_url'))
                        <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 rounded-full bg-[#25D366] px-5 py-2 font-label text-sm font-semibold text-[#04130A] hover:brightness-110 transition">
                            <i class="fab fa-whatsapp text-base"></i>
                            <span>Send Instant Copy on WhatsApp</span>
                        </a>
                    @endif
                </div>
            @endif
            <form action="{{ route('frontend.enquiries.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" name="name" required placeholder="Full Name"
                           class="w-full rounded-lg border border-border-subtle bg-surface px-4 py-3 font-body text-body-md text-on-surface placeholder:text-text-secondary focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <input type="email" name="contact_mail" required placeholder="Email Address"
                           class="w-full rounded-lg border border-border-subtle bg-surface px-4 py-3 font-body text-body-md text-on-surface placeholder:text-text-secondary focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="tel" name="phone" placeholder="Phone Number"
                           class="w-full rounded-lg border border-border-subtle bg-surface px-4 py-3 font-body text-body-md text-on-surface placeholder:text-text-secondary focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <select name="service_needed"
                            class="w-full rounded-lg border border-border-subtle bg-surface px-4 py-3 font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                        @foreach ($services as $srv)
                            <option value="{{ $srv->service_name }}">{{ $srv->service_name }}</option>
                        @endforeach
                    </select>
                </div>
                <textarea name="message" rows="4" required placeholder="Tell us about your project, goals, and timeline..."
                          class="w-full rounded-lg border border-border-subtle bg-surface px-4 py-3 font-body text-body-md text-on-surface placeholder:text-text-secondary focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"></textarea>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-primary-action px-7 py-3 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                    <span>Send Inquiry</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        if (typeof Swiper === 'undefined') return;

        // 1. Our Services Auto-Slider
        const srvEl = document.querySelector('.home-services-swiper');
        if (srvEl) {
            new Swiper('.home-services-swiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: true,
                speed: 650,
                autoplay: {
                    delay: 3400,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                pagination: {
                    el: '.home-services-pagination',
                    clickable: true,
                    dynamicBullets: true,
                },
                navigation: {
                    nextEl: '#home-srv-next',
                    prevEl: '#home-srv-prev',
                },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1024: { slidesPerView: 3 },
                },
            });
        }

        // 2. Client Testimonials Auto-Slider
        const testEl = document.querySelector('.home-testimonials-swiper');
        if (testEl) {
            new Swiper('.home-testimonials-swiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: true,
                speed: 650,
                autoplay: {
                    delay: 3600,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                pagination: {
                    el: '.home-testimonials-pagination',
                    clickable: true,
                    dynamicBullets: true,
                },
                navigation: {
                    nextEl: '#home-test-next',
                    prevEl: '#home-test-prev',
                },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1024: { slidesPerView: 3 },
                },
            });
        }

        // 3. Featured Projects Auto-Slider + Category Filter Tabs
        const track = document.getElementById('home-projects-track');
        if (!track) return;

        // Snapshot all original slides once so category filtering never loses any project
        const allSlides = Array.from(track.children).map((el) => el.cloneNode(true));
        let swiperInstance = null;

        function mountSlider(filter) {
            if (swiperInstance) {
                swiperInstance.destroy(true, true);
                swiperInstance = null;
            }

            track.innerHTML = '';
            const matching = allSlides.filter((slide) => {
                const cat = slide.getAttribute('data-project-category');
                return filter === 'all' || cat === filter;
            });

            matching.forEach((slide) => track.appendChild(slide.cloneNode(true)));

            swiperInstance = new Swiper('.home-projects-swiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: matching.length > 3,
                speed: 650,
                autoplay: matching.length > 1 ? {
                    delay: 3000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                } : false,
                pagination: {
                    el: '.home-projects-pagination',
                    clickable: true,
                    dynamicBullets: true,
                },
                navigation: {
                    nextEl: '#home-proj-next',
                    prevEl: '#home-proj-prev',
                },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1024: { slidesPerView: 3 },
                },
            });
        }

        // Initial mount with All Projects
        mountSlider('all');

        // Category Filter Tabs
        const filterBtns = document.querySelectorAll('.project-filter-btn');
        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-project-filter');
                filterBtns.forEach((b) => {
                    b.setAttribute('aria-selected', 'false');
                    b.classList.remove('border-primary/50', 'bg-primary-tint', 'text-on-primary-tint');
                    b.classList.add('border-border-subtle', 'bg-surface-card', 'text-text-secondary');
                });
                btn.setAttribute('aria-selected', 'true');
                btn.classList.add('border-primary/50', 'bg-primary-tint', 'text-on-primary-tint');
                btn.classList.remove('border-border-subtle', 'bg-surface-card', 'text-text-secondary');

                mountSlider(filter);
            });
        });
    })();
</script>
@endpush
