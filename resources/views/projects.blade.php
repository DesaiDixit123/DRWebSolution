@extends('layouts.app')

@section('title', 'Portfolio — 18+ Live Web & Flutter App Projects | DnrCodex')
@section('meta_description', 'Browse 18+ real web platforms, multi-app Flutter ecosystems (BamBam Cabs, ChatNest, Khushi Times, Vedikvani, WorkNest Pro), and custom software delivered by DnrCodex.')
@section('meta_keywords', 'DnrCodex portfolio, Flutter app portfolio India, Laravel React web projects, BamBam Cabs app, ChatNest app, Khushi Times app, software case studies Ahmedabad')

@section('content')
@php
    $featuredProject = $projects->first();
    $featuredImg = ($featuredProject && $featuredProject->image)
        ? (\Illuminate\Support\Str::startsWith($featuredProject->image, ['http://', 'https://']) ? $featuredProject->image : asset('storage/' . $featuredProject->image))
        : asset('images/hero-workstation.jpg');
    $featuredTechs = ($featuredProject && is_array($featuredProject->technologies)) ? array_slice($featuredProject->technologies, 0, 5) : [];
@endphp

<!-- 1. Hero Section -->
<section class="border-b border-border-subtle bg-surface py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 space-y-5">
        <nav class="flex items-center gap-2 font-mono text-mono-sm text-text-secondary" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-on-surface transition-colors">Home</a>
            <span>/</span>
            <span class="text-primary">Portfolio</span>
        </nav>
        <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block border-l-2 border-primary pl-3">
            OUR WORK
        </span>
        <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface max-w-3xl">
            Projects Built for Real Businesses.
        </h1>
        <p class="font-body text-body-lg text-text-secondary max-w-2xl">
            Explore {{ $projects->count() }} live web platforms, Flutter mobile apps, e-commerce stores, and custom business applications delivered by our engineering team.
        </p>
    </div>
</section>

