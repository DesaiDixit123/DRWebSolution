@extends('layouts.app')

@section('title', 'Careers at DnrCodex | Software & Flutter Jobs in Ahmedabad')
@section('meta_description', 'Join DnrCodex in Ahmedabad or remote. Apply for Laravel, React, Flutter, UI/UX, and Digital Marketing roles with direct resume upload.')
@section('meta_keywords', 'DnrCodex careers, software developer jobs Ahmedabad, Laravel jobs Ahmedabad, Flutter developer jobs Gujarat, React engineer jobs India')

@section('content')

<section class="studio-page-header">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="studio-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span class="text-white">Careers</span>
        </div>
        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white leading-tight max-w-3xl mb-4">
            Build meaningful software with our engineering team.
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg max-w-2xl leading-relaxed m-0">
            We hire thoughtful engineers and designers who care about code quality, clear communication, and shipping great products.
        </p>
    </div>
</section>

<section class="bg-[#040914] py-20 border-b border-sky-400/15">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <span class="studio-eyebrow">Open Positions</span>
        <h2 class="font-display text-3xl font-extrabold text-white mb-10">Current openings</h2>

        <div class="divide-y divide-sky-400/15 border-t border-b border-sky-400/15">
            <div class="py-7 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-sky-400 uppercase tracking-wider mb-2">
                        <span>Full-Time</span>
                        <span class="text-zinc-600">/</span>
                        <span class="text-zinc-400">Ahmedabad or Remote</span>
                    </div>
                    <h3 class="font-display text-xl font-bold text-white mb-2">Senior Laravel Architect</h3>
                    <p class="text-zinc-400 text-sm leading-relaxed m-0">
                        Design and maintain scalable Laravel APIs, optimize MySQL/PostgreSQL queries, manage Redis queues, and guide backend architecture across client projects.
                    </p>
                </div>
                <a href="#apply-form" class="studio-btn-outline shrink-0">Apply Now</a>
            </div>

            <div class="py-7 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-sky-400 uppercase tracking-wider mb-2">
                        <span>Full-Time</span>
                        <span class="text-zinc-600">/</span>
                        <span class="text-zinc-400">Ahmedabad or Remote</span>
                    </div>
                    <h3 class="font-display text-xl font-bold text-white mb-2">React / Next.js Engineer</h3>
                    <p class="text-zinc-400 text-sm leading-relaxed m-0">
                        Build fast, accessible frontend applications using React, Next.js, and Tailwind CSS with clean component architecture and seamless API integration.
                    </p>
                </div>
                <a href="#apply-form" class="studio-btn-outline shrink-0">Apply Now</a>
            </div>
        </div>
    </div>
</section>

<section class="studio-surface-alt py-16 border-b border-sky-400/15">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">
        <span class="studio-eyebrow">How We Hire</span>
        <h2 class="font-display text-3xl font-extrabold text-white mb-10">A straightforward four-step process</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['01', 'Application Review', 'We review your resume, GitHub, and live project links.'],
                ['02', 'Intro Call', 'A 15-minute conversation to align on goals and experience.'],
                ['03', 'Technical Discussion', 'Practical walkthrough of architecture, code quality, and problem solving.'],
                ['04', 'Offer & Onboarding', 'Clear offer letter and structured onboarding into your first sprint.'],
            ] as $step)
            <div class="studio-card-flat p-6">
                <div class="font-display text-xs font-bold text-sky-400 mb-3">STEP {{ $step[0] }}</div>
                <h4 class="font-display text-base font-bold text-white mb-2">{{ $step[1] }}</h4>
                <p class="text-zinc-400 text-sm leading-relaxed m-0">{{ $step[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="apply-form" class="bg-[#040914] py-20">
    <div class="max-w-2xl mx-auto px-5">
        <div class="studio-card-flat p-7 sm:p-10">
            <span class="studio-eyebrow">Direct Application</span>
            <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white mb-2">Apply to DnrCodex</h3>
            <p class="text-zinc-400 text-sm mb-7">Share your portfolio or GitHub link and tell us what you enjoy building.</p>

            @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-primary-tint border border-primary/45 text-on-primary-tint text-sm font-medium space-y-3">
                <div class="flex items-center gap-2.5">
                    <i class="fas fa-check-circle text-primary"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @if (session('whatsapp_url'))
                    <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-full bg-[#25D366] px-5 py-2 font-label text-sm font-semibold text-[#04130A] hover:brightness-110 transition">
                        <i class="fab fa-whatsapp text-base"></i>
                        <span>Send Instant Copy on WhatsApp</span>
                    </a>
                @endif
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 p-4 rounded-lg bg-red-950/60 border border-red-700/50 text-red-200 text-sm">
                <ul class="list-disc pl-5 m-0 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('frontend.enquiries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="subject" value="Career Application">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="studio-label">Your Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="studio-input" placeholder="e.g. Aarav Shah">
                    </div>
                    <div>
                        <label class="studio-label">Email Address *</label>
                        <input type="email" name="contact_mail" value="{{ old('contact_mail') }}" required autocomplete="email" data-lpignore="true" data-1p-ignore="true" class="studio-input" placeholder="name@domain.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="studio-label">Role Applying For</label>
                        <select name="service_needed" class="studio-input">
                            <option value="Senior Laravel Architect">Senior Laravel Architect</option>
                            <option value="React / Next.js Engineer">React / Next.js Engineer</option>
                            <option value="Flutter Mobile App Developer">Flutter Mobile App Developer</option>
                            <option value="UI/UX & Product Designer">UI/UX &amp; Product Designer</option>
                            <option value="Digital Marketing & SEO Executive">Digital Marketing &amp; SEO Executive</option>
                            <option value="Other / General Application">Other / General Application</option>
                        </select>
                    </div>
                    <div>
                        <label class="studio-label">LinkedIn / GitHub / Portfolio URL</label>
                        <input type="url" name="phone" value="{{ old('phone') }}" class="studio-input" placeholder="https://github.com/username">
                    </div>
                </div>

                <!-- Resume Upload Dropzone -->
                <div>
                    <label for="resume-upload" class="studio-label">Upload Resume (PDF, DOC, DOCX — Max 5MB)</label>
                    <label for="resume-upload"
                           class="flex flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-border-strong bg-[#040914] px-5 py-6 text-center cursor-pointer hover:border-primary/70 hover:bg-surface-elevated/40 transition-colors">
                        <span class="material-symbols-outlined text-primary text-[28px]" aria-hidden="true">upload_file</span>
                        <span id="resume-file-name" class="font-body text-sm text-text-secondary">
                            Click to choose your resume file (PDF / DOC / DOCX)
                        </span>
                        <span class="font-mono text-[11px] text-text-secondary/80">Maximum file size: 5 MB</span>
                        <input id="resume-upload" type="file" name="resume" accept=".pdf,.doc,.docx" class="hidden">
                    </label>
                </div>

                <div>
                    <label class="studio-label">Brief Cover Note *</label>
                    <textarea name="message" rows="4" required class="studio-input" placeholder="Tell us about your experience, stack, and role of interest...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="studio-btn-primary w-full py-3.5">
                    <span>Submit Application</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('resume-upload');
        const label = document.getElementById('resume-file-name');
        if (input && label) {
            input.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    label.textContent = 'Selected: ' + this.files[0].name;
                    label.classList.remove('text-text-secondary');
                    label.classList.add('text-primary', 'font-semibold');
                }
            });
        }
    })();
</script>
@endpush

@endsection
