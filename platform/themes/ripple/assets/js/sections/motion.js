/**
 * Verdura Motion System
 * ---------------------------------------------------------------------------
 * Lightweight, dependency-free choreography shared by every section:
 *   1. Brand intro curtain (lifts once the page is ready, hero settles after)
 *   2. Headline wipe + gold rule (replaces generic fade for every section title)
 *   3. Architectural image curtains + zoom settle + desktop scroll parallax
 *   4. Number "decode" (digits scramble then lock left-to-right)
 *   5. Scroll engine (progress bar, hero scrub, background parallax) – one rAF loop
 *   6. Ambient gold motes inside the dark-green sections (pure CSS animation)
 *   7. Magnetic CTA buttons (fine pointers only)
 *
 * Everything is gated: nothing starts before the intro lifts, nothing is hidden
 * without the `ldp-js` flag, and `prefers-reduced-motion` skips it all.
 */

const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ── Ready gate ────────────────────────────────────────────────────────────────
const readyCallbacks = [];
let motionReady = false;

function markReady() {
    if (motionReady) return;
    motionReady = true;
    document.documentElement.classList.add('ldp-ready');
    readyCallbacks.splice(0).forEach((cb) => cb());
}

/** Run `cb` once the intro curtain has lifted (or immediately if already ready). */
export function whenMotionReady(cb) {
    if (motionReady) {
        cb();
    } else {
        readyCallbacks.push(cb);
    }
}

// ── 1. Intro curtain ──────────────────────────────────────────────────────────
function initIntro() {
    const intro = document.getElementById('js-ldp-intro');

    if (!intro || reduceMotion()) {
        intro?.remove();
        markReady();
        return;
    }

    const MIN_VISIBLE = 1050;
    const MAX_VISIBLE = 3200;
    let left = false;

    const leave = () => {
        if (left) return;
        left = true;
        intro.classList.add('is-leaving');
        // Hero + header + first reveals start while the curtain is still rolling up
        window.setTimeout(markReady, 380);
        window.setTimeout(() => intro.remove(), 1500);
    };

    const loaded = new Promise((resolve) => {
        if (document.readyState === 'complete') {
            resolve();
        } else {
            window.addEventListener('load', resolve, { once: true });
        }
    });
    const minWait = new Promise((resolve) => window.setTimeout(resolve, MIN_VISIBLE));
    const maxWait = new Promise((resolve) => window.setTimeout(resolve, MAX_VISIBLE));

    Promise.race([Promise.all([loaded, minWait]), maxWait]).then(leave);
}

// ── 2. Headline wipe + gold rule ──────────────────────────────────────────────
const TITLE_SELECTOR = [
    'main h1',
    'main h2:not(.s-retreat__label)',
    '.s-developer__block-title',
    '.s-policy__bank-title',
    '.s-policy__gift-title',
].join(',');

function prepareTitles() {
    const titles = Array.from(document.querySelectorAll(TITLE_SELECTOR));

    titles.forEach((el) => {
        // The wipe replaces the generic fade-up on headings
        el.classList.remove('js-reveal');
        el.classList.add('ldp-title');

        if (window.getComputedStyle(el).textAlign === 'center') {
            el.classList.add('ldp-title--center');
        }
    });

    return titles;
}

// ── 3. Image frames: direct photo reveal + zoom settle ───────────────────────
const FRAME_SELECTOR = [
    '.s-lead__media',
    '.s-masterplan__frame',
    '.s-location__map-frame',
    '.s-living__bento-item',
    '.s-products__gallery-main',
    '.s-products__gallery-thumb',
    '.s-developer__project-card',
].join(',');

function prepareFrames() {
    const frames = Array.from(document.querySelectorAll(FRAME_SELECTOR));

    frames.forEach((frame) => {
        frame.classList.remove('js-reveal');
        frame.classList.add('ldp-frame');
    });

    // Wrappers whose child frame owns the entrance now
    document.querySelectorAll('.s-location__map-wrap').forEach((el) => el.classList.remove('js-reveal'));

    return frames;
}

// ── 4. Number decode ──────────────────────────────────────────────────────────
const NUMBER_SELECTOR = [
    '.s-retreat__number',
    '.s-retreat__card--timeline .fs-stat-lg',
    '.s-overview__stat-num',
    '.s-location__time-num > :first-child',
    '.s-operation__cashflow-num',
    '.s-policy__summary-val',
    '.s-policy__big-stat',
    '.s-policy__mid-stat',
    '.s-developer__rating-item strong',
].join(',');

