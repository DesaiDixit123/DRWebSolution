@extends('layouts.app')

@section('title', $member->name . ' — DnrCodex')

@section('content')

@php
    $portraits = [
        1 => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=700&q=80',
        2 => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=700&q=80',
        3 => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=700&q=80',
    ];
    $portraitPool = [
        'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=700&q=80',
        'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=700&q=80',
        'https://images.unsplash.com/photo-1552058544-f2b08422138a?w=700&q=80',
    ];
    if ($member->image) {
        $photo = asset('storage/' . $member->image);
    } elseif (isset($portraits[$member->id])) {
        $photo = $portraits[$member->id];
    } else {
        $photo = $portraitPool[$member->id % count($portraitPool)];
    }
    $social = is_array($member->social_links) ? $member->social_links : [];
    $skills = ['Software Architecture', 'Team Leadership', 'Product Strategy', 'Agile & Scrum', 'Cloud Infrastructure', 'Client Delivery'];
@endphp

<section class="studio-page-header">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/team') }}">Team</a>
            <span>/</span>
            <span class="text-white">{{ $member->name }}</span>
        </div>

        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
            <img src="{{ $photo }}" alt="{{ $member->name }}" class="w-28 h-28 rounded-full object-cover border border-sky-400/30 shrink-0">
            <div>
                <span class="studio-eyebrow !mb-1.5">{{ $member->designation }}</span>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-white mb-3">{{ $member->name }}</h1>
                <div class="flex items-center gap-3">
                    <a href="{{ $social['linkedin'] ?? 'https://linkedin.com' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg border border-sky-400/25 bg-[#0A162C] flex items-center justify-center text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors"><i class="fab fa-linkedin-in text-xs"></i></a>
                    <a href="{{ $social['github'] ?? 'https://github.com' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg border border-sky-400/25 bg-[#0A162C] flex items-center justify-center text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors"><i class="fab fa-github text-xs"></i></a>
                    <a href="{{ url('/contact') }}" class="w-9 h-9 rounded-lg border border-sky-400/25 bg-[#0A162C] flex items-center justify-center text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors"><i class="fas fa-envelope text-xs"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#040914] py-16">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-7">
                <span class="studio-eyebrow">Biography</span>
                <h2 class="font-display text-2xl font-extrabold text-white mb-4">Engineering Vision &amp; Leadership</h2>
                <p class="text-zinc-400 text-base leading-relaxed mb-4">
                    {{ $member->name }} serves as {{ $member->designation }} at DnrCodex, guiding architecture standards and ensuring reliable delivery across client engagements.
                </p>
                <p class="text-zinc-400 text-base leading-relaxed mb-8">
                    Focused on maintainable codebases, agile execution, and measurable business outcomes, {{ explode(' ', $member->name)[0] }} helps teams ship products built to last.
                </p>

                <span class="studio-eyebrow">Core Expertise</span>
                <div class="flex flex-wrap gap-2">
                    @foreach($skills as $skill)
                        <span class="studio-tag">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="studio-card-flat p-6">
                    <div class="text-xs font-bold uppercase tracking-wider text-white mb-4">Profile Details</div>
                    <div class="divide-y divide-sky-400/15 text-sm">
                        <div class="py-3 flex justify-between"><span class="text-zinc-500">Name</span><span class="font-semibold text-white">{{ $member->name }}</span></div>
                        <div class="py-3 flex justify-between"><span class="text-zinc-500">Role</span><span class="font-semibold text-white">{{ $member->designation }}</span></div>
                        <div class="py-3 flex justify-between"><span class="text-zinc-500">Company</span><span class="font-semibold text-white">DnrCodex</span></div>
                    </div>
                </div>

                <div class="studio-card-flat p-6">
                    <h4 class="font-display text-lg font-bold text-white mb-2">Work with {{ explode(' ', $member->name)[0] }}</h4>
                    <p class="text-zinc-400 text-sm mb-5">Have an upcoming build? Reach out to discuss your project.</p>
                    <a href="{{ url('/contact') }}" class="studio-btn-primary w-full">Get In Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
