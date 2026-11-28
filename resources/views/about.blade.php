@extends('layouts.app')

@section('title', 'About DnrCodex | Full-Stack Engineering Studio in Ahmedabad')
@section('meta_description', 'Meet the engineers behind DnrCodex in Ahmedabad, Gujarat. 2.5+ years delivering 18+ production web platforms, Flutter mobile apps, and custom business software.')
@section('meta_keywords', 'About DnrCodex, software company Ahmedabad, IT studio Nikol Naroda Ahmedabad, full-stack developers Gujarat, Flutter Laravel React team India')

@section('content')
<!-- 1. Hero Section with Breadcrumb -->
<section class="border-b border-border-subtle bg-surface py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-5">
            <nav class="flex items-center gap-2 font-mono text-mono-sm text-text-secondary" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-on-surface transition-colors">Home</a>
                <span>/</span>
                <span class="text-primary">About Us</span>
            </nav>
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block border-l-2 border-primary pl-3">
                ABOUT DNRCODEX
            </span>
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface">
                Engineering Digital Products That Move Businesses Forward.
            </h1>
            <p class="font-body text-body-lg text-text-secondary max-w-xl">
                We are a full-stack software engineering and digital agency based in Ahmedabad, helping startups and enterprises turn ideas into fast, reliable web, mobile, and marketing systems.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ url('/contact') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-primary-action px-7 py-3 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                    <span>Work With Us</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ route('projects.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-border-strong bg-surface-card px-7 py-3 font-label text-label-md text-on-surface hover:border-primary/60 transition-colors">
                    <span>View Our Work</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-card p-3">
                <img src="{{ asset('images/hero-workstation.jpg') }}"
                     alt="DnrCodex engineering studio"
                     class="h-[340px] sm:h-[400px] w-full rounded-xl object-cover">
            </div>
        </div>
    </div>
</section>

<!-- 2. Who We Are (2-Column) -->
<section class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-5 space-y-4">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">WHO WE ARE</span>
            <h2 class="font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                Built on Clean Code, Honest Timelines, and Measurable Outcomes.
            </h2>
            <p class="font-body text-body-md text-text-secondary">
                DnrCodex was founded with a simple conviction: great software should be practical, maintainable, and directly tied to business growth — not bloated with unnecessary complexity.
            </p>
        </div>
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ([
                ['title' => 'Full-Stack Expertise', 'desc' => 'Laravel, React, Python Django, Node.js, and Flutter under one roof.'],
                ['title' => 'Business-First Thinking', 'desc' => 'Every UI screen and backend endpoint is designed for real conversions and operations.'],
                ['title' => 'Transparent Delivery', 'desc' => 'Weekly staging builds, clear sprint milestones, and direct access to developers.'],
                ['title' => 'Long-Term Partnership', 'desc' => 'We stay with you post-launch for updates, scaling, cloud ops, and SEO growth.'],
            ] as $item)
                <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-2">
                    <span class="material-symbols-outlined text-primary text-[22px]" aria-hidden="true">check_circle</span>
                    <h3 class="font-title text-title-sm text-on-surface">{{ $item['title'] }}</h3>
                    <p class="font-body text-body-sm text-text-secondary">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. Mission, Vision & Core Values (3-Card Grid) -->
<section class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-12 max-w-2xl">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">OUR FOUNDATION</span>
            <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                Mission, Vision &amp; Values
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-xl border border-border-subtle bg-surface-card p-7 space-y-3">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">flag</span>
                </div>
                <h3 class="font-title text-title-md text-on-surface">Our Mission</h3>
                <p class="font-body text-body-sm text-text-secondary">
                    Empower businesses of all sizes with reliable, modern web platforms, mobile applications, and digital marketing systems that accelerate sustainable growth.
                </p>
            </div>
            <div class="rounded-xl border border-border-subtle bg-surface-card p-7 space-y-3">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">visibility</span>
                </div>
                <h3 class="font-title text-title-md text-on-surface">Our Vision</h3>
                <p class="font-body text-body-sm text-text-secondary">
                    To be the most trusted long-term technology partner for ambitious companies seeking engineering excellence, design clarity, and dependable execution.
                </p>
            </div>
            <div class="rounded-xl border border-border-subtle bg-surface-card p-7 space-y-3">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">verified</span>
                </div>
                <h3 class="font-title text-title-md text-on-surface">Our Values</h3>
                <p class="font-body text-body-sm text-text-secondary">
                    Ownership, engineering discipline, transparent communication, continuous learning, and shipping products we are genuinely proud to stand behind.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 4. What Makes Us Different (6-Card Grid) -->
<section class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-12 max-w-2xl">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">WHY DNRCODEX</span>
            <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                What Makes Working With Us Different
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ([
                ['icon' => 'speed', 'title' => 'Performance First', 'desc' => 'Fast load times, optimized queries, and responsive UI across every screen size.'],
                ['icon' => 'shield', 'title' => 'Security by Design', 'desc' => 'Role-based access, clean validation, encrypted data handling, and safe deployments.'],
                ['icon' => 'design_services', 'title' => 'Modern UI/UX Craft', 'desc' => 'Clean, accessible, conversion-focused interfaces tailored to your brand identity.'],
                ['icon' => 'hub', 'title' => 'Scalable Architecture', 'desc' => 'Modular APIs and cloud-ready backends that grow smoothly with your user base.'],
                ['icon' => 'trending_up', 'title' => 'SEO & Growth Ready', 'desc' => 'Technical SEO, analytics integration, and digital marketing built into our delivery.'],
                ['icon' => 'handshake', 'title' => 'Dedicated Support', 'desc' => 'Direct WhatsApp, call, and email communication with zero ticket runaround.'],
            ] as $diff)
                <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-3 hover:border-primary/45 transition-colors">
                    <span class="material-symbols-outlined text-primary text-[24px]" aria-hidden="true">{{ $diff['icon'] }}</span>
                    <h3 class="font-title text-title-md text-on-surface">{{ $diff['title'] }}</h3>
                    <p class="font-body text-body-sm text-text-secondary">{{ $diff['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. Dual-Row Tech Marquee -->
@include('partials.tech_marquee')

<!-- 6. Final CTA Band -->
<section class="bg-surface-secondary py-20">
    <div class="mx-auto max-w-4xl px-6 lg:px-8 text-center space-y-6">
        <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">LET&#39;S BUILD TOGETHER</span>
        <h2 class="font-headline text-headline-md-mobile md:text-headline-lg text-on-surface">
            Have an Idea or Product You Want to Launch?
        </h2>
        <p class="font-body text-body-lg text-text-secondary max-w-2xl mx-auto">
            Talk directly with our engineering team in Ahmedabad to scope your website, mobile app, or digital growth roadmap.
        </p>
        <div class="flex flex-wrap justify-center gap-4 pt-2">
            <a href="{{ url('/contact') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary-action px-8 py-3.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                <span>Start a Conversation</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="https://wa.me/919737080195" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-full border border-border-strong bg-surface-card px-8 py-3.5 font-label text-label-md text-on-surface hover:border-primary/60 transition-colors">
                <span>Chat on WhatsApp</span>
            </a>
        </div>
    </div>
</section>
@endsection
