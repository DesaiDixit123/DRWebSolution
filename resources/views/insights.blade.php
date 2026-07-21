@extends('layouts.app')

@section('title', 'Insights — DnrCodex')

@section('content')

<style>
    /* ── Hero ── */
    .insights-hero {
        position: relative;
        padding: 4rem 1.5rem 4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: transparent;
        text-align: center;
    }
    .insights-hero-glow-r {
        position: absolute; top: -80px; right: -15%; width: 500px; height: 500px;
        background: radial-gradient(ellipse, rgba(39,39,42,0.3) 0%, transparent 70%);
        pointer-events: none;
    }
    .insights-hero-glow-l {
        position: absolute; bottom: -80px; left: -10%; width: 400px; height: 400px;
        background: radial-gradient(ellipse, rgba(24,24,27,0.5) 0%, transparent 70%);
        pointer-events: none;
    }

    /* ── Blog Card ── */
    .blog-card {
        background: rgba(9,9,11,0.7);
        border: 1px solid rgba(39,39,42,0.8);
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2), border-color 0.3s, box-shadow 0.3s;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .blog-card:hover {
        transform: translateY(-6px);
        border-color: rgba(63,63,70,0.9);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        text-decoration: none;
    }
    .blog-card-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        object-position: center center;
        display: block;
        transition: transform 0.5s ease;
    }
    .blog-card:hover .blog-card-img { transform: scale(1.04); }
    
    .blog-tag {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.15em; color: #71717a;
        background: rgba(39,39,42,0.5); border: 1px solid rgba(63,63,70,0.4);
        padding: 3px 10px; border-radius: 9999px; width: fit-content;
    }
    .blog-title {
        font-size: 1.25rem; font-weight: 700; color: #fff;
        font-family: 'Cormorant Garamond', serif; margin-bottom: 0.65rem; line-height: 1.25;
    }
    .blog-excerpt { font-size: 0.82rem; color: #52525b; line-height: 1.65; margin-bottom: 1.5rem; }
    
    .read-article-btn {
        display: inline-flex; align-items: center; gap: 7px; margin-top: auto;
        font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;
        color: #a1a1aa; border: 1px solid rgba(63,63,70,0.6); padding: 8px 18px;
        border-radius: 9999px; text-decoration: none; transition: all 0.2s; width: fit-content;
    }
    .blog-card:hover .read-article-btn {
        background: rgba(255,255,255,0.05);
        border-color: rgba(161,161,170,0.4);
        color: #fff;
        gap: 11px;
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
<section class="insights-hero">
    <div class="insights-hero-glow-r"></div>
    <div class="insights-hero-glow-l"></div>
    <div style="position:relative; z-index:10; max-width:640px;">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-4"
             style="border:1px solid rgba(63,63,70,0.6); border-radius:9999px; background:rgba(9,9,11,0.4); font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.2em; color:#71717a;">
            <span style="width:6px;height:6px;border-radius:50%;background:#52525b;display:inline-block;"></span>
            Insights & Leadership
        </div>
        <h1 style="font-size:clamp(2.8rem,6vw,4.8rem); font-weight:600; color:#fff; line-height:1.05; font-family:'Cormorant Garamond',serif; margin-bottom:1.2rem; letter-spacing:-0.01em;">
            Minds & <span style="color:#71717a; font-style:italic; font-weight:400;">Articles</span>
        </h1>
        <p style="font-size:1rem; color:#52525b; max-width:500px; margin:0 auto 2.5rem; line-height:1.7;">
            Our daily engineering insights, design principles, and technical guides.
        </p>
        <div class="hero-bc" style="font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase;">
            <a href="{{ url('/') }}">Home</a><span>/</span><span style="color:#71717a;">Insights</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     BLOG GRID
═══════════════════════════════════════ --}}
<section style="padding:4rem 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem;">

        <div class="text-center mb-5">
            <span class="sec-label">Our Journal</span>
            <h2 style="font-size:clamp(1.9rem,3.5vw,2.9rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; line-height:1.1; letter-spacing:-0.01em;">
                Engineering & Design<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">Articles</span>
            </h2>
        </div>

        @php
            $portraits = [
                1 => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&q=80',
                2 => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&q=80',
                3 => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=150&q=80',
            ];
            $portraitPool = [
                'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=150&q=80',
                'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=150&q=80',
                'https://images.unsplash.com/photo-1552058544-f2b08422138a?w=150&q=80',
            ];
        @endphp

        <div class="row g-4">
            @forelse($blogs as $i => $blog)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="blog-card h-100">
                    <div style="overflow:hidden;">
                        <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="blog-card-img">
                    </div>
                    <div class="member-card-body" style="padding:1.5rem; display:flex; flex-direction:column; flex-grow:1;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="blog-tag">Article</span>
                            <span style="font-size:10px; color:#52525b; font-weight:600; font-family:'Outfit',sans-serif;">{{ $blog->created_at->format('M d, Y') }}</span>
                        </div>
                        <h3 class="blog-title">{{ $blog->title }}</h3>
                        <p class="blog-excerpt">{{ strip_tags(Str::limit($blog->content, 110)) }}</p>

                        @if($blog->teamMember)
                        @php
                            $authorPhoto = $blog->teamMember->image 
                                ? asset('storage/' . $blog->teamMember->image) 
                                : ($portraits[$blog->teamMember->id] ?? $portraitPool[$i % count($portraitPool)]);
                        @endphp
                        <div class="mb-3 d-flex align-items-center justify-content-between" style="position:relative; z-index:2; border-top: 1px solid rgba(39,39,42,0.4); padding-top:12px; margin-top:auto;">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $authorPhoto }}" alt="{{ $blog->teamMember->name }}" style="width: 26px; height: 26px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(63,63,70,0.6);">
                                <div>
                                    <span style="font-size: 8px; color: #52525b; font-weight: 600; text-transform: uppercase; display: block; line-height: 1; margin-bottom: 2px;">Author</span>
                                    <a href="{{ route('team.show', $blog->teamMember->id) }}" style="font-size: 10px; color: #a1a1aa; font-weight: 700; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a1a1aa'">
                                        {{ $blog->teamMember->name }}
                                    </a>
                                </div>
                            </div>
                            <a href="{{ route('team.show', $blog->teamMember->id) }}" style="color: #71717a; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#71717a'">
                                <i class="fas fa-arrow-right" style="font-size: 8px;"></i>
                            </a>
                        </div>
                        @endif

                        <a href="{{ route('insights.show', $blog->id) }}" class="read-article-btn stretched-link" style="margin-top: 0.5rem;">
                            Read Article <i class="fas fa-arrow-right" style="font-size:8px;"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5" style="color:#3f3f46; border:1px dashed rgba(39,39,42,0.7); border-radius:16px;">
                <i class="fas fa-newspaper" style="font-size:2.5rem; margin-bottom:1rem; display:block;"></i>
                <p style="font-size:0.85rem;">No blog posts or quotes available at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     CTA
