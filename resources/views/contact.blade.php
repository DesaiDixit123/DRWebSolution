@extends('layouts.app')

@section('title', 'Contact DnrCodex Ahmedabad | Start Your Software Project')
@section('meta_description', 'Contact DnrCodex at Nikol Naroda Road, Ahmedabad (+91 97370 80195 / info@dnrcodex.in) for a free website, mobile app, custom software, or SEO consultation.')
@section('meta_keywords', 'Contact DnrCodex, IT company Nikol Naroda Ahmedabad, hire Flutter developer Ahmedabad, website quote Gujarat, SEO consultation Ahmedabad')

@section('content')
<!-- 1. Hero Section -->
<section class="border-b border-border-subtle bg-surface py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 space-y-5">
        <nav class="flex items-center gap-2 font-mono text-mono-sm text-text-secondary" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-on-surface transition-colors">Home</a>
            <span>/</span>
            <span class="text-primary">Contact Us</span>
        </nav>
        <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block border-l-2 border-primary pl-3">
            GET IN TOUCH
        </span>
        <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface max-w-3xl">
            Let&#39;s Discuss Your Next Digital Project.
        </h1>
        <p class="font-body text-body-lg text-text-secondary max-w-2xl">
            Whether you need a high-performance website, Flutter mobile app, custom business software, or SEO growth campaign, our Ahmedabad team is ready to help.
        </p>
    </div>
</section>

