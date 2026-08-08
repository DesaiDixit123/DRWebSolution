@extends('layouts.app')

@section('title', 'About Us — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .about-hero {
        position: relative;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: transparent;
    }
    .about-hero-glow-r {
        position: absolute; top: -80px; right: -15%;
        width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.3) 0%, transparent 70%);
        pointer-events: none;
    }
    .about-hero-glow-l {
        position: absolute; bottom: -80px; left: -10%;
        width: 400px; height: 400px;
        background: radial-gradient(ellipse, rgba(24,24,27,0.5) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Stats ── */
    .stat-pill {
        display: flex; flex-direction: column; align-items: center; gap: 4px;
        padding: 20px 28px;
        background: rgba(9,9,11,0.5);
        border: 1px solid rgba(39,39,42,0.7);
        border-radius: 14px;
        flex: 1; min-width: 130px;
    }
    .stat-pill .number { font-size: 1.9rem; font-weight: 800; color: #fff; line-height: 1; font-family: 'Outfit', sans-serif; }
    .stat-pill .label  { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.12em; color: #52525b; text-align: center; }

    /* ── Feature checklist items ── */
    .check-item { display: flex; align-items: center; gap: 14px; margin-bottom: 1rem; }
    .check-icon {
        width: 24px; height: 24px; min-width: 24px; border-radius: 50%;
        border: 1px solid rgba(161,161,170,0.4);
        background: #18181b;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.5);
    }
    .check-icon i { font-size: 10px; color: #ffffff !important; font-weight: 900; }

    /* ── Team cards ── */
    .team-card {
        background: rgba(9,9,11,0.6);
        border: 1px solid rgba(39,39,42,0.7);
        border-radius: 18px;
        overflow: hidden;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
        padding-bottom: 1.5rem;
    }
    .team-card:hover {
        transform: translateY(-6px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 20px 50px rgba(0,0,0,0.45);
    }
    .team-img-wrap {
        width: 90px; height: 90px; border-radius: 50%; overflow: hidden;
        border: 2px solid rgba(63,63,70,0.6);
        margin: 2rem auto 1rem;
    }
    .team-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .team-social a {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px; border-radius: 50%;
        border: 1px solid rgba(63,63,70,0.6);
        color: #71717a; font-size: 11px; margin: 0 3px;
        text-decoration: none; transition: all 0.2s;
    }
    .team-social a:hover { background: rgba(255,255,255,0.08); color: #fff; border-color: rgba(161,161,170,0.4); }

    /* ── Brand logos ── */
    .brand-logo { filter: grayscale(1) brightness(0.6); transition: all 0.35s; }
    .brand-logo:hover { filter: grayscale(0) brightness(1); transform: scale(1.08); }

    /* ── Values cards ── */
    .value-card {
        background: rgba(9,9,11,0.5);
        border: 1px solid rgba(39,39,42,0.7);
        border-radius: 14px;
        padding: 1.5rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .value-card:hover { border-color: rgba(63,63,70,0.9); box-shadow: 0 12px 35px rgba(0,0,0,0.4); }
    .value-icon {
        width: 38px; height: 38px; border-radius: 10px;
        background: rgba(39,39,42,0.8);
        border: 1px solid rgba(63,63,70,0.5);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem;
    }

    /* ── Breadcrumb ── */
    .hero-bc a { color: #52525b; text-decoration: none; font-weight: 600; }
    .hero-bc a:hover { color: #a1a1aa; }
    .hero-bc span { color: #3f3f46; margin: 0 10px; }

    /* ── Section label ── */
    .sec-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2em; color: #52525b; display: block; margin-bottom: 0.85rem; }

    /* ── About image collage ── */
    .about-img-main { width: 100%; border-radius: 16px; object-fit: cover; height: 340px; }
    .about-img-side { width: 100%; border-radius: 12px; object-fit: cover; height: 160px; }
</style>

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section class="about-hero">
    <div class="about-hero-glow-r"></div>
    <div class="about-hero-glow-l"></div>
    <div class="text-center px-4" style="z-index:10; padding-top:2rem; padding-bottom:3rem;">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-4"
             style="border:1px solid rgba(63,63,70,0.6); border-radius:9999px; background:rgba(9,9,11,0.4); font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#71717a;">
            <span style="width:6px;height:6px;border-radius:50%;background:#52525b;display:inline-block;"></span>
            Who We Are
        </div>
        <h1 style="font-size:clamp(2.8rem,6vw,4.8rem); font-weight:600; color:#fff; line-height:1.05; font-family:'Cormorant Garamond',serif; margin-bottom:1.2rem; letter-spacing:-0.01em;">
            About <span style="color:#71717a; font-style:italic; font-weight:400;">DnrCodex</span>
        </h1>
        <p style="font-size:1rem; color:#52525b; max-width:480px; margin:0 auto 2.5rem; line-height:1.7;">
            A team of engineers, designers, and strategists driven by one goal — delivering exceptional digital experiences.
        </p>
        <div class="hero-bc" style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase;">
            <a href="{{ url('/') }}">Home</a><span>/</span><span style="color:#71717a;">About</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     STATS ROW
═══════════════════════════════════════ --}}
<section style="background:transparent; padding:2.5rem 0; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:900px; margin:0 auto; padding:0 1.5rem;">
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <div class="stat-pill">
                <span class="number">99+</span>
                <span class="label">Happy Clients</span>
            </div>
            <div class="stat-pill">
                <span class="number">25+</span>
                <span class="label">Successful Businesses</span>
            </div>
            <div class="stat-pill">
                <span class="number">120+</span>
                <span class="label">Projects Completed</span>
            </div>
            <div class="stat-pill">
                <span class="number">5★</span>
                <span class="label">Avg Client Rating</span>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     WHO WE ARE — About Section
═══════════════════════════════════════ --}}
<section style="padding:5rem 0; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div class="row g-5 align-items-center">

            {{-- Left: Image collage --}}
            <div class="col-12 col-lg-5">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=700&q=80"
                         alt="DnrCodex Team"
                         class="about-img-main"
                         style="border:1px solid rgba(39,39,42,0.7);">
                    <div class="row g-2 mt-2">
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&q=80"
                                 alt="Coding" class="about-img-side"
                                 style="border:1px solid rgba(39,39,42,0.7);">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&q=80"
                                 alt="Collaboration" class="about-img-side"
                                 style="border:1px solid rgba(39,39,42,0.7);">
                        </div>
                    </div>
                    {{-- Floating badge --}}
                    <div style="position:absolute; bottom:calc(160px + 0.5rem + 20px); right:-16px; background:rgba(9,9,11,0.95); border:1px solid rgba(39,39,42,0.8); border-radius:14px; padding:14px 18px; min-width:140px;">
                        <p style="font-size:1.5rem; font-weight:800; color:#fff; margin:0; line-height:1; font-family:'Outfit',sans-serif;">6+ Yrs</p>
                        <p style="font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:0.1em; color:#52525b; margin:4px 0 0;">Industry Experience</p>
                    </div>
                </div>
            </div>

            {{-- Right: Content --}}
            <div class="col-12 col-lg-7">
                <span class="sec-label">About DnrCodex</span>
                <h2 style="font-size:clamp(1.9rem,3.5vw,2.9rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.15; margin-bottom:1.25rem; letter-spacing:-0.01em;">
                    Engineering Excellence for the<br>
                    <span style="color:#71717a; font-style:italic; font-weight:400;">Digital-First World</span>
                </h2>
                <p style="color:#52525b; font-size:0.88rem; line-height:1.8; margin-bottom:1rem;">
                    DnrCodex is a full-service digital engineering studio. We partner with startups, scale-ups, and enterprises to build robust, scalable, and beautifully crafted digital products — from concept to deployment.
                </p>
                <p style="color:#52525b; font-size:0.88rem; line-height:1.8; margin-bottom:2rem;">
                    Our multidisciplinary team brings together deep expertise in software architecture, cloud infrastructure, UI/UX design, and digital strategy — delivering solutions that drive measurable impact.
                </p>

                {{-- Checklist --}}
                <div class="mb-5">
                    <div class="check-item">
                        <div class="check-icon"><i class="fas fa-check"></i></div>
                        <span style="color:#e4e4e7; font-size:0.9rem; font-weight:500;">Full-stack web &amp; mobile development with modern frameworks</span>
                    </div>
                    <div class="check-item">
                        <div class="check-icon"><i class="fas fa-check"></i></div>
                        <span style="color:#e4e4e7; font-size:0.9rem; font-weight:500;">Cloud-native architecture on AWS, GCP &amp; Azure</span>
                    </div>
                    <div class="check-item">
                        <div class="check-icon"><i class="fas fa-check"></i></div>
                        <span style="color:#e4e4e7; font-size:0.9rem; font-weight:500;">Premium UI/UX design with pixel-perfect delivery</span>
                    </div>
                    <div class="check-item">
                        <div class="check-icon"><i class="fas fa-check"></i></div>
                        <span style="color:#e4e4e7; font-size:0.9rem; font-weight:500;">Dedicated support &amp; ongoing product evolution</span>
                    </div>
                </div>

                <a href="{{ url('/contact') }}"
                   style="display:inline-flex;align-items:center;gap:10px;padding:14px 30px;background:#ffffff;color:#000000 !important;font-weight:800;font-size:11px;text-transform:uppercase;letter-spacing:0.12em;border-radius:9999px;text-decoration:none;transition:all 0.2s;box-shadow:0 4px 20px rgba(255,255,255,0.15);"
                   onmouseover="this.style.background='#e4e4e7'"
                   onmouseout="this.style.background='#ffffff'">
                    <span style="color:#000000 !important; font-weight:800;">Start a Project</span>
                    <i class="fas fa-arrow-right" style="font-size:10px; color:#000000 !important;"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     OUR VALUES
═══════════════════════════════════════ --}}
<section style="padding:5rem 0; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div class="text-center mb-5">
            <span class="sec-label">Our Values</span>
            <h2 style="font-size:clamp(1.9rem,3.5vw,2.9rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; letter-spacing:-0.01em;">
                Principles That Drive<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">Everything We Do</span>
            </h2>
        </div>
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-bullseye" style="color:#71717a; font-size:14px;"></i></div>
                    <h4 style="color:#fff; font-size:1rem; font-weight:700; margin-bottom:0.6rem; font-family:'Outfit',sans-serif;">Precision</h4>
                    <p style="color:#52525b; font-size:0.82rem; line-height:1.7; margin:0;">We obsess over every detail — from architecture decisions to pixel-level design.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-bolt" style="color:#71717a; font-size:14px;"></i></div>
                    <h4 style="color:#fff; font-size:1rem; font-weight:700; margin-bottom:0.6rem; font-family:'Outfit',sans-serif;">Speed</h4>
                    <p style="color:#52525b; font-size:0.82rem; line-height:1.7; margin:0;">Rapid iteration and agile delivery pipelines — getting your product live faster.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-shield-alt" style="color:#71717a; font-size:14px;"></i></div>
                    <h4 style="color:#fff; font-size:1rem; font-weight:700; margin-bottom:0.6rem; font-family:'Outfit',sans-serif;">Reliability</h4>
                    <p style="color:#52525b; font-size:0.82rem; line-height:1.7; margin:0;">24/7 uptime, automated testing, and DevOps pipelines for bulletproof releases.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-users" style="color:#71717a; font-size:14px;"></i></div>
                    <h4 style="color:#fff; font-size:1rem; font-weight:700; margin-bottom:0.6rem; font-family:'Outfit',sans-serif;">Partnership</h4>
                    <p style="color:#52525b; font-size:0.82rem; line-height:1.7; margin:0;">We become an extension of your team — aligned on your vision and goals.</p>
                </div>
            </div>
        </div>
    </div>
</section>



{{-- ═══════════════════════════════════════
     TEAM
═══════════════════════════════════════ --}}
<section style="padding:5rem 0; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div class="text-center mb-5">
            <span class="sec-label">Our Team</span>
            <h2 style="font-size:clamp(1.9rem,3.5vw,2.9rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; letter-spacing:-0.01em;">
                Meet the People Behind<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">the Products</span>
            </h2>
        </div>
        <div class="row g-4 justify-content-center">
            @php
                $teamMembers = [
                    ['name' => 'Alex Morgan',   'role' => 'Lead Engineer',     'img' => 'https://i.pravatar.cc/150?u=t1'],
                    ['name' => 'Priya Sharma',  'role' => 'UI/UX Designer',    'img' => 'https://i.pravatar.cc/150?u=t2'],
                    ['name' => 'James Carter',  'role' => 'Cloud Architect',   'img' => 'https://i.pravatar.cc/150?u=t3'],
                    ['name' => 'Riya Patel',    'role' => 'Product Manager',   'img' => 'https://i.pravatar.cc/150?u=t4'],
                ];
            @endphp
            @foreach($teamMembers as $member)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="team-card h-100">
                    <div class="team-img-wrap">
                        <img src="{{ $member['img'] }}" alt="{{ $member['name'] }}">
                    </div>
                    <h4 style="color:#fff; font-size:1rem; font-weight:700; margin-bottom:4px; font-family:'Outfit',sans-serif;">{{ $member['name'] }}</h4>
                    <p style="color:#52525b; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:1rem;">{{ $member['role'] }}</p>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     CTA
═══════════════════════════════════════ --}}
<section style="padding:2rem 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div style="background:rgba(9,9,11,0.5); border:1px solid rgba(39,39,42,0.7); border-radius:24px; padding:4rem 2rem; text-align:center;">
            <span class="sec-label">Work With Us</span>
            <h2 style="font-size:clamp(1.8rem,3.5vw,2.8rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:1rem; line-height:1.1; letter-spacing:-0.01em;">
                Ready to Build Something<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">Extraordinary?</span>
            </h2>
            <p style="color:#52525b; font-size:0.88rem; max-width:420px; margin:0 auto 2rem; line-height:1.7;">
                Let's turn your vision into a world-class digital product. Our team is ready to start.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ url('/contact') }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:#fff;color:#000;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;transition:background 0.2s;"
                   onmouseover="this.style.background='#e4e4e7'"
                   onmouseout="this.style.background='#fff'">
                    Get In Touch <i class="fas fa-arrow-right" style="font-size:9px;"></i>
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