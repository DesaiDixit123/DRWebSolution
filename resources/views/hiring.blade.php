@extends('layouts.app')

@section('title', 'Careers — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .hiring-hero {
        position: relative;
        padding: 4rem 1.5rem 4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: transparent;
        text-align: center;
    }
    .hiring-hero-glow-r {
        position: absolute; top: -80px; right: -15%; width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.3) 0%, transparent 70%);
        pointer-events: none;
    }
    .hiring-hero-glow-l {
        position: absolute; bottom: -80px; left: -10%; width: 400px; height: 400px;
        background: radial-gradient(ellipse, rgba(24,24,27,0.5) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Job Cards ── */
    .job-card {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 20px;
        padding: 2rem;
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2), border-color 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }
    .job-card:hover {
        transform: translateY(-6px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }
    .job-tag-type {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.12em; color: #71717a;
        background: rgba(39,39,42,0.5); border: 1px solid rgba(63,63,70,0.4);
        padding: 3px 10px; border-radius: 9999px; width: fit-content;
    }
    .job-location {
        font-size: 11px; font-weight: 600; color: #52525b; font-family: 'Outfit', sans-serif;
    }
    .job-title {
        font-size: 1.35rem; font-weight: 700; color: #fff;
        font-family: 'Cormorant Garamond', serif; margin-top: 1rem; margin-bottom: 0.65rem; line-height: 1.25;
    }
    .job-desc { font-size: 0.82rem; color: #52525b; line-height: 1.65; margin-bottom: 2rem; flex-grow: 1; }
    
    .apply-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;
        color: #a1a1aa; border: 1px solid rgba(63,63,70,0.6); padding: 10px 20px;
        border-radius: 9999px; text-decoration: none; transition: all 0.2s; width: 100%;
        text-align: center;
    }
    .job-card:hover .apply-btn {
        background: #fff;
        border-color: #fff;
        color: #000;
        text-decoration: none;
    }

    /* ── Step Cards ── */
    .step-card {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 18px;
        padding: 1.75rem;
        height: 100%;
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2), border-color 0.3s, box-shadow 0.3s;
    }
    .step-card:hover {
        transform: translateY(-6px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }

    /* ── Form Card ── */
    .form-container {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 24px;
        padding: 3rem 2rem;
        max-width: 600px;
        margin: 0 auto;
    }
    .input-label {
        font-size: 9px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.15em; color: #52525b; display: block; margin-bottom: 0.5rem;
    }
    .form-input {
        width: 100%;
        background: rgba(9,9,11,0.8) !important;
        background-repeat: no-repeat !important;
        background-position: right 12px center !important;
        border: 1px solid rgba(39,39,42,0.7) !important;
        border-radius: 10px !important;
        padding: 10px 14px !important;
        font-size: 0.85rem !important;
        color: #fff !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus {
        border-color: rgba(161,161,170,0.4) !important;
        box-shadow: none !important;
        outline: none !important;
    }

    /* ── Misc ── */
    .sec-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2em; color: #52525b; display: block; margin-bottom: 0.85rem; }
    .hero-bc a { color: #52525b; text-decoration: none; font-weight: 600; }
    .hero-bc a:hover { color: #a1a1aa; }
    .hero-bc span { color: #3f3f46; margin: 0 10px; }
</style>

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section class="hiring-hero">
    <div class="hiring-hero-glow-r"></div>
    <div class="hiring-hero-glow-l"></div>
    <div style="position:relative; z-index:10; max-width:640px;">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-4"
             style="border:1px solid rgba(63,63,70,0.6); border-radius:9999px; background:rgba(9,9,11,0.4); font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#71717a;">
            <span style="width:6px;height:6px;border-radius:50%;background:#52525b;display:inline-block;"></span>
            We Are Hiring
        </div>
        <h1 style="font-size:clamp(2.8rem,6vw,4.8rem); font-weight:600; color:#fff; line-height:1.05; font-family:'Cormorant Garamond',serif; margin-bottom:1.2rem; letter-spacing:-0.01em;">
            Join Our <span style="color:#71717a; font-style:italic; font-weight:400;">Engineering Team</span>
        </h1>
        <p style="font-size:1rem; color:#52525b; max-width:500px; margin:0 auto 2.5rem; line-height:1.7;">
            We are looking for passionate builders, designers, and systems architects to help us build the next generation of web software.
        </p>
        <div class="hero-bc" style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase;">
            <a href="{{ url('/') }}">Home</a><span>/</span><span style="color:#71717a;">Careers</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     JOB POSITIONS GRID
═══════════════════════════════════════ --}}
<section style="padding:4rem 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1000px; margin:0 auto; padding:0 1.5rem;">
        
        <div class="text-center mb-5">
            <span class="sec-label">Open Positions</span>
            <h2 style="font-size:clamp(1.9rem,3.5vw,2.9rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; letter-spacing:-0.01em;">
                Available <span style="color:#71717a; font-style:italic; font-weight:400;">Roles</span>
            </h2>
        </div>

        <div class="row g-4">
            {{-- Position 1 --}}
            <div class="col-12 col-md-6">
                <div class="job-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="job-tag-type">Full-Time</span>
                        <span class="job-location">Remote / India</span>
                    </div>
                    <h3 class="job-title">Senior Laravel Architect</h3>
                    <p class="job-desc">
                        Looking for a PHP/Laravel engineer with 5+ years of experience designing robust API architectures, database optimizations, and deployment automation pipelines.
                    </p>
                    <a href="{{ url('/contact') }}" class="apply-btn">
                        Apply Now <i class="fas fa-arrow-right" style="font-size:8px;"></i>
                    </a>
                </div>
            </div>

            {{-- Position 2 --}}
            <div class="col-12 col-md-6">
                <div class="job-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="job-tag-type">Full-Time</span>
                        <span class="job-location">Remote / India</span>
                    </div>
                    <h3 class="job-title">React / Next.js Engineer</h3>
                    <p class="job-desc">
                        Seeking an expert frontend developer specialized in high-performance React architectures, responsive layouts, Tailwind CSS, and headless API integrations.
                    </p>
                    <a href="{{ url('/contact') }}" class="apply-btn">
                        Apply Now <i class="fas fa-arrow-right" style="font-size:8px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- ═══════════════════════════════════════
     HIRING PROCESS SECTION
═══════════════════════════════════════ --}}
<section style="padding: 4rem 0 6rem; border-top: 1px solid rgba(39,39,42,0.5);">
    <div style="max-width: 1000px; margin: 0 auto; padding: 0 1.5rem;">
        
        <div class="text-center mb-5">
            <span class="sec-label">Our Journey</span>
            <h2 style="font-size: clamp(1.9rem, 3.5vw, 2.9rem); font-weight: 600; color: #fff; font-family: 'Cormorant Garamond', serif; line-height: 1.1; letter-spacing: -0.01em;">
                How We <span style="color: #71717a; font-style: italic; font-weight: 400;">Hire</span>
            </h2>
            <p style="color: #52525b; font-size: 0.85rem; max-width: 440px; margin: 0.5rem auto 0; line-height: 1.7;">
                A simple, transparent four-step process designed to understand your strengths and align on shared goals.
            </p>
        </div>

        <div class="row g-4">
            {{-- Step 1 --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <span style="font-size: 9px; font-weight: 700; color: #71717a; letter-spacing: 0.15em; font-family: 'Outfit', sans-serif; display: block; margin-bottom: 0.75rem;">STEP 01</span>
                    <h4 style="color: #fff; font-size: 1.05rem; font-weight: 700; margin-bottom: 0.6rem; font-family: 'Outfit', sans-serif;">Application Screen</h4>
                    <p style="color: #52525b; font-size: 0.8rem; line-height: 1.65; margin: 0;">We review your CV, portfolio, and GitHub repositories to evaluate tech alignment.</p>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <span style="font-size: 9px; font-weight: 700; color: #71717a; letter-spacing: 0.15em; font-family: 'Outfit', sans-serif; display: block; margin-bottom: 0.75rem;">STEP 02</span>
                    <h4 style="color: #fff; font-size: 1.05rem; font-weight: 700; margin-bottom: 0.6rem; font-family: 'Outfit', sans-serif;">Initial Sync Call</h4>
                    <p style="color: #52525b; font-size: 0.8rem; line-height: 1.65; margin: 0;">A quick 15-minute introductory call to align on expectations and goals.</p>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <span style="font-size: 9px; font-weight: 700; color: #71717a; letter-spacing: 0.15em; font-family: 'Outfit', sans-serif; display: block; margin-bottom: 0.75rem;">STEP 03</span>
                    <h4 style="color: #fff; font-size: 1.05rem; font-weight: 700; margin-bottom: 0.6rem; font-family: 'Outfit', sans-serif;">Technical Sync</h4>
                    <p style="color: #52525b; font-size: 0.8rem; line-height: 1.65; margin: 0;">Collaborative session covering code patterns, system design, and architect decisions.</p>
                </div>
            </div>

            {{-- Step 4 --}}
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <span style="font-size: 9px; font-weight: 700; color: #71717a; letter-spacing: 0.15em; font-family: 'Outfit', sans-serif; display: block; margin-bottom: 0.75rem;">STEP 04</span>
                    <h4 style="color: #fff; font-size: 1.05rem; font-weight: 700; margin-bottom: 0.6rem; font-family: 'Outfit', sans-serif;">The Offer</h4>
                    <p style="color: #52525b; font-size: 0.8rem; line-height: 1.65; margin: 0;">We define final proposal structures, finalize contract terms, and start onboarding.</p>
                </div>
            </div>
        </div>

    </div>
</section>
{{-- ═══════════════════════════════════════
     APPLICATION FORM
═══════════════════════════════════════ --}}
<section style="padding:0 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem; padding-top:4rem;">
        <div class="form-container">
            <div class="text-center mb-5">
                <span class="sec-label">Direct Application</span>
                <h3 style="font-size:1.6rem; font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:0.75rem; letter-spacing:-0.01em;">
                    Don't see your <span style="color:#71717a; font-style:italic; font-weight:400;">role?</span>
                </h3>
                <p style="color:#52525b; font-size:0.82rem; max-width:380px; margin:0 auto; line-height:1.65;">
                    Send us your CV and custom portfolio links. We're always open to raw talent.
                </p>
            </div>

            @if(session('success'))
            <div style="background: rgba(163,230,53,0.1); border: 1px solid rgba(163,230,53,0.4); border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; text-align: center; color: #a3e635; font-size: 0.85rem; font-weight: 600;">
                <i class="fas fa-check-circle" style="margin-right: 6px;"></i> {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('frontend.enquiries.store') }}" method="POST" class="row g-4">
                @csrf
                <div class="col-12 col-sm-6">
                    <label class="input-label">Your Name</label>
                    <div style="position: relative;">
                        <input type="text" name="name" required class="form-input" placeholder="e.g. John Doe" style="padding-right: 38px !important;">
                        <i class="far fa-user" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #52525b; font-size: 0.85rem; pointer-events: none;"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <label class="input-label">Email Address</label>
                    <div style="position: relative;">
                        <input type="text" name="contact_mail" required class="form-input" placeholder="e.g. name.lastname@domain.com" style="padding-right: 38px !important;" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address.">
                        <i class="far fa-envelope" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #52525b; font-size: 0.85rem; pointer-events: none;"></i>
                    </div>
                </div>
                <div class="col-12">
                    <label class="input-label">LinkedIn / Portfolio URL</label>
                    <div style="position: relative;">
                        <input type="url" name="phone" placeholder="https://linkedin.com/in/username" class="form-input" style="padding-right: 38px !important;">
                        <i class="fas fa-link" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #52525b; font-size: 0.85rem; pointer-events: none;"></i>
                    </div>
                </div>
                <div class="col-12">
                    <label class="input-label">Brief Cover Note</label>
                    <textarea name="message" rows="3" required class="form-input" placeholder="Tell us about yourself and what you'd like to build..."></textarea>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit"
                            style="display:inline-flex;align-items:center;gap:8px;padding:12px 26px;background:#fff;color:#000;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;border:none;transition:background 0.2s;width:100%;justify-content:center;"
                            onmouseover="this.style.background='#e4e4e7'"
                            onmouseout="this.style.background='#fff'">
                        Submit Application <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