<!-- 2. Main Contact Grid (5:7 Split) -->
<section class="border-b border-border-subtle bg-surface-secondary py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- Left: 6 Real Contact Information Cards -->
        <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
            <a href="mailto:info@dnrcodex.in" class="rounded-xl border border-border-subtle bg-surface-card p-5 flex items-start gap-4 hover:border-primary/45 transition-colors">
                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                </div>
                <div>
                    <p class="font-mono text-mono-sm text-text-secondary">EMAIL US</p>
                    <p class="font-title text-title-sm text-on-surface mt-0.5">info@dnrcodex.in</p>
                </div>
            </a>

            <a href="tel:+919737080195" class="rounded-xl border border-border-subtle bg-surface-card p-5 flex items-start gap-4 hover:border-primary/45 transition-colors">
                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
                </div>
                <div>
                    <p class="font-mono text-mono-sm text-text-secondary">CALL US</p>
                    <p class="font-title text-title-sm text-on-surface mt-0.5">+91 97370 80195</p>
                </div>
            </a>

            <a href="https://wa.me/919737080195" target="_blank" rel="noopener" class="rounded-xl border border-border-subtle bg-surface-card p-5 flex items-start gap-4 hover:border-primary/45 transition-colors">
                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
                </div>
                <div>
                    <p class="font-mono text-mono-sm text-text-secondary">WHATSAPP</p>
                    <p class="font-title text-title-sm text-on-surface mt-0.5">+91 97370 80195 (Fast Reply)</p>
                </div>
            </a>

            <div class="rounded-xl border border-border-subtle bg-surface-card p-5 flex items-start gap-4">
                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span>
                </div>
                <div>
                    <p class="font-mono text-mono-sm text-text-secondary">OFFICE LOCATION</p>
                    <p class="font-title text-title-sm text-on-surface mt-0.5">Nikol Naroda Road, Ahmedabad, Gujarat, India</p>
                </div>
            </div>

            <div class="rounded-xl border border-border-subtle bg-surface-card p-5 flex items-start gap-4">
                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-tint text-primary border border-primary/20">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span>
                </div>
                <div>
                    <p class="font-mono text-mono-sm text-text-secondary">BUSINESS HOURS</p>
                    <p class="font-title text-title-sm text-on-surface mt-0.5">Mon – Sat: 9:30 AM – 7:00 PM IST</p>
                </div>
            </div>
        </div>

        <!-- Right: Working Project Inquiry Form -->
        <div class="lg:col-span-7 rounded-2xl border border-border-subtle bg-surface-card p-8">
            <div class="mb-6 space-y-1.5">
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">PROJECT INQUIRY FORM</span>
                <h2 class="font-headline text-headline-sm text-on-surface">Tell Us About Your Project</h2>
                <p class="font-body text-body-sm text-text-secondary">We reply to every inquiry within 24 business hours.</p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-primary/45 bg-primary-tint p-4 space-y-3">
                    <p class="font-body text-body-sm text-on-primary-tint m-0">{{ session('success') }}</p>
                    @if (session('whatsapp_url'))
                        <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 rounded-full bg-[#25D366] px-5 py-2 font-label text-sm font-semibold text-[#04130A] hover:brightness-110 transition">
                            <i class="fab fa-whatsapp text-base"></i>
                            <span>Send Instant Copy on WhatsApp</span>
                        </a>
                    @endif
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-500/40 bg-red-950/40 px-4 py-3 font-body text-body-sm text-red-200">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('frontend.enquiries.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="contact-name" class="studio-label">Full Name *</label>
                        <input id="contact-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Your full name" class="studio-input">
                    </div>
                    <div>
                        <label for="contact-email" class="studio-label">Email Address *</label>
                        <input id="contact-email" type="email" name="contact_mail" value="{{ old('contact_mail') }}" required placeholder="you@company.com" class="studio-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="contact-phone" class="studio-label">Phone / WhatsApp</label>
                        <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 98XXX XXXXX" class="studio-input">
                    </div>
                    <div>
                        <label for="contact-company" class="studio-label">Company / Brand Name</label>
                        <input id="contact-company" type="text" name="company" value="{{ old('company') }}" placeholder="Optional" class="studio-input">
                    </div>
                </div>

                <div>
                    <label for="contact-service" class="studio-label">Service Needed</label>
                    <select id="contact-service" name="service_needed" class="studio-input">
                        <option value="Web Development">Web Development</option>
                        <option value="Mobile App Development">Mobile App Development</option>
                        <option value="Digital Marketing & SEO">Digital Marketing &amp; SEO</option>
                        <option value="UI/UX & Product Design">UI/UX &amp; Product Design</option>
                        <option value="Custom Software, CRM & ERP">Custom Software, CRM &amp; ERP</option>
                        <option value="E-Commerce & Marketplaces">E-Commerce &amp; Marketplaces</option>
                        <option value="Cloud & DevOps Engineering">Cloud &amp; DevOps Engineering</option>
                        <option value="AI & Automation Solutions">AI &amp; Automation Solutions</option>
                        <option value="IT Consulting & Maintenance">IT Consulting &amp; Maintenance</option>
                    </select>
                </div>

                <div>
                    <label for="contact-message" class="studio-label">Project Details *</label>
                    <textarea id="contact-message" name="message" rows="5" required placeholder="Share your goals, key features, or target launch date..." class="studio-input">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-primary-action px-8 py-3.5 font-label text-label-md text-on-primary-action hover:bg-primary hover:text-on-primary transition-colors">
                    <span>Send Message</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- 3. What Happens Next (3-Step Strip) -->
<section class="border-b border-border-subtle bg-surface py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 max-w-2xl">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">WHAT HAPPENS NEXT</span>
            <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">
                From First Message to Project Kickoff
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ([
                ['01', 'Discovery Reply', 'We review your inquiry and reach out within 24 hours to schedule a quick 15–20 minute call.'],
                ['02', 'Scope & Proposal', 'You receive a clear breakdown of features, tech stack, milestones, and transparent pricing.'],
                ['03', 'Kickoff & Build', 'Once approved, our engineers begin sprint 1 with weekly staging previews and direct updates.'],
            ] as $step)
                <div class="rounded-xl border border-border-subtle bg-surface-card p-6 space-y-2">
                    <span class="font-mono text-mono-sm text-primary">STEP {{ $step[0] }}</span>
                    <h3 class="font-title text-title-md text-on-surface">{{ $step[1] }}</h3>
                    <p class="font-body text-body-sm text-text-secondary">{{ $step[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Real Ahmedabad Location Map -->
<section class="border-b border-border-subtle bg-surface-secondary py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8 space-y-6">
        <div>
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">OUR STUDIO</span>
            <h2 class="mt-2 font-headline text-headline-sm text-on-surface">Nikol Naroda Road, Ahmedabad, Gujarat</h2>
        </div>
        <div class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-card p-2">
            <iframe
                title="DnrCodex Office — Nikol Naroda Road, Ahmedabad"
                src="https://www.google.com/maps?q=Nikol%20Naroda%20Road%2C%20Ahmedabad%2C%20Gujarat&output=embed"
                class="h-[340px] w-full rounded-xl border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<!-- 5. Contact FAQs Accordion -->
<section class="bg-surface py-16">
    <div class="mx-auto max-w-4xl px-6 lg:px-8">
        <div class="mb-8 text-center">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">COMMON QUESTIONS</span>
            <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">Quick Answers Before You Reach Out</h2>
        </div>
        <div class="rounded-xl border border-border-subtle bg-surface-card px-6 py-2 divide-y divide-border-subtle">
            <details name="contact-faq" open class="group py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between font-title text-title-sm text-on-surface">
                    <span>Do you work with clients outside Ahmedabad or internationally?</span>
                    <span class="material-symbols-outlined text-text-secondary group-open:rotate-180 transition-transform" aria-hidden="true">expand_more</span>
                </summary>
                <p class="pt-2.5 font-body text-body-sm text-text-secondary">Yes. While our engineering studio is based in Ahmedabad, we collaborate seamlessly with clients across India and worldwide via Google Meet, Zoom, Slack, and WhatsApp.</p>
            </details>
            <details name="contact-faq" class="group py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between font-title text-title-sm text-on-surface">
                    <span>Is the initial consultation and estimate free?</span>
                    <span class="material-symbols-outlined text-text-secondary group-open:rotate-180 transition-transform" aria-hidden="true">expand_more</span>
                </summary>
                <p class="pt-2.5 font-body text-body-sm text-text-secondary">Yes — discovery calls, architecture suggestions, and ballpark estimates are completely free with no obligation.</p>
            </details>
            <details name="contact-faq" class="group py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between font-title text-title-sm text-on-surface">
                    <span>Can you sign an NDA before discussing our idea?</span>
                    <span class="material-symbols-outlined text-text-secondary group-open:rotate-180 transition-transform" aria-hidden="true">expand_more</span>
                </summary>
                <p class="pt-2.5 font-body text-body-sm text-text-secondary">Absolutely. We are happy to sign a standard mutual NDA before reviewing confidential business requirements or source code.</p>
            </details>
        </div>
    </div>
</section>
@endsection
