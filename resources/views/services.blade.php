@extends('layouts.app')

@section('title', 'IT, Web, Mobile App & Digital Marketing Services | DnrCodex')
@section('meta_description', 'Explore 9 core IT services at DnrCodex: Web Development, Flutter Mobile Apps, Digital Marketing & SEO, UI/UX Design, Custom CRM/ERP, E-Commerce, Cloud & AI.')
@section('meta_keywords', 'web development services Ahmedabad, Flutter app development India, digital marketing SEO services Ahmedabad, UI UX design agency, custom CRM ERP software Gujarat, ecommerce development')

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
@endphp

<!-- 1. Hero Section -->
<section class="border-b border-border-subtle bg-surface py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-7 space-y-5">
            <nav class="flex items-center gap-2 font-mono text-mono-sm text-text-secondary" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-on-surface transition-colors">Home</a>
                <span>/</span>
                <span class="text-primary">Services</span>
            </nav>
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block border-l-2 border-primary pl-3">
                WHAT WE DO
            </span>
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface">
                Complete IT, Software &amp; Digital Marketing Services.
            </h1>
            <p class="font-body text-body-lg text-text-secondary max-w-2xl">
                From high-converting websites and cross-platform Flutter apps to custom CRM/ERP software, cloud infrastructure, and SEO — everything your business needs to scale online.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ url('/contact') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-primary-action px-7 py-3 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                    <span>Request a Proposal</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ route('projects.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-border-strong bg-surface-card px-7 py-3 font-label text-label-md text-on-surface hover:border-primary/60 transition-colors">
                    <span>See Our Portfolio</span>
                </a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-card p-3">
                <img src="{{ asset('images/hero-workstation.jpg') }}"
                     alt="DnrCodex IT services"
                     class="h-[300px] sm:h-[340px] w-full rounded-xl object-cover">
            </div>
        </div>
    </div>
</section>

<!-- 2. Services Marquee -->
<section aria-label="Services list marquee" class="marquee-wrapper border-b border-border-subtle bg-surface-secondary py-6 overflow-hidden">
    <div class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-8 bg-gradient-to-r from-surface-secondary to-transparent" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-8 bg-gradient-to-l from-surface-secondary to-transparent" aria-hidden="true"></div>
        <div class="marquee-track-rtl items-center">
            @for ($copy = 0; $copy < 2; $copy++)
                <div class="flex items-center gap-8 pr-8 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                    @foreach ($services as $idx => $srv)
                        <span class="font-headline text-headline-sm uppercase tracking-wider {{ $idx % 2 === 1 ? 'text-outline-white' : 'text-on-surface' }} whitespace-nowrap">{{ strtoupper($srv->service_name) }}</span>
                        <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2L14.6 9.4L22 12L14.6 14.6L12 22L9.4 14.6L2 12L9.4 9.4L12 2Z"></path>
                        </svg>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>

<!-- 3. All 9 Real Services 3x3 Grid (With Sub-services Bullets) -->
<section class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-12 max-w-2xl">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">SERVICE CATALOG</span>
            <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                All {{ count($services) }} Core Services
            </h2>
            <p class="mt-2 font-body text-body-md text-text-secondary">
                Click any service to explore dedicated deliverables, sub-services, and implementation details.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($services as $idx => $service)
                @php
                    $subs = \App\Models\Subservice::where('service_id', $service->id)->where('status', '1')->limit(4)->get();
                @endphp
                <article class="group rounded-xl border border-border-subtle bg-surface-card p-6 hover:border-primary/45 hover:bg-surface-elevated transition-all flex flex-col justify-between">
                    <div>
                        <div class="mb-5 flex items-center justify-between">
                            <div class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">
                                    {{ $serviceIcons[$idx % count($serviceIcons)] }}
                                </span>
                            </div>
                            <span class="font-mono text-mono-sm text-text-secondary">0{{ $idx + 1 }}</span>
                        </div>

                        <h3 class="font-title text-title-md text-on-surface mb-2">
                            {{ $service->service_name }}
                        </h3>
                        <p class="font-body text-body-sm text-text-secondary mb-5">
                            {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 135) }}
                        </p>

                        @if ($subs->count() > 0)
                            <ul class="space-y-2 mb-6">
                                @foreach ($subs as $sub)
                                    <li class="flex items-center gap-2 font-body text-body-sm text-text-secondary">
                                        <span class="material-symbols-outlined text-primary text-[16px]" aria-hidden="true">check_circle</span>
                                        <a href="{{ route('SubServicesFront.show', $sub->slug ?: $sub->id) }}" class="hover:text-on-surface transition-colors truncate">
                                            {{ $sub->subservice_name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-border-subtle">
                        <a href="{{ route('servicesFront.show', $service->slug ?: $service->id) }}"
                           class="inline-flex items-center gap-1.5 font-label text-label-md text-primary group-hover:text-on-surface transition-colors">
                            <span>Explore Service</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. 6-Step Engineering Process -->
<section class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-12 max-w-2xl">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">DELIVERY METHODOLOGY</span>
            <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                How We Take Your Project From Idea to Production
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ([
                ['01', 'Requirement Discovery', 'Deep-dive into your goals, target audience, workflows, and competitive positioning.'],
                ['02', 'UX & Technical Blueprint', 'Interactive wireframes, database schema, API contracts, and milestone schedule.'],
                ['03', 'UI Design System', 'Brand-consistent dark/light design tokens, responsive layouts, and component kits.'],
                ['04', 'Full-Stack Development', 'Clean, modular code in Laravel, React, Python Django, Node.js, or Flutter.'],
                ['05', 'QA & Performance Audit', 'Cross-device testing, security checks, Core Web Vitals optimization, and staging sign-off.'],
                ['06', 'Deployment & Growth', 'Zero-downtime production launch, SEO indexing, analytics, and ongoing support.'],
            ] as $step)
                <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-2.5">
                    <span class="font-mono text-mono-sm text-primary">STEP {{ $step[0] }}</span>
                    <h3 class="font-title text-title-md text-on-surface">{{ $step[1] }}</h3>
                    <p class="font-body text-body-sm text-text-secondary">{{ $step[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. Final CTA -->
<section class="bg-surface py-20">
    <div class="mx-auto max-w-4xl px-6 lg:px-8 text-center space-y-6">
        <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">NEED A CUSTOM SOLUTION?</span>
        <h2 class="font-headline text-headline-md-mobile md:text-headline-lg text-on-surface">
            Let&#39;s Scope Your Project Together.
        </h2>
        <p class="font-body text-body-lg text-text-secondary">
            Tell us what you&#39;re building and we&#39;ll send back a clear technical plan, timeline, and estimate.
        </p>
        <div class="pt-2">
            <a href="{{ url('/contact') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary-action px-8 py-3.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                <span>Get a Free Consultation</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</section>
@endsection
