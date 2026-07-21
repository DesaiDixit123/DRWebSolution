@extends('layouts.landing')

@section('title', 'DRWebSolution | Premium Digital Solutions & IT Services')

@section('content')

<style>
    /* Custom Animations */
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(1deg); }
    }
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    /* Code editor highlights */
    .highlight-line {
        background: rgba(99, 102, 241, 0.08);
        border-left: 2px solid rgb(99, 102, 241);
    }
    
    /* Swiper custom bullet pagination for dark mode */
    .swiper-pagination-bullet {
        background: #3f3f46 !important;
        opacity: 1 !important;
    }
    .swiper-pagination-bullet-active {
        background: #f4f4f5 !important;
        width: 20px !important;
        border-radius: 4px !important;
    }
    
    /* Services scroll-snapping custom scrollbar */
    #services-scroll-container::-webkit-scrollbar {
        width: 5px;
    }
    #services-scroll-container::-webkit-scrollbar-track {
        background: transparent;
    }
    #services-scroll-container::-webkit-scrollbar-thumb {
        background: #27272a;
        border-radius: 9999px;
    }
    #services-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #3f3f46;
    }
</style>

<!-- 1. HERO SECTION -->
<section class="relative min-h-[95vh] flex items-center pt-36 pb-24 overflow-hidden bg-transparent selection:bg-zinc-800">
    <!-- Video & Glow Background -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <!-- Background Video -->
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover opacity-25">
            <source src="{{ asset('dnr_bg.mp4') }}?v=3" type="video/mp4">
        </video>
        <!-- Overlay gradient to fade the video into the charcoal background -->
        <div class="absolute inset-0 bg-gradient-to-t from-[#121214] via-transparent to-[#121214]/80"></div>
        
        <!-- Center/Right soft glow -->
        <div class="absolute top-[20%] right-[-10%] w-[550px] h-[550px] bg-zinc-800/10 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[450px] h-[450px] bg-zinc-900/10 rounded-full blur-[120px] pointer-events-none"></div>
    </div>

    <div class="container mx-auto px-4 z-10 relative">
        <div class="grid lg:grid-cols-12 gap-16 lg:gap-8 items-center">
            <!-- Left Side: Content -->
            <div class="lg:col-span-7 text-left" data-aos="fade-right" data-aos-duration="1200">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-zinc-800 bg-zinc-950/40 backdrop-blur-sm mb-8">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-zinc-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-zinc-400"></span>
                    </span>
                    <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-[0.25em] font-heading">Digital Excellence Redefined</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-medium text-white mb-6 leading-[1.05] tracking-tight font-serif-display">
                    Build your <br><span class="text-zinc-400 font-light italic">digital legacy</span> with us.
                </h1>
                
                <p class="text-base md:text-lg text-zinc-400 mb-10 max-w-xl leading-relaxed font-body">
                    We deliver high-end software engineering, minimalist UI/UX design, and cloud solutions built to scale with your ambition.
                </p>
                
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 mb-16">
                    <a href="{{ url('/contact') }}" id="hero-cta-consultation" class="px-6 py-3 rounded-lg bg-white text-black font-semibold text-sm text-center hover:bg-zinc-200 transition-all">
                        Get Free Consultation <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                    <a href="{{ url('/projects') }}" id="hero-cta-work" class="px-6 py-3 rounded-lg border border-zinc-800 text-zinc-300 font-semibold text-sm text-center hover:bg-zinc-950 hover:border-zinc-700 transition-all">
                        View Our Work
                    </a>
                </div>

                <!-- Social Proof Row -->
                <div class="pt-8 border-t border-zinc-900 flex flex-wrap items-center gap-10">
                    <div class="flex items-center gap-4">
                        <div class="flex -space-x-3">
                            <img src="https://i.pravatar.cc/100?u=10" class="w-10 h-10 rounded-full border-2 border-black object-cover" alt="Client">
                            <img src="https://i.pravatar.cc/100?u=11" class="w-10 h-10 rounded-full border-2 border-black object-cover" alt="Client">
                            <img src="https://i.pravatar.cc/100?u=12" class="w-10 h-10 rounded-full border-2 border-black object-cover" alt="Client">
                        </div>
                        <div>
                            <p class="text-white font-bold text-lg leading-none mb-1">500+</p>
                            <p class="text-zinc-500 text-[10px] font-bold uppercase tracking-wider">Happy Clients</p>
                        </div>
                    </div>
                    
                    <div class="h-8 w-px bg-zinc-900 hidden md:block"></div>

                    <div class="flex flex-col gap-1">
                        <div class="flex text-zinc-400 text-xs gap-1">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-zinc-500 text-[10px] font-bold uppercase tracking-wider">4.9/5 Rating on <span class="text-zinc-300">Trustpilot</span></p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Structured Core Pillars -->
            <div class="lg:col-span-5 flex items-center justify-center lg:justify-end" data-aos="fade-left" data-aos-delay="200" data-aos-duration="1500">
                <div class="w-full max-w-[480px] flex flex-col gap-10 p-4 md:p-6">
                    <!-- Item 1 -->
                    <div class="flex flex-col">
                        <span class="text-zinc-500 font-serif-display italic text-xs tracking-wider mb-2">01 / Infrastructure</span>
                        <h3 class="text-2xl font-serif-display font-medium text-white mb-2.5 leading-tight">Custom Cloud & Web Engineering</h3>
                        <p class="text-zinc-400 text-xs md:text-sm leading-relaxed font-body">
                            We architect and deploy custom APIs, headless web systems, and serverless pipelines that scale seamlessly on AWS and Cloudflare.
                        </p>
                    </div>
                    
                    <!-- Item 2 -->
                    <div class="flex flex-col pt-8 border-t border-zinc-900/60">
                        <span class="text-zinc-500 font-serif-display italic text-xs tracking-wider mb-2">02 / Design System</span>
                        <h3 class="text-2xl font-serif-display font-medium text-white mb-2.5 leading-tight">Premium Minimalist UI/UX</h3>
                        <p class="text-zinc-400 text-xs md:text-sm leading-relaxed font-body">
                            High-fidelity user interfaces engineered with maximum typographical precision, dark mode aesthetics, and micro-interactions.
                        </p>
                    </div>

                    <!-- Item 3 -->
                    <div class="flex flex-col pt-8 border-t border-zinc-900/60">
                        <span class="text-zinc-500 font-serif-display italic text-xs tracking-wider mb-2">03 / Analytics</span>
                        <h3 class="text-2xl font-serif-display font-medium text-white mb-2.5 leading-tight">Performance-Driven Strategy</h3>
                        <p class="text-zinc-400 text-xs md:text-sm leading-relaxed font-body">
                            Optimized query layers, distributed load balancing, and hardened data security to guarantee maximum speed and compliance.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. TRUST & SOCIAL PROOF -->