function prepareNumbers() {
    const nodes = Array.from(document.querySelectorAll(NUMBER_SELECTOR)).filter(
        (el) => el.children.length === 0 && /\d/.test(el.textContent || '')
    );
    nodes.forEach((el) => el.classList.add('ldp-num'));
    return nodes;
}

function decodeNumber(el) {
    const finalText = el.textContent || '';
    const chars = Array.from(finalText);
    const digitSlots = chars.reduce((acc, ch, i) => (/\d/.test(ch) ? acc.concat(i) : acc), []);
    if (!digitSlots.length) return;

    // Lock the width so scrambling digits never shifts the layout
    el.style.minWidth = `${Math.ceil(el.getBoundingClientRect().width)}px`;
    if (window.getComputedStyle(el).display === 'inline') {
        el.style.display = 'inline-block';
    }

    const DURATION = 1600;
    const FIRST_LOCK = 420;
    const start = performance.now();
    let lastShuffle = 0;

    const lockTime = (slot) =>
        digitSlots.length === 1
            ? DURATION * 0.7
            : FIRST_LOCK + (slot / (digitSlots.length - 1)) * (DURATION - FIRST_LOCK);

    const frame = (now) => {
        const elapsed = now - start;

        if (elapsed >= DURATION) {
            el.textContent = finalText;
            return;
        }

        if (now - lastShuffle > 52) {
            lastShuffle = now;
            el.textContent = chars
                .map((ch, i) => {
                    const slot = digitSlots.indexOf(i);
                    if (slot === -1) return ch;
                    return elapsed >= lockTime(slot) ? ch : String(Math.floor(Math.random() * 10));
                })
                .join('');
        }

        window.requestAnimationFrame(frame);
    };

    window.requestAnimationFrame(frame);
}

// ── 6. Ambient motes ──────────────────────────────────────────────────────────
// A handful of tiny, individually randomised dots per dark section. They only animate
// while their host is on screen, so off-screen sections cost nothing.
function injectMotes() {
    const rand = (min, max) => min + Math.random() * (max - min);
    const hosts = [];

    ['.s-overview', '.s-developer__band', '.s-footer'].forEach((selector) => {
        document.querySelectorAll(selector).forEach((host) => {
            const count = Math.max(8, Math.min(18, Math.round(host.offsetHeight / 110)));
            const motes = document.createElement('div');
            motes.className = 'ldp-motes';
            motes.setAttribute('aria-hidden', 'true');

            for (let i = 0; i < count; i += 1) {
                const dot = document.createElement('i');
                dot.style.cssText = [
                    `left:${rand(2, 98).toFixed(1)}%`,
                    `top:${rand(8, 96).toFixed(1)}%`,
                    `--s:${rand(3, 7).toFixed(1)}px`,
                    `--d:${rand(16, 34).toFixed(1)}s`,
                    `--delay:-${rand(0, 30).toFixed(1)}s`,
                    `--dx:${rand(-26, 26).toFixed(0)}px`,
                ].join(';');
                motes.appendChild(dot);
            }

            host.appendChild(motes);
            hosts.push(host);
        });
    });

    if (!hosts.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            entry.target.querySelector(':scope > .ldp-motes')?.classList.toggle('is-live', entry.isIntersecting);
        });
    });
    hosts.forEach((host) => observer.observe(host));
}

// ── 7. Magnetic CTA ───────────────────────────────────────────────────────────
function initMagnetic() {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    document.querySelectorAll('.ldp-btn').forEach((btn) => {
        btn.addEventListener('pointermove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = (e.clientX - rect.left - rect.width / 2) / rect.width;
            const y = (e.clientY - rect.top - rect.height / 2) / rect.height;
            btn.style.setProperty('--mx', `${(x * 12).toFixed(1)}px`);
            btn.style.setProperty('--my', `${(y * 9).toFixed(1)}px`);
        });

        btn.addEventListener('pointerleave', () => {
            btn.style.setProperty('--mx', '0px');
            btn.style.setProperty('--my', '0px');
        });
    });
}

// ── Viewport observers (start only after the intro lifts) ─────────────────────
function observeOnce(elements, options, onEnter) {
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            onEnter(entry.target);
        });
    }, options);

    elements.forEach((el) => observer.observe(el));
}