<!-- 2. Featured Project Spotlight (12-Column Split Card) -->
@if ($featuredProject)
<section class="border-b border-border-subtle bg-surface-secondary py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block mb-5">FEATURED CASE STUDY</span>
        <div class="grid grid-cols-1 lg:grid-cols-12 overflow-hidden rounded-2xl border border-border-subtle bg-surface-card">
            <div class="lg:col-span-7 bg-[#030712] overflow-hidden p-4 flex items-center justify-center min-h-[320px] max-h-[440px]">
                <img src="{{ $featuredImg }}"
                     alt="{{ $featuredProject->title }}"
                     class="max-h-[400px] max-w-full w-auto h-auto rounded-lg object-contain">
            </div>
            <div class="lg:col-span-5 p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <span class="inline-block rounded bg-primary-tint px-3 py-1 font-mono text-mono-sm text-on-primary-tint">
                        {{ $featuredProject->service->service_name ?? 'Featured Project' }}
                    </span>
                    <h2 class="font-headline text-headline-sm text-on-surface">
                        {{ $featuredProject->title }}
                    </h2>
                    <p class="font-body text-body-md text-text-secondary">
                        {{ $featuredProject->short_description ?: \Illuminate\Support\Str::limit(strip_tags($featuredProject->description), 180) }}
                    </p>
                    @if (count($featuredTechs))
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach ($featuredTechs as $t)
                                <span class="rounded border border-border-subtle bg-surface px-2.5 py-1 font-mono text-mono-sm text-text-secondary">{{ $t }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-border-subtle">
                    <a href="{{ route('projects.show', $featuredProject->slug ?: $featuredProject->id) }}"
                       class="inline-flex items-center gap-2 rounded-full bg-primary-action px-6 py-2.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                        <span>View Case Study</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    @if (!empty($featuredProject->project_url))
                        <a href="{{ $featuredProject->project_url }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 rounded-full border border-border-strong bg-surface px-5 py-2.5 font-label text-label-md text-on-surface hover:border-primary/60 transition-colors">
                            <span>Live Site</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- 3. All Projects Filterable Grid -->
<section class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">COMPLETE PORTFOLIO</span>
                <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                    All Delivered Projects
                </h2>
            </div>

            <!-- Interactive Category Filter Tabs -->
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Portfolio categories">
                <button type="button"
                        data-portfolio-filter="all"
                        aria-selected="true"
                        class="portfolio-filter-btn rounded-full border border-primary/45 bg-primary-tint px-4 py-2 font-label text-label-md text-on-primary-tint transition-colors">
                    All ({{ $projects->count() }})
                </button>
                @foreach ($categories as $cat)
                    <button type="button"
                            data-portfolio-filter="{{ \Illuminate\Support\Str::slug($cat) }}"
                            aria-selected="false"
                            class="portfolio-filter-btn rounded-full border border-border-subtle bg-surface-card px-4 py-2 font-label text-label-md text-text-secondary hover:border-border-strong hover:text-on-surface transition-colors">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($projects as $proj)
                @php
                    $catName = $proj->service->service_name ?? 'Web Development';
                    $catSlug = \Illuminate\Support\Str::slug($catName);
                    $imgSrc = $proj->image
                        ? (\Illuminate\Support\Str::startsWith($proj->image, ['http://', 'https://']) ? $proj->image : asset('storage/' . $proj->image))
                        : asset('images/hero-workstation.jpg');
                    $techs = is_array($proj->technologies) ? array_slice($proj->technologies, 0, 4) : [];
                    $appCount = is_array($proj->apps_data) ? count($proj->apps_data) : 0;
                @endphp
                <article data-portfolio-category="{{ $catSlug }}"
                         class="portfolio-card group overflow-hidden rounded-xl border border-border-subtle bg-surface-card hover:border-primary/45 transition-all flex flex-col">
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
                                {{ $catName }}
                            </span>
                            <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors">
                                {{ $proj->title }}
                            </h3>
                            <p class="font-body text-body-sm text-text-secondary line-clamp-2">
                                {{ $proj->short_description ?: \Illuminate\Support\Str::limit(strip_tags($proj->description), 120) }}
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
                                    <span>View Details</span>
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                </a>
                                @if (!empty($proj->project_url))
                                    <a href="{{ $proj->project_url }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1 font-mono text-mono-sm text-text-secondary hover:text-on-surface transition-colors">
                                        <span>Live Link</span>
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

<!-- 4. CTA Band -->
<section class="bg-surface-secondary py-20">
    <div class="mx-auto max-w-4xl px-6 lg:px-8 text-center space-y-6">
        <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">START YOUR PROJECT</span>
        <h2 class="font-headline text-headline-md-mobile md:text-headline-lg text-on-surface">
            Want Your Product to Be Our Next Success Story?
        </h2>
        <p class="font-body text-body-lg text-text-secondary">
            Share your requirements and our team will prepare a tailored roadmap and quote.
        </p>
        <div class="pt-2">
            <a href="{{ url('/contact') }}"
               class="inline-flex items-center gap-2 rounded-full bg-primary-action px-8 py-3.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                <span>Discuss Your Project</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const btns = document.querySelectorAll('.portfolio-filter-btn');
        const cards = document.querySelectorAll('.portfolio-card');
        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-portfolio-filter');
                btns.forEach((b) => {
                    b.setAttribute('aria-selected', 'false');
                    b.classList.remove('border-primary/45', 'bg-primary-tint', 'text-on-primary-tint');
                    b.classList.add('border-border-subtle', 'bg-surface-card', 'text-text-secondary');
                });
                btn.setAttribute('aria-selected', 'true');
                btn.classList.add('border-primary/45', 'bg-primary-tint', 'text-on-primary-tint');
                btn.classList.remove('border-border-subtle', 'bg-surface-card', 'text-text-secondary');

                cards.forEach((card) => {
                    const cat = card.getAttribute('data-portfolio-category');
                    card.classList.toggle('hidden', filter !== 'all' && cat !== filter);
                });
            });
        });
    })();
</script>
@endpush