<section class="py-20 bg-transparent relative border-t border-zinc-900">
    <div class="container mx-auto px-4 relative z-10">
        
        <!-- Animated Counter Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group relative p-8 bg-zinc-950/40 rounded-xl border border-zinc-900/60 hover:border-zinc-800 hover:bg-zinc-950 transition-all duration-500" data-aos="fade-up">
                <div class="text-4xl font-bold text-white mb-2 count-up font-heading leading-none" data-target="{{ $stats['projects_done'] ?? 150 }}">0</div>
                <div class="text-zinc-500 font-bold text-xs uppercase tracking-wider font-heading">Projects Completed</div>
            </div>
            
            <div class="group relative p-8 bg-zinc-950/40 rounded-xl border border-zinc-900/60 hover:border-zinc-800 hover:bg-zinc-950 transition-all duration-500" data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl font-bold text-white mb-2 count-up font-heading leading-none" data-target="{{ $stats['happy_clients'] ?? 50 }}">0</div>
                <div class="text-zinc-500 font-bold text-xs uppercase tracking-wider font-heading">Happy Clients</div>
            </div>
            
            <div class="group relative p-8 bg-zinc-950/40 rounded-xl border border-zinc-900/60 hover:border-zinc-800 hover:bg-zinc-950 transition-all duration-500" data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl font-bold text-white mb-2 count-up font-heading leading-none" data-target="{{ $stats['experience'] ?? 10 }}">0</div>
                <div class="text-zinc-500 font-bold text-xs uppercase tracking-wider font-heading">Years Experience</div>
            </div>
            
            <div class="group relative p-8 bg-zinc-950/40 rounded-xl border border-zinc-900/60 hover:border-zinc-800 hover:bg-zinc-950 transition-all duration-500" data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl font-bold text-white mb-2 count-up font-heading leading-none" data-target="{{ $stats['team_members'] ?? 25 }}">0</div>
                <div class="text-zinc-500 font-bold text-xs uppercase tracking-wider font-heading">Expert Engineers</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. SERVICES SECTION -->