═══════════════════════════════════════ --}}
{{-- ═══════════════════════════════════════
     THOUGHTS & QUOTES SECTION
═══════════════════════════════════════ --}}
<section style="padding: 4rem 0 6rem; border-top: 1px solid rgba(39,39,42,0.5);">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">
        
        <div class="text-center mb-5">
            <span class="sec-label">Daily Wisdom</span>
            <h2 style="font-size: clamp(1.9rem, 3.5vw, 2.9rem); font-weight: 600; color: #fff; font-family: 'Cormorant Garamond', serif; line-height: 1.1; letter-spacing: -0.01em;">
                Thoughts &amp; <span style="color: #71717a; font-style: italic; font-weight: 400;">Quotes</span>
            </h2>
        </div>

        <div class="row g-4">
            {{-- Quote 1 --}}
            <div class="col-12 col-md-4">
                <div style="background: rgba(9,9,11,0.6); border: 1px solid rgba(39,39,42,0.7); border-radius: 18px; padding: 1.5rem; display: flex; flex-direction: column; height: 100%; position: relative;">
                    {{-- Author top row --}}
                    <div class="d-flex align-items-center justify-content-between mb-3" style="border-bottom: 1px solid rgba(39,39,42,0.4); padding-bottom: 12px;">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&q=80" alt="Dixit Patel" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(63,63,70,0.6);">
                            <div>
                                <span style="display: block; font-size: 11px; font-weight: 700; color: #fff; font-family: 'Outfit', sans-serif; line-height: 1.2;">DIXIT PATEL</span>
                                <span style="display: block; font-size: 8px; color: #52525b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Co-Founder &amp; Tech Lead</span>
                            </div>
                        </div>
                        <a href="{{ route('team.show', 2) }}" style="color: #71717a; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#71717a'">
                            <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                        </a>
                    </div>
                    {{-- Quote text --}}
                    <div style="flex-grow: 1; display: flex; align-items: center;">
                        <p style="color: #a1a1aa; font-size: 0.88rem; line-height: 1.7; font-style: italic; margin: 0;">
                            "First, solve the problem. Then, write the code."
                        </p>
                    </div>
                </div>
            </div>

            {{-- Quote 2 --}}
            <div class="col-12 col-md-4">
                <div style="background: rgba(9,9,11,0.6); border: 1px solid rgba(39,39,42,0.7); border-radius: 18px; padding: 1.5rem; display: flex; flex-direction: column; height: 100%; position: relative;">
                    {{-- Author top row --}}
                    <div class="d-flex align-items-center justify-content-between mb-3" style="border-bottom: 1px solid rgba(39,39,42,0.4); padding-bottom: 12px;">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&q=80" alt="Rushabh Desai" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(63,63,70,0.6);">
                            <div>
                                <span style="display: block; font-size: 11px; font-weight: 700; color: #fff; font-family: 'Outfit', sans-serif; line-height: 1.2;">RUSHABH DESAI</span>
                                <span style="display: block; font-size: 8px; color: #52525b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">CEO &amp; Founder</span>
                            </div>
                        </div>
                        <a href="{{ route('team.show', 1) }}" style="color: #71717a; transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#71717a'">
                            <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                        </a>
                    </div>
                    {{-- Quote text --}}
                    <div style="flex-grow: 1; display: flex; align-items: center;">
                        <p style="color: #a1a1aa; font-size: 0.88rem; line-height: 1.7; font-style: italic; margin: 0;">
                            "Simplicity is the soul of modern software engineering. Keep it clean, keep it fast."
                        </p>
                    </div>
                </div>
            </div>

            {{-- Quote 3 --}}
            <div class="col-12 col-md-4">
                <div style="background: rgba(9,9,11,0.6); border: 1px solid rgba(39,39,42,0.7); border-radius: 18px; padding: 1.5rem; display: flex; flex-direction: column; height: 100%; position: relative;">
                    {{-- Author top row --}}
                    <div class="d-flex align-items-center justify-content-between mb-3" style="border-bottom: 1px solid rgba(39,39,42,0.4); padding-bottom: 12px;">
                        <div class="d-flex align-items-center gap-2">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&q=80" alt="Cory House" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(63,63,70,0.6);">
                            <div>
                                <span style="display: block; font-size: 11px; font-weight: 700; color: #fff; font-family: 'Outfit', sans-serif; line-height: 1.2;">CORY HOUSE</span>
                                <span style="display: block; font-size: 8px; color: #52525b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Software Pioneer</span>
                            </div>
                        </div>
                        <span style="color: rgba(113, 113, 122, 0.4);">
                            <i class="fas fa-quote-right" style="font-size: 10px;"></i>
                        </span>
                    </div>
                    {{-- Quote text --}}
                    <div style="flex-grow: 1; display: flex; align-items: center;">
                        <p style="color: #a1a1aa; font-size: 0.88rem; line-height: 1.7; font-style: italic; margin: 0;">
                            "Code is like humor. When you have to explain it, it’s bad."
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ═══════════════════════════════════════
     CTA
