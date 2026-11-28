@extends('layouts.app')

@section('title', $subservices->subservice_name . ' — ' . ($subservices->service->service_name ?? 'Services') . ' | DnrCodex')
@section('meta_description', ($subservices->seo_description ?: \Illuminate\Support\Str::limit(strip_tags($subservices->description), 155)))
@section('meta_keywords', $subservices->subservice_name . ', ' . ($subservices->service->service_name ?? '') . ', DnrCodex Ahmedabad, IT solutions India')

@section('content')
<section class="studio-page-header">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ route('servicesFrontend.index') }}">Services</a>
            @if($subservices->service)
                <span>/</span>
                <a href="{{ route('servicesFront.show', $subservices->service->slug ?: $subservices->service->id) }}">{{ $subservices->service->service_name }}</a>
            @endif
            <span>/</span>
            <span class="text-primary">{{ $subservices->subservice_name }}</span>
        </div>

        <div class="studio-card-flat p-7 sm:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                @if($subservices->image)
                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden border border-border-subtle bg-[#030712] p-3 flex items-center justify-center">
                        <img src="{{ asset('storage/' . $subservices->image) }}" class="max-h-72 w-auto rounded-lg object-contain block" alt="{{ $subservices->subservice_name }}">
                    </div>
                </div>
                @endif

                <div class="{{ $subservices->image ? 'lg:col-span-7' : 'lg:col-span-12' }}">
                    <span class="studio-eyebrow">
                        {{ $subservices->service->service_name ?? 'Specialized Module' }}
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-white mb-5">
                        {{ $subservices->subservice_name }}
                    </h1>

                    <ul class="space-y-3 list-none p-0 m-0 mb-8">
                        @foreach(explode("\n", $subservices->description ?? '') as $point)
                            @if(trim($point) !== '')
                            <li class="flex items-start gap-3 text-text-secondary text-sm sm:text-base leading-relaxed">
                                <span class="material-symbols-outlined text-primary text-[18px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                <span>{{ trim($point) }}</span>
                            </li>
                            @endif
                        @endforeach
                    </ul>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ url('/contact') }}" class="studio-btn-primary">
                            <span>Request This Module</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                        @if($subservices->service)
                            <a href="{{ route('servicesFront.show', $subservices->service->slug ?: $subservices->service->id) }}" class="studio-btn-outline">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                                <span>Back to {{ $subservices->service->service_name }}</span>
                            </a>
                        @else
                            <a href="{{ route('servicesFrontend.index') }}" class="studio-btn-outline">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                                <span>All Services</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Projects for This Sub-Service -->
@if(isset($projects) && $projects->count() > 0)
<section class="bg-surface-secondary py-20 border-b border-border-subtle">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="studio-eyebrow">Relevant Projects</span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-white m-0">
                    Projects for {{ $subservices->subservice_name }} ({{ $projects->count() }})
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
                                {{ $proj->service->service_name ?? 'Project' }}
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

<!-- Other Modules in Same Service -->
@if(isset($siblingSubservices) && $siblingSubservices->count() > 0)
<section class="bg-surface py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <span class="studio-eyebrow">More Modules</span>
        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-white mb-8">
            Other Solutions in {{ $subservices->service->service_name ?? 'This Service' }}
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($siblingSubservices as $sib)
                <a href="{{ route('SubServicesFront.show', $sib->slug ?: $sib->id) }}" class="studio-card p-6 block no-underline group">
                    <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors mb-2">{{ $sib->subservice_name }}</h3>
                    <p class="font-body text-body-sm text-text-secondary line-clamp-2 mb-4">{{ $sib->description }}</p>
                    <span class="inline-flex items-center gap-1 font-label text-label-md text-primary">
                        <span>Explore Module</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
