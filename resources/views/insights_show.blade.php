@extends('layouts.app')

@section('title', ($blog->seo_title ?: $blog->title) . ' | DnrCodex')
@section('meta_description', ($blog->seo_description ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 155)))
@section('og_type', 'article')
@section('og_image', $blog->image ? (\Illuminate\Support\Str::startsWith($blog->image, ['http://', 'https://']) ? $blog->image : asset($blog->image)) : asset('images/hero-workstation.jpg'))

@push('schema')
@php
    $blogSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $blog->title,
        'description' => $blog->seo_description ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 155),
        'image' => $blog->image ? (\Illuminate\Support\Str::startsWith($blog->image, ['http://', 'https://']) ? $blog->image : asset($blog->image)) : asset('images/hero-workstation.jpg'),
        'datePublished' => optional($blog->created_at)->toAtomString(),
        'dateModified' => optional($blog->updated_at)->toAtomString(),
        'author' => [
            '@type' => 'Organization',
            'name' => 'DnrCodex',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'DnrCodex',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('AdminCss/img/logo/logo.svg'),
            ],
        ],
        'mainEntityOfPage' => route('insights.show', $blog->slug ?: $blog->id),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($blogSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')

<style>
    .studio-prose p {
        color: #d4d4d8;
        font-size: 1.02rem;
        line-height: 1.85;
        margin-bottom: 1.4rem;
    }
    .studio-prose h2, .studio-prose h3, .studio-prose h4 {
        color: #fafafa;
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        margin-top: 2rem;
        margin-bottom: 0.9rem;
    }
</style>

<section class="studio-page-header">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ route('insights.index') }}">Insights</a>
            <span>/</span>
            <span class="text-white">Article</span>
        </div>

        <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-zinc-500 mb-3">
            <span class="text-sky-400 font-semibold uppercase tracking-wider">Engineering</span>
            <span>/</span>
            <span>{{ $blog->created_at->format('F d, Y') }}</span>
            @if($blog->teamMember)
            <span>/</span>
            <span>By <a href="{{ route('team.show', $blog->teamMember->id) }}" class="text-white font-semibold hover:text-sky-400 no-underline">{{ $blog->teamMember->name }}</a></span>
            @endif
        </div>

        <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight m-0">
            {{ $blog->title }}
        </h1>
    </div>
</section>

<section class="bg-[#040914] py-14 border-b border-sky-400/15">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="rounded-xl overflow-hidden border border-sky-400/25 mb-12">
            <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="w-full max-h-[440px] object-cover block">
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8">
                <div class="studio-prose">
                    {!! $blog->content !!}
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="studio-card-flat p-6">
                    <div class="text-xs font-bold uppercase tracking-wider text-white mb-4">Article Details</div>
                    <div class="divide-y divide-sky-400/15 text-sm">
                        <div class="py-3 flex justify-between">
                            <span class="text-zinc-500">Published</span>
                            <span class="font-semibold text-white">{{ $blog->created_at->format('M d, Y') }}</span>
                        </div>
                        @if($blog->teamMember)
                        <div class="py-3 flex justify-between">
                            <span class="text-zinc-500">Author</span>
                            <a href="{{ route('team.show', $blog->teamMember->id) }}" class="font-semibold text-sky-400 no-underline">{{ $blog->teamMember->name }}</a>
                        </div>
                        @endif
                        <div class="py-3 flex justify-between">
                            <span class="text-zinc-500">Read Time</span>
                            <span class="font-semibold text-white">4 min</span>
                        </div>
                    </div>
                </div>

                <div class="studio-card-flat p-6">
                    <h4 class="font-display text-lg font-bold text-white mb-2">Need engineering help?</h4>
                    <p class="text-zinc-400 text-sm mb-5">Talk directly with our team about your upcoming project.</p>
                    <a href="{{ url('/contact') }}" class="studio-btn-primary w-full">Get In Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($others->count() > 0)
<section class="studio-surface-alt py-16">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8">
            <h3 class="font-display text-2xl font-extrabold text-white m-0">More Articles</h3>
            <a href="{{ route('insights.index') }}" class="text-sm font-semibold text-sky-400 no-underline">View all</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($others as $other)
            <a href="{{ route('insights.show', $other->slug ?: $other->id) }}" class="studio-card overflow-hidden block no-underline group">
                <div class="h-40 overflow-hidden bg-[#040914]">
                    <img src="{{ $other->image }}" alt="{{ $other->title }}" class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <span class="text-xs text-zinc-500 block mb-1">{{ $other->created_at->format('M d, Y') }}</span>
                    <h4 class="font-display text-base font-bold text-white group-hover:text-sky-400 m-0">{{ $other->title }}</h4>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
