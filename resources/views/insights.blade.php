@extends('layouts.app')

@section('title', 'Engineering Insights, Flutter, Laravel & SEO Blog | DnrCodex')
@section('meta_description', 'Practical engineering articles from DnrCodex on multi-app Flutter architecture, real-time messaging, Laravel web scaling, HRMS portals, and technical SEO.')
@section('meta_keywords', 'DnrCodex blog, Flutter architecture blog, Laravel development insights, technical SEO India, software engineering articles Ahmedabad')

@section('content')

<section class="studio-page-header">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span class="text-white">Insights</span>
        </div>
        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white leading-tight max-w-3xl mb-4">
            Engineering insights and technical articles.
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg max-w-2xl leading-relaxed m-0">
            Practical notes on software architecture, scalable web development, and product design from the DnrCodex team.
        </p>
    </div>
</section>

<section class="bg-[#040914] py-20 border-b border-sky-400/15">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        @php
            $portraits = [
                1 => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&q=80',
                2 => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&q=80',
                3 => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=150&q=80',
            ];
            $portraitPool = [
                'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=150&q=80',
                'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=150&q=80',
                'https://images.unsplash.com/photo-1552058544-f2b08422138a?w=150&q=80',
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($blogs as $i => $blog)
            <article class="studio-card overflow-hidden flex flex-col h-full group">
                <div class="h-56 overflow-hidden bg-[#030712] border-b border-border-subtle p-3 flex items-center justify-center">
                    <img src="{{ $blog->image }}" alt="{{ $blog->title }}" loading="lazy" class="max-h-full max-w-full w-auto h-auto rounded-lg object-contain group-hover:scale-[1.03] transition-transform duration-300">
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <div class="text-xs font-medium text-zinc-500 mb-2">{{ $blog->created_at->format('M d, Y') }}</div>
                    <h3 class="font-display text-lg font-bold text-white mb-2.5 leading-snug group-hover:text-sky-400 transition-colors">
                        {{ $blog->title }}
                    </h3>
                    <p class="text-zinc-400 text-sm leading-relaxed mb-6 flex-1">
                        {{ strip_tags(\Illuminate\Support\Str::limit($blog->content, 120)) }}
                    </p>

                    @if($blog->teamMember)
                    @php
                        $authorPhoto = $blog->teamMember->image
                            ? asset('storage/' . $blog->teamMember->image)
                            : ($portraits[$blog->teamMember->id] ?? $portraitPool[$i % count($portraitPool)]);
                    @endphp
                    <div class="flex items-center gap-2.5 pt-4 pb-4 border-t border-sky-400/15">
                        <img src="{{ $authorPhoto }}" alt="{{ $blog->teamMember->name }}" class="w-7 h-7 rounded-full object-cover border border-sky-400/30">
                        <a href="{{ route('team.show', $blog->teamMember->id) }}" class="text-xs font-semibold text-zinc-300 hover:text-white no-underline">
                            {{ $blog->teamMember->name }}
                        </a>
                    </div>
                    @endif

                    <a href="{{ route('insights.show', $blog->slug ?: $blog->id) }}" class="pt-3 border-t border-sky-400/15 flex items-center justify-between text-sm font-semibold text-white group-hover:text-sky-400 no-underline">
                        <span>Read Article</span>
                        <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-full studio-card-flat p-12 text-center">
                <p class="text-zinc-500 text-base m-0">No articles published yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="studio-surface-alt py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <span class="studio-eyebrow">Studio Notes</span>
        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-white mb-10">Thoughts from our engineering leadership</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="studio-card-flat p-6 flex flex-col justify-between">
                <p class="text-zinc-300 text-sm leading-relaxed mb-6">"First, solve the real business problem. Then write the cleanest, simplest code possible."</p>
                <div class="pt-4 border-t border-sky-400/15">
                    <div class="font-display text-sm font-bold text-white">Dixit Desai</div>
                    <div class="text-xs text-zinc-500">Co-Founder &amp; Tech Lead</div>
                </div>
            </div>
            <div class="studio-card-flat p-6 flex flex-col justify-between">
                <p class="text-zinc-300 text-sm leading-relaxed mb-6">"Simplicity is the foundation of reliable software. Keep it clean, keep it fast, keep it maintainable."</p>
                <div class="pt-4 border-t border-sky-400/15">
                    <div class="font-display text-sm font-bold text-white">Rushabh Desai</div>
                    <div class="text-xs text-zinc-500">Founder &amp; CEO</div>
                </div>
            </div>
            <div class="studio-card-flat p-6 flex flex-col justify-between">
                <p class="text-zinc-300 text-sm leading-relaxed mb-6">"Good architecture makes future change effortless — every layer should serve a clear purpose."</p>
                <div class="pt-4 border-t border-sky-400/15">
                    <div class="font-display text-sm font-bold text-white">DnrCodex Engineering</div>
                    <div class="text-xs text-zinc-500">Studio Standard</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
