@extends('layouts.app')

@section('title', 'Client Testimonials — DnrCodex')

@section('content')

<section class="studio-page-header">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span class="text-white">Testimonials</span>
        </div>
        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white leading-tight max-w-3xl mb-4">
            What our clients say about working with DnrCodex.
        </h1>
        <p class="text-slate-400 text-base sm:text-lg max-w-2xl leading-relaxed m-0">
            Verified feedback from founders and directors we have partnered with across mobility, fintech, hospitality, and enterprise platforms.
        </p>
    </div>
</section>

<section class="bg-[#040914] py-20 border-b border-sky-400/15">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($testimonials as $rev)
            @php
                $tImg = $rev->image
                    ? (str_starts_with($rev->image, 'http') ? $rev->image : asset($rev->image))
                    : asset('img/testimonial-1.jpg');
            @endphp
            <div class="studio-card-flat p-7 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-amber-400 text-xs mb-4">
                        @for($i = 1; $i <= ($rev->rating ?? 5); $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed mb-7">"{{ $rev->review }}"</p>
                </div>
                <div class="flex items-center gap-3.5 pt-5 border-t border-sky-400/15">
                    <img src="{{ $tImg }}" alt="{{ $rev->name }}" onerror="this.onerror=null; this.src='{{ asset('img/testimonial-1.jpg') }}';" class="w-11 h-11 rounded-full object-cover border border-sky-400/30">
                    <div>
                        <h4 class="font-display text-sm font-bold text-white m-0">{{ $rev->name }}</h4>
                        <p class="text-xs text-slate-400 m-0 mt-0.5">{{ $rev->designation }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="studio-surface-alt py-16">
    <div class="max-w-4xl mx-auto px-5 text-center">
        <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-white mb-4">Ready to build your next product?</h2>
        <p class="text-slate-400 text-base mb-8">Share your goals with our engineers and get a clear execution plan.</p>
        <a href="{{ url('/contact') }}" class="studio-btn-primary">
            <span>Start Your Project</span>
            <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>
</section>

@endsection