<section id="services" class="py-24 bg-transparent relative border-t border-zinc-900">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-20" data-aos="fade-up">
            <span class="text-zinc-500 font-bold uppercase tracking-[0.2em] text-[10px] mb-3 block font-heading">Innovation as a Service</span>
            <h2 class="text-4xl md:text-5xl font-medium text-white mb-6 font-serif-display leading-tight">Solutions that scale <br>with your ambition.</h2>
            <p class="text-zinc-400 text-base font-body">We combine precision design with engineering excellence to build software that accelerates growth.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" data-aos="fade-up">
            @foreach($services as $index => $service)
            <div class="group relative p-8 rounded-2xl bg-zinc-950/40 border border-zinc-900/60 hover:border-zinc-800 transition-all duration-500 overflow-hidden flex flex-col justify-between min-h-[300px]">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-300 text-lg mb-6 group-hover:bg-white group-hover:text-black transition-all duration-500">
                        <i class="{{ $service->icon ?? 'fas fa-rocket' }} text-sm"></i>
                    </div>
                    <h3 class="text-xl font-serif-display font-medium text-white mb-3 leading-tight">{{ $service->service_name }}</h3>
                    <p class="text-zinc-500 text-xs md:text-sm leading-relaxed font-body mb-6">
                        {{ \Illuminate\Support\Str::limit($service->description, 110) }}
                    </p>
                </div>
                <a href="{{ route('servicesFront.show', $service->id) }}" class="inline-flex items-center gap-1.5 text-zinc-400 font-semibold text-xs border-b border-transparent hover:border-white transition-all pb-0.5 mt-auto group-hover:text-white">
                    Deep Dive <i class="fas fa-arrow-right text-[10px] ml-0.5 group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. WHY PARTNER WITH US -->
<section class="py-24 bg-transparent relative border-t border-zinc-900">
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            <!-- Left Side -->
            <div class="lg:col-span-5" data-aos="fade-right">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-zinc-800 bg-zinc-950/40 mb-6 font-bold text-[10px] text-zinc-400 uppercase tracking-widest font-heading">
                    Why Partner With Us
                </div>
                <h2 class="text-4xl md:text-5xl font-medium mb-6 font-serif-display leading-tight text-white">We build software to drive business success.</h2>
                <p class="text-zinc-400 text-sm md:text-base mb-8 leading-relaxed">
                    Over 500+ developers and companies depend on our expert teams to deploy scalable, secure digital systems for long-term operations.
                </p>
                
                <div class="grid grid-cols-2 gap-8 mb-10">
                    <div class="flex flex-col gap-1.5">
                        <span class="text-3xl font-bold text-white font-heading">98%</span>
                        <p class="text-zinc-500 font-semibold text-xs uppercase tracking-wider">Retention Rate</p>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <span class="text-3xl font-bold text-white font-heading">24/7</span>
                        <p class="text-zinc-500 font-semibold text-xs uppercase tracking-wider">Expert Support</p>
                    </div>
                </div>

                <div>
                    <a href="{{ url('/about') }}" id="why-choose-us-link" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-800 text-zinc-300 font-semibold text-xs hover:bg-zinc-900 transition-all">
                        Learn Our Process <i class="fas fa-arrow-right text-zinc-500 text-[10px] ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Right Side: Features Grid -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6" data-aos="fade-left">
                <!-- Feature Card 1 -->
                <div class="p-6 rounded-xl bg-zinc-950/40 border border-zinc-900/60 hover:border-zinc-800 transition-all duration-300 group">
                    <div class="w-9 h-9 rounded-lg bg-zinc-900 flex items-center justify-center text-zinc-400 mb-5 group-hover:bg-white group-hover:text-black transition-all">
                        <i class="fas fa-layer-group text-sm"></i>
                    </div>
                    <h4 class="text-base font-semibold mb-2 text-white font-heading">Scalable Architecture</h4>
                    <p class="text-zinc-500 text-xs leading-relaxed">Systems built to handle millions of requests with optimal query latency.</p>
                </div>
                <!-- Feature Card 2 -->
                <div class="p-6 rounded-xl bg-zinc-950/40 border border-zinc-900/60 hover:border-zinc-800 transition-all duration-300 group">
                    <div class="w-9 h-9 rounded-lg bg-zinc-900 flex items-center justify-center text-zinc-400 mb-5 group-hover:bg-white group-hover:text-black transition-all">
                        <i class="fas fa-code text-sm"></i>
                    </div>
                    <h4 class="text-base font-semibold mb-2 text-white font-heading">Clean Code Structure</h4>
                    <p class="text-zinc-500 text-xs leading-relaxed">Maintainable, testable, and robust framework architectures.</p>
                </div>
                <!-- Feature Card 3 -->
                <div class="p-6 rounded-xl bg-zinc-950/40 border border-zinc-900/60 hover:border-zinc-800 transition-all duration-300 group">
                    <div class="w-9 h-9 rounded-lg bg-zinc-900 flex items-center justify-center text-zinc-400 mb-5 group-hover:bg-white group-hover:text-black transition-all">
                        <i class="fas fa-bolt text-sm"></i>
                    </div>
                    <h4 class="text-base font-semibold mb-2 text-white font-heading">Fast Delivery</h4>
                    <p class="text-zinc-500 text-xs leading-relaxed">Rapid, agile deployment pipeline matching high-velocity targets.</p>
                </div>
                <!-- Feature Card 4 -->
                <div class="p-6 rounded-xl bg-zinc-950/40 border border-zinc-900/60 hover:border-zinc-800 transition-all duration-300 group">
                    <div class="w-9 h-9 rounded-lg bg-zinc-900 flex items-center justify-center text-zinc-400 mb-5 group-hover:bg-white group-hover:text-black transition-all">
                        <i class="fas fa-shield-alt text-sm"></i>
                    </div>
                    <h4 class="text-base font-semibold mb-2 text-white font-heading">Quality Assurance</h4>
                    <p class="text-zinc-500 text-xs leading-relaxed">Rigorous automated testing for bulletproof releases.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. PORTFOLIO PREVIEW -->
