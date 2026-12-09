/**
 * Shared Landing Page Helpers: Scroll Reveal & Lightbox Modal
 */

export function initScrollReveal() {
    const elements = document.querySelectorAll('.js-reveal');
    if (!elements.length) return;

    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        elements.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    // Only reveal an element once a meaningful slice of IT is inside the viewport (never earlier).
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.14, rootMargin: '0px 0px -8% 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

const lightboxState = {
    scale: 1,
    tx: 0,
    ty: 0,
    baseW: 0,
    baseH: 0,
    minScale: 1,
    maxScale: 4,
};

function clampPan(tx, ty) {
    const { scale, baseW, baseH } = lightboxState;
    const vw = window.innerWidth;
    const vh = window.innerHeight;
    const maxX = Math.max(0, (baseW * scale - vw + 48) / 2);
    const maxY = Math.max(0, (baseH * scale - vh + 96) / 2);
    return {
        tx: Math.max(-maxX, Math.min(maxX, tx)),
        ty: Math.max(-maxY, Math.min(maxY, ty)),
    };
}

function syncLightboxUI(animate = false) {
    const modal = document.getElementById('js-ldp-lightbox');
    const img = document.getElementById('js-ldp-lightbox-img');
    const outBtn = document.getElementById('js-ldp-lightbox-zoom-out');
    const inBtn = document.getElementById('js-ldp-lightbox-zoom-in');
    const resetBtn = document.getElementById('js-ldp-lightbox-reset');
    if (!modal || !img) return;

    const { scale, tx, ty, minScale, maxScale } = lightboxState;
    img.style.transition = animate ? 'transform 0.2s cubic-bezier(0.22, 0.61, 0.36, 1)' : 'none';
    img.style.transform = `translate3d(${tx.toFixed(1)}px, ${ty.toFixed(1)}px, 0) scale(${scale.toFixed(4)})`;

    modal.classList.toggle('is-zoomed', scale > 1.02);
    if (resetBtn) {
        resetBtn.textContent = `${Math.round(scale * 100)}%`;
        resetBtn.disabled = scale <= 1.01 && Math.abs(tx) < 1 && Math.abs(ty) < 1;
    }
    if (outBtn) outBtn.disabled = scale <= minScale + 0.01;
    if (inBtn) inBtn.disabled = scale >= maxScale - 0.01;
}

function setLightboxZoom(nextScale, originX = null, originY = null, animate = true) {
    const prevScale = lightboxState.scale;
    const clampedScale = Math.max(lightboxState.minScale, Math.min(lightboxState.maxScale, nextScale));

    if (clampedScale <= 1.01) {
        lightboxState.scale = 1;
        lightboxState.tx = 0;
        lightboxState.ty = 0;
        syncLightboxUI(animate);
        return;
    }

    const ratio = clampedScale / prevScale;
    let rawTx = lightboxState.tx * ratio;
    let rawTy = lightboxState.ty * ratio;

    if (originX !== null && originY !== null) {
        const cx = originX - window.innerWidth / 2;
        const cy = originY - window.innerHeight / 2;
        rawTx = cx - (cx - lightboxState.tx) * ratio;
        rawTy = cy - (cy - lightboxState.ty) * ratio;
    }

    lightboxState.scale = clampedScale;
    const bounded = clampPan(rawTx, rawTy);
    lightboxState.tx = bounded.tx;
    lightboxState.ty = bounded.ty;
    syncLightboxUI(animate);
}

function fitLightboxImage() {
    const img = document.getElementById('js-ldp-lightbox-img');
    if (!img || !img.naturalWidth || !img.naturalHeight) return;

    const vw = window.innerWidth;
    const vh = window.innerHeight;
    const availW = Math.round(vw * 0.96);
    const availH = Math.round(vh - (vw <= 768 ? 104 : 82));
    const fitScale = Math.min(availW / img.naturalWidth, availH / img.naturalHeight, 1.5);

    lightboxState.baseW = Math.max(120, Math.round(img.naturalWidth * fitScale));
    lightboxState.baseH = Math.max(120, Math.round(img.naturalHeight * fitScale));
    img.style.width = `${lightboxState.baseW}px`;
    img.style.height = `${lightboxState.baseH}px`;

    const bounded = clampPan(lightboxState.tx, lightboxState.ty);
    lightboxState.tx = bounded.tx;
    lightboxState.ty = bounded.ty;
    syncLightboxUI(false);
}

export function openLightbox(src, alt = '') {
    const modal = document.getElementById('js-ldp-lightbox');
    const img = document.getElementById('js-ldp-lightbox-img');
    if (!modal || !img || !src) return;

    lightboxState.scale = 1;
    lightboxState.tx = 0;
    lightboxState.ty = 0;
    lightboxState.baseW = 0;
    lightboxState.baseH = 0;
    img.style.width = '';
    img.style.height = '';
    img.onload = () => fitLightboxImage();
    img.src = src;
    img.alt = alt;
    if (img.complete && img.naturalWidth > 0) {
        fitLightboxImage();
    } else {
        syncLightboxUI(false);
    }

    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

export function closeLightbox() {
    const modal = document.getElementById('js-ldp-lightbox');
    if (!modal) return;

    modal.classList.remove('is-open', 'is-zoomed', 'is-dragging');
    document.body.style.overflow = '';
}

export function initLightbox() {
    const modal = document.getElementById('js-ldp-lightbox');
    const stage = document.getElementById('js-ldp-lightbox-stage');
    const img = document.getElementById('js-ldp-lightbox-img');
    const closeBtn = document.getElementById('js-ldp-lightbox-close');
    const zoomInBtn = document.getElementById('js-ldp-lightbox-zoom-in');
    const zoomOutBtn = document.getElementById('js-ldp-lightbox-zoom-out');
    const resetBtn = document.getElementById('js-ldp-lightbox-reset');
    if (!modal || !stage || !img) return;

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

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    if (zoomInBtn) zoomInBtn.addEventListener('click', () => setLightboxZoom(lightboxState.scale * 1.4, null, null, true));
    if (zoomOutBtn) zoomOutBtn.addEventListener('click', () => setLightboxZoom(lightboxState.scale / 1.4, null, null, true));
    if (resetBtn) resetBtn.addEventListener('click', () => setLightboxZoom(1, null, null, true));

    // Double-click toggles crisp 2.2x zoom focused at cursor
    img.addEventListener('dblclick', (e) => {
        e.preventDefault();
        if (lightboxState.scale > 1.05) {
            setLightboxZoom(1, null, null, true);
        } else {
            setLightboxZoom(2.2, e.clientX, e.clientY, true);
        }
    });

    // Mouse-wheel / trackpad zoom anchored at cursor
    stage.addEventListener(
        'wheel',
        (e) => {
            if (!modal.classList.contains('is-open')) return;
            e.preventDefault();
            const factor = e.deltaY < 0 ? 1.18 : 1 / 1.18;
            setLightboxZoom(lightboxState.scale * factor, e.clientX, e.clientY, false);
        },
        { passive: false }
    );

    // Drag to pan (mouse & single touch) + suppress accidental backdrop click right after drag
    let isPointerDown = false;
    let didDrag = false;
    let startX = 0;
    let startY = 0;
    let originTx = 0;
    let originTy = 0;

    img.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'touch' && e.isPrimary === false) return;
        if (lightboxState.scale <= 1.01) return;
        isPointerDown = true;
        didDrag = false;
        startX = e.clientX;
        startY = e.clientY;
        originTx = lightboxState.tx;
        originTy = lightboxState.ty;
        modal.classList.add('is-dragging');
        img.setPointerCapture?.(e.pointerId);
    });

    img.addEventListener('pointermove', (e) => {
        if (!isPointerDown || lightboxState.scale <= 1.01) return;
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        if (Math.hypot(dx, dy) > 4) didDrag = true;
        const bounded = clampPan(originTx + dx, originTy + dy);
        lightboxState.tx = bounded.tx;
        lightboxState.ty = bounded.ty;
        syncLightboxUI(false);
    });

    const endDrag = (e) => {
        if (!isPointerDown) return;
        isPointerDown = false;
        modal.classList.remove('is-dragging');
        if (e?.pointerId !== undefined) img.releasePointerCapture?.(e.pointerId);
        if (didDrag) {
            window.setTimeout(() => { didDrag = false; }, 60);
        }
    };
    img.addEventListener('pointerup', endDrag);
    img.addEventListener('pointercancel', endDrag);

    // Two-finger pinch zoom on touch screens
    let pinchStartDist = 0;
    let pinchStartScale = 1;
    const touchDist = (t1, t2) => Math.hypot(t2.clientX - t1.clientX, t2.clientY - t1.clientY);

    stage.addEventListener(
        'touchstart',
        (e) => {
            if (e.touches.length === 2) {
                isPointerDown = false;
                modal.classList.remove('is-dragging');
                pinchStartDist = touchDist(e.touches[0], e.touches[1]);
                pinchStartScale = lightboxState.scale;
            }
        },
        { passive: true }
    );

    stage.addEventListener(
        'touchmove',
        (e) => {
            if (e.touches.length === 2 && pinchStartDist > 0) {
                e.preventDefault();
                const dist = touchDist(e.touches[0], e.touches[1]);
                const midX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
                const midY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
                setLightboxZoom(pinchStartScale * (dist / pinchStartDist), midX, midY, false);
            }
        },
        { passive: false }
    );

    stage.addEventListener('touchend', (e) => {
        if (e.touches.length < 2) pinchStartDist = 0;
    });

    stage.addEventListener('click', (e) => {
        if (didDrag) return;
        if (e.target === stage || e.target === modal) {
            closeLightbox();
        }
    });

    window.addEventListener('resize', () => {
        if (modal.classList.contains('is-open')) {
            fitLightboxImage();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeLightbox();
        else if (e.key === '+' || e.key === '=') setLightboxZoom(lightboxState.scale * 1.35, null, null, true);
        else if (e.key === '-' || e.key === '_') setLightboxZoom(lightboxState.scale / 1.35, null, null, true);
        else if (e.key === '0') setLightboxZoom(1, null, null, true);
    });
}

