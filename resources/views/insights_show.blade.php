@extends('layouts.app')

@section('title', $blog->title . ' — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .blog-hero {
        position: relative; min-height: 280px;
        display: flex; align-items: flex-end;
        overflow: hidden; background: transparent;
    }
    .blog-hero-glow {
        position: absolute; top: -60px; right: -10%; width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.3) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Blog Banner ── */
    .blog-banner-img {
        width: 100%; height: 420px; object-fit: cover;
        border: 1px solid rgba(39, 39, 42, 0.7);
        border-radius: 24px;
        margin-bottom: 2.5rem;
    }

    /* ── Article content ── */
    .article-content p {
        color: #a1a1aa;
        font-size: 0.95rem;
        line-height: 1.85;
        margin-bottom: 1.5rem;
    }
    .article-content h2, .article-content h3 {
        color: #fff;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    /* ── Other blog cards ── */
    .other-blog-card {
        background: rgba(9,9,11,0.6); border: 1px solid rgba(39,39,42,0.7);
        border-radius: 16px; overflow: hidden;
        transition: transform 0.3s ease, border-color 0.3s, box-shadow 0.3s;
        text-decoration: none; display: block;
    }
    .other-blog-card:hover { transform: translateY(-5px); border-color: rgba(63,63,70,0.9); box-shadow: 0 16px 40px rgba(0,0,0,0.4); text-decoration: none; }
    .other-blog-card-img { width: 100%; height: 180px; object-fit: cover; }
    .other-blog-card-body { padding: 1.25rem; }
    .other-blog-date { font-size: 10px; font-weight: 600; color: #52525b; margin-bottom: 4px; display: block; }
    .other-blog-title { font-size: 1.05rem; font-weight: 700; color: #fff; font-family: 'Cormorant Garamond', serif; margin: 0; line-height: 1.3; }

    /* ── Misc ── */
    .sec-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2em; color: #52525b; display: block; margin-bottom: 0.6rem; }
    .hero-bc a { color: #52525b; text-decoration: none; font-weight: 600; }
    .hero-bc a:hover { color: #a1a1aa; }
    .hero-bc span { color: #3f3f46; margin: 0 8px; }

    /* ── Metadata details ── */
    .metadata-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(39,39,42,0.5); }
    .metadata-row:last-child { border-bottom: none; }
    .metadata-key { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #52525b; }
    .metadata-val { font-size: 11px; color: #a1a1aa; font-weight: 600; text-align: right; }
</style>

{{-- ═══════════════════════════════════════
     BLOG HERO BANNER
═══════════════════════════════════════ --}}
<section style="padding-top:2rem; padding-bottom:0; border-bottom:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem 3rem;">
        <div class="blog-hero-glow"></div>

        {{-- Breadcrumb --}}
        <div class="hero-bc mb-4" style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase;">
            <a href="{{ url('/') }}">Home</a><span>/</span>
            <a href="{{ route('insights.index') }}">Insights</a><span>/</span>
            <span style="color:#71717a;">Article</span>
        </div>

        {{-- Title --}}
        <div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="sec-label" style="margin-bottom:0;">Technology</span>
                <span style="width:4px; height:4px; border-radius:50%; background:#3f3f46;"></span>
                <span style="font-size:10px; color:#71717a; font-weight:600; font-family:'Outfit',sans-serif;">{{ $blog->created_at->format('M d, Y') }}</span>
                @if($blog->teamMember)
                <span style="width:4px; height:4px; border-radius:50%; background:#3f3f46;"></span>
                <span style="font-size:10px; color:#71717a; font-weight:600;">By <a href="{{ route('team.show', $blog->teamMember->id) }}" style="color:#a1a1aa; font-weight:700; text-decoration:none; transition:color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a1a1aa'">{{ $blog->teamMember->name }}</a></span>
                @endif
            </div>
            <h1 style="font-size:clamp(2.2rem,5vw,3.8rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; letter-spacing:-0.01em; margin-bottom:0;">
                {{ $blog->title }}
            </h1>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     MAIN CONTENT
═══════════════════════════════════════ --}}
<section style="padding:4rem 0;">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        
        {{-- Banner Image --}}
        <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="blog-banner-img">

        <div class="row g-5">
            {{-- Left: Article Body --}}
            <div class="col-12 col-lg-8">
                <div class="article-content">
                    {!! $blog->content !!}
                </div>

                {{-- Daily Quote Highlight --}}
                <div style="border-left:2px solid rgba(63,63,70,0.6); padding-left:1.5rem; margin-top:3rem; margin-bottom:3rem;">
                    <p style="font-size:1.15rem; font-style:italic; color:#71717a; font-family:'Cormorant Garamond',serif; line-height:1.6; margin:0;">
                        "Excellence is not a singular act, but a habit. We are what we repeatedly build."
                    </p>
                    <span style="display:block; margin-top:0.6rem; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:#3f3f46;">— DNRODEX INSIGHTS</span>
                </div>
            </div>

            {{-- Right Sidebar --}}
            <div class="col-12 col-lg-4">
                {{-- Metadata info card --}}
                <div style="background:rgba(9,9,11,0.6); border:1px solid rgba(39,39,42,0.7); border-radius:18px; padding:2rem; margin-bottom:1.5rem;">
                    <span class="sec-label" style="margin-bottom:1.25rem;">Article Info</span>
                    <div class="metadata-row">
                        <span class="metadata-key">Published</span>
                        <span class="metadata-val">{{ $blog->created_at->format('F d, Y') }}</span>
                    </div>
                    @if($blog->teamMember)
                    <div class="metadata-row">
                        <span class="metadata-key">Author</span>
                        <span class="metadata-val"><a href="{{ route('team.show', $blog->teamMember->id) }}" style="color:#fff; font-weight:700; text-decoration:none; border-bottom:1px dashed rgba(255,255,255,0.4); transition:border-color 0.2s;" onmouseover="this.style.borderColor='#fff'" onmouseout="this.style.borderColor='rgba(255,255,255,0.4)'">{{ $blog->teamMember->name }}</a></span>
                    </div>
                    @endif
                    <div class="metadata-row">
                        <span class="metadata-key">Category</span>
                        <span class="metadata-val">Engineering</span>
                    </div>
                    <div class="metadata-row">
                        <span class="metadata-key">Reading Time</span>
                        <span class="metadata-val">4 Min Read</span>
                    </div>
                    <div class="metadata-row">
                        <span class="metadata-key">Publisher</span>
                        <span class="metadata-val">DnrCodex</span>
                    </div>
                </div>

                {{-- Newsletter mini CTA --}}
                <div style="background:rgba(9,9,11,0.5); border:1px solid rgba(39,39,42,0.7); border-radius:18px; padding:2rem; text-align:center;">
                    <h4 style="font-size:1.1rem; font-weight:700; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:0.75rem;">Join Our Journal</h4>
                    <p style="color:#52525b; font-size:0.82rem; line-height:1.65; margin-bottom:1.5rem;">Stay updated with our daily engineering practices and design solutions.</p>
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

{{-- ═══════════════════════════════════════
     OTHER ARTICLES
═══════════════════════════════════════ --}}
@if($others->count() > 0)
<section style="padding:3rem 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="sec-label">Read Next</span>
                <h3 style="font-size:1.6rem; font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; margin:0; letter-spacing:-0.01em;">
                    More <span style="color:#71717a; font-style:italic; font-weight:400;">Articles</span>
                </h3>
            </div>
            <a href="{{ route('insights.index') }}"
               style="display:inline-flex;align-items:center;gap:7px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#71717a;border:1px solid rgba(63,63,70,0.6);padding:8px 16px;border-radius:9999px;text-decoration:none;transition:all 0.2s;"
               onmouseover="this.style.borderColor='rgba(161,161,170,0.4)';this.style.color='#fff'"
               onmouseout="this.style.borderColor='rgba(63,63,70,0.6)';this.style.color='#71717a'">
                View All <i class="fas fa-arrow-right" style="font-size:8px;"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($others as $other)
            <div class="col-12 col-md-4">
                <a href="{{ route('insights.show', $other->id) }}" class="other-blog-card">
                    <img src="{{ $other->image }}" alt="{{ $other->title }}" class="other-blog-card-img">
                    <div class="other-blog-card-body">
                        <span class="other-blog-date">{{ $other->created_at->format('M d, Y') }}</span>
                        <h4 class="other-blog-title">{{ $other->title }}</h4>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
