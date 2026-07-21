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

    /* ── Showcase Image ── */
    .showcase-wrap {
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 28px;
        overflow: hidden;
        margin-bottom: 5rem;
        background: rgba(9,9,11,0.5);
        padding: 12px;
    }
    .showcase-img {
        width: 100%;
        height: auto;
        max-height: 550px;
        object-fit: cover;
        border-radius: 20px;
        display: block;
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
            <a href="{{ route('projects.index') }}" style="color:#52525b; text-decoration:none;">Projects</a>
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
     IMAGE SHOWCASE
═══════════════════════════════════════ --}}
<section style="padding: 0 1.5rem 4rem;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div class="showcase-wrap">
            <img src="{{ $project->image }}" alt="{{ $project->title }} Showcase" class="showcase-img">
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
                    <a href="{{ route('projects.show', $other['id']) }}" class="related-card">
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
