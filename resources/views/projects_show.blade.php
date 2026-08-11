@extends('layouts.app')

@section('title', $project->title . ' — Case Study')

@section('content')

<style>
    /* ── Hero ── */
    .case-hero {
        position: relative;
        padding: 5rem 1.5rem 4rem;
        background: transparent;
        overflow: hidden;
    }
    .case-hero-glow {
        position: absolute; top: -100px; right: -10%; width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.35) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Meta strip ── */
    .meta-box {
        background: rgba(9, 9, 11, 0.7);
        border: 1px solid rgba(39, 39, 42, 0.8);
        border-radius: 20px;
        padding: 2rem;
    }
    .meta-item {
        border-right: 1px solid rgba(39,39,42,0.8);
        padding: 0 1.5rem;
    }
    .meta-item:last-child {
        border-right: none;
    }
    .meta-label {
        font-size: 9px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.15em; color: #52525b; margin-bottom: 4px;
        display: block;
    }
    .meta-value {
        font-size: 1rem; font-weight: 700; color: #fff;
        font-family: 'Outfit', sans-serif;
    }

    /* ── Tech Badges ── */
    .tech-badge {
        display: inline-block;
        font-size: 9px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.1em; color: #a1a1aa;
        background: rgba(39,39,42,0.4); border: 1px solid rgba(63,63,70,0.5);
        padding: 4px 12px; border-radius: 9999px;
        margin-right: 6px; margin-bottom: 8px;
    }

    /* ── Case Study Sections ── */
    .case-title {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 600;
        color: #fff;
        font-size: 1.85rem;
        margin-bottom: 1.25rem;
        letter-spacing: -0.01em;
    }
    .case-p {
        color: #71717a;
        font-size: 0.88rem;
        line-height: 1.75;
        margin-bottom: 2rem;
    }

    /* ── Info Sidebar Card ── */
    .sidebar-card {
        background: rgba(9, 9, 11, 0.7);
        border: 1px solid rgba(39, 39, 42, 0.8);
        border-radius: 24px;
        padding: 2.25rem;
    }

    /* ── Independent Web & Mobile Showcase Styling ── */
    .showcase-flex-wrapper {
        display: flex;
        gap: 50px;
        align-items: flex-start;
        justify-content: space-between;
        width: 100%;
        margin-bottom: 2.5rem;
    }

    .showcase-header-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #a1a1aa;
        margin-bottom: 12px;
    }

    /* Web Showcase Box (Left Positioned & Realistic Browser Radius) */
    .web-showcase-box {
        flex: 1 1 68%;
        max-width: 820px;
        display: flex;
        flex-direction: column;
    }
    .web-frame {
        position: relative;
        width: 100%;
        border-radius: 10px;
        border: 1px solid rgba(63,63,70,0.8);
        background: #09090b;
        box-shadow: 0 20px 50px rgba(0,0,0,0.8);
        overflow: hidden;
    }
    .web-frame-bar {
        background: #18181b;
        border-bottom: 1px solid rgba(39,39,42,0.8);
        padding: 8px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .web-url-bar {
        background: #09090b;
        border: 1px solid rgba(63,63,70,0.6);
        border-radius: 5px;
        padding: 3px 16px;
        font-size: 10px;
        color: #a1a1aa;
        font-family: monospace;
        display: flex;
        align-items: center;
    }
    .web-slider-viewport {
        position: relative;
        width: 100%;
        height: 440px;
        overflow: hidden;
        background: #09090b;
    }
    .web-slide-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        background: #09090b;
        transition: opacity 1s ease-in-out, transform 1s ease-in-out;
    }
    .web-dots-wrap {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        margin-top: 14px;
    }
    .web-dot {
        height: 6px;
        width: 6px;
        border-radius: 9999px;
        background: rgba(255,255,255,0.25);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .web-dot.active {
        width: 24px;
        background: #10b981;
    }
    .web-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(9,9,11,0.8);
        border: 1px solid rgba(255,255,255,0.2);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
        z-index: 20;
        transition: all 0.2s ease;
    }
    .web-nav-btn:hover { background: #fff; color: #000; }
    .web-nav-prev { left: 12px; }
    .web-nav-next { right: 12px; }

    /* Mobile Showcase Box (Relatable Proportions & Realistic iPhone Radius) */
    .mobile-showcase-box {
        flex: 0 0 250px;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-left: auto;
    }
    .mobile-frame {
        position: relative;
        width: 250px;
        height: 490px;
        border-radius: 32px;
        border: 5px solid #27272a;
        background: #09090b;
        box-shadow: 0 20px 45px rgba(0,0,0,0.85);
        overflow: hidden;
    }
    .mobile-notch {
        position: absolute;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        width: 70px;
        height: 16px;
        background: #18181b;
        border-radius: 10px;
        z-index: 25;
    }
    .mobile-slider-viewport {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: #09090b;
    }
    .mobile-slide-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        background: #09090b;
        transition: opacity 1s ease-in-out, transform 1s ease-in-out;
    }
    .mobile-dots-wrap {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        margin-top: 14px;
    }
    .mobile-dot {
        height: 6px;
        width: 6px;
        border-radius: 9999px;
        background: rgba(255,255,255,0.25);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .mobile-dot.active {
        width: 24px;
        background: #6366f1;
    }
    .mobile-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(9,9,11,0.8);
        border: 1px solid rgba(255,255,255,0.2);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        cursor: pointer;
        z-index: 20;
        transition: all 0.2s ease;
    }
    .mobile-nav-btn:hover { background: #fff; color: #000; }
    .mobile-nav-prev { left: 8px; }
    .mobile-nav-next { right: 8px; }

    /* ── Specifications Card (1200px Full Width) ── */
    .specs-card-container {
        background: rgba(9,9,11,0.85);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        margin-top: 1rem;
    }
    .specs-header {
        background: #18181b;
        border-bottom: 1px solid rgba(39,39,42,0.8);
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .spec-block {
        background: rgba(18,18,20,0.5);
        border: 1px solid rgba(39,39,42,0.6);
        border-radius: 12px;
        padding: 1.25rem;
    }
    .spec-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .spec-list li {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .spec-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #71717a;
    }
    .spec-val {
        font-size: 0.82rem;
        font-weight: 600;
    }

    @media (max-width: 868px) {
        .showcase-flex-wrapper { flex-direction: column; align-items: center; }
        .web-showcase-box { width: 100%; }
        .mobile-showcase-box { width: 100%; }
    }

    /* ── Related Cards ── */
    .related-card {
        background: rgba(9, 9, 11, 0.7);
        border: 1px solid rgba(39, 39, 42, 0.8);
        border-radius: 18px;
        overflow: hidden;
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2), border-color 0.3s, box-shadow 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
        text-decoration: none;
    }
    .related-card:hover {
        transform: translateY(-6px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        text-decoration: none;
    }
    .related-img {
        width: 100%; height: 180px; object-fit: cover;
    }
    .related-body {
        padding: 1.25rem; flex: 1; display: flex; flex-direction: column;
    }
    .related-tag {
        font-size: 8px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.1em; color: #52525b; margin-bottom: 6px; display: block;
    }
    .related-title {
        font-size: 1.05rem; font-weight: 700; color: #fff;
        font-family: 'Cormorant Garamond', serif; margin-bottom: 6px; line-height: 1.3;
    }
    .related-link {
        font-size: 9px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.1em; color: #71717a; margin-top: auto; padding-top: 1rem;
        display: inline-flex; align-items: center; gap: 5px; transition: color 0.2s;
    }
    .related-card:hover .related-link {
        color: #fff;
    }

    .sec-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2em; color: #52525b; display: block; margin-bottom: 0.85rem; }
</style>

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section class="case-hero">
    <div class="case-hero-glow"></div>
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <div style="font-size: 10px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1.5rem;">
            <a href="{{ route('projectsFrontend.index') }}" style="color:#52525b; text-decoration:none;">Portfolio</a>
            <span style="color:#3f3f46; margin:0 8px;">/</span>
            <span style="color:#71717a;">{{ $project->tag }}</span>
        </div>

        <h1 style="font-size: clamp(2.2rem, 5vw, 3.8rem); font-weight: 600; color: #fff; line-height: 1.1; font-family: 'Cormorant Garamond', serif; max-width: 800px; margin-bottom: 2rem; letter-spacing: -0.01em;">
            {{ $project->title }}
        </h1>

        <p style="color: #71717a; font-size: 1.05rem; max-width: 600px; line-height: 1.7; margin-bottom: 3.5rem;">
            {{ $project->short_description }}
        </p>

        {{-- Meta strip --}}
        <div class="meta-box">
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="meta-item">
                        <span class="meta-label">Client</span>
                        <span class="meta-value">{{ $project->client }}</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="meta-item">
                        <span class="meta-label">Timeline</span>
                        <span class="meta-value">{{ $project->duration }}</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="meta-item">
                        <span class="meta-label">Category</span>
                        <span class="meta-value" style="color:#71717a;">{{ $project->tag }}</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="meta-item" style="border-right:none;">
                        <span class="meta-label">Industry Role</span>
                        <span class="meta-value">Engineering Partner</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ═══════════════════════════════════════
     INDEPENDENT WEB & MOBILE SHOWCASE SLIDERS
═══════════════════════════════════════ --}}
<section style="padding: 0 1.5rem 4rem;">
    <div style="max-width: 1200px; margin: 0 auto;">
        @php
            $tagStr = strtolower(($project->tag ?? '').' '.($project->title ?? '').' '.implode(' ', $project->tech ?? []).' '.($project->service->service_name ?? ''));
            $hasMobileApp = Str::contains($tagStr, ['mobile', 'app', 'flutter', 'react native', 'ios', 'android', 'fintech']);

            $webImgs = [
                $project->image,
                asset('img/projects/fintech.jpg'),
                asset('img/projects/saas.jpg'),
                asset('img/projects/ecommerce.jpg')
            ];
            $mobileImgs = [
                asset('img/projects/mobile1.jpg'),
                asset('img/projects/mobile2.jpg'),
                asset('img/projects/mobile3.jpg')
            ];
            $adminImgs = [
                asset('img/projects/saas.jpg'),
                asset('img/projects/fintech.jpg'),
                asset('img/projects/ecommerce.jpg')
            ];
        @endphp

        <div class="showcase-flex-wrapper">
            <!-- Left: Web Showcase Card -->
            <div class="web-showcase-box">
                <div class="showcase-header-tag">
                    <i class="fas fa-desktop text-emerald-400"></i>
                    <span>Web Application Showcase</span>
                </div>
                
                <div class="web-frame">
                    <div class="web-frame-bar">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500/80 inline-block"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500/80 inline-block"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/80 inline-block"></span>
                        </div>
                        <div class="web-url-bar">
                            <i class="fas fa-lock text-[9px] text-emerald-400 me-1"></i>
                            <span>https://app.dnrcodex.com/{{ Str::slug($project->title) }}</span>
                        </div>
                        <span class="text-[9px] font-mono text-zinc-500">Web View</span>
                    </div>
                    
                    <div class="web-slider-viewport" id="webSlider">
                        @foreach($webImgs as $wIdx => $wImg)
                        <img src="{{ $wImg }}" alt="{{ $project->title }} Web View {{ $wIdx + 1 }}" class="web-slide-img {{ $wIdx === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-95' }}" data-web-index="{{ $wIdx }}">
                        @endforeach

                        <!-- Web Prev/Next Buttons -->
                        <button type="button" class="web-nav-btn web-nav-prev" onclick="moveWebSlide(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" class="web-nav-btn web-nav-next" onclick="moveWebSlide(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Web Dots Controls -->
                <div class="web-dots-wrap">
                    @foreach($webImgs as $wIdx => $wImg)
                    <span class="web-dot {{ $wIdx === 0 ? 'active' : '' }}" onclick="goToWebSlide({{ $wIdx }})"></span>
                    @endforeach
                </div>
            </div>

            @if($hasMobileApp)
            <!-- Right: Mobile Showcase Card -->
            <div class="mobile-showcase-box">
                <div class="showcase-header-tag">
                    <i class="fas fa-mobile-alt text-indigo-400"></i>
                    <span>Mobile App View</span>
                </div>

                <div class="mobile-frame">
                    <div class="mobile-notch"></div>
                    <div class="mobile-slider-viewport" id="mobileSlider">
                        @foreach($mobileImgs as $mIdx => $mImg)
                        <img src="{{ $mImg }}" alt="{{ $project->title }} Mobile View {{ $mIdx + 1 }}" class="mobile-slide-img {{ $mIdx === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-95' }}" data-mobile-index="{{ $mIdx }}">
                        @endforeach

                        <!-- Mobile Prev/Next Buttons -->
                        <button type="button" class="mobile-nav-btn mobile-nav-prev" onclick="moveMobileSlide(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" class="mobile-nav-btn mobile-nav-next" onclick="moveMobileSlide(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile Dots Controls -->
                <div class="mobile-dots-wrap">
                    @foreach($mobileImgs as $mIdx => $mImg)
                    <span class="mobile-dot {{ $mIdx === 0 ? 'active' : '' }}" onclick="goToMobileSlide({{ $mIdx }})"></span>
                    @endforeach
                </div>
            </div>
            @else
            <!-- Right: Web Admin & Dashboard Showcase Card -->
            <div class="web-showcase-box">
                <div class="showcase-header-tag">
                    <i class="fas fa-columns text-cyan-400"></i>
                    <span>Web Admin & Dashboard View</span>
                </div>
                
                <div class="web-frame">
                    <div class="web-frame-bar">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500/80 inline-block"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500/80 inline-block"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/80 inline-block"></span>
                        </div>
                        <div class="web-url-bar">
                            <i class="fas fa-lock text-[9px] text-cyan-400 me-1"></i>
                            <span>https://admin.dnrcodex.com/{{ Str::slug($project->title) }}</span>
                        </div>
                        <span class="text-[9px] font-mono text-zinc-500">Admin View</span>
                    </div>
                    
                    <div class="web-slider-viewport" id="mobileSlider">
                        @foreach($adminImgs as $aIdx => $aImg)
                        <img src="{{ $aImg }}" alt="{{ $project->title }} Admin View {{ $aIdx + 1 }}" class="mobile-slide-img {{ $aIdx === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-95' }}" data-mobile-index="{{ $aIdx }}">
                        @endforeach

                        <!-- Admin Prev/Next Buttons -->
                        <button type="button" class="web-nav-btn web-nav-prev" onclick="moveMobileSlide(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" class="web-nav-btn web-nav-next" onclick="moveMobileSlide(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Admin Dots Controls -->
                <div class="web-dots-wrap">
                    @foreach($adminImgs as $aIdx => $aImg)
                    <span class="mobile-dot {{ $aIdx === 0 ? 'active' : '' }}" onclick="goToMobileSlide({{ $aIdx }})"></span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Independent Web & Mobile Sliders Script -->
