<header class="sticky top-0 z-50 border-b border-border-subtle bg-surface/95 backdrop-blur-md">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-3.5 lg:px-8">
        <!-- Real DnrCodex Brand Logo -->
        <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0" aria-label="DnrCodex Home">
            <img src="{{ asset('AdminCss/img/logo/logo.svg') }}"
                 alt="DnrCodex"
                 class="h-9 sm:h-10 w-auto object-contain"
                 onerror="this.onerror=null; this.src='{{ asset('AdminCss/img/logo/D&RCODEX_white.png') }}';">
        </a>

        <!-- Desktop Navigation (Stitch Concept 5 Clean Structure) -->
        <nav class="hidden lg:flex items-center gap-7 font-label text-label-md" aria-label="Primary">
            <a href="{{ url('/') }}" class="studio-nav-link {{ request()->is('/') ? 'is-active' : '' }}">Home</a>
            <a href="{{ url('/about') }}" class="studio-nav-link {{ request()->is('about') ? 'is-active' : '' }}">About Us</a>
            <a href="{{ route('servicesFrontend.index') }}" class="studio-nav-link {{ request()->is('services*') || request()->is('sub-services*') ? 'is-active' : '' }}">Services</a>
            <a href="{{ route('projects.index') }}" class="studio-nav-link {{ request()->is('projects*') ? 'is-active' : '' }}">Portfolio</a>
            <a href="{{ route('insights.index') }}" class="studio-nav-link {{ request()->is('insights*') || request()->is('blog') ? 'is-active' : '' }}">Insights</a>
            <a href="{{ route('hiring.index') }}" class="studio-nav-link {{ request()->is('hiring') ? 'is-active' : '' }}">Careers</a>
            <a href="{{ url('/contact') }}" class="studio-nav-link {{ request()->is('contact') ? 'is-active' : '' }}">Contact</a>
        </nav>

        <!-- Desktop CTA + Mobile Menu Toggle -->
        <div class="flex items-center gap-3">
            <a href="{{ url('/contact') }}"
               class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-primary-action px-5 py-2.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                <span>Contact Us</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </a>

            <button id="dnr-mobile-toggle"
                    type="button"
                    aria-label="Toggle Menu"
                    aria-expanded="false"
                    class="lg:hidden rounded-lg border border-border-subtle bg-surface-card p-2 text-on-surface hover:border-border-strong transition-colors">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="dnr-mobile-menu" class="hidden lg:hidden border-t border-border-subtle bg-surface-secondary px-6 py-5 space-y-3 font-label text-label-md">
        <a href="{{ url('/') }}" class="block py-1.5 {{ request()->is('/') ? 'text-primary' : 'text-text-secondary hover:text-on-surface' }}">Home</a>
        <a href="{{ url('/about') }}" class="block py-1.5 {{ request()->is('about') ? 'text-primary' : 'text-text-secondary hover:text-on-surface' }}">About Us</a>
        <a href="{{ route('servicesFrontend.index') }}" class="block py-1.5 {{ request()->is('services*') ? 'text-primary' : 'text-text-secondary hover:text-on-surface' }}">Services</a>
        <a href="{{ route('projects.index') }}" class="block py-1.5 {{ request()->is('projects*') ? 'text-primary' : 'text-text-secondary hover:text-on-surface' }}">Portfolio</a>
        <a href="{{ route('insights.index') }}" class="block py-1.5 {{ request()->is('insights*') ? 'text-primary' : 'text-text-secondary hover:text-on-surface' }}">Insights</a>
        <a href="{{ route('hiring.index') }}" class="block py-1.5 {{ request()->is('hiring') ? 'text-primary' : 'text-text-secondary hover:text-on-surface' }}">Careers</a>
        <a href="{{ url('/contact') }}" class="block py-1.5 {{ request()->is('contact') ? 'text-primary' : 'text-text-secondary hover:text-on-surface' }}">Contact</a>
        <div class="pt-3 border-t border-border-subtle">
            <a href="{{ url('/contact') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary-action px-5 py-2.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                Start a Project
            </a>
        </div>
    </div>
</header>

<script>
    (function () {
        const toggle = document.getElementById('dnr-mobile-toggle');
        const menu = document.getElementById('dnr-mobile-menu');
        if (toggle && menu) {
            toggle.addEventListener('click', function () {
                const isHidden = menu.classList.toggle('hidden');
                toggle.setAttribute('aria-expanded', String(!isHidden));
            });
        }
    })();
</script>
