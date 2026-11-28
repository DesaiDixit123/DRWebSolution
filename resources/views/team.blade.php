@extends('layouts.app')

@section('title', 'Our Team — DnrCodex')

@section('content')

<section class="studio-page-header">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span class="text-white">Team</span>
        </div>
        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white leading-tight max-w-3xl mb-4">
            The engineers and designers behind DnrCodex.
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg max-w-2xl leading-relaxed m-0">
            A focused team of senior builders dedicated to clean architecture and dependable client delivery.
        </p>
    </div>
</section>

<section class="bg-[#040914] py-20">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        @php
            $squad = [
                ['name' => 'Rushabh Desai', 'role' => 'Founder & CEO', 'bio' => 'Leads product vision, enterprise client partnerships, and long-term engineering strategy.', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=450&q=80'],
                ['name' => 'Dixit Desai', 'role' => 'Co-Founder & Lead Full-Stack Engineer', 'bio' => 'Architects scalable React, Node.js, and Laravel platforms with modern cloud workflows.', 'img' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=450&q=80'],
                ['name' => 'Priya Sharma', 'role' => 'Principal UI/UX Designer', 'bio' => 'Crafts clear design systems, SaaS dashboards, and conversion-focused web interfaces.', 'img' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=450&q=80'],
                ['name' => 'Riya Patel', 'role' => 'Cloud & Delivery Lead', 'bio' => 'Oversees AWS infrastructure, CI/CD pipelines, and predictable agile sprint delivery.', 'img' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=450&q=80'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @foreach($squad as $person)
            <div class="studio-card overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="h-64 bg-[#040914] overflow-hidden">
                        <img src="{{ $person['img'] }}" alt="{{ $person['name'] }}" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-lg font-bold text-white mb-0.5">{{ $person['name'] }}</h3>
                        <p class="text-xs font-semibold text-sky-400 mb-3">{{ $person['role'] }}</p>
                        <p class="text-zinc-400 text-sm leading-relaxed m-0">{{ $person['bio'] }}</p>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-sky-400/15 flex items-center gap-3">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="text-zinc-500 hover:text-white text-sm"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://github.com" target="_blank" rel="noopener noreferrer" class="text-zinc-500 hover:text-white text-sm"><i class="fab fa-github"></i></a>
                    <a href="{{ url('/contact') }}" class="text-zinc-500 hover:text-white text-sm"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
