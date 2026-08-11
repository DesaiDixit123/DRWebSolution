@extends('layouts.app')

@section('title', 'Services — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .services-hero {
        position: relative;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: transparent;
    }
    /* Subtle soft radial glow only — no grid, no graph */
    .services-hero-glow-right {
        position: absolute;
        top: -80px;
        right: -15%;
        width: 500px;
        height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.35) 0%, transparent 70%);
        pointer-events: none;
    }
    .services-hero-glow-left {
        position: absolute;
        bottom: -80px;
        left: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(ellipse, rgba(24,24,27,0.5) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Service Cards ── */
    .service-card {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2),
                    border-color 0.3s ease,
                    box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .service-card:hover {
        transform: translateY(-8px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 24px 60px rgba(0,0,0,0.5);
    }
    .service-card-img {
        width: 100%;
        height: 215px;
        object-fit: cover;
        display: block;
    }
    .service-card-body {
        padding: 1.75rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .service-card-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #71717a;
        background: rgba(39,39,42,0.5);
        border: 1px solid rgba(63,63,70,0.4);
        padding: 4px 12px;
        border-radius: 9999px;
        margin-bottom: 1rem;
        width: fit-content;
    }
    .service-card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 0.65rem;
        line-height: 1.3;
        font-family: 'Cormorant Garamond', serif;
    }
    .service-card-desc {
        font-size: 0.82rem;
        color: #52525b;
        line-height: 1.65;
        flex: 1;
        margin-bottom: 1.5rem;
    }
    .service-card-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #a1a1aa;
        background: transparent;
        border: 1px solid rgba(63,63,70,0.6);
        padding: 9px 18px;
        border-radius: 9999px;
        text-decoration: none;
        transition: all 0.2s ease;
        width: fit-content;
    }
    .service-card-link:hover {
        background: rgba(255,255,255,0.05);
        border-color: rgba(161,161,170,0.4);
        color: #fff;
        gap: 12px;
        text-decoration: none;
    }

    /* ── Stats ── */
    .stat-pill {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding: 20px 32px;
        background: rgba(9,9,11,0.5);
        border: 1px solid rgba(39,39,42,0.7);
        border-radius: 14px;
        flex: 1;
        min-width: 130px;
    }
    .stat-pill .number {
        font-size: 1.9rem;
        font-weight: 800;
        color: #fff;
        line-height: 1;
        font-family: 'Outfit', sans-serif;
    }
    .stat-pill .label {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #52525b;
    }

    /* ── CTA Banner ── */
    .services-cta {
        background: rgba(9,9,11,0.5);
        border: 1px solid rgba(39,39,42,0.7);
        border-radius: 24px;
    }

    /* ── Breadcrumb ── */
    .hero-breadcrumb a { color: #52525b; text-decoration: none; font-weight: 600; }
    .hero-breadcrumb a:hover { color: #a1a1aa; }
    .hero-breadcrumb span { color: #3f3f46; margin: 0 10px; }
    .hero-breadcrumb .current { color: #71717a; }

    /* ── Section divider ── */
    .section-divider { border-color: rgba(39,39,42,0.5); }
</style>

{{-- ═══════════════════════════════════════
     HERO BANNER — matches home page style
═══════════════════════════════════════ --}}
<section class="services-hero">
    <div class="services-hero-glow-right"></div>
    <div class="services-hero-glow-left"></div>

    <div class="text-center relative px-4" style="z-index:10; padding-top:2rem; padding-bottom:3rem;">
        <!-- Availability badge — same as home page badge style -->
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-4"
             style="border:1px solid rgba(63,63,70,0.6); border-radius:9999px; background:rgba(9,9,11,0.4); font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#71717a;">
            <span style="width:6px;height:6px;border-radius:50%;background:#52525b;display:inline-block;"></span>
            What We Offer
        </div>

        <h1 style="font-size: clamp(2.8rem, 6vw, 4.8rem); font-weight: 600; color: #fff; line-height: 1.05; font-family: 'Cormorant Garamond', serif; margin-bottom: 1.25rem; letter-spacing: -0.01em;">
            Services Built For<br>
            <span style="color: #71717a; font-weight: 400; font-style: italic;">Modern Businesses</span>
        </h1>

        <p style="font-size: 1rem; color: #52525b; max-width: 500px; margin: 0 auto 2.5rem; line-height: 1.7;">
            From web apps to cloud infrastructure — we engineer end-to-end digital solutions tailored to your goals.
        </p>

        <!-- Breadcrumb -->
        <div class="hero-breadcrumb" style="font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span class="current">Services</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     STATS ROW
═══════════════════════════════════════ --}}
<section style="background:#09090b; padding:2.5rem 0; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:860px; margin:0 auto; padding:0 1.5rem;">
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <div class="stat-pill">
                <span class="number">150+</span>
                <span class="label">Projects Delivered</span>
            </div>
            <div class="stat-pill">
                <span class="number">98%</span>
                <span class="label">Client Retention</span>
            </div>
            <div class="stat-pill">
                <span class="number">6+</span>
                <span class="label">Years Experience</span>
            </div>
            <div class="stat-pill">
                <span class="number">24/7</span>
                <span class="label">Expert Support</span>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     SERVICES GRID
═══════════════════════════════════════ --}}
<section style="background:#09090b; padding:5rem 0; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">

        <!-- Section heading -->
        <div class="text-center mb-5">
            <span style="display:inline-block; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#52525b; margin-bottom:1rem;">Our Services</span>
            <h2 style="font-size:clamp(2rem,4vw,3rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; margin-bottom:0.85rem; letter-spacing:-0.01em;">
                Everything You Need,<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">Under One Roof</span>
            </h2>
            <p style="color:#52525b; font-size:0.85rem; max-width:440px; margin:0 auto; line-height:1.7;">
                Explore our full suite of engineering services — each crafted with precision, speed, and scalability in mind.
            </p>
        </div>

        <!-- Cards Grid -->
        <div class="row g-4 mt-2">
            @forelse($services as $service)
            @php
                // Pool of default images to rotate through by service id so no two cards look the same
                $defaults = [
                    asset('images/services/default.jpg'),
                    asset('images/services/default2.jpg'),
                    asset('images/services/default3.jpg'),
                ];

                $name = strtolower($service->service_name ?? '');
                if ($service->image) {
                    $themeImg = asset($service->image);
                } elseif (str_contains($name, 'web') || str_contains($name, 'website') || str_contains($name, 'html') || str_contains($name, 'static') || str_contains($name, 'laravel') || str_contains($name, 'php') || str_contains($name, 'frontend') || str_contains($name, 'backend')) {
                    $themeImg = asset('images/services/web_dev.jpg');
                } elseif (str_contains($name, 'mobile') || str_contains($name, 'app') || str_contains($name, 'android') || str_contains($name, 'ios') || str_contains($name, 'flutter') || str_contains($name, 'react native')) {
                    $themeImg = asset('images/services/mobile_app.jpg');
                } elseif (str_contains($name, 'ui') || str_contains($name, 'ux') || str_contains($name, 'design') || str_contains($name, 'figma') || str_contains($name, 'graphic') || str_contains($name, 'branding')) {
                    $themeImg = asset('images/services/ui_design.jpg');
                } elseif (str_contains($name, 'cloud') || str_contains($name, 'devops') || str_contains($name, 'aws') || str_contains($name, 'docker') || str_contains($name, 'server') || str_contains($name, 'hosting')) {
                    $themeImg = asset('images/services/cloud_devops.jpg');
                } elseif (str_contains($name, 'marketing') || str_contains($name, 'seo') || str_contains($name, 'social') || str_contains($name, 'ads') || str_contains($name, 'digital')) {
                    $themeImg = asset('images/services/digital_marketing.jpg');
                } elseif (str_contains($name, 'ecommerce') || str_contains($name, 'e-commerce') || str_contains($name, 'shop') || str_contains($name, 'store') || str_contains($name, 'woocommerce') || str_contains($name, 'shopify')) {
                    $themeImg = asset('images/services/ecommerce.jpg');
                } else {
                    // Rotate among 3 different defaults by service id so no two cards show the same image
                    $themeImg = $defaults[$service->id % 3];
                }
            @endphp
            <div class="col-12 col-md-6 col-lg-4">
                <div class="service-card h-100">
                    <img src="{{ $themeImg }}"
                         alt="{{ $service->service_name }}"
                         class="service-card-img">
                    <div class="service-card-body">
                        <div class="service-card-badge">
                            <span style="width:5px;height:5px;border-radius:50%;background:#3f3f46;display:inline-block;"></span>
                            Service
                        </div>
                        <h3 class="service-card-title">{{ $service->service_name }}</h3>
                        <p class="service-card-desc">{{ Str::limit($service->description, 240) }}</p>
                        <a href="{{ route('servicesFront.show', $service->id) }}" class="service-card-link">
                            Explore Service
                            <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5" style="color:#3f3f46;">
                <i class="fas fa-layer-group" style="font-size:3rem;margin-bottom:1rem;display:block;"></i>
                <p style="font-size:0.9rem;">No services available at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     CTA BANNER
═══════════════════════════════════════ --}}
<section style="background:#09090b; padding:2rem 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div class="services-cta text-center" style="padding:4rem 2rem;">
            <span style="display:inline-block; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#52525b; margin-bottom:1.25rem;">Ready to Start?</span>
            <h2 style="font-size:clamp(1.8rem,3.5vw,2.8rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:1rem; line-height:1.1; letter-spacing:-0.01em;">
                Let's Build Something<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">Extraordinary Together</span>
            </h2>
            <p style="color:#52525b; font-size:0.88rem; max-width:420px; margin:0 auto 2rem; line-height:1.7;">
                Have a project in mind? Our team is ready to turn your ideas into powerful, scalable digital solutions.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ url('/contact') }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:#fff;color:#000;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;transition:background 0.2s;"
                   onmouseover="this.style.background='#e4e4e7'"
                   onmouseout="this.style.background='#fff'">
                    Get In Touch <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                </a>
                <a href="{{ url('/projects') }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:transparent;color:#e4e4e7;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;border:1px solid rgba(161,161,170,0.6);transition:all 0.2s;"
                   onmouseover="this.style.borderColor='#ffffff';this.style.color='#fff'"
                   onmouseout="this.style.borderColor='rgba(161,161,170,0.6)';this.style.color='#e4e4e7'">
                    View Our Work
                </a>
            </div>
        </div>
    </div>
</section>

@endsection