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

    /* Portfolio Swiper Card styling */
    .portfolioSwiper .swiper-slide {
        height: 390px !important;
        display: flex;
        align-items: stretch;
    }
    .portfolio-card-item {
        width: 100%;
        height: 100%;
        min-height: 390px;
        position: relative;
        background: #09090b;
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .portfolio-card-item:hover {
        border-color: rgba(113,113,122,0.8);
        box-shadow: 0 20px 40px rgba(0,0,0,0.7);
    }

    /* Clean layout for portfolio pagination dots & arrows (No Overlap) */
    .portfolio-pagination-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-top: 2.5rem;
    }
    .portfolio-pagination.swiper-pagination-bullets {
        position: static !important;
        width: auto !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        margin: 0 !important;
        padding: 0 !important;
        transform: none !important;
    }
    .portfolio-pagination .swiper-pagination-bullet {
        margin: 0 !important;
        position: static !important;
        transform: none !important;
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
        <div class="hidden sm:block absolute top-[20%] right-0 w-[300px] sm:w-[550px] h-[300px] sm:h-[550px] bg-zinc-800/10 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="hidden sm:block absolute bottom-[-10%] left-0 w-[300px] sm:w-[450px] h-[300px] sm:h-[450px] bg-zinc-900/10 rounded-full blur-[120px] pointer-events-none"></div>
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
                    Build your <br><span class="text-zinc-400 font-light italic text-shimmer">digital legacy</span> with us.
                </h1>
                
                <p class="text-base md:text-lg text-zinc-400 mb-10 max-w-xl leading-relaxed font-body">
                    We deliver high-end software engineering, minimalist UI/UX design, and cloud solutions built to scale with your ambition.
                </p>
                
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 mb-16">
                    <a href="{{ url('/contact') }}" id="hero-cta-consultation" class="px-6 py-3 rounded-lg bg-white text-black font-semibold text-sm text-center hover:bg-zinc-200 transition-all">
                        Get Free Consultation <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                    <a href="{{ url('/projects') }}" id="hero-cta-work" class="px-6 py-3 rounded-lg border border-zinc-500 text-zinc-200 font-semibold text-sm text-center hover:bg-zinc-900 hover:border-zinc-300 hover:text-white transition-all">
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
            <div class="pro-card group p-8 rounded-xl transition-all duration-500" data-aos="fade-up">
                <div class="text-4xl font-bold text-white mb-2 count-up font-heading leading-none" data-target="{{ $stats['projects_done'] ?? 150 }}">0</div>
                <div class="text-zinc-500 font-bold text-xs uppercase tracking-wider font-heading">Projects Completed</div>
            </div>
            
            <div class="pro-card group p-8 rounded-xl transition-all duration-500" data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl font-bold text-white mb-2 count-up font-heading leading-none" data-target="{{ $stats['happy_clients'] ?? 50 }}">0</div>
                <div class="text-zinc-500 font-bold text-xs uppercase tracking-wider font-heading">Happy Clients</div>
            </div>
            
            <div class="pro-card group p-8 rounded-xl transition-all duration-500" data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl font-bold text-white mb-2 count-up font-heading leading-none" data-target="{{ $stats['experience'] ?? 10 }}">0</div>
                <div class="text-zinc-500 font-bold text-xs uppercase tracking-wider font-heading">Years Experience</div>
            </div>
            
            <div class="pro-card group p-8 rounded-xl transition-all duration-500" data-aos="fade-up" data-aos-delay="300">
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
            <div class="service-card-item group relative p-8 rounded-2xl transition-all duration-300 overflow-hidden flex flex-col justify-between min-h-[320px]">
                <!-- Subtle Gradient Accent Line at top -->
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-zinc-700/60 to-transparent group-hover:via-zinc-300 transition-all duration-500"></div>

                <div>
                    <!-- Icon & Number Badge Row -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-zinc-900 border border-zinc-800 text-white text-base shrink-0 group-hover:border-zinc-700 transition-all duration-300 shadow-sm">
                            <i class="{{ $service->icon ?? 'fas fa-code' }}"></i>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-widest text-zinc-500 font-heading">0{{ $index + 1 }}</span>
                    </div>

                    <!-- Title & Description -->
                    <h3 class="text-xl font-bold text-white mb-3 font-heading tracking-tight group-hover:text-zinc-100 transition-colors">{{ $service->service_name }}</h3>
                    <p class="text-zinc-400 text-xs md:text-sm leading-relaxed font-body mb-6">
                        {{ \Illuminate\Support\Str::limit($service->description, 220) }}
                    </p>
                </div>

                <!-- Bottom Link -->
                <a href="{{ route('servicesFront.show', $service->id) }}" class="pt-4 border-t border-zinc-900/80 flex items-center justify-between group/btn text-decoration-none">
                    <span class="text-xs font-semibold text-zinc-400 group-hover:text-white transition-colors">Explore Solution</span>
                    <i class="fas fa-arrow-right text-xs text-zinc-400 group-hover:text-white group-hover:translate-x-1.5 transition-all duration-300"></i>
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
<section class="py-24 bg-transparent relative border-t border-zinc-900 overflow-hidden">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end mb-12 gap-8">
            <div class="max-w-2xl" data-aos="fade-right">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-zinc-800 bg-zinc-950/60 text-zinc-400 font-bold text-[10px] uppercase tracking-widest mb-4 font-heading shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Selected Engineering Works
                </div>
                <h2 class="text-4xl md:text-5xl font-medium text-white font-serif-display leading-tight">
                    Architecting next-gen <br><span class="text-zinc-400 italic font-normal">digital products & platforms.</span>
                </h2>
            </div>
            <div data-aos="fade-left" class="flex items-center gap-3">
                <a href="{{ url('/projects') }}" class="group inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-zinc-700 bg-zinc-950/40 text-white font-semibold text-xs hover:bg-zinc-900 hover:border-zinc-500 transition-all shadow-lg">
                    View All <i class="fas fa-arrow-right text-[10px] ml-1 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        @php
            $portfolioList = [
                [
                    'id' => 1,
                    'name' => 'FinTech Banking & Crypto Suite',
                    'category' => 'Web App & Financial AI',
                    'desc' => 'Next-generation banking suite with real-time transaction tracking, crypto analytics, and biometric security.',
                    'tech' => ['React.js', 'Laravel 11', 'AWS'],
                    'images' => [asset('img/projects/fintech.jpg'), asset('img/project-1.jpg'), asset('img/project-4.jpg')],
                ],
                [
                    'id' => 2,
                    'name' => 'AI SaaS Cloud Analytics Suite',
                    'category' => 'SaaS & Cloud Infrastructure',
                    'desc' => 'High-throughput automated metrics dashboard monitor with automated scaling and server health telemetry.',
                    'tech' => ['Next.js', 'Node.js', 'Docker'],
                    'images' => [asset('img/projects/saas.jpg'), asset('img/project-2.jpg'), asset('img/project-5.jpg')],
                ],
                [
                    'id' => 3,
                    'name' => 'Luxury E-Commerce & Retail Store',
                    'category' => 'E-Commerce & Mobile',
                    'desc' => 'Ultra-fast headless commerce platform featuring 3D product previews and instant global checkout.',
                    'tech' => ['Vue.js', 'Laravel API', 'Stripe'],
                    'images' => [asset('img/projects/ecommerce.jpg'), asset('img/project-3.jpg'), asset('img/project-6.jpg')],
                ],
                [
                    'id' => 4,
                    'name' => 'Healthcare & Patient Portal',
                    'category' => 'UI/UX & Telemedicine',
                    'desc' => 'Accessibility-first doctor appointment scheduling portal with real-time video consultation tools.',
                    'tech' => ['Figma UI', 'Vue.js', 'WCAG'],
                    'images' => [asset('img/project-1.jpg'), asset('img/projects/fintech.jpg'), asset('img/project-2.jpg')],
                ],
                [
                    'id' => 5,
                    'name' => 'AWS Microservices Architecture',
                    'category' => 'Cloud & DevOps Engineering',
                    'desc' => 'Decomposed monolithic application into 22 dockerized container services managed with Terraform.',
                    'tech' => ['Docker', 'Terraform', 'AWS ECS'],
                    'images' => [asset('img/project-2.jpg'), asset('img/projects/saas.jpg'), asset('img/project-3.jpg')],
                ],
                [
                    'id' => 6,
                    'name' => 'AI SEO Engine & Growth Suite',
                    'category' => 'SEO & Growth Marketing',
                    'desc' => 'Automated keyword tracking and AI meta content generation suite managing 250k daily active keywords.',
                    'tech' => ['Python', 'Django', 'Ahrefs API'],
                    'images' => [asset('img/project-3.jpg'), asset('img/projects/ecommerce.jpg'), asset('img/project-1.jpg')],
                ],
            ];
            // Duplicate 6 items to 12 so 3 groups of 4 cards render EXACTLY 3 pagination dots
            $portfolioLoop = array_merge($portfolioList, $portfolioList);
        @endphp

        <!-- Swiper Container for 4-Card Auto-Scrolling Carousel -->
        <div class="swiper portfolioSwiper !pb-4">
            <div class="swiper-wrapper">
                @foreach($portfolioLoop as $pIndex => $pItem)
                <div class="swiper-slide">
                    <div class="portfolio-card-item group">
                        <!-- Full Image & Internal Auto-Slide Container -->
                        <div class="relative w-full h-full overflow-hidden flex-1 card-internal-container">
                            <div class="card-internal-slider absolute inset-0 w-full h-full">
                                @foreach($pItem['images'] as $imgIndex => $imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $pItem['name'] }}" class="internal-slide-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-all duration-700 {{ $imgIndex === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-internal-index="{{ $imgIndex }}">
                                @endforeach
                            </div>

                            <!-- Active Indicator Dots at Bottom of Card Image Area -->
                            <div class="absolute bottom-3 left-0 right-0 z-20 flex justify-center items-center gap-1.5 group-hover:opacity-0 transition-opacity duration-300 pointer-events-none">
                                @foreach($pItem['images'] as $imgIndex => $imgUrl)
                                <span class="internal-dot h-1.5 rounded-full transition-all duration-300 {{ $imgIndex === 0 ? 'w-5 bg-white' : 'w-1.5 bg-white/40' }}" data-internal-dot="{{ $imgIndex }}"></span>
                                @endforeach
                            </div>

                            <!-- Hover Overlay for Crisp Details -->
                            <div class="absolute inset-0 bg-zinc-950/95 backdrop-blur-md opacity-0 group-hover:opacity-100 transition-all duration-300 z-30 flex flex-col justify-end p-5 md:p-6">
                                <!-- Category Badge -->
                                <div class="mb-2">
                                    <span class="inline-block px-2.5 py-0.5 rounded bg-zinc-900 border border-zinc-700 text-zinc-300 text-[9px] font-mono font-bold tracking-wider uppercase">
                                        <i class="fas fa-code text-emerald-400 mr-1"></i> {{ $pItem['category'] }}
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 class="text-lg font-bold text-white mb-2 font-serif-display leading-snug">{{ $pItem['name'] }}</h3>
                                
                                <!-- Short Description -->
                                <p class="text-zinc-400 text-[11px] line-clamp-2 mb-3 leading-relaxed font-body">
                                    {{ $pItem['desc'] }}
                                </p>

                                <!-- Tech Stack Pills -->
                                <div class="flex flex-wrap gap-1 mb-4">
                                    @foreach($pItem['tech'] as $techItem)
                                    <span class="px-2 py-0.5 rounded bg-zinc-900 border border-zinc-800 text-zinc-300 text-[9px] font-mono">{{ $techItem }}</span>
                                    @endforeach
                                </div>

                                <!-- Action Button -->
                                <div>
                                    <a href="{{ url('/projects/'.$pItem['id']) }}" class="inline-flex items-center justify-center gap-1.5 w-full px-4 py-2.5 rounded-lg bg-white text-black font-bold text-xs hover:bg-zinc-200 transition-all shadow-md">
                                        Explore Case Study <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Swiper Bottom Controls Bar (Prev Arrow, Pagination Dots, Next Arrow - Clean Single Click) -->
        <div class="portfolio-pagination-container z-30 relative">
            <button type="button" id="portfolio-btn-prev" class="portfolio-prev-btn w-9 h-9 rounded-full border border-zinc-800 bg-zinc-950 text-white flex items-center justify-center hover:bg-white hover:text-black transition-all shadow-md cursor-pointer shrink-0">
                <i class="fas fa-chevron-left text-xs"></i>
            </button>
            
            <div class="swiper-pagination portfolio-pagination"></div>

            <button type="button" id="portfolio-btn-next" class="portfolio-next-btn w-9 h-9 rounded-full border border-zinc-800 bg-zinc-950 text-white flex items-center justify-center hover:bg-white hover:text-black transition-all shadow-md cursor-pointer shrink-0">
                <i class="fas fa-chevron-right text-xs"></i>
            </button>
        </div>
    </div>
</section>

<!-- 6. TESTIMONIALS -->
<section class="py-24 bg-transparent relative border-t border-zinc-900 overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
            <div class="inline-block px-3 py-1 rounded-full border border-zinc-800 bg-zinc-950/40 text-zinc-400 font-bold text-[10px] uppercase tracking-widest mb-3 font-heading">
                Client Voices
            </div>
            <h2 class="text-4xl md:text-5xl font-medium text-white mb-6 font-serif-display leading-tight">Trusted by Industry leaders.</h2>
        </div>

        @php
            $defaultTestimonials = [
                [
                    'name' => 'Alexander Wright',
                    'designation' => 'CTO & Co-Founder, Nexus Financial',
                    'rating' => 5,
                    'review' => 'DRWebSolution transformed our legacy monolith into a ultra-scalable microservices platform. Their technical precision and speed delivered our product 3 weeks ahead of schedule.',
                    'image' => asset('img/testimonial-1.jpg')
                ],
                [
                    'name' => 'Sophia Martinez',
                    'designation' => 'VP of Product, CloudScale AI',
                    'rating' => 5,
                    'review' => 'The UI/UX design and real-time dashboard engineering exceeded all our expectations. Our user retention jumped 42% within the first month after launch.',
                    'image' => asset('img/testimonial-2.jpg')
                ],
                [
                    'name' => 'Marcus Vance',
                    'designation' => 'Founder & CEO, Aurum E-Commerce',
                    'rating' => 5,
                    'review' => 'Exceptional code quality and deep engineering standards. Their team handled complex Stripe integrations and 3D product previews flawlessly.',
                    'image' => asset('img/testimonial-3.jpg')
                ],
                [
                    'name' => 'Elena Rostova',
                    'designation' => 'Head of Engineering, BioTech Health',
                    'rating' => 5,
                    'review' => 'Reliable, agile, and communicative. DRWebSolution built a HIPAA-compliant portal that our clinical partners and patients love using daily.',
                    'image' => asset('img/testimonial-4.jpg')
                ],
            ];

            $testimonialList = (isset($testimonials) && count($testimonials) > 0) ? $testimonials : $defaultTestimonials;
        @endphp

        <div class="swiper testimonialSwiper !pb-20">
            <div class="swiper-wrapper">
                @foreach($testimonialList as $tItem)
                @php
                    $tName = is_object($tItem) ? $tItem->name : $tItem['name'];
                    $tDesig = is_object($tItem) ? $tItem->designation : $tItem['designation'];
                    $tRating = is_object($tItem) ? $tItem->rating : $tItem['rating'];
                    $tReview = is_object($tItem) ? $tItem->review : $tItem['review'];
                    $tImg = is_object($tItem) ? asset($tItem->image ?? 'img/testimonial-1.jpg') : $tItem['image'];
                @endphp
                <div class="swiper-slide h-auto">
                    <div class="bg-zinc-950/80 p-8 rounded-xl border border-zinc-800 flex flex-col h-full mx-3 hover:border-zinc-700 transition-all duration-300 shadow-xl">
                        <div class="flex text-amber-400 mb-6 items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= $tRating ? 'fas' : 'far' }} fa-star text-xs"></i>
                            @endfor
                        </div>
                        <p class="text-zinc-300 text-sm font-medium leading-relaxed mb-8 flex-grow italic font-body">
                            "{{ $tReview }}"
                        </p>
                        <div class="flex items-center gap-4 pt-5 border-t border-zinc-900 mt-auto">
                            <div class="relative">
                                <img src="{{ $tImg }}" alt="{{ $tName }}" class="w-11 h-11 rounded-full object-cover border border-zinc-700">
                            </div>
                            <div>
                                <h5 class="font-bold text-white text-sm font-heading">{{ $tName }}</h5>
                                <p class="text-[10px] text-zinc-400 font-semibold uppercase tracking-wider font-heading">{{ $tDesig }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination testimonial-pagination !-bottom-2"></div>
        </div>
    </div>
</section>

<!-- 7. CTA SECTION -->
<section class="py-24 relative bg-transparent border-t border-zinc-900 overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="relative bg-zinc-950 border border-zinc-900 rounded-xl p-12 md:p-24 overflow-hidden">
            <!-- Glow elements -->
            <div class="hidden sm:block absolute top-0 right-0 w-[450px] h-[450px] bg-zinc-800/10 rounded-full blur-[110px] -translate-y-1/2 translate-x-1/2"></div>
            <div class="hidden sm:block absolute bottom-0 left-0 w-[350px] h-[350px] bg-zinc-900/10 rounded-full blur-[90px] translate-y-1/2 -translate-x-1/2"></div>
            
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
    // Initialize Swiper for Portfolio Showcase (4 Cards per View, Auto-Scroll)
    const portfolioSwiper = new Swiper(".portfolioSwiper", {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        speed: 600,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        pagination: {
            el: ".portfolio-pagination",
            clickable: true,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                slidesPerGroup: 2,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 3,
                slidesPerGroup: 3,
                spaceBetween: 24,
            },
            1280: {
                slidesPerView: 4,
                slidesPerGroup: 4,
                spaceBetween: 24,
            },
        },
    });

    const pPrevBtn = document.getElementById('portfolio-btn-prev');
    const pNextBtn = document.getElementById('portfolio-btn-next');

    if (pPrevBtn) {
        pPrevBtn.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            portfolioSwiper.slidePrev();
        };
    }
    if (pNextBtn) {
        pNextBtn.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            portfolioSwiper.slideNext();
        };
    }

    const portfolioSwiperEl = document.querySelector('.portfolioSwiper');
    if (portfolioSwiperEl) {
        portfolioSwiperEl.addEventListener('mouseenter', () => {
            portfolioSwiper.autoplay.stop();
        });
        portfolioSwiperEl.addEventListener('mouseleave', () => {
            portfolioSwiper.autoplay.start();
        });
    }

    // Internal Card Image Auto-Slideshow Script (With Hover Pause)
    function initInternalCardSliders() {
        const cardContainers = document.querySelectorAll('.card-internal-container');
        cardContainers.forEach(card => {
            if (card.dataset.sliderInitialized) return;
            card.dataset.sliderInitialized = "true";

            const slides = card.querySelectorAll('.internal-slide-img');
            const dots = card.querySelectorAll('.internal-dot');
            
            let isHovered = false;
            const parentCard = card.closest('.portfolio-card-item') || card;
            parentCard.addEventListener('mouseenter', () => { isHovered = true; });
            parentCard.addEventListener('mouseleave', () => { isHovered = false; });

            if (slides.length > 1) {
                let currentIndex = 0;
                setInterval(() => {
                    if (isHovered) return; // Pause internal image slide while card is hovered!

                    // Hide current slide & reset current dot
                    slides[currentIndex].style.opacity = '0';
                    slides[currentIndex].style.zIndex = '0';
                    if (dots[currentIndex]) {
                        dots[currentIndex].classList.remove('w-5', 'bg-white');
                        dots[currentIndex].classList.add('w-1.5', 'bg-white/40');
                    }

                    // Move to next slide
                    currentIndex = (currentIndex + 1) % slides.length;

                    // Show next slide & highlight next dot
                    slides[currentIndex].style.opacity = '1';
                    slides[currentIndex].style.zIndex = '10';
                    if (dots[currentIndex]) {
                        dots[currentIndex].classList.remove('w-1.5', 'bg-white/40');
                        dots[currentIndex].classList.add('w-5', 'bg-white');
                    }
                }, 3200);
            }
        });
    }

    initInternalCardSliders();

    // Initialize Swiper for Testimonials
    new Swiper(".testimonialSwiper", {
        slidesPerView: 1,
        spaceBetween: 24,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        pagination: {
            el: ".testimonial-pagination",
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