<section class="py-24 bg-transparent relative border-t border-zinc-900">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8">
            <div class="max-w-2xl" data-aos="fade-right">
                <span class="text-zinc-500 font-bold uppercase tracking-[0.2em] text-[10px] mb-3 block font-heading">Selected Works</span>
                <h2 class="text-4xl md:text-5xl font-medium text-white font-serif-display leading-tight">Digital masterpieces <br>delivered to market.</h2>
            </div>
            <div data-aos="fade-left">
                <a href="{{ url('/projects') }}" class="group inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-zinc-800 text-zinc-300 font-semibold text-xs hover:border-zinc-600 transition-all">
                    View All Projects <i class="fas fa-arrow-right text-[10px] ml-1 group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $index => $project)
            <div class="group relative bg-zinc-950/40 border border-zinc-900 rounded-xl overflow-hidden aspect-[4/5] shadow-xl hover:border-zinc-700 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <!-- Main Project Image with Zoom -->
                <img src="{{ asset($project->file_path) }}" alt="{{ $project->name }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700">
                
                <!-- Overlay Design -->
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="absolute inset-0 flex flex-col justify-end p-8 opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                    <span class="text-zinc-400 font-semibold uppercase tracking-wider text-[10px] mb-2 block font-heading">{{ $project->service->service_name ?? 'Development' }}</span>
                    <h3 class="text-xl font-bold text-white mb-6 font-heading">{{ $project->name }}</h3>
                    <div class="flex">
                        <a href="{{ url('/projects/'.$project->id) }}" class="px-4 py-2 rounded-lg bg-white text-black font-bold text-[10px] hover:bg-zinc-200 transition-all">
                            View Details <i class="fas fa-external-link-alt ml-1.5 text-[8px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            
            @if($projects->isEmpty())
                @for($i = 1; $i <= 3; $i++)
                <div class="relative bg-zinc-950/30 border border-zinc-900 rounded-xl overflow-hidden aspect-[4/5] animate-pulse">
                     <div class="absolute bottom-8 left-8 space-y-3">
                         <div class="w-20 h-3 bg-zinc-800 rounded-full"></div>
                         <div class="w-36 h-6 bg-zinc-750 rounded-full"></div>
                     </div>
                </div>
                @endfor
            @endif
        </div>
    </div>
</section>

