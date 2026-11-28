@extends('layouts.landing')

@section('title', ($service->seo_title ?: $service->service_name . ' — DnrCodex Ahmedabad'))
@section('meta_description', ($service->seo_description ?: \Illuminate\Support\Str::limit(strip_tags($service->description), 155)))
@section('meta_keywords', $service->service_name . ', ' . $service->service_name . ' Ahmedabad, ' . $service->service_name . ' India, DnrCodex IT services')

@push('schema')
@php
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service->service_name,
        'description' => strip_tags($service->description ?? ''),
        'provider' => [
            '@type' => 'ProfessionalService',
            'name' => 'DnrCodex',
            'url' => url('/'),
        ],
        'areaServed' => ['Ahmedabad', 'Gujarat', 'India', 'Worldwide'],
        'url' => route('servicesFront.show', $service->slug ?: $service->id),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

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
    $subGridClass = ($subCount % 2 == 0 && $subCount <= 4)
        ? 'grid-cols-1 md:grid-cols-2 max-w-5xl mx-auto'
        : 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3';
@endphp

<section class="studio-page-header">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/services') }}">Services</a>
            <span>/</span>
            <span class="text-white">{{ $service->service_name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5">
                <div class="rounded-xl overflow-hidden border border-sky-400/25 bg-[#0A162C]">
                    <img src="{{ $serviceImg }}" alt="{{ $service->service_name }}" class="w-full h-72 sm:h-80 object-cover block">
                </div>
            </div>

            <div class="lg:col-span-7">
                <span class="studio-eyebrow">Enterprise Capability</span>
                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-4">
                    {{ $service->service_name }}
                </h1>
                <p class="text-zinc-400 text-base leading-relaxed mb-6">
                    {{ $service->description }}
                </p>

                <div class="flex flex-wrap gap-2 mb-7">
                    @foreach(['Laravel 12', 'React / Next.js', 'Docker & AWS', 'PostgreSQL', 'REST & GraphQL', 'Security Audited'] as $tech)
                        <span class="studio-tag">{{ $tech }}</span>
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ url('/contact') }}" class="studio-btn-primary">
                        <span>Request Proposal</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                    <a href="{{ url('/services') }}" class="studio-btn-outline">
                        <i class="fas fa-arrow-left text-xs"></i>
                        <span>All Services</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#040914] py-14 border-b border-sky-400/15">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="border-l-2 border-sky-400 pl-5">
                <h3 class="font-display text-base font-bold text-white mb-1.5">Decoupled API Architecture</h3>
                <p class="text-zinc-400 text-sm leading-relaxed m-0">Modular, API-first backend foundations engineered for clean scaling and third-party integrations.</p>
            </div>
            <div class="border-l-2 border-sky-400/25 pl-5">
                <h3 class="font-display text-base font-bold text-white mb-1.5">Zero-Downtime CI/CD</h3>
                <p class="text-zinc-400 text-sm leading-relaxed m-0">Automated build checks and predictable staging-to-production deployment workflows.</p>
            </div>
            <div class="border-l-2 border-sky-400/25 pl-5">
                <h3 class="font-display text-base font-bold text-white mb-1.5">Hardened Security</h3>
                <p class="text-zinc-400 text-sm leading-relaxed m-0">Encrypted data pipelines, role-based access control, and thorough pre-release QA audits.</p>
            </div>
        </div>
    </div>
</section>

