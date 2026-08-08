@extends('layouts.landing')

@section('title', $service->service_name . ' — DRWebSolution')

@section('content')

@php
    if ($service->image && file_exists(public_path('storage/' . $service->image))) {
        $serviceImg = asset('storage/' . $service->image);
    } else {
        $name = strtolower($service->service_name ?? '');
        if (str_contains($name, 'web') || str_contains($name, 'laravel') || str_contains($name, 'php') || str_contains($name, 'frontend')) {
            $serviceImg = asset('images/services/web_dev.jpg');
        } elseif (str_contains($name, 'mobile') || str_contains($name, 'app') || str_contains($name, 'flutter') || str_contains($name, 'react')) {
            $serviceImg = asset('images/services/mobile_app.jpg');
        } elseif (str_contains($name, 'cloud') || str_contains($name, 'devops') || str_contains($name, 'aws') || str_contains($name, 'server')) {
            $serviceImg = asset('images/services/cloud_devops.jpg');
        } elseif (str_contains($name, 'ui') || str_contains($name, 'ux') || str_contains($name, 'design') || str_contains($name, 'figma')) {
            $serviceImg = asset('images/services/ui_design.jpg');
        } elseif (str_contains($name, 'security') || str_contains($name, 'hardening') || str_contains($name, 'api') || str_contains($name, 'microservice')) {
            $serviceImg = asset('images/services/default3.jpg');
        } elseif (str_contains($name, 'marketing') || str_contains($name, 'seo')) {
            $serviceImg = asset('images/services/digital_marketing.jpg');
        } elseif (str_contains($name, 'ecommerce') || str_contains($name, 'shop')) {
            $serviceImg = asset('images/services/ecommerce.jpg');
        } else {
            $serviceImg = asset('images/services/default.jpg');
        }
    }

    $subCount = $service->subservices ? $service->subservices->count() : 0;
    // 2x2 grid for 2 or 4 modules for perfect 2-row symmetry
    $subGridClass = ($subCount % 2 == 0 && $subCount <= 4)
        ? 'grid-cols-1 md:grid-cols-2 max-w-5xl mx-auto'
        : 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3';
@endphp

<style>
    .service-hero-glow {
        position: absolute;
        top: -80px;
        left: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(ellipse, rgba(63,63,70,0.2) 0%, transparent 70%);
        pointer-events: none;
    }

    .service-details-flex {
        display: flex !important;
        flex-direction: row !important;
        align-items: flex-start !important;
        gap: 44px !important;
        margin-bottom: 50px !important;
    }

    @media (max-width: 991px) {
        .service-details-flex {
            flex-direction: column !important;
        }
        .service-img-box {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
        }
    }
</style>

<!-- 1. SERVICE HERO -->
<section class="relative bg-transparent overflow-hidden" style="padding-top: 180px; padding-bottom: 70px;">
    <div class="service-hero-glow"></div>
    <div class="container mx-auto px-4 relative z-10">
        
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-zinc-500 mb-8 font-heading">
            <a href="{{ url('/') }}" class="hover:text-zinc-300 transition-colors text-decoration-none text-zinc-500">Home</a>
            <span>/</span>
            <a href="{{ url('/services') }}" class="hover:text-zinc-300 transition-colors text-decoration-none text-zinc-500">Services</a>
            <span>/</span>
            <span class="text-zinc-300">{{ $service->service_name }}</span>
        </div>

        <!-- Side-by-Side Flex Layout -->
        <div class="service-details-flex">
            
            <!-- LEFT SIDE: Larger Image Box (480px width, 320px height) -->
            <div class="service-img-box" style="width: 480px !important; min-width: 480px !important; max-width: 480px !important; flex-shrink: 0 !important;" data-aos="fade-right">
                <div class="relative rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl group" style="height: 320px; width: 100%;">
                    <img src="{{ $serviceImg }}" alt="{{ $service->service_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" style="height: 320px; width: 100%; object-fit: cover;">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/80 via-transparent to-transparent"></div>
                    
                    <!-- Floating Badge on Image -->
                    <div class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-zinc-950/90 border border-zinc-800 text-xs font-bold text-white font-heading backdrop-blur-md">
                        <i class="fas fa-shield-alt text-white text-xs"></i> 99.9% Production SLA
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE: Details (Reduced Badge, Increased Title Size) -->
            <div style="flex: 1 !important; min-width: 0 !important;" data-aos="fade-left">
                
                <!-- Compact Top Pill Badge with comfortable padding -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-zinc-800 bg-zinc-950/80 text-zinc-400 font-bold text-[9px] uppercase tracking-[0.2em] mb-4 font-heading">
                    <span class="w-1.5 h-1.5 rounded-full bg-white inline-block"></span>
                    Enterprise Solution
                </div>

                <!-- Increased Title Font Size (Web Development) -->
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-medium text-white mb-4 font-serif-display leading-tight tracking-tight">
                    {{ $service->service_name }}
                </h1>

                <!-- Description paragraph -->
                <p class="text-zinc-300 text-xs md:text-sm leading-relaxed mb-5 font-body">
                    {{ $service->description }}
                </p>

                <!-- Core Technologies Badges with comfortable padding -->
                <div class="mb-6">
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-zinc-500 mb-2.5 block font-heading">Technologies &amp; Standards</span>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3.5 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-[10px] font-semibold text-zinc-300 font-heading">Laravel 11</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-[10px] font-semibold text-zinc-300 font-heading">React / Next.js</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-[10px] font-semibold text-zinc-300 font-heading">Docker &amp; AWS</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-[10px] font-semibold text-zinc-300 font-heading">PostgreSQL</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-[10px] font-semibold text-zinc-300 font-heading">REST &amp; GraphQL</span>
                        <span class="px-3.5 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-[10px] font-semibold text-zinc-300 font-heading">SOC2 / ISO Security</span>
                    </div>
                </div>

                <!-- CTAs -->
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ url('/contact') }}" class="px-5 py-2.5 rounded-xl bg-white text-black font-extrabold text-[11px] uppercase tracking-wider hover:bg-zinc-200 transition-all text-decoration-none shadow-lg">
                        Request Proposal <i class="fas fa-arrow-right ml-2 text-[9px]"></i>
                    </a>
                    <a href="{{ url('/services') }}" class="px-5 py-2.5 rounded-xl border border-zinc-800 text-zinc-400 font-bold text-[11px] uppercase tracking-wider hover:text-white hover:border-zinc-700 transition-all text-decoration-none">
                        <i class="fas fa-arrow-left mr-2 text-[9px]"></i> All Services
                    </a>
                </div>
            </div>

        </div>

        <!-- SEPARATE SPECIFICATIONS SECTION -->
        <div class="pro-card p-6 rounded-2xl" data-aos="fade-up">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-zinc-900">
                <div>
                    <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-zinc-500 font-heading block mb-1">ENGINEERING STANDARDS</span>
                    <h3 class="text-lg font-serif-display font-medium text-white m-0">Verified System Specifications</h3>
                </div>
                <span class="px-3 py-1 rounded-full bg-zinc-900 border border-zinc-800 text-[10px] font-bold uppercase tracking-widest text-zinc-400 font-heading">
                    SLA &amp; COMPLIANCE READY
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-white shrink-0">
                        <i class="fas fa-layer-group text-xs"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-white mb-1 font-heading">Decoupled API Architecture</h4>
                        <p class="text-[11px] text-zinc-400 m-0 font-body leading-relaxed">Built with microservices and API-first principles for infinite scalability.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-white shrink-0">
                        <i class="fas fa-bolt text-xs"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-white mb-1 font-heading">Zero-Downtime Deployment</h4>
                        <p class="text-[11px] text-zinc-400 m-0 font-body leading-relaxed">Automated CI/CD pipelines ensuring high concurrency and 99.9% uptime.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-white shrink-0">
                        <i class="fas fa-shield-alt text-xs"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-white mb-1 font-heading">SOC2 &amp; ISO Compliance</h4>
                        <p class="text-[11px] text-zinc-400 m-0 font-body leading-relaxed">End-to-end data encryption, OAuth2 authentication, and regular security audits.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- 2. SPECIALIZED SUBSERVICES -->