/**
 * Shared Mobile Carousel Controller:
 * - Flattens nested desktop layout wrappers cleanly on <= 768px and restores on desktop
 * - Injects compact prev/next chevron icons & dot indicators
 * - Supports native touch swipe + pointer drag without accidental lightbox clicks
 */
export function initMobileCarousels() {
    const configs = [
        { sel: '.s-retreat__cards', dark: true },
        { sel: '.s-products__gallery', dark: false, flatten: ['.s-products__gallery-sub'] },
        { sel: '.s-living__pkg-grid', dark: false },
        { sel: '.s-living__bento', dark: false, flatten: ['.s-living__bento-left', '.s-living__bento-bottom'] },
        { sel: '.s-operation__asset-grid', dark: false },
        { sel: '.s-policy__summary-grid', dark: false },
        { sel: '.s-policy__plans', dark: false },
        { sel: '.s-developer__awards', dark: true },
        { sel: '.s-developer__projects', dark: true },
        { sel: '.s-developer__ecosystem', dark: true },
    ];

    const mq = window.matchMedia('(max-width: 768px)');
    const instances = [];

    configs.forEach(({ sel, dark, flatten }) => {
        const track = document.querySelector(sel);
        if (!track) return;


        // Capture original DOM layout when wrappers exist so desktop grid always restores cleanly
        const backups = [];
        if (flatten && flatten.length) {
            const wrappers = track.querySelectorAll(flatten.join(','));
            wrappers.forEach((wrapper) => {
                backups.push({
                    wrapper,
                    parent: wrapper.parentElement,
                    children: Array.from(wrapper.children),
                });
            });
        }

        // Create Prev / Dots / Next controls right after track
        const nav = document.createElement('div');
        nav.className = `ldp-mb-nav${dark ? ' ldp-mb-nav--on-dark' : ''}`;
        nav.setAttribute('aria-label', 'Điều hướng slide');
        nav.innerHTML = `
            <button type="button" class="ldp-mb-nav__btn ldp-mb-nav__btn--prev" aria-label="Slide trước">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 3L5 8l5 5"/>
                </svg>
            </button>
            <div class="ldp-mb-nav__dots" role="tablist"></div>
            <button type="button" class="ldp-mb-nav__btn ldp-mb-nav__btn--next" aria-label="Slide tiếp theo">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 3l5 5-5 5"/>
                </svg>
            </button>
        `;
        track.insertAdjacentElement('afterend', nav);

        const prevBtn = nav.querySelector('.ldp-mb-nav__btn--prev');
        const nextBtn = nav.querySelector('.ldp-mb-nav__btn--next');
        const dotsWrap = nav.querySelector('.ldp-mb-nav__dots');

        const getSlides = () =>
            Array.from(track.children).filter(
                (el) => el.style.display !== 'none' && !el.classList.contains('is-mb-hidden-wrapper')
            );

        const getGap = () => parseFloat(window.getComputedStyle(track).gap || '12') || 12;

        const getStep = () => {
            const slides = getSlides();
            if (!slides.length) return track.clientWidth || 300;
            return slides[0].getBoundingClientRect().width + getGap();
        };

        const getActiveIndex = () => {
            const step = getStep();
            if (step <= 0) return 0;
            const slides = getSlides();
            return Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / step)));
        };

        const scrollToIndex = (index) => {
            const slides = getSlides();
            if (!slides.length) return;
            const clamped = Math.max(0, Math.min(slides.length - 1, index));
            track.scrollTo({ left: clamped * getStep(), behavior: 'smooth' });
        };

        const buildDots = () => {
            const slides = getSlides();
            dotsWrap.innerHTML = slides
                .map(
                    (_, idx) =>
                        `<button type="button" class="ldp-mb-nav__dot${idx === 0 ? ' is-active' : ''}" data-slide-idx="${idx}" aria-label="Slide ${idx + 1}"></button>`
                )
                .join('');
            dotsWrap.querySelectorAll('.ldp-mb-nav__dot').forEach((dot) => {
                dot.addEventListener('click', () => {
                    const idx = parseInt(dot.getAttribute('data-slide-idx') || '0', 10);
                    scrollToIndex(idx);
                });
            });
        };

        const syncControls = () => {
            const slides = getSlides();
            const isOverflowing = track.scrollWidth > track.clientWidth + 4 && slides.length > 1;
            nav.style.display = mq.matches && isOverflowing ? 'flex' : 'none';
            if (!isOverflowing) return;

            const active = getActiveIndex();
            dotsWrap.querySelectorAll('.ldp-mb-nav__dot').forEach((d, idx) => {
                d.classList.toggle('is-active', idx === active);
            });
            prevBtn.disabled = active <= 0;
            nextBtn.disabled = active >= slides.length - 1;
        };

        prevBtn.addEventListener('click', () => scrollToIndex(getActiveIndex() - 1));
        nextBtn.addEventListener('click', () => scrollToIndex(getActiveIndex() + 1));

        let scrollRaf = 0;
        track.addEventListener(
            'scroll',
            () => {
                if (scrollRaf) window.cancelAnimationFrame(scrollRaf);
                scrollRaf = window.requestAnimationFrame(syncControls);
            },
            { passive: true }
        );

        // Mouse drag support for desktop devtools / trackpad dragging + safe click suppression
        let isDragging = false;
        let startX = 0;
        let startScrollLeft = 0;
        let hasDragged = false;

        track.addEventListener('mousedown', (e) => {
            if (!mq.matches || e.button !== 0) return;
            isDragging = true;
            hasDragged = false;
            startX = e.clientX;
            startScrollLeft = track.scrollLeft;
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - startX;
            if (Math.abs(dx) > 6) hasDragged = true;
            if (hasDragged) {
                track.scrollLeft = startScrollLeft - dx;
            }
        });

        window.addEventListener('mouseup', () => {
            if (!isDragging) return;
            isDragging = false;
            if (hasDragged) {
                window.setTimeout(() => {
                    hasDragged = false;
                }, 60);
            }
        });

        track.addEventListener(
            'click',
            (e) => {
                if (hasDragged) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            },
            true
        );

        const applyMode = () => {
            if (mq.matches) {
                if (backups.length) {
                    const leaves = [];
                    backups.forEach((b) => {
                        b.children.forEach((ch) => {
                            if (!ch.matches(flatten.join(','))) {
                                leaves.push(ch);
                            }
                        });
                    });
                    // Insert leaf slides right before top-level wrappers cleanly
                    const firstTopWrapper = Array.from(track.children).find((c) => c.matches(flatten.join(',')));
                    leaves.forEach((leaf) => {
                        track.insertBefore(leaf, firstTopWrapper || null);
                    });
                    backups.forEach((b) => b.wrapper.classList.add('is-mb-hidden-wrapper'));
                }
                buildDots();
                track.scrollLeft = 0;
            } else {
                if (backups.length) {
                    backups.forEach((b) => {
                        b.wrapper.classList.remove('is-mb-hidden-wrapper');
                        b.children.forEach((ch) => b.wrapper.appendChild(ch));
                    });
                }
            }
            window.requestAnimationFrame(syncControls);
        };

        instances.push({ applyMode, syncControls });
    });

    const syncAll = () => instances.forEach((inst) => inst.applyMode());
    syncAll();

    if (mq.addEventListener) {
        mq.addEventListener('change', syncAll);
    } else {
        window.addEventListener('resize', syncAll, { passive: true });
    }
}

