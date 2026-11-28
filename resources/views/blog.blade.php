@extends('layouts.app')

@section('title', 'Blog — DnrCodex')

@section('content')

<section class="studio-page-header">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span class="text-white">Blog</span>
        </div>
        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white leading-tight max-w-3xl mb-4">
            Engineering stories &amp; playbooks.
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg max-w-2xl leading-relaxed m-0">
            Insights on Laravel, React, cloud scaling, and UI engineering from our Ahmedabad studio.
        </p>
    </div>
</section>

<section class="bg-[#040914] py-20">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        @php
            $featuredArticles = [
                [
                    'tag' => 'Architecture',
                    'title' => 'Scaling Laravel APIs for High-Concurrency SaaS',
                    'desc' => 'Practical patterns for Redis caching, queue workers, indexed queries, and zero-downtime releases.',
                    'img' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=700&q=80',
                ],
                [
                    'tag' => 'Product Design',
                    'title' => 'Designing Clear Enterprise Dashboards That Teams Actually Use',
                    'desc' => 'How to structure typography, visual hierarchy, and data tables for fast daily workflows.',
                    'img' => 'https://images.unsplash.com/photo-1558655146-9f40138edfeb?w=700&q=80',
                ],
                [
                    'tag' => 'Cloud & DevOps',
                    'title' => 'Reliable CI/CD Pipelines with Docker & Cloudflare',
                    'desc' => 'Automating build checks, database migrations, and edge caching for rapid startup teams.',
                    'img' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=700&q=80',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7 mb-12">
            @foreach($featuredArticles as $art)
            <div class="studio-card overflow-hidden flex flex-col h-full group">
                <div class="h-52 overflow-hidden bg-[#040914] border-b border-sky-400/15">
                    <img src="{{ $art['img'] }}" alt="{{ $art['title'] }}" class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-500">
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-sky-400 mb-2">{{ $art['tag'] }}</span>
                    <h3 class="font-display text-lg font-bold text-white mb-2.5">{{ $art['title'] }}</h3>
                    <p class="text-zinc-400 text-sm leading-relaxed mb-6 flex-1">{{ $art['desc'] }}</p>
                    <a href="{{ url('/insights') }}" class="pt-4 border-t border-sky-400/15 flex items-center justify-between text-sm font-semibold text-white group-hover:text-sky-400 no-underline">
                        <span>Explore Insights</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center">
            <a href="{{ url('/insights') }}" class="studio-btn-primary">
                <span>View Full Journal</span>
                <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>

@endsection