@if($service->subservices && $service->subservices->count() > 0)
<section class="py-20 bg-transparent border-t border-zinc-900/60">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-zinc-500 font-bold uppercase tracking-[0.2em] text-[10px] mb-3 block font-heading">Specialized Modules</span>
            <h2 class="text-3xl md:text-4xl font-medium text-white font-serif-display">Solutions within {{ $service->service_name }}</h2>
        </div>

        <div class="grid {{ $subGridClass }} gap-8">
            @foreach($service->subservices as $index => $sub)
            <div class="module-card group relative p-8 rounded-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div>
                    <!-- Header Row -->
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-xs font-bold uppercase tracking-widest text-zinc-500 font-heading">
                            0{{ $index + 1 }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-500 font-heading">MODULE</span>
                    </div>

                    <!-- Title matching theme font family -->
                    <h3 class="text-2xl font-serif-display font-medium text-white mb-3 tracking-tight leading-snug group-hover:text-zinc-100 transition-colors">{{ $sub->subservice_name }}</h3>
                    <p class="text-zinc-400 text-xs md:text-sm leading-relaxed font-body mb-6">
                        {{ $sub->description }}
                    </p>
                </div>

                <!-- Footer status row -->
                <div class="pt-4 border-t border-zinc-900/80 text-xs font-semibold text-zinc-500 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-[10px] text-zinc-400"></i> Production Ready
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 3. RELATED SERVICES -->
@if(isset($relatedServices) && $relatedServices->count() > 0)
<section class="py-20 bg-transparent border-t border-zinc-900/60">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="text-zinc-500 font-bold uppercase tracking-[0.2em] text-[10px] mb-2 block font-heading">Explore Further</span>
                <h2 class="text-2xl md:text-3xl font-medium text-white font-serif-display">Related Services</h2>
            </div>
            <a href="{{ url('/services') }}" class="text-xs font-semibold text-zinc-400 hover:text-white transition-colors text-decoration-none">
                View All <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedServices->take(3) as $rel)
            <a href="{{ route('servicesFront.show', $rel->id) }}" class="pro-card p-6 rounded-xl text-decoration-none group block transition-all">
                <div class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-zinc-900 border border-zinc-800 text-white mb-4 shrink-0 shadow-sm">
                    <i class="{{ $rel->icon ?? 'fas fa-cube' }} text-xs"></i>
                </div>
                <h4 class="text-lg font-serif-display font-medium text-white mb-2 group-hover:text-zinc-200 transition-colors">{{ $rel->service_name }}</h4>
                <p class="text-zinc-500 text-xs line-clamp-2 font-body mb-4">{{ $rel->description }}</p>
                <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 group-hover:text-white transition-colors inline-flex items-center gap-1 font-heading">
                    Learn More <i class="fas fa-arrow-right text-[8px]"></i>
                </span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection