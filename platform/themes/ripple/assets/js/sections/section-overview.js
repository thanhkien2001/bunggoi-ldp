/**
 * Section 4: Tổng Quan Dự Án
 * Smooth stat counter animation on viewport entry.
 */

export function initSectionOverview() {
    const counters = document.querySelectorAll('#tong-quan .js-overview-counter');
    if (!counters.length || !('IntersectionObserver' in window)) return;

    const animateCounter = (el) => {
        const target = parseInt(el.getAttribute('data-target') || '0', 10);
        if (!target) return;

        const duration = 850;
        const startTime = performance.now();

        const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = String(Math.round(eased * target));
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                el.textContent = String(target);
            }
        };

        window.requestAnimationFrame(step);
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
        { threshold: 0.35 }
    );

    counters.forEach((counter) => observer.observe(counter));
}