═══════════════════════════════════════ --}}
<section style="padding:0 0 6rem; border-top:1px solid rgba(39,39,42,0.5);">
    <div style="max-width:1200px; margin:0 auto; padding:0 1.5rem; padding-top:2rem;">
        <div style="background:rgba(9,9,11,0.5); border:1px solid rgba(39,39,42,0.7); border-radius:24px; padding:4rem 2rem; text-align:center;">
            <span class="sec-label">Stay Updated</span>
            <h2 style="font-size:clamp(1.8rem,3.5vw,2.8rem); font-weight:600; color:#fff; font-family:'Cormorant Garamond',serif; margin-bottom:1rem; line-height:1.1; letter-spacing:-0.01em;">
                Subscribe to Our<br>
                <span style="color:#71717a; font-style:italic; font-weight:400;">Newsletter</span>
            </h2>
            <p style="color:#52525b; font-size:0.88rem; max-width:420px; margin:0 auto 2rem; line-height:1.7;">
                Get our weekly articles on engineering best practices and minimalist UI design directly to your inbox.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ url('/contact') }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:#fff;color:#000;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;transition:background 0.2s;"
                   onmouseover="this.style.background='#e4e4e7'"
                   onmouseout="this.style.background='#fff'">
                    Subscribe Now <i class="fas fa-arrow-right" style="font-size:9px;"></i>
                </a>
                <a href="{{ url('/') }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:transparent;color:#71717a;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:0.1em;border-radius:9999px;text-decoration:none;border:1px solid rgba(63,63,70,0.7);transition:all 0.2s;"
                   onmouseover="this.style.borderColor='rgba(161,161,170,0.4)';this.style.color='#fff'"
                   onmouseout="this.style.borderColor='rgba(63,63,70,0.7)';this.style.color='#71717a'">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
