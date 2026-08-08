<!-- Subtle Professional Spotlight & Shimmer Styles -->
<style>
    /* Card Glassmorphism & Subtle Glow Border */
    .pro-spotlight-card {
        position: relative;
        background: #09090b !important;
        border: 1px solid rgba(39, 39, 42, 0.8) !important;
        border-radius: 1rem;
        overflow: hidden;
        transition: border-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    }
    .pro-spotlight-card:hover {
        border-color: rgba(161, 161, 170, 0.6) !important;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
    }

    /* Subtle Mouse Spotlight Border Effect */
    .pro-spotlight-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: inherit;
        padding: 1px;
        background: radial-gradient(
            260px circle at var(--mouse-x, 50%) var(--mouse-y, 50%),
            rgba(255, 255, 255, 0.25),
            transparent 80%
        );
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 2;
    }
    .pro-spotlight-card:hover::before {
        opacity: 1;
    }

    /* Text Shimmer Effect */
    .text-shimmer {
        background: linear-gradient(110deg, #ffffff 30%, #a1a1aa 50%, #ffffff 70%);
        background-size: 200% 100%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: textShimmer 6s ease-in-out infinite;
    }
    @keyframes textShimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('.project-card, .service-card-item, .pro-card, .module-card, .service-card');
        cards.forEach((card) => {
            card.classList.add('pro-spotlight-card');
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
            });
        });
    });
</script>