<script>
    // Independent Web Slider Script
    let currentWebSlide = 0;
    let webSlideInterval;

    function showWebSlide(index) {
        const container = document.getElementById('webSlider');
        if (!container) return;
        const slides = container.querySelectorAll('.web-slide-img');
        const dots = document.querySelectorAll('.web-dot');
        
        if (index >= slides.length) currentWebSlide = 0;
        else if (index < 0) currentWebSlide = slides.length - 1;
        else currentWebSlide = index;

        slides.forEach((slide, idx) => {
            if (idx === currentWebSlide) {
                slide.style.opacity = '1';
                slide.style.transform = 'scale(1)';
                slide.style.pointerEvents = 'auto';
                slide.style.zIndex = '10';
            } else {
                slide.style.opacity = '0';
                slide.style.transform = 'scale(0.98)';
                slide.style.pointerEvents = 'none';
                slide.style.zIndex = '1';
            }
        });

        dots.forEach((dot, idx) => {
            if (idx === currentWebSlide) dot.classList.add('active');
            else dot.classList.remove('active');
        });
    }

    function moveWebSlide(dir) {
        clearInterval(webSlideInterval);
        showWebSlide(currentWebSlide + dir);
        startWebAutoSlide();
    }

    function goToWebSlide(index) {
        clearInterval(webSlideInterval);
        showWebSlide(index);
        startWebAutoSlide();
    }

    function startWebAutoSlide() {
        webSlideInterval = setInterval(() => {
            showWebSlide(currentWebSlide + 1);
        }, 3800);
    }

    // Independent Mobile Slider Script
    let currentMobileSlide = 0;
    let mobileSlideInterval;

    function showMobileSlide(index) {
        const container = document.getElementById('mobileSlider');
        if (!container) return;
        const slides = container.querySelectorAll('.mobile-slide-img');
        const dots = document.querySelectorAll('.mobile-dot');
        
        if (index >= slides.length) currentMobileSlide = 0;
        else if (index < 0) currentMobileSlide = slides.length - 1;
        else currentMobileSlide = index;

        slides.forEach((slide, idx) => {
            if (idx === currentMobileSlide) {
                slide.style.opacity = '1';
                slide.style.transform = 'scale(1)';
                slide.style.pointerEvents = 'auto';
                slide.style.zIndex = '10';
            } else {
                slide.style.opacity = '0';
                slide.style.transform = 'scale(0.98)';
                slide.style.pointerEvents = 'none';
                slide.style.zIndex = '1';
            }
        });

        dots.forEach((dot, idx) => {
            if (idx === currentMobileSlide) dot.classList.add('active');
            else dot.classList.remove('active');
        });
    }

    function moveMobileSlide(dir) {
        clearInterval(mobileSlideInterval);
        showMobileSlide(currentMobileSlide + dir);
        startMobileAutoSlide();
    }

    function goToMobileSlide(index) {
        clearInterval(mobileSlideInterval);
        showMobileSlide(index);
        startMobileAutoSlide();
    }

    function startMobileAutoSlide() {
        mobileSlideInterval = setInterval(() => {
            showMobileSlide(currentMobileSlide + 1);
        }, 4400);
    }

    document.addEventListener("DOMContentLoaded", function() {
        showWebSlide(0);
        showMobileSlide(0);
        startWebAutoSlide();
        startMobileAutoSlide();
    });