let toastHideTimer = 0;

/**
 * Show prominent top-right / top-center toast notification on form submit
 */
export function showLeadToast(title, message, isError = false) {
    let toast = document.getElementById('js-ldp-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'js-ldp-toast';
        toast.className = 'ldp-toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        toast.innerHTML = `
            <span class="ldp-toast__icon" aria-hidden="true">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4.5 10.5l3.5 3.5 7.5-7.5"/>
                </svg>
            </span>
            <div class="ldp-toast__body">
                <div class="ldp-toast__title" id="js-ldp-toast-title"></div>
                <div class="ldp-toast__desc" id="js-ldp-toast-desc"></div>
            </div>
            <button type="button" class="ldp-toast__close" id="js-ldp-toast-close" aria-label="Đóng thông báo">&times;</button>
        `;
        document.body.appendChild(toast);
        toast.querySelector('#js-ldp-toast-close')?.addEventListener('click', () => {
            toast.classList.remove('is-visible');
        });
    }

    toast.classList.toggle('is-error', isError);
    const titleEl = toast.querySelector('#js-ldp-toast-title');
    const descEl = toast.querySelector('#js-ldp-toast-desc');
    if (titleEl) titleEl.textContent = title;
    if (descEl) descEl.textContent = message;

    window.clearTimeout(toastHideTimer);
    // Reflow to restart slide-in cleanly on consecutive triggers
    void toast.offsetWidth;
    toast.classList.add('is-visible');
    toastHideTimer = window.setTimeout(() => {
        toast.classList.remove('is-visible');
    }, 6000);
}
