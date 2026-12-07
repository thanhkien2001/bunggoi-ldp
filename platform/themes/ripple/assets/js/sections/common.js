/**
 * Shared Landing Page Helpers: Scroll Reveal & Lightbox Modal
 */

export function initScrollReveal() {
    const elements = document.querySelectorAll('.js-reveal');
    if (!elements.length) return;

    if (!('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

export function openLightbox(src, alt = '') {
    const modal = document.getElementById('js-ldp-lightbox');
    const img = document.getElementById('js-ldp-lightbox-img');
    if (!modal || !img || !src) return;

    img.src = src;
    img.alt = alt;
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

export function closeLightbox() {
    const modal = document.getElementById('js-ldp-lightbox');
    if (!modal) return;

    modal.classList.remove('is-open');
    document.body.style.overflow = '';
}

export function initLightbox() {
    const modal = document.getElementById('js-ldp-lightbox');
    const closeBtn = document.getElementById('js-ldp-lightbox-close');
    if (!modal) return;

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('.js-lightbox-trigger');
        if (!trigger) return;

        const desktopSrc = trigger.getAttribute('data-lightbox-src') || trigger.getAttribute('src');
        const mobileSrc = trigger.getAttribute('data-lightbox-mobile-src');
        const isMobile = window.matchMedia('(max-width: 767px)').matches;
        const src = (isMobile && mobileSrc) ? mobileSrc : desktopSrc;
        const alt = trigger.getAttribute('data-lightbox-alt') || trigger.getAttribute('alt') || '';
        if (src) {
            e.preventDefault();
            openLightbox(src, alt);
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeLightbox);
    }

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeLightbox();
        }
    });
}