</script>

{{-- ═══════════════════════════════════════
     SYSTEM SPECIFICATIONS & ARCHITECTURE DETAILS
═══════════════════════════════════════ --}}
<section style="padding: 0 1.5rem 4rem;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div class="specs-card-container">
            <div class="specs-header">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-mono font-bold uppercase tracking-widest text-zinc-300">Technical Specifications & System Overview</span>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-950/80 border border-emerald-800/60 text-emerald-400 text-[10px] font-mono font-bold">
                    ENTERPRISE STABLE
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 md:p-8">
                <!-- 🌐 Web Platform Specifications -->
                <div class="spec-block">
                    <div class="flex items-center gap-2.5 mb-4 border-b border-zinc-800/80 pb-3">
                        <div class="w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-700 flex items-center justify-center text-emerald-400">
                            <i class="fas fa-globe text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-white font-serif-display">Web Application Platform</h4>
                            <span class="text-[10px] text-zinc-500 font-mono">Desktop & Browser Portal</span>
                        </div>
                    </div>
                    
                    <ul class="spec-list">
                        <li>
                            <span class="spec-label">System Name:</span>
                            <span class="spec-val text-white">{{ $project->title }} Web Edition</span>
                        </li>
                        <li>
                            <span class="spec-label">Version:</span>
                            <span class="spec-val text-emerald-400 font-mono">v2.4.0 (Production Stable)</span>
                        </li>
                        <li>
                            <span class="spec-label">Theme & Palette:</span>
                            <span class="spec-val text-zinc-300">Dark Titanium (#09090b) + Emerald (#10b981) Accents</span>
                        </li>
                        <li>
                            <span class="spec-label">Core Tech Stack:</span>
                            <span class="spec-val text-zinc-300">React.js, Next.js, Laravel 11 REST API, Tailwind CSS</span>
                        </li>
                        <li>
                            <span class="spec-label">Web Features:</span>
                            <span class="spec-val text-zinc-400">Real-time Analytics Dashboard, High-speed SSR, Role-based Access</span>
                        </li>
                    </ul>
                </div>

                <!-- 📱 Mobile App Specifications -->
                <div class="spec-block">
                    <div class="flex items-center gap-2.5 mb-4 border-b border-zinc-800/80 pb-3">
                        <div class="w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-700 flex items-center justify-center text-indigo-400">
                            <i class="fas fa-mobile-alt text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-white font-serif-display">Mobile Application Suite</h4>
                            <span class="text-[10px] text-zinc-500 font-mono">iOS & Android App</span>
                        </div>
                    </div>
                    
                    <ul class="spec-list">
                        <li>
                            <span class="spec-label">System Name:</span>
                            <span class="spec-val text-white">{{ $project->title }} Mobile Companion</span>
                        </li>
                        <li>
                            <span class="spec-label">Version:</span>
                            <span class="spec-val text-indigo-400 font-mono">v2.1.0 (App Store & Play Store)</span>
                        </li>
                        <li>
                            <span class="spec-label">Theme & Consistency:</span>
                            <span class="spec-val text-zinc-300">Synchronized Dark Mode Theme with Haptic Feedback</span>
                        </li>
                        <li>
                            <span class="spec-label">Core Tech Stack:</span>
                            <span class="spec-val text-zinc-300">Flutter 3.x, Dart, Biometric SDK, Firebase Push API</span>
                        </li>
                        <li>
                            <span class="spec-label">Mobile Features:</span>
                            <span class="spec-val text-zinc-400">FaceID/TouchID Login, Push Notifications, Offline Data Sync</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Overview & Architectural Summary -->
            <div class="border-t border-zinc-800/80 p-6 md:p-8 bg-zinc-950/60">
                <h4 class="text-sm font-bold text-white mb-2 font-serif-display flex items-center gap-2">
                    <i class="fas fa-layer-group text-emerald-400 text-xs"></i> System Architecture & Dual-Platform Overview
                </h4>
                <p class="text-xs text-zinc-400 leading-relaxed font-body">
                    {{ $project->short_description ?? 'A unified digital product ecosystem seamlessly connecting web portal management with high-performance mobile application workflows.' }} Both web and mobile applications share a central cloud backend API infrastructure ensuring real-time data synchronization, enterprise-level security, and responsive UI performance across all screen resolutions.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     CASE STUDY CONTENT
═══════════════════════════════════════ --}}
<section style="padding: 0 1.5rem 6rem;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div class="row g-5">
            {{-- Left column --}}
            <div class="col-12 col-lg-8">
                
                {{-- Challenge --}}
                <div style="margin-bottom: 3.5rem;">
                    <h3 class="case-title">The Challenge</h3>
                    <p class="case-p">
                        {{ $project->challenge }}
                    </p>
                </div>

                {{-- Solution --}}
                <div style="margin-bottom: 3.5rem;">
                    <h3 class="case-title">Our Solution</h3>
                    <p class="case-p">
                        {{ $project->solution }}
                    </p>
                </div>

                {{-- Outcome --}}
                <div>
                    <h3 class="case-title">The Outcome</h3>
                    <p class="case-p">
                        {{ $project->outcome }}
                    </p>
                </div>

            </div>

            {{-- Right column --}}
            <div class="col-12 col-lg-4">
                <div class="sidebar-card">
                    <span class="sec-label">Stack & Tools</span>
                    <h4 style="color:#fff; font-size:1.1rem; font-weight:700; margin-bottom:1.25rem; font-family:'Cormorant Garamond',serif;">
                        Technologies Used
                    </h4>
                    <div style="margin-bottom: 2rem;">
                        @foreach($project->tech as $t)
                            <span class="tech-badge">{{ $t }}</span>
                        @endforeach
                    </div>

                    <hr style="border-color:rgba(39,39,42,0.8); margin: 2rem 0;">

                    <span class="sec-label">Project Scope</span>
                    <ul style="color:#71717a; font-size:0.8rem; line-height:2.2; padding-left:1.2rem; margin:0;">
                        <li>Full Architecture & Deployment</li>
                        <li>High-Fidelity UI Customization</li>
                        <li>API Engineering & Integrations</li>
                        <li>Automated Testing & QA</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     RELATED PROJECTS
═══════════════════════════════════════ --}}
<section style="padding: 6rem 0; border-top: 1px solid rgba(39,39,42,0.5); background: rgba(9,9,11,0.2);">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
        
        <div class="text-center mb-5">
            <span class="sec-label">Portfolio</span>
            <h2 style="font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 600; color: #fff; font-family: 'Cormorant Garamond', serif; margin: 0;">
                Other Case <span style="color:#71717a; font-style:italic; font-weight:400;">Studies</span>
            </h2>
        </div>

        <div class="row g-4">
            @foreach($others as $other)
                <div class="col-12 col-md-4">
                    <a href="{{ route('projectsFrontend.show', $other['id']) }}" class="related-card">
                        <img src="{{ $other['image'] }}" alt="{{ $other['title'] }}" class="related-img">
                        <div class="related-body">
                            <span class="related-tag">{{ $other['tag'] }}</span>
                            <h4 class="related-title">{{ $other['title'] }}</h4>
                            <span class="related-link">
                                Read Case Study <i class="fas fa-arrow-right" style="font-size:7px;"></i>
                            </span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
