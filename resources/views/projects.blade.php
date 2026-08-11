@extends('layouts.app')

@section('title', 'Portfolio — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .projects-hero {
        position: relative;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: transparent;
    }
    .projects-hero-glow-r {
        position: absolute; top: -80px; right: -15%;
        width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.3) 0%, transparent 70%);
        pointer-events: none;
    }
    .projects-hero-glow-l {
        position: absolute; bottom: -80px; left: -10%;
        width: 400px; height: 400px;
        background: radial-gradient(ellipse, rgba(24,24,27,0.5) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Filter Pills ── */
    .filter-btn {
        display: inline-block;
        padding: 7px 18px;
        border-radius: 9999px;
        border: 1px solid rgba(63,63,70,0.6);
        background: transparent;
        color: #71717a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .filter-btn:hover, .filter-btn.active {
        background: rgba(255,255,255,0.07);
        border-color: rgba(161,161,170,0.4);
        color: #fff;
    }

    /* ── Project Cards ── */
    .project-card {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 18px;
        overflow: hidden;
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2), border-color 0.3s, box-shadow 0.3s;
        position: relative;
    }
    .project-card:hover {
        transform: translateY(-8px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 24px 60px rgba(0,0,0,0.5);
    }
    .project-card-img {
        width: 100%;
        height: 230px;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    .project-card:hover .project-card-img { transform: scale(1.04); }
    .project-img-wrap { overflow: hidden; }

    .project-card-body { padding: 1.5rem; }
    .project-tag {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #52525b;
        background: rgba(39,39,42,0.5);
        border: 1px solid rgba(63,63,70,0.4);
        padding: 3px 10px;
        border-radius: 9999px;
        margin-bottom: 0.75rem;
    }
    .project-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        font-family: 'Cormorant Garamond', serif;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }
    .project-desc {
        font-size: 0.8rem;
        color: #52525b;
        line-height: 1.65;
        margin-bottom: 1.25rem;
    }
    .project-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #71717a;
        border: 1px solid rgba(63,63,70,0.6);
        padding: 8px 16px;
        border-radius: 9999px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .project-link:hover {
        background: rgba(255,255,255,0.05);
        border-color: rgba(161,161,170,0.4);
        color: #fff;
        text-decoration: none;
        gap: 10px;
    }

    /* ── Featured row (large card) ── */
    .project-card-featured .project-card-img { height: 340px; }

    /* Right-side card fills full height with stretching image */
    .project-card-fill {
        display: flex !important;
        flex-direction: column !important;
    }
    .project-card-fill .project-img-wrap {
        flex: 1;
        min-height: 0;
    }
    .project-card-fill .project-card-img {
        height: 100% !important;
        min-height: 180px;
    }

    /* ── Stats ── */
    .stat-pill {
        display: flex; flex-direction: column; align-items: center; gap: 4px;
        padding: 18px 26px;
        background: rgba(9,9,11,0.5);
        border: 1px solid rgba(39,39,42,0.7);
        border-radius: 14px;
        flex: 1; min-width: 120px;
    }
    .stat-pill .number { font-size: 1.75rem; font-weight: 800; color: #fff; line-height: 1; font-family: 'Outfit', sans-serif; }
    .stat-pill .label  { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.12em; color: #52525b; }

    /* ── Misc ── */
    .sec-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2em; color: #52525b; display: block; margin-bottom: 0.85rem; }
    .hero-bc a { color: #52525b; text-decoration: none; font-weight: 600; }
    .hero-bc a:hover { color: #a1a1aa; }
    .hero-bc span { color: #3f3f46; margin: 0 10px; }
</style>

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section class="projects-hero">
    <div class="projects-hero-glow-r"></div>
    <div class="projects-hero-glow-l"></div>
    <div class="text-center px-4" style="z-index:10; padding-top:2rem; padding-bottom:3rem;">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-4"
             style="border:1px solid rgba(63,63,70,0.6); border-radius:9999px; background:rgba(9,9,11,0.4); font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#71717a;">
            <span style="width:6px;height:6px;border-radius:50%;background:#52525b;display:inline-block;"></span>
            Selected Works
        </div>
        <h1 style="font-size:clamp(2.8rem,6vw,4.8rem); font-weight:600; color:#fff; line-height:1.05; font-family:'Cormorant Garamond',serif; margin-bottom:1.2rem; letter-spacing:-0.01em;">
            Our <span style="color:#71717a; font-style:italic; font-weight:400;">Portfolio</span>
        </h1>
        <p style="font-size:1rem; color:#52525b; max-width:480px; margin:0 auto 2.5rem; line-height:1.7;">
            A curated showcase of digital products we've engineered — from nimble startups to enterprise-scale platforms.
        </p>
        <div class="hero-bc" style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase;">
            <a href="{{ url('/') }}">Home</a><span>/</span><span style="color:#71717a;">Portfolio</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     STATS
═══════════════════════════════════════ --}}
<section style="border-top:1px solid rgba(39,39,42,0.5); padding:2.5rem 0;">
    <div style="max-width:860px; margin:0 auto; padding:0 1.5rem;">
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <div class="stat-pill"><span class="number">150+</span><span class="label">Projects Delivered</span></div>
            <div class="stat-pill"><span class="number">98%</span><span class="label">On-Time Delivery</span></div>
            <div class="stat-pill"><span class="number">40+</span><span class="label">Industries Served</span></div>
            <div class="stat-pill"><span class="number">6+</span><span class="label">Years Experience</span></div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     PROJECTS GRID
═══════════════════════════════════════ --}}
<section style="padding:5rem 0; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">

        <!-- Section Heading -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5 gap-4">
            <div>
                <span class="sec-label">Our Portfolio</span>
                <h2 style="font-size:clamp(1.9rem,3.5vw,2.9rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; letter-spacing:-0.01em; margin:0;">
                    Recently Completed<br>
                    <span style="color:#71717a; font-style:italic; font-weight:400;">Projects</span>
                </h2>
            </div>
            <!-- Filter pills -->
            <div class="d-flex flex-wrap gap-2">
                <button class="filter-btn active">All</button>
                <button class="filter-btn">Web Dev</button>
                <button class="filter-btn">Mobile</button>
                <button class="filter-btn">Design</button>
                <button class="filter-btn">Marketing</button>
            </div>
        </div>

        <!-- Featured Row -->
        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-7">
                <div class="project-card project-card-featured h-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=900&q=80"
                             alt="Web Design Project" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">Web Development</span>
                        <h3 class="project-title">Enterprise SaaS Dashboard Platform</h3>
                        <p class="project-desc">A full-scale analytics dashboard for enterprise operations — built with React, Laravel, and real-time WebSocket data streams.</p>
                        <a href="{{ route('projectsFrontend.show', 1) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5 d-flex">
                <div class="project-card project-card-fill w-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=700&q=80"
                             alt="Mobile App" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">Mobile App</span>
                        <h3 class="project-title">FinTech Mobile Banking App</h3>
                        <p class="project-desc">Cross-platform Flutter app with biometric auth, real-time transactions, and AI-driven spending insights.</p>
                        <a href="{{ route('projectsFrontend.show', 2) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Standard 3-col Grid -->
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="project-card h-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=700&q=80"
                             alt="Cybersecurity" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">Cybersecurity</span>
                        <h3 class="project-title">Zero-Trust Security Framework</h3>
                        <p class="project-desc">End-to-end cybersecurity audit and implementation of zero-trust architecture for a fintech client.</p>
                        <a href="{{ route('projectsFrontend.show', 3) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="project-card h-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=700&q=80"
                             alt="E-commerce" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">E-commerce</span>
                        <h3 class="project-title">Multi-Vendor Marketplace Platform</h3>
                        <p class="project-desc">Scalable Laravel + Vue.js marketplace supporting 500+ vendors with real-time inventory and payment processing.</p>
                        <a href="{{ route('projectsFrontend.show', 4) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="project-card h-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700&q=80"
                             alt="Digital Marketing" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">Digital Marketing</span>
                        <h3 class="project-title">AI-Driven SEO & Analytics Suite</h3>
                        <p class="project-desc">Custom marketing automation platform with AI content suggestions, keyword tracking, and real-time campaign analytics.</p>
                        <a href="{{ route('projectsFrontend.show', 5) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="project-card h-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=700&q=80"
                             alt="UI Design" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">UI/UX Design</span>
                        <h3 class="project-title">Healthcare Portal Redesign</h3>
                        <p class="project-desc">Complete redesign of a patient-doctor portal — improving task completion rates by 67% through research-led UX.</p>
                        <a href="{{ route('projectsFrontend.show', 6) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="project-card h-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=700&q=80"
                             alt="Cloud" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">Cloud & DevOps</span>
                        <h3 class="project-title">AWS Microservices Migration</h3>
                        <p class="project-desc">Migrated a monolithic legacy system to 22 containerised microservices on AWS ECS — reducing infra costs by 40%.</p>
                        <a href="{{ route('projectsFrontend.show', 7) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="project-card h-100">
                    <div class="project-img-wrap">
                        <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?w=700&q=80"
                             alt="Keyword Research" class="project-card-img">
                    </div>
                    <div class="project-card-body">
                        <span class="project-tag">SEO & Growth</span>
                        <h3 class="project-title">Organic Growth Engine</h3>
                        <p class="project-desc">Full-funnel SEO strategy with technical audits, content architecture, and link building — grew traffic 310% in 6 months.</p>
                        <a href="{{ route('projectsFrontend.show', 8) }}" class="project-link">View Project <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     CTA
═══════════════════════════════════════ --}}
<section style="padding:2rem 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div style="background:rgba(9,9,11,0.5); border:1px solid rgba(39,39,42,0.7); border-radius:24px; padding:4rem 2rem; text-align:center;">
            <span class="sec-label">Start Your Project</span>
            <h2 style="font-size:clamp(1.8rem,3.5vw,2.8rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:1rem; line-height:1.1; letter-spacing:-0.01em;">
                Have a Project in Mind?<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">Let's Make It Real.</span>
            </h2>
            <p style="color:#52525b; font-size:0.88rem; max-width:420px; margin:0 auto 2rem; line-height:1.7;">
                From idea to launch — we handle everything. Let's talk about what you're building.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ url('/contact') }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:#fff;color:#000;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;transition:background 0.2s;"
                   onmouseover="this.style.background='#e4e4e7'"
                   onmouseout="this.style.background='#fff'">
                    Start a Project <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                </a>
                <a href="{{ url('/services') }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:transparent;color:#71717a;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;border:1px solid rgba(63,63,70,0.7);transition:all 0.2s;"
                   onmouseover="this.style.borderColor='rgba(161,161,170,0.4)';this.style.color='#fff'"
                   onmouseout="this.style.borderColor='rgba(63,63,70,0.7)';this.style.color='#71717a'">
                    Our Services
                </a>
            </div>
        </div>
    </div>
</section>

@endsection