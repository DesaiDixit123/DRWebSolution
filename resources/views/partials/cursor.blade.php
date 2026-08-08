<!-- Clean, Natural, Precise Professional Cursor -->
<div id="cursor-container">
    <div id="cursor-ring"></div>
    <div id="cursor-dot"></div>
</div>

<style>
    /* Desktop-only pointer override */
    @media (hover: hover) and (pointer: fine) {
        html, body, a, button, input, textarea, select, [role="button"], .project-card, .service-card {
            cursor: none !important;
        }
    }

    #cursor-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 0;
        height: 0;
        pointer-events: none;
        z-index: 9999999;
    }

    /* Clear, easy-to-aim middle dot */
    #cursor-dot {
        position: fixed;
        top: 0;
        left: 0;
        width: 6.5px;
        height: 6.5px;
        background-color: #ffffff;
        border-radius: 50%;
        pointer-events: none;
        transform: translate(-50%, -50%);
        transition: transform 0.15s cubic-bezier(0.2, 0, 0.2, 1), opacity 0.2s ease;
        will-change: transform;
    }

    /* Refined, compact outer ring - natural border with zero harsh glow */
    #cursor-ring {
        position: fixed;
        top: 0;
        left: 0;
        width: 24px;
        height: 24px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        background-color: transparent;
        border-radius: 50%;
        pointer-events: none;
        transform: translate(-50%, -50%);
        transition: width 0.2s cubic-bezier(0.2, 0, 0.2, 1),
                    height 0.2s cubic-bezier(0.2, 0, 0.2, 1),
                    border-color 0.2s ease,
                    background-color 0.2s ease;
        will-change: transform;
    }

    /* Subtle hover state on clickable elements */
    #cursor-ring.is-hovering {
        width: 34px;
        height: 34px;
        border-color: rgba(255, 255, 255, 0.85);
        background-color: rgba(255, 255, 255, 0.05);
    }

    #cursor-dot.is-hovering {
        transform: translate(-50%, -50%) scale(1.2);
    }

    /* Active / Click Down Feedback */
    #cursor-ring.is-active {
        transform: translate(-50%, -50%) scale(0.85);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.matchMedia('(pointer: coarse)').matches) return;

        const dot = document.getElementById('cursor-dot');
        const ring = document.getElementById('cursor-ring');

        if (!dot || !ring) return;

        let mouseX = -100;
        let mouseY = -100;
        let ringX = -100;
        let ringY = -100;

        const lerp = (start, end, factor) => start + (end - start) * factor;

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;

            // Instant dead-center dot positioning
            dot.style.transform = `translate3d(${mouseX}px, ${mouseY}px, 0) translate(-50%, -50%)`;
        });

        function animate() {
            ringX = lerp(ringX, mouseX, 0.24);
            ringY = lerp(ringY, mouseY, 0.24);

            // Instant dead-center ring positioning
            ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0) translate(-50%, -50%)`;

            requestAnimationFrame(animate);
        }
        requestAnimationFrame(animate);

        // Click compression feedback
        window.addEventListener('mousedown', () => ring.classList.add('is-active'));
        window.addEventListener('mouseup', () => ring.classList.remove('is-active'));

        // Hover Delegation
        document.body.addEventListener('mouseover', (e) => {
            if (e.target.closest('a, button, input, textarea, select, .btn, .filter-btn, .group, [role="button"]')) {
                ring.classList.add('is-hovering');
                dot.classList.add('is-hovering');
            }
        });

        document.body.addEventListener('mouseout', (e) => {
            if (e.target.closest('a, button, input, textarea, select, .btn, .filter-btn, .group, [role="button"]')) {
                ring.classList.remove('is-hovering');
                dot.classList.remove('is-hovering');
            }
        });
    });
</script>
