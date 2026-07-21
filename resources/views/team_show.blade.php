@extends('layouts.app')

@section('title', $member->name . ' — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .profile-hero {
        position: relative; min-height: 280px;
        display: flex; align-items: flex-end;
        overflow: hidden; background: transparent;
    }
    .profile-hero-glow {
        position: absolute; top: -60px; right: -10%; width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.3) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Profile photo ── */
    .profile-photo {
        width: 130px; height: 130px; border-radius: 50%;
        border: 3px solid rgba(63,63,70,0.7);
        object-fit: cover; object-position: center top;
        flex-shrink: 0;
    }

    /* ── Skill tags ── */
    .skill-tag {
        display: inline-block;
        font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;
        color: #71717a;
        background: rgba(39,39,42,0.5); border: 1px solid rgba(63,63,70,0.4);
        padding: 4px 12px; border-radius: 9999px; margin: 3px;
    }

    /* ── Other member cards ── */
    .other-card {
        background: rgba(9,9,11,0.6); border: 1px solid rgba(39,39,42,0.7);
        border-radius: 16px; overflow: hidden;
        transition: transform 0.3s ease, border-color 0.3s, box-shadow 0.3s;
        text-decoration: none; display: block;
    }
    .other-card:hover { transform: translateY(-5px); border-color: rgba(63,63,70,0.9); box-shadow: 0 16px 40px rgba(0,0,0,0.4); text-decoration: none; }
    .other-card-img { width: 100%; height: 180px; object-fit: cover; object-position: center top; }
    .other-card-body { padding: 1.25rem; }
    .other-role { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: #52525b; margin-bottom: 4px; display: block; }

    /* ── Social ── */
    .social-btn {
        display: inline-flex; align-items: center; justify-content: center;
        width: 36px; height: 36px; border-radius: 50%;
        border: 1px solid rgba(63,63,70,0.6); color: #71717a; font-size: 13px;
        text-decoration: none; transition: all 0.2s;
    }
    .social-btn:hover { background: rgba(255,255,255,0.07); color: #fff; border-color: rgba(161,161,170,0.4); }

    /* ── Misc ── */
    .sec-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2em; color: #52525b; display: block; margin-bottom: 0.6rem; }
    .hero-bc a { color: #52525b; text-decoration: none; font-weight: 600; }
    .hero-bc a:hover { color: #a1a1aa; }
    .hero-bc span { color: #3f3f46; margin: 0 8px; }

    /* ── Info rows ── */
    .info-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(39,39,42,0.5); }
    .info-row:last-child { border-bottom: none; }
    .info-key { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #52525b; }
    .info-val { font-size: 11px; color: #a1a1aa; font-weight: 600; text-align: right; }
</style>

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
        'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=700&q=80',
    ];
    if ($member->image) {
        $photo = asset('storage/' . $member->image);
    } elseif (isset($portraits[$member->id])) {
        $photo = $portraits[$member->id];
    } else {
        $photo = $portraitPool[$member->id % count($portraitPool)];
    }
    $social = is_array($member->social_links) ? $member->social_links : [];
    $skills = ['Software Architecture', 'Team Leadership', 'Product Strategy', 'Agile & Scrum', 'Cloud Infrastructure', 'Client Relations'];
@endphp

{{-- ═══════════════════════════════════════
     PROFILE HERO BANNER
═══════════════════════════════════════ --}}
<section style="padding-top:2rem; padding-bottom:0; border-bottom:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem 3rem;">
        <div class="profile-hero-glow"></div>

        {{-- Breadcrumb --}}
        <div class="hero-bc mb-4" style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase;">
            <a href="{{ url('/') }}">Home</a><span>/</span>
            <a href="{{ route('insights.index') }}">Insights</a><span>/</span>
            <span style="color:#71717a;">{{ $member->name }}</span>
        </div>

        {{-- Profile row --}}
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-4 mb-4">
            <img src="{{ $photo }}" alt="{{ $member->name }}" class="profile-photo">
            <div>
                <span class="sec-label">{{ $member->designation }}</span>
                <h1 style="font-size:clamp(2.2rem,5vw,3.8rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.05; letter-spacing:-0.01em; margin-bottom:0.75rem;">
                    {{ $member->name }}
                </h1>
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ $social['twitter'] ?? '#' }}" class="social-btn"><i class="fab fa-twitter"></i></a>
                    <a href="{{ $social['linkedin'] ?? '#' }}" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="{{ $social['github'] ?? '#' }}" class="social-btn"><i class="fab fa-github"></i></a>
                    <a href="{{ url('/contact') }}" class="social-btn"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     MAIN CONTENT
═══════════════════════════════════════ --}}
<section style="padding:4rem 0;">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div class="row g-5">

            {{-- Left: Bio & Skills --}}
            <div class="col-12 col-lg-7">
                {{-- About --}}
                <span class="sec-label">About</span>
                <h2 style="font-size:1.7rem; font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.2; margin-bottom:1.25rem; letter-spacing:-0.01em;">
                    Engineering Vision &<br>
                    <span style="color:#71717a; font-style:italic; font-weight:400;">Digital Excellence</span>
                </h2>
                <p style="color:#52525b; font-size:0.88rem; line-height:1.85; margin-bottom:1rem;">
                    {{ $member->name }} serves as {{ $member->designation }} at DnrCodex, driving innovation and ensuring premium delivery across all client engagements. With deep expertise in software architecture and a relentless focus on quality, {{ explode(' ', $member->name)[0] }} leads cross-functional teams to ship world-class digital products.
                </p>
                <p style="color:#52525b; font-size:0.88rem; line-height:1.85; margin-bottom:2.5rem;">
                    A firm believer in building with purpose, {{ explode(' ', $member->name)[0] }} champions engineering best practices, agile methodologies, and a culture of continuous improvement — helping clients achieve measurable outcomes that scale.
                </p>

                {{-- Skills --}}
                <span class="sec-label">Core Skills</span>
                <div class="mb-4">
                    @foreach($skills as $skill)
                        <span class="skill-tag">{{ $skill }}</span>
                    @endforeach
                </div>

                {{-- Quote --}}
                <div style="border-left:2px solid rgba(63,63,70,0.6); padding-left:1.5rem; margin-top:2.5rem;">
                    <p style="font-size:1.1rem; font-style:italic; color:#71717a; font-family:'Cormorant Garamond',serif; line-height:1.6; margin:0;">
                        "Great software is built by teams that care — about the code, the product, and the people it serves."
                    </p>
                    <span style="display:block; margin-top:0.6rem; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:#3f3f46;">— {{ $member->name }}</span>
                </div>
            </div>

            {{-- Right: Info sidebar --}}
            <div class="col-12 col-lg-5">
                {{-- Info card --}}
                <div style="background:rgba(9,9,11,0.6); border:1px solid rgba(39,39,42,0.7); border-radius:18px; padding:2rem; margin-bottom:1.5rem;">
                    <span class="sec-label" style="margin-bottom:1.25rem;">Profile Details</span>
                    <div class="info-row">
                        <span class="info-key">Full Name</span>
                        <span class="info-val">{{ $member->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Role</span>
                        <span class="info-val">{{ $member->designation }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Company</span>
                        <span class="info-val">DnrCodex</span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Experience</span>
                        <span class="info-val">6+ Years</span>
                    </div>
                    <div class="info-row">
                        <span class="info-key">Availability</span>
                        <span class="info-val" style="color:#a3e635;">Available</span>
                    </div>
                </div>

                {{-- CTA mini --}}
                <div style="background:rgba(9,9,11,0.5); border:1px solid rgba(39,39,42,0.7); border-radius:18px; padding:2rem; text-align:center;">
                    <h4 style="font-size:1.1rem; font-weight:700; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:0.75rem;">Work with {{ explode(' ', $member->name)[0] }}</h4>
                    <p style="color:#52525b; font-size:0.82rem; line-height:1.65; margin-bottom:1.5rem;">Have a project? Let's connect and start building something exceptional together.</p>
                    <a href="{{ url('/contact') }}"
                       style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;background:#fff;color:#000;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;transition:background 0.2s;width:100%;justify-content:center;"
                       onmouseover="this.style.background='#e4e4e7'"
                       onmouseout="this.style.background='#fff'">
                        Get In Touch <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
