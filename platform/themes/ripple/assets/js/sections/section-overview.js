/**
 * Section 4: Tổng Quan Dự Án — Animated Stat Counters
 */

export function initSectionOverview() {
    const counters = document.querySelectorAll('#tong-quan .js-counter');
    if (!counters.length || !('IntersectionObserver' in window)) return;

    const animateCounter = (el) => {
        const target = parseInt(el.getAttribute('data-target') || '0', 10);
        if (!target) return;

        const duration = 900;
        const startTime = performance.now();

        const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = String(Math.round(eased * target));
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = String(target);
            }
        };

        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.4 }
    );

    counters.forEach((counter) => observer.observe(counter));
}
