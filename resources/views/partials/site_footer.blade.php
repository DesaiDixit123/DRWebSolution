<footer class="border-t border-border-subtle bg-surface py-14">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 border-b border-border-subtle pb-12">
        <!-- Brand Column with Real DnrCodex Logo -->
        <div class="space-y-4">
            <a href="{{ url('/') }}" class="inline-block" aria-label="DnrCodex">
                <img src="{{ asset('AdminCss/img/logo/logo.svg') }}"
                     alt="DnrCodex"
                     class="h-9 w-auto object-contain"
                     onerror="this.onerror=null; this.src='{{ asset('AdminCss/img/logo/D&RCODEX_white.png') }}';">
            </a>
            <p class="font-body text-body-sm text-text-secondary leading-relaxed">
                Code. Innovate. Elevate. Practical web applications, mobile apps, custom software, and digital growth systems engineered in Ahmedabad.
            </p>
        </div>

        <!-- Quick Links -->
        <div class="space-y-2.5 font-body text-body-sm text-text-secondary">
            <p class="font-label text-label-md text-on-surface mb-3">Company</p>
            <a href="{{ url('/') }}" class="block hover:text-on-surface transition-colors">Home</a>
            <a href="{{ url('/about') }}" class="block hover:text-on-surface transition-colors">About Us</a>
            <a href="{{ route('projects.index') }}" class="block hover:text-on-surface transition-colors">Portfolio</a>
            <a href="{{ route('insights.index') }}" class="block hover:text-on-surface transition-colors">Insights</a>
            <a href="{{ route('hiring.index') }}" class="block hover:text-on-surface transition-colors">Careers</a>
            <a href="{{ url('/contact') }}" class="block hover:text-on-surface transition-colors">Contact</a>
        </div>

        <!-- Services Links -->
        <div class="space-y-2.5 font-body text-body-sm text-text-secondary">
            <p class="font-label text-label-md text-on-surface mb-3">Services</p>
            <a href="{{ route('servicesFrontend.index') }}" class="block hover:text-on-surface transition-colors">Web Development</a>
            <a href="{{ route('servicesFrontend.index') }}" class="block hover:text-on-surface transition-colors">Mobile App Development</a>
            <a href="{{ route('servicesFrontend.index') }}" class="block hover:text-on-surface transition-colors">Digital Marketing &amp; SEO</a>
            <a href="{{ route('servicesFrontend.index') }}" class="block hover:text-on-surface transition-colors">Custom Software &amp; CRM</a>
            <a href="{{ route('servicesFrontend.index') }}" class="block hover:text-on-surface transition-colors">UI/UX &amp; Product Design</a>
            <a href="{{ route('servicesFrontend.index') }}" class="block hover:text-on-surface transition-colors">Cloud &amp; AI Solutions</a>
        </div>

        <!-- Real Contact Details -->
        <div class="space-y-3 font-body text-body-sm text-text-secondary">
            <p class="font-label text-label-md text-on-surface mb-3">Contact</p>
            <a href="mailto:info@dnrcodex.in" class="flex items-center gap-2.5 hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-primary text-[18px]" aria-hidden="true">mail</span>
                <span>info@dnrcodex.in</span>
            </a>
            <a href="tel:+919737080195" class="flex items-center gap-2.5 hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-primary text-[18px]" aria-hidden="true">call</span>
                <span>+91 97370 80195</span>
            </a>
            <p class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-primary text-[18px] mt-0.5 shrink-0" aria-hidden="true">location_on</span>
                <span>Nikol Naroda Road, Ahmedabad, Gujarat, India</span>
            </p>
            <div class="flex items-center gap-4 pt-2 text-primary font-label text-label-md">
                <a href="https://wa.me/919737080195" target="_blank" rel="noopener" class="hover:text-on-surface transition-colors">WhatsApp</a>
                <a href="https://www.linkedin.com" target="_blank" rel="noopener" class="hover:text-on-surface transition-colors">LinkedIn</a>
                <a href="https://github.com" target="_blank" rel="noopener" class="hover:text-on-surface transition-colors">GitHub</a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-6 lg:px-8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 font-body text-body-sm text-text-secondary">
        <p>© {{ date('Y') }} DnrCodex. All rights reserved.</p>
        <p class="font-mono text-mono-sm text-text-secondary">Ahmedabad, Gujarat • Software Engineering &amp; Digital Agency</p>
    </div>
</footer>