@if($service->subservices && $service->subservices->count() > 0)
<section class="studio-surface-alt py-20 border-b border-sky-400/15">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <span class="studio-eyebrow">Specialized Modules</span>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-white m-0">
                Solutions within {{ $service->service_name }}
            </h2>
        </div>

        <div class="grid {{ $subGridClass }} gap-6">
            @foreach($service->subservices as $index => $sub)
            <div class="studio-card p-7 flex flex-col justify-between">
                <div>
                    <div class="text-xs font-bold text-sky-400 tracking-wider uppercase mb-3">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} &mdash; Module
                    </div>
                    <h3 class="font-display text-xl font-bold text-white mb-2.5">{{ $sub->subservice_name }}</h3>
                    <p class="text-zinc-400 text-sm leading-relaxed mb-6">{{ $sub->description }}</p>
                </div>
                <div class="pt-4 border-t border-sky-400/15 flex items-center justify-between text-sm">
                    <span class="text-xs font-medium text-zinc-500">Production Ready</span>
                    <a href="{{ route('SubServicesFront.show', $sub->slug ?: $sub->id) }}" class="font-semibold text-white hover:text-sky-400 no-underline">
                        View details <i class="fas fa-arrow-right text-xs ml-1"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($projects) && $projects->count() > 0)
<section class="bg-[#040914] py-20 border-b border-border-subtle">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="studio-eyebrow">Delivered Work</span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-white m-0">
                    Projects in {{ $service->service_name }} ({{ $projects->count() }})
                </h2>
            </div>
            <a href="{{ route('projects.index') }}" class="studio-btn-outline !py-2 !px-4 !text-xs">View Full Portfolio</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $proj)
                @php
                    $imgSrc = $proj->image
                        ? (\Illuminate\Support\Str::startsWith($proj->image, ['http://', 'https://']) ? $proj->image : asset('storage/' . $proj->image))
                        : asset('images/hero-workstation.jpg');
                    $techs = is_array($proj->technologies) ? array_slice($proj->technologies, 0, 3) : [];
                    $appCount = is_array($proj->apps_data) ? count($proj->apps_data) : 0;
                @endphp
                <article class="group overflow-hidden rounded-xl border border-border-subtle bg-surface-card hover:border-primary/50 transition-all flex flex-col">
                    <div class="relative h-56 w-full overflow-hidden bg-[#030712] border-b border-border-subtle p-3 flex items-center justify-center">
                        @if ($appCount > 1)
                            <span class="absolute top-3 right-3 z-10 inline-flex items-center gap-1 rounded-full bg-primary-action px-3 py-1 font-mono text-[11px] font-semibold text-white">
                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">apps</span>
                                <span>{{ $appCount }} Apps</span>
                            </span>
                        @endif
                        <img src="{{ $imgSrc }}" alt="{{ $proj->title }}" loading="lazy"
                             class="max-h-full max-w-full w-auto h-auto rounded-lg object-contain group-hover:scale-[1.03] transition-transform duration-300">
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between space-y-4">
                        <div class="space-y-2">
                            <span class="inline-block rounded bg-primary-tint px-2.5 py-1 font-mono text-mono-sm text-on-primary-tint">
                                {{ $proj->service->service_name ?? $service->service_name }}
                            </span>
                            <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors">
                                {{ $proj->title }}
                            </h3>
                            <p class="font-body text-body-sm text-text-secondary line-clamp-2">
                                {{ $proj->short_description ?: \Illuminate\Support\Str::limit(strip_tags($proj->description), 110) }}
                            </p>
                        </div>
                        <div class="space-y-3">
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
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($relatedServices) && $relatedServices->count() > 0)
<section class="bg-[#040914] py-20">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4 mb-10">
            <div>
                <span class="studio-eyebrow">Explore Further</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-white m-0">Related Services</h2>
            </div>
            <a href="{{ url('/services') }}" class="studio-btn-outline !py-2 !px-4 !text-xs">View All</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedServices->take(3) as $rel)
            <a href="{{ route('servicesFront.show', $rel->slug ?: $rel->id) }}" class="studio-card p-6 block no-underline group">
                <h4 class="font-display text-lg font-bold text-white mb-2 group-hover:text-sky-400 transition-colors">{{ $rel->service_name }}</h4>
                <p class="text-zinc-400 text-sm line-clamp-2 mb-4">{{ $rel->description }}</p>
                <span class="text-xs font-semibold text-white inline-flex items-center gap-1.5">
                    Explore <i class="fas fa-arrow-right text-[10px]"></i>
                </span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
