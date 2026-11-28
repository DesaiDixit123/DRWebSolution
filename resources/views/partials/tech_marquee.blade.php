<!-- Stitch Concept 5 Dual-Row Technology Logo Marquee -->
<section id="technologies" aria-label="Technologies we work with" class="border-b border-border-subtle bg-surface py-20">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="font-mono text-mono-sm uppercase tracking-wider text-primary block">OUR TECH STACK</span>
                <h2 class="mt-2 font-headline text-headline-md-mobile md:text-headline-md text-on-surface">Technologies We Work With</h2>
                <p class="mt-2 max-w-2xl font-body text-body-md text-text-secondary">We use modern, reliable, and battle-tested technologies to build scalable digital solutions across web, mobile, and cloud.</p>
            </div>
            <button type="button"
                    data-marquee-toggle
                    aria-pressed="false"
                    class="inline-flex items-center gap-2 self-start rounded-full border border-border-subtle bg-surface-card px-4 py-2 font-label text-label-md text-text-secondary hover:border-border-strong hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">pause_circle</span>
                <span>Pause Marquee</span>
            </button>
        </div>

        @php
            $frontendTechs = [
                ['name' => 'React', 'icon' => 'fa-brands fa-react', 'color' => 'text-[#61DAFB]'],
                ['name' => 'Angular', 'icon' => 'fa-brands fa-angular', 'color' => 'text-[#DD0031]'],
                ['name' => 'Vue.js', 'icon' => 'fa-brands fa-vuejs', 'color' => 'text-[#42B883]'],
                ['name' => 'Next.js', 'icon' => 'fa-solid fa-n', 'color' => 'text-white'],
                ['name' => 'JavaScript', 'icon' => 'fa-brands fa-js', 'color' => 'text-[#F7DF1E]'],
                ['name' => 'TypeScript', 'icon' => 'fa-solid fa-code', 'color' => 'text-[#3178C6]'],
                ['name' => 'HTML5', 'icon' => 'fa-brands fa-html5', 'color' => 'text-[#E34F26]'],
                ['name' => 'CSS3', 'icon' => 'fa-brands fa-css3-alt', 'color' => 'text-[#1572B6]'],
                ['name' => 'Tailwind CSS', 'icon' => 'fa-solid fa-wind', 'color' => 'text-[#38BDF8]'],
                ['name' => 'Bootstrap', 'icon' => 'fa-brands fa-bootstrap', 'color' => 'text-[#7952B3]'],
            ];

            $backendTechs = [
                ['name' => 'Laravel', 'icon' => 'fa-brands fa-laravel', 'color' => 'text-[#FF2D20]'],
                ['name' => 'Node.js', 'icon' => 'fa-brands fa-node-js', 'color' => 'text-[#5FA04E]'],
                ['name' => 'PHP', 'icon' => 'fa-brands fa-php', 'color' => 'text-[#777BB4]'],
                ['name' => 'Python', 'icon' => 'fa-brands fa-python', 'color' => 'text-[#3776AB]'],
                ['name' => 'Flutter', 'icon' => 'fa-solid fa-mobile-screen-button', 'color' => 'text-[#38BDF8]'],
                ['name' => 'MySQL', 'icon' => 'fa-solid fa-database', 'color' => 'text-[#4479A1]'],
                ['name' => 'MongoDB', 'icon' => 'fa-solid fa-leaf', 'color' => 'text-[#47A248]'],
                ['name' => 'PostgreSQL', 'icon' => 'fa-solid fa-server', 'color' => 'text-[#336791]'],
                ['name' => 'AWS Cloud', 'icon' => 'fa-brands fa-aws', 'color' => 'text-[#FF9900]'],
                ['name' => 'Docker', 'icon' => 'fa-brands fa-docker', 'color' => 'text-[#2496ED]'],
                ['name' => 'Firebase', 'icon' => 'fa-solid fa-fire', 'color' => 'text-[#FFCA28]'],
                ['name' => 'GitHub', 'icon' => 'fa-brands fa-github', 'color' => 'text-white'],
            ];
        @endphp

        <div class="marquee-wrapper space-y-4">
            <!-- Row 1: Frontend & UI (RTL) -->
            <div class="relative overflow-hidden py-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-8 bg-gradient-to-r from-surface to-transparent" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-8 bg-gradient-to-l from-surface to-transparent" aria-hidden="true"></div>
                <div class="marquee-track-rtl">
                    @for ($copy = 0; $copy < 2; $copy++)
                        <div class="flex items-center gap-4 pr-4 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                            @foreach ($frontendTechs as $tech)
                                <div class="group flex items-center gap-3 rounded-xl border border-border-subtle bg-surface-card px-5 py-3 hover:border-primary/40 hover:bg-surface-elevated transition-colors">
                                    <i class="{{ $tech['icon'] }} {{ $tech['color'] }} text-lg w-5 text-center"></i>
                                    <span class="font-label text-label-md text-text-secondary group-hover:text-on-surface whitespace-nowrap">{{ $tech['name'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Row 2: Backend, Mobile & Cloud (LTR) -->
            <div class="relative overflow-hidden py-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-8 bg-gradient-to-r from-surface to-transparent" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-8 bg-gradient-to-l from-surface to-transparent" aria-hidden="true"></div>
                <div class="marquee-track-ltr">
                    @for ($copy = 0; $copy < 2; $copy++)
                        <div class="flex items-center gap-4 pr-4 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                            @foreach ($backendTechs as $tech)
                                <div class="group flex items-center gap-3 rounded-xl border border-border-subtle bg-surface-card px-5 py-3 hover:border-primary/40 hover:bg-surface-elevated transition-colors">
                                    <i class="{{ $tech['icon'] }} {{ $tech['color'] }} text-lg w-5 text-center"></i>
                                    <span class="font-label text-label-md text-text-secondary group-hover:text-on-surface whitespace-nowrap">{{ $tech['name'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        document.querySelectorAll('[data-marquee-toggle]').forEach((btn) => {
            if (btn.dataset.bound === 'true') return;
            btn.dataset.bound = 'true';
            btn.addEventListener('click', () => {
                const isPaused = btn.getAttribute('aria-pressed') === 'true';
                const nextPaused = !isPaused;
                btn.setAttribute('aria-pressed', String(nextPaused));
                document.querySelectorAll('.marquee-wrapper').forEach((el) => el.classList.toggle('marquee-paused', nextPaused));
                const icon = btn.querySelector('.material-symbols-outlined');
                const label = btn.querySelector('span:last-child');
                if (icon) icon.textContent = nextPaused ? 'play_circle' : 'pause_circle';
                if (label) label.textContent = nextPaused ? 'Resume Marquee' : 'Pause Marquee';
            });
        });
    })();
</script>
