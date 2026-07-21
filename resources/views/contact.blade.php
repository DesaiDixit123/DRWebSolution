@extends('layouts.app')

@section('title', 'Contact — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .contact-hero {
        position: relative;
        padding: 4rem 1.5rem 4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: transparent;
        text-align: center;
    }
    .contact-hero-glow-r {
        position: absolute; top: -80px; right: -15%; width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.3) 0%, transparent 70%);
        pointer-events: none;
    }
    .contact-hero-glow-l {
        position: absolute; bottom: -80px; left: -10%; width: 400px; height: 400px;
        background: radial-gradient(ellipse, rgba(24,24,27,0.5) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Stats Grid ── */
    .stat-box {
        text-align: center;
        padding: 1.5rem;
    }
    .stat-num {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 600;
        color: #fff;
        font-family: 'Cormorant Garamond', serif;
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    .stat-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #52525b;
    }

    /* ── Contact Info Cards ── */
    .info-card {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 20px;
        padding: 2rem;
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2), border-color 0.3s, box-shadow 0.3s;
        display: flex;
        align-items: center;
        gap: 1.5rem;
        height: 100%;
        text-decoration: none;
    }
    .info-card:hover {
        transform: translateY(-6px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        text-decoration: none;
    }
    .info-icon-wrap {
        width: 48px; height: 48px; border-radius: 50%;
        background: rgba(39,39,42,0.5); border: 1px solid rgba(63,63,70,0.4);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 1.15rem; flex-shrink: 0;
    }
    .info-title {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.15em; color: #52525b; margin-bottom: 2px;
    }
    .info-value {
        font-size: 1.1rem; font-weight: 700; color: #fff;
        font-family: 'Cormorant Garamond', serif; margin: 0;
    }

    /* ── Form Card ── */
    .form-container {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 24px;
        padding: 3rem 2.5rem;
        height: 100%;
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

    /* ── Map Container ── */
    .map-container {
        border: 1px solid rgba(39, 39, 42, 0.8);
        border-radius: 24px;
        overflow: hidden;
        height: 100%;
        min-height: 400px;
    }
    .dark-map {
        filter: grayscale(1) invert(0.92) contrast(1.2);
        opacity: 0.75;
        width: 100%;
        height: 100%;
        border: 0;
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
<section class="contact-hero">
    <div class="contact-hero-glow-r"></div>
    <div class="contact-hero-glow-l"></div>
    <div style="position:relative; z-index:10; max-width:640px;">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-4"
             style="border:1px solid rgba(63,63,70,0.6); border-radius:9999px; background:rgba(9,9,11,0.4); font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#71717a;">
            <span style="width:6px;height:6px;border-radius:50%;background:#52525b;display:inline-block;"></span>
            Get In Touch
        </div>
        <h1 style="font-size:clamp(2.8rem,6vw,4.8rem); font-weight:600; color:#fff; line-height:1.05; font-family:'Cormorant Garamond',serif; margin-bottom:1.2rem; letter-spacing:-0.01em;">
            Contact Our <span style="color:#71717a; font-style:italic; font-weight:400;">Studio</span>
        </h1>
        <p style="font-size:1rem; color:#52525b; max-width:500px; margin:0 auto 2.5rem; line-height:1.7;">
            Have a project in mind or looking to collaborate? Reach out to our design and development team.
        </p>
        <div class="hero-bc" style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase;">
            <a href="{{ url('/') }}">Home</a><span>/</span><span style="color:#71717a;">Contact</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     FACTS / STATS STRIP
═══════════════════════════════════════ --}}
<section style="padding: 2.5rem 0; border-top: 1px solid rgba(39,39,42,0.5); border-bottom: 1px solid rgba(39,39,42,0.5); background: rgba(9,9,11,0.2);">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="stat-num">99%</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="stat-num">120+</div>
                    <div class="stat-label">Projects Shipped</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="stat-num">5 ★</div>
                    <div class="stat-label">Average Review</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="stat-num">25+</div>
                    <div class="stat-label">Expert Engineers</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     CONTACT INFO STRIP
═══════════════════════════════════════ --}}
<section style="padding: 5rem 0 3rem;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
        <div class="row g-4">
            {{-- Address --}}
            <div class="col-12 col-md-4">
                <a href="https://goo.gl/maps/Zd4BCynmTb98ivUJ6" target="_blank" class="info-card">
                    <div class="info-icon-wrap">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <span class="info-title">Studio Address</span>
                        <h4 class="info-value">23 Rank Str, NY</h4>
                    </div>
                </a>
            </div>

            {{-- Call --}}
            <div class="col-12 col-md-4">
                <a href="tel:+0123456789" class="info-card">
                    <div class="info-icon-wrap">
                        <i class="fa fa-phone"></i>
                    </div>
                    <div>
                        <span class="info-title">Call Us</span>
                        <h4 class="info-value">+012 3456 7890</h4>
                    </div>
                </a>
            </div>

            {{-- Email --}}
            <div class="col-12 col-md-4">
                <a href="mailto:info@example.com" class="info-card">
                    <div class="info-icon-wrap">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <div>
                        <span class="info-title">Email Us</span>
                        <h4 class="info-value">info@example.com</h4>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     MAP & FORM SECTION
═══════════════════════════════════════ --}}
<section style="padding: 2rem 0 6rem;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
        <div class="row g-5">
            {{-- Map --}}
            <div class="col-12 col-lg-6">
                <div class="map-container">
                    <iframe class="dark-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3025.4710403339755!2d-73.82241512404069!3d40.685622471397615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c26749046ee14f%3A0xea672968476d962c!2s123rd%20St%2C%20Queens%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1686493221834!5m2!1sen!2sbd" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            {{-- Form --}}
            <div class="col-12 col-lg-6">
                <div class="form-container">
                    <div class="text-center mb-5">
                        <span class="sec-label">Online Enquiry</span>
                        <h3 style="font-size:1.6rem; font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:0.75rem; letter-spacing:-0.01em;">
                            Contact for any <span style="color:#71717a; font-style:italic; font-weight:400;">query</span>
                        </h3>
                        <p style="color:#52525b; font-size:0.82rem; max-width:380px; margin:0 auto; line-height:1.65;">
                            Fill out the form below and our team will get back to you within 24 hours.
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
                            <label class="input-label">Subject</label>
                            <div style="position: relative;">
                                <input type="text" name="phone" placeholder="e.g. Project Inquiry" class="form-input" style="padding-right: 38px !important;">
                                <i class="fas fa-info-circle" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #52525b; font-size: 0.85rem; pointer-events: none;"></i>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="input-label">Your Message</label>
                            <textarea name="message" rows="4" required class="form-input" placeholder="How can we help you? Describe your project requirements..."></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit"
                                    style="display:inline-flex;align-items:center;gap:8px;padding:12px 26px;background:#fff;color:#000;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;border:none;transition:background 0.2s;width:100%;justify-content:center;"
                                    onmouseover="this.style.background='#e4e4e7'"
                                    onmouseout="this.style.background='#fff'">
                                Send Message <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection