// Hat die Person in ihrem System «Bewegung reduzieren» eingestellt?
export const isMotionReduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

let frame = 0;

// -> Weich an eine Position scrollen, passend zum Tempo der Mappen (0.4 Sekunden)
export function scrollToY(getTarget, animate = true) {
    cancelAnimationFrame(frame);
    const jump = (y) => window.scrollTo({ top: y, behavior: 'instant' });
    if (!animate || isMotionReduced()) {
        jump(getTarget());
        return;
    }
    const from = window.scrollY;
    const start = performance.now();
    const step = (now) => {
        const progress = Math.min(1, Math.max(0, now - start) / 400);
        const eased = 1 - (1 - progress) ** 4;
        jump(from + (getTarget() - from) * eased);
        if (progress < 1) {
            frame = requestAnimationFrame(step);
        }
    };
    frame = requestAnimationFrame(step);
}

// Sobald jemand selber scrollt, hört das automatische Scrollen auf
for (const event of ['wheel', 'touchstart']) {
    window.addEventListener(event, () => cancelAnimationFrame(frame), { passive: true });
}
