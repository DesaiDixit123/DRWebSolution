@extends('layouts.app')

@section('title', 'Technologies | DRWebSolution')

@section('content')
<div class="container mx-auto px-4 py-20">
    <!-- Header -->
    <div class="text-center max-w-3xl mx-auto mb-20" data-aos="fade-up">
        <span class="text-zinc-500 font-bold uppercase tracking-[0.2em] text-[10px] mb-3 block font-heading">Our Stack</span>
        <h1 class="text-4xl md:text-6xl font-medium text-white mb-6 font-serif-display leading-tight">Technologies We Trust.</h1>
        <p class="text-zinc-400 text-base font-body">We build on top of modern, battle-tested, and developer-friendly frameworks to guarantee performance and scalability.</p>
    </div>

    <!-- Tech Stack Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-5xl mx-auto">
        <!-- 1. Frontend -->
        <div class="p-8 rounded-xl bg-zinc-950/30 border border-zinc-900" data-aos="fade-up">
            <h3 class="text-xl font-semibold text-white mb-6 font-heading border-b border-zinc-900 pb-3 flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                Frontend Systems
            </h3>
            <div class="grid grid-cols-2 gap-4 text-sm text-zinc-400 font-mono">
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-react text-sky-400"></i> React.js
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-js text-yellow-400"></i> Next.js
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-html5 text-orange-400"></i> Tailwind CSS
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-vuejs text-emerald-400"></i> Vue.js
                </div>
            </div>
        </div>

        <!-- 2. Backend -->
        <div class="p-8 rounded-xl bg-zinc-950/30 border border-zinc-900" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-xl font-semibold text-white mb-6 font-heading border-b border-zinc-900 pb-3 flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                Backend Engineering
            </h3>
            <div class="grid grid-cols-2 gap-4 text-sm text-zinc-400 font-mono">
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-laravel text-red-500"></i> Laravel
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-node-js text-green-500"></i> Node.js
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-php text-indigo-400"></i> PHP 8.5
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-python text-yellow-500"></i> Python API
                </div>
            </div>
        </div>

        <!-- 3. Databases -->
        <div class="p-8 rounded-xl bg-zinc-950/30 border border-zinc-900" data-aos="fade-up" data-aos-delay="200">
            <h3 class="text-xl font-semibold text-white mb-6 font-heading border-b border-zinc-900 pb-3 flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                Databases & Cache
            </h3>
            <div class="grid grid-cols-2 gap-4 text-sm text-zinc-400 font-mono">
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fas fa-database text-blue-400"></i> MySQL
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fas fa-database text-sky-500"></i> PostgreSQL
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fas fa-bolt text-red-500"></i> Redis Cache
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fas fa-leaf text-green-400"></i> MongoDB
                </div>
            </div>
        </div>

        <!-- 4. DevOps -->
        <div class="p-8 rounded-xl bg-zinc-950/30 border border-zinc-900" data-aos="fade-up" data-aos-delay="300">
            <h3 class="text-xl font-semibold text-white mb-6 font-heading border-b border-zinc-900 pb-3 flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-zinc-500"></span>
                Cloud & DevOps
            </h3>
            <div class="grid grid-cols-2 gap-4 text-sm text-zinc-400 font-mono">
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-aws text-orange-400"></i> AWS Cloud
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-docker text-sky-400"></i> Docker
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fab fa-git-alt text-red-400"></i> Git Pipeline
                </div>
                <div class="flex items-center gap-2 p-2.5 rounded bg-zinc-950/40 border border-zinc-900/60">
                    <i class="fas fa-cloud text-amber-500"></i> Cloudflare
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