<!-- 6. TESTIMONIALS -->
<section class="py-24 bg-transparent relative border-t border-zinc-900 overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-20" data-aos="fade-up">
            <div class="inline-block px-3 py-1 rounded-full border border-zinc-800 bg-zinc-950/40 text-zinc-400 font-bold text-[10px] uppercase tracking-widest mb-3 font-heading">
                Client Voices
            </div>
            <h2 class="text-4xl md:text-5xl font-medium text-white mb-6 font-serif-display leading-tight">Trusted by Industry leaders.</h2>
        </div>

        <div class="swiper testimonialSwiper !pb-20">
            <div class="swiper-wrapper">
                @foreach($testimonials as $testimonial)
                <div class="swiper-slide h-auto">
                    <div class="bg-zinc-950/40 p-8 rounded-xl border border-zinc-900/60 flex flex-col h-full mx-3 hover:border-zinc-800 transition-all duration-300">
                        <div class="flex text-zinc-400 mb-6 items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= $testimonial->rating ? 'fas' : 'far' }} fa-star text-[10px]"></i>
                            @endfor
                        </div>
                        <p class="text-zinc-400 text-base font-medium leading-relaxed mb-10 flex-grow italic">
                            "{{ $testimonial->review }}"
                        </p>
                        <div class="flex items-center gap-4 pt-6 border-t border-zinc-900">
                            <div class="relative">
                                <img src="{{ asset($testimonial->image ?? 'img/testimonial-1.jpg') }}" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-lg object-cover border border-zinc-800">
                            </div>
                            <div>
                                <h5 class="font-bold text-white text-sm font-heading">{{ $testimonial->name }}</h5>
                                <p class="text-[10px] text-zinc-500 font-semibold uppercase tracking-wider font-heading">{{ $testimonial->designation }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                
                @if($testimonials->isEmpty())
                    <div class="swiper-slide h-auto">
                         <div class="bg-zinc-950/30 p-8 rounded-xl text-center border border-zinc-900/60">
                             <p class="text-zinc-600 font-medium text-sm">No testimonials yet. Be our first success story!</p>
                         </div>
                    </div>
                @endif
            </div>
            <div class="swiper-pagination !-bottom-2"></div>
        </div>
    </div>
</section>

<!-- 7. CTA SECTION -->
<section class="py-24 relative bg-transparent border-t border-zinc-900 overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="relative bg-zinc-950 border border-zinc-900 rounded-xl p-12 md:p-24 overflow-hidden">
            <!-- Glow elements -->
            <div class="absolute top-0 right-0 w-[450px] h-[450px] bg-zinc-800/10 rounded-full blur-[110px] -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-[350px] h-[350px] bg-zinc-900/10 rounded-full blur-[90px] translate-y-1/2 -translate-x-1/2"></div>
            
            <div class="relative z-10 flex flex-col items-center text-center max-w-3xl mx-auto">
                <div class="px-4 py-1.5 rounded-full border border-zinc-800 bg-zinc-950/40 text-zinc-400 font-bold text-[10px] uppercase tracking-widest mb-6 font-heading" data-aos="fade-up">
                    Ready to Scale?
                </div>
                <h2 class="text-4xl md:text-6xl font-medium text-white mb-6 font-serif-display leading-tight" data-aos="fade-up">Let's build something <br>that grows your business.</h2>
                <p class="text-zinc-400 text-base mb-12 font-body max-w-xl leading-relaxed" data-aos="fade-up" data-aos-delay="100">Our engineering and design teams are ready to turn your complex vision into a seamless digital reality.</p>
                
                <div class="flex flex-col sm:flex-row gap-4 w-full justify-center" data-aos="fade-up" data-aos-delay="200">
                    <a href="{{ url('/contact') }}" id="final-cta-start-project" class="px-6 py-3 rounded-lg bg-white text-black font-semibold text-sm hover:bg-zinc-200 transition-all">
                        Start Your Project Today <i class="fas fa-rocket ml-2 text-xs"></i>
                    </a>
                    <a href="tel:+0123456789" id="final-cta-talk-expert" class="px-6 py-3 rounded-lg border border-zinc-800 text-zinc-300 font-semibold text-sm hover:bg-zinc-950 hover:border-zinc-700 transition-all">
                        <i class="fas fa-phone-alt mr-2 text-xs"></i> Talk To Expert
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Initialize Swiper for Testimonials
    new Swiper(".testimonialSwiper", {
        slidesPerView: 1,
        spaceBetween: 24,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1280: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        },
    });

    // Number Counter Animation
    const counters = document.querySelectorAll('.count-up');
    const observerOptions = {
        threshold: 0.5, 
    };

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.getAttribute('data-target'));
                const duration = 2000;
                const start = 0;
                const increment = target / (duration / 16);
                
                let current = start;
                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        entry.target.innerText = Math.ceil(current) + "+";
                        requestAnimationFrame(updateCounter);
                    } else {
                        entry.target.innerText = target + "+";
                    }
                };
                updateCounter();
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    counters.forEach(counter => {
        counterObserver.observe(counter);
    });

    // Smooth entry GSAP animations
    gsap.from(".font-serif-display", {
        duration: 1.2,
        opacity: 0,
        y: 20,
        ease: "power3.out",
        stagger: 0.2
    });
</script>
@endpush