// ── 5. Scroll engine: one passive listener + one rAF ──────────────────────────
function initScrollEngine(frames) {
    const root = document.documentElement;

    const bar = document.createElement('div');
    bar.className = 'ldp-scroll-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);

    const hero = document.querySelector('.s-hero');
    const parallax = [];

    frames.forEach((frame) => {
        const img = frame.querySelector('img');
        if (img) parallax.push({ host: frame, node: img, prop: '--py', unit: '%', range: -4 });
    });
    document.querySelectorAll('.s-retreat__bg, .s-living__hero-bg, .s-footer__bg').forEach((node) => {
        if (node.parentElement) {
            parallax.push({ host: node.parentElement, node, prop: '--ldp-py', unit: 'px', range: -12 });
        }
    });

    const visibleHosts = new Set();
    const visibility = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) visibleHosts.add(entry.target);
                else visibleHosts.delete(entry.target);
                entry.target.classList.toggle('is-live', entry.isIntersecting);
            });
        },
        { rootMargin: '140px 0px' }
    );
    new Set(parallax.map((item) => item.host)).forEach((host) => visibility.observe(host));

    let rafId = 0;
    let parallaxWasOn = false;

    const update = () => {
        rafId = 0;
        const vh = window.innerHeight || 900;
        const maxScroll = Math.max(1, root.scrollHeight - vh);
        bar.style.transform = `scaleX(${Math.min(1, Math.max(0, window.scrollY / maxScroll)).toFixed(4)})`;

        if (hero) {
            const heroP = Math.min(1, Math.max(0, window.scrollY / (hero.offsetHeight || vh)));
            hero.style.setProperty('--hero-p', heroP.toFixed(3));
        }

        const parallaxOn = window.innerWidth > 1024;
        if (parallaxOn) {
            parallax.forEach((item) => {
                if (!visibleHosts.has(item.host)) return;
                const rect = item.host.getBoundingClientRect();
                const centre = (rect.top + rect.height / 2 - vh / 2) / (vh / 2 + rect.height / 2);
                const k = Math.max(-1, Math.min(1, centre));
                item.node.style.setProperty(item.prop, `${(k * item.range).toFixed(2)}${item.unit}`);
            });
        } else if (parallaxWasOn) {
            parallax.forEach((item) => item.node.style.setProperty(item.prop, item.unit === '%' ? '0%' : '0px'));
        }
        parallaxWasOn = parallaxOn;
    };

    const schedule = () => {
        if (!rafId) rafId = window.requestAnimationFrame(update);
    };

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule, { passive: true });
    update();
}

// ── Entry point ───────────────────────────────────────────────────────────────
export function initMotion() {
    if (reduceMotion()) {
        markReady();
        return;
    }

    const titles = prepareTitles();
    const frames = prepareFrames();
    const numbers = prepareNumbers();

    injectMotes();
    initMagnetic();
    initScrollEngine(frames);
    initIntro();

    whenMotionReady(() => {
        observeOnce(
            titles,
            { threshold: 0.45, rootMargin: '0px 0px -8% 0px' },
            (el) => el.classList.add('is-in')
        );
        observeOnce(
            frames,
            { threshold: 0.16, rootMargin: '0px 0px -6% 0px' },
            (el) => el.classList.add('is-in')
        );

        const carouselSel = '.s-retreat__cards, .s-policy__summary-grid, .s-policy__plans';
        const mqMobile = window.matchMedia('(max-width: 768px)');
        const standaloneNums = [];
        const carouselMap = new Map();

        numbers.forEach((el) => {
            const track = mqMobile.matches ? el.closest(carouselSel) : null;
            if (track) {
                if (!carouselMap.has(track)) carouselMap.set(track, []);
                carouselMap.get(track).push(el);
            } else {
                standaloneNums.push(el);
            }
        });

        observeOnce(
            standaloneNums,
            { threshold: 0.55, rootMargin: '0px 0px -5% 0px' },
            (el) => {
                el.classList.add('is-in');
                decodeNumber(el);
            }
        );

        if (carouselMap.size) {
            observeOnce(
                Array.from(carouselMap.keys()),
                { threshold: 0.25, rootMargin: '0px 0px -5% 0px' },
                (track) => {
                    (carouselMap.get(track) || []).forEach((el) => {
                        el.classList.add('is-in');
                        decodeNumber(el);
                    });
                }
            );
        }
    });
}
