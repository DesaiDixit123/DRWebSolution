@extends('layouts.app')

@section('title', $project->title . ' — Case Study | DnrCodex Portfolio')
@section('meta_description', \Illuminate\Support\Str::limit($project->short_description ?: strip_tags($project->description), 155))
@section('meta_keywords', $project->title . ', ' . ($project->service->service_name ?? 'Software Project') . ', ' . implode(', ', is_array($project->technologies) ? $project->technologies : []) . ', DnrCodex')
@section('og_image', $project->image ? (\Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://']) ? $project->image : asset('storage/' . $project->image)) : asset('images/hero-workstation.jpg'))

@push('schema')
@php
    $projectSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        'name' => $project->title,
        'description' => $project->short_description ?: \Illuminate\Support\Str::limit(strip_tags($project->description), 200),
        'url' => route('projects.show', $project->slug ?: $project->id),
        'image' => $project->image ? (\Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://']) ? $project->image : asset('storage/' . $project->image)) : asset('images/hero-workstation.jpg'),
        'creator' => [
            '@type' => 'Organization',
            'name' => 'DnrCodex',
            'url' => url('/'),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($projectSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $resolveImg = function ($img) {
        if (empty($img)) return null;
        return \Illuminate\Support\Str::startsWith($img, ['http://', 'https://']) ? $img : asset('storage/' . $img);
    };

    $rawApps = is_array($project->apps_data) ? $project->apps_data : [];
    $normalizedApps = [];
    foreach ($rawApps as $aIdx => $appItem) {
        $appName = $appItem['name'] ?? ('App ' . ($aIdx + 1));
        $appUrl = $appItem['playStoreUrl'] ?? ($appItem['url'] ?? $project->project_url);
        $appShots = [];
        foreach (($appItem['screenshots'] ?? []) as $s) {
            $r = $resolveImg($s);
            if ($r && !in_array($r, $appShots, true)) {
                $appShots[] = $r;
            }
        }
        $normalizedApps[] = [
            'slug' => \Illuminate\Support\Str::slug($appName) . '-' . $aIdx,
            'name' => $appName,
            'url' => $appUrl,
            'screenshots' => $appShots,
        ];
    }

    $hasMultiApps = count($normalizedApps) > 1;

    // Build flat screenshot list with app metadata
    $allScreens = [];
    $seenUrls = [];

    if ($hasMultiApps) {
        foreach ($normalizedApps as $app) {
            foreach ($app['screenshots'] as $sIdx => $url) {
                if (!in_array($url, $seenUrls, true)) {
                    $seenUrls[] = $url;
                    $allScreens[] = [
                        'url' => $url,
                        'app_slug' => $app['slug'],
                        'app_name' => $app['name'],
                        'label' => $app['name'] . ' • Screen ' . str_pad($sIdx + 1, 2, '0', STR_PAD_LEFT),
                    ];
                }
            }
        }
    }

    if (count($allScreens) === 0) {
        $fallbackList = [];
        if (is_array($project->gallery_images)) {
            foreach ($project->gallery_images as $g) {
                $r = $resolveImg($g);
                if ($r && !in_array($r, $fallbackList, true)) $fallbackList[] = $r;
            }
        }
        $mainResolved = $resolveImg($project->image);
        if ($mainResolved && !in_array($mainResolved, $fallbackList, true)) {
            array_unshift($fallbackList, $mainResolved);
        }
        if (count($fallbackList) === 0) {
            $fallbackList[] = asset('images/hero-workstation.jpg');
        }
        foreach ($fallbackList as $fIdx => $url) {
            $allScreens[] = [
                'url' => $url,
                'app_slug' => 'all',
                'app_name' => $project->title,
                'label' => 'Screen ' . str_pad($fIdx + 1, 2, '0', STR_PAD_LEFT),
            ];
        }
    }

    $heroScreen = $allScreens[0];
    $techs = is_array($project->technologies) ? $project->technologies : [];
    $categoryName = $project->service->service_name ?? 'Software Engineering';
@endphp

<!-- 1. Project Hero & Breadcrumb -->
<section class="border-b border-border-subtle bg-surface py-14 lg:py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 space-y-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-4 max-w-3xl">
                <nav class="flex items-center gap-2 font-mono text-mono-sm text-text-secondary" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}" class="hover:text-on-surface transition-colors">Home</a>
                    <span>/</span>
                    <a href="{{ route('projects.index') }}" class="hover:text-on-surface transition-colors">Portfolio</a>
                    <span>/</span>
                    <span class="text-primary">{{ $project->title }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-block rounded bg-primary-tint px-3 py-1 font-mono text-mono-sm text-on-primary-tint">
                        {{ $categoryName }}
                    </span>
                    @if ($hasMultiApps)
                        <span class="inline-flex items-center gap-1 rounded-full bg-primary-action px-3 py-1 font-mono text-mono-sm font-semibold text-white">
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">apps</span>
                            <span>{{ count($normalizedApps) }} Apps Suite</span>
                        </span>
                    @endif
                </div>

                <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface">
                    {{ $project->title }}
                </h1>

                @if ($project->short_description)
                    <p class="font-body text-body-lg text-text-secondary">
                        {{ $project->short_description }}
                    </p>
                @endif
            </div>

            <!-- Action Buttons (Single or Multi-App Dynamic Live Links) -->
            <div class="flex flex-wrap items-center gap-3 shrink-0" id="dnr-live-actions">
                @if ($hasMultiApps)
                    @foreach ($normalizedApps as $app)
                        @if (!empty($app['url']))
                            <a href="{{ $app['url'] }}"
                               target="_blank"
                               rel="noopener"
                               data-app-live="{{ $app['slug'] }}"
                               class="dnr-app-live-btn inline-flex items-center gap-2 rounded-full bg-primary-action px-5 py-2.5 font-label text-label-md text-on-primary-action transition-colors">
                                <span>{{ $app['name'] }}</span>
                                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">open_in_new</span>
                            </a>
                        @endif
                    @endforeach
                @elseif (!empty($project->project_url))
                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-full bg-primary-action px-6 py-3 font-label text-label-md text-on-primary-action transition-colors">
                        <span>Visit Live Project</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                    </a>
                @endif
                <a href="{{ route('projects.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-border-strong bg-surface-card px-5 py-2.5 font-label text-label-md text-on-surface hover:border-primary/60 transition-colors">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Back to Portfolio</span>
                </a>
            </div>
        </div>

        <!-- Multi-App Switcher Tabs (All + Each App Name) -->
        @if ($hasMultiApps)
            <div class="rounded-2xl border border-border-subtle bg-surface-card p-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter screens by app">
                    <button type="button"
                            data-app-tab="all"
                            aria-selected="true"
                            class="dnr-app-tab rounded-full border border-primary/60 bg-primary-tint px-4 py-2 font-label text-label-md text-on-primary-tint transition-colors">
                        All ({{ count($allScreens) }})
                    </button>
                    @foreach ($normalizedApps as $app)
                        <button type="button"
                                data-app-tab="{{ $app['slug'] }}"
                                aria-selected="false"
                                class="dnr-app-tab rounded-full border border-border-subtle bg-surface px-4 py-2 font-label text-label-md text-text-secondary hover:border-border-strong hover:text-on-surface transition-colors">
                            {{ $app['name'] }} ({{ count($app['screenshots']) }})
                        </button>
                    @endforeach
                </div>
                <span id="dnr-active-app-label" class="font-mono text-mono-sm text-primary">
                    Showing all {{ count($normalizedApps) }} apps
                </span>
            </div>
        @endif

        <!-- Interactive Hero Stage + Thumbnail Switcher (Zero Cropping, Opens in New Tab) -->
        <div class="space-y-4">
            <div class="overflow-hidden rounded-2xl border border-border-subtle bg-[#030712] p-4">
                <a href="{{ $heroScreen['url'] }}"
                   target="_blank"
                   rel="noopener"
                   id="dnr-hero-preview-link"
                   class="group relative flex w-full items-center justify-center overflow-hidden rounded-xl focus:outline-none min-h-[320px] max-h-[540px]">
                    <img id="dnr-hero-preview-img"
                         src="{{ $heroScreen['url'] }}"
                         alt="{{ $project->title }} — {{ $heroScreen['label'] }}"
                         class="max-h-[500px] max-w-full w-auto h-auto rounded-lg object-contain transition-transform duration-300 group-hover:scale-[1.01]">
                    <span id="dnr-hero-screen-badge"
                          class="absolute top-3 left-3 rounded-full border border-border-strong bg-surface/90 px-3.5 py-1 font-mono text-mono-sm text-on-surface backdrop-blur">
                        {{ $heroScreen['label'] }}
                    </span>
                    <span class="absolute bottom-4 right-4 inline-flex items-center gap-1.5 rounded-full border border-border-strong bg-surface/90 px-4 py-1.5 font-mono text-mono-sm text-on-surface backdrop-blur group-hover:border-primary group-hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                        <span>Open Image in New Tab</span>
                    </span>
                </a>
            </div>

            @if (count($allScreens) > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-1" id="dnr-thumb-strip">
                    @foreach ($allScreens as $sIdx => $screen)
                        <button type="button"
                                data-thumb-index="{{ $sIdx }}"
                                data-thumb-src="{{ $screen['url'] }}"
                                data-thumb-label="{{ $screen['label'] }}"
                                data-app-slug="{{ $screen['app_slug'] }}"
                                class="dnr-thumb-btn shrink-0 h-20 w-28 rounded-xl border {{ $sIdx === 0 ? 'border-primary ring-2 ring-primary/35' : 'border-border-subtle hover:border-border-strong' }} bg-[#030712] p-1.5 flex items-center justify-center transition-all">
                            <img src="{{ $screen['url'] }}"
                                 alt="{{ $screen['label'] }}"
                                 loading="lazy"
                                 class="max-h-full max-w-full w-auto h-auto rounded object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Project Information Strip -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl border border-border-subtle bg-surface-card p-5">
                <span class="font-mono text-mono-sm text-text-secondary block">CATEGORY</span>
                <p class="mt-1 font-title text-title-sm text-on-surface">{{ $categoryName }}</p>
            </div>
            <div class="rounded-xl border border-border-subtle bg-surface-card p-5">
                <span class="font-mono text-mono-sm text-text-secondary block">STATUS</span>
                <p class="mt-1 font-title text-title-sm text-primary capitalize">{{ $project->status ?? 'Completed' }}</p>
            </div>
            <div class="rounded-xl border border-border-subtle bg-surface-card p-5">
                <span class="font-mono text-mono-sm text-text-secondary block">{{ $hasMultiApps ? 'APPS INCLUDED' : 'SCREENSHOTS' }}</span>
                <p class="mt-1 font-title text-title-sm text-on-surface">
                    {{ $hasMultiApps ? count($normalizedApps) . ' Apps (' . count($allScreens) . ' Screens)' : count($allScreens) . ' Full Screens' }}
                </p>
            </div>
            <div class="rounded-xl border border-border-subtle bg-surface-card p-5">
                <span class="font-mono text-mono-sm text-text-secondary block">DELIVERY</span>
                <p class="mt-1 font-title text-title-sm text-on-surface">DnrCodex Engineering</p>
            </div>
        </div>
    </div>
</section>

<!-- 2. Full Project Screenshots Gallery (Filterable by App, Opens in New Tab) -->
@if (count($allScreens) > 1)
<section class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">SCREENSHOT GALLERY</span>
                <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                    Explore All {{ count($allScreens) }} Screens
                </h2>
                <p class="mt-2 font-body text-body-md text-text-secondary">
                    Click any screen below to open the full-resolution screenshot in a new tab.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="dnr-gallery-grid">
            @foreach ($allScreens as $sIdx => $screen)
                <a href="{{ $screen['url'] }}"
                   target="_blank"
                   rel="noopener"
                   data-app-slug="{{ $screen['app_slug'] }}"
                   class="dnr-gallery-card group relative block overflow-hidden rounded-xl border border-border-subtle bg-[#030712] p-4 hover:border-primary/60 transition-all text-left">
                    <div class="h-72 w-full flex items-center justify-center overflow-hidden">
                        <img src="{{ $screen['url'] }}"
                             alt="{{ $project->title }} — {{ $screen['label'] }}"
                             loading="lazy"
                             class="max-h-full max-w-full w-auto h-auto rounded-lg object-contain group-hover:scale-[1.03] transition-transform duration-300">
                    </div>
                    <div class="mt-3 pt-3 border-t border-border-subtle flex items-center justify-between gap-2">
                        <span class="font-mono text-mono-sm text-text-secondary truncate">{{ $screen['label'] }}</span>
                        <span class="inline-flex items-center gap-1 font-mono text-mono-sm text-primary shrink-0">
                            <span>Open</span>
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">open_in_new</span>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 3. Project Overview & Technology Stack -->
<section class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-7 space-y-5">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">PROJECT OVERVIEW</span>
            <h2 class="font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                Scope, Architecture &amp; Execution
            </h2>
            <div class="font-body text-body-md text-text-secondary space-y-4 leading-relaxed">
                {!! $project->description ?: '<p>' . e($project->short_description) . '</p>' !!}
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            @if (count($techs))
                <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-4">
                    <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">TECHNOLOGY STACK</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($techs as $t)
                            <span class="rounded-lg border border-border-subtle bg-surface px-3.5 py-2 font-mono text-mono-sm text-on-surface">
                                {{ $t }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasMultiApps)
                <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-4">
                    <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">LIVE APP LINKS</span>
                    <div class="space-y-2.5">
                        @foreach ($normalizedApps as $app)
                            <a href="{{ $app['url'] }}" target="_blank" rel="noopener"
                               class="flex items-center justify-between rounded-lg border border-border-subtle bg-surface px-4 py-3 hover:border-primary/60 transition-colors">
                                <span class="font-title text-title-sm text-on-surface">{{ $app['name'] }}</span>
                                <span class="inline-flex items-center gap-1 font-mono text-mono-sm text-primary">
                                    <span>Play Store</span>
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">open_in_new</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-4">
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">KEY DELIVERABLES</span>
                <ul class="space-y-2.5 font-body text-body-sm text-text-secondary">
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-primary text-[18px]" aria-hidden="true">check_circle</span>
                        <span>Responsive UI/UX optimized for desktop &amp; mobile devices</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-primary text-[18px]" aria-hidden="true">check_circle</span>
                        <span>Clean backend architecture with secure API &amp; database layer</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-primary text-[18px]" aria-hidden="true">check_circle</span>
                        <span>Production deployment, speed optimization &amp; QA verification</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 4. Related Projects -->
@if (isset($others) && $others->count() > 0)
<section class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">MORE WORK</span>
                <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                    Related Projects
                </h2>
            </div>
            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:text-on-surface transition-colors">
                <span>View All Projects</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($others as $rel)
                @php
                    $relImg = $rel->image
                        ? (\Illuminate\Support\Str::startsWith($rel->image, ['http://', 'https://']) ? $rel->image : asset('storage/' . $rel->image))
                        : asset('images/hero-workstation.jpg');
                    $relApps = is_array($rel->apps_data) ? count($rel->apps_data) : 0;
                @endphp
                <article class="group overflow-hidden rounded-xl border border-border-subtle bg-surface-card hover:border-primary/50 transition-all flex flex-col">
                    <div class="relative h-56 w-full overflow-hidden bg-[#030712] border-b border-border-subtle p-3 flex items-center justify-center">
                        @if ($relApps > 1)
                            <span class="absolute top-3 right-3 z-10 inline-flex items-center gap-1 rounded-full bg-primary-action px-3 py-1 font-mono text-[11px] font-semibold text-white">
                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">apps</span>
                                <span>{{ $relApps }} Apps</span>
                            </span>
                        @endif
                        <img src="{{ $relImg }}" alt="{{ $rel->title }}" loading="lazy" class="max-h-full max-w-full w-auto h-auto rounded-lg object-contain group-hover:scale-[1.03] transition-transform duration-300">
                    </div>
                    <div class="p-6 flex flex-col flex-1 justify-between space-y-4">
                        <div class="space-y-2">
                            <span class="inline-block rounded bg-primary-tint px-2.5 py-1 font-mono text-mono-sm text-on-primary-tint">
                                {{ $rel->service->service_name ?? 'Project' }}
                            </span>
                            <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors">
                                {{ $rel->title }}
                            </h3>
                        </div>
                        <a href="{{ route('projects.show', $rel->slug ?: $rel->id) }}"
                           class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:text-on-surface transition-colors">
                            <span>View Project</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 5. CTA -->
<section class="bg-surface py-20">
    <div class="mx-auto max-w-4xl px-6 lg:px-8 text-center space-y-6">
        <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">BUILD SOMETHING SIMILAR</span>
        <h2 class="font-headline text-headline-md-mobile md:text-headline-lg text-on-surface">
            Need a Custom Web Platform or Mobile App Like This?
        </h2>
        <div class="pt-2">
            <a href="{{ url('/contact') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary-action px-8 py-3.5 font-label text-label-md text-on-primary-action transition-colors">
                <span>Start a Project</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const heroImg = document.getElementById('dnr-hero-preview-img');
        const heroLink = document.getElementById('dnr-hero-preview-link');
        const heroBadge = document.getElementById('dnr-hero-screen-badge');
        const thumbBtns = Array.from(document.querySelectorAll('.dnr-thumb-btn'));
        const galleryCards = Array.from(document.querySelectorAll('.dnr-gallery-card'));
        const appTabs = Array.from(document.querySelectorAll('.dnr-app-tab'));
        const appLiveBtns = Array.from(document.querySelectorAll('.dnr-app-live-btn'));
        const activeLabel = document.getElementById('dnr-active-app-label');

        function selectThumb(btn) {
            if (!btn) return;
            const src = btn.getAttribute('data-thumb-src');
            const label = btn.getAttribute('data-thumb-label') || '';
            if (heroImg && src) {
                heroImg.src = src;
                heroImg.alt = label;
            }
            if (heroLink && src) heroLink.href = src;
            if (heroBadge && label) heroBadge.textContent = label;

            thumbBtns.forEach((b) => {
                b.classList.remove('border-primary', 'ring-2', 'ring-primary/35');
                b.classList.add('border-border-subtle');
            });
            btn.classList.add('border-primary', 'ring-2', 'ring-primary/35');
            btn.classList.remove('border-border-subtle');
        }

        thumbBtns.forEach((btn) => {
            btn.addEventListener('click', () => selectThumb(btn));
        });

        // Multi-App Tab Switcher (All + Individual App Tabs)
        appTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const selectedSlug = tab.getAttribute('data-app-tab');

                appTabs.forEach((t) => {
                    t.setAttribute('aria-selected', 'false');
                    t.classList.remove('border-primary/60', 'bg-primary-tint', 'text-on-primary-tint');
                    t.classList.add('border-border-subtle', 'bg-surface', 'text-text-secondary');
                });
                tab.setAttribute('aria-selected', 'true');
                tab.classList.add('border-primary/60', 'bg-primary-tint', 'text-on-primary-tint');
                tab.classList.remove('border-border-subtle', 'bg-surface', 'text-text-secondary');

                // Filter Live Play Store buttons
                appLiveBtns.forEach((liveBtn) => {
                    const slug = liveBtn.getAttribute('data-app-live');
                    liveBtn.classList.toggle('hidden', selectedSlug !== 'all' && slug !== selectedSlug);
                });

                // Filter Thumbnails & auto-select first visible thumbnail
                let firstVisibleThumb = null;
                thumbBtns.forEach((thumb) => {
                    const slug = thumb.getAttribute('data-app-slug');
                    const show = selectedSlug === 'all' || slug === selectedSlug;
                    thumb.classList.toggle('hidden', !show);
                    if (show && !firstVisibleThumb) firstVisibleThumb = thumb;
                });
                if (firstVisibleThumb) selectThumb(firstVisibleThumb);

                // Filter Gallery Grid
                galleryCards.forEach((card) => {
                    const slug = card.getAttribute('data-app-slug');
                    card.classList.toggle('hidden', selectedSlug !== 'all' && slug !== selectedSlug);
                });

                if (activeLabel) {
                    activeLabel.textContent = selectedSlug === 'all'
                        ? 'Showing all apps'
                        : 'Filtered: ' + tab.textContent.trim();
                }
            });
        });
    })();
</script>
@endpush
