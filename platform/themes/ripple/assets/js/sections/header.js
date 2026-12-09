/**
 * Header Navigation: Sticky State, Active Section Spy, Smooth Scroll & Mobile Drawer
 */

export function initHeader() {
    const header = document.getElementById('ldp-header');
    const burger = document.getElementById('js-mobile-menu-toggle');
    const drawer = document.getElementById('js-mobile-menu-drawer');
    const navLinks = document.querySelectorAll('.ldp-header__link');

    if (!header) return;

    // 1. Sticky scroll class
    const onScroll = () => {
        if (window.scrollY > 40) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // 2. Mobile drawer toggle
    const closeDrawer = () => {
        if (!burger || !drawer) return;
        burger.classList.remove('is-open');
        drawer.classList.remove('is-open');
        burger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    };

    if (burger && drawer) {
        burger.addEventListener('click', () => {
            const isOpen = burger.classList.toggle('is-open');
            drawer.classList.toggle('is-open', isOpen);
            burger.setAttribute('aria-expanded', String(isOpen));
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        drawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeDrawer);
        });
    }

    // 3. Smooth scroll with fixed header offset for all in-page anchor links (skip modal triggers)
    const registerPopupHashes = new Set(['#dang-ky-nhan-thong-tin', '#dang-ki-nhan-thong-tin']);

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const href = (anchor.getAttribute('href') || '').trim();
            if (!href || href === '#' || registerPopupHashes.has(href)) return;

            const target = document.querySelector(href);
            if (!target) return;

            e.preventDefault();
            closeDrawer();

            const headerOffset = header.offsetHeight || 72;
            const top = target.getBoundingClientRect().top + window.pageYOffset - headerOffset;
            window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
        });
    });

    // 4. Active link scroll-spy
    const sectionIds = Array.from(navLinks)
        .map((link) => link.getAttribute('href'))
        .filter((href) => href && href.startsWith('#'));

    const sections = sectionIds
        .map((id) => document.querySelector(id))
        .filter(Boolean);

    if (sections.length && 'IntersectionObserver' in window) {
        const spy = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const activeHref = `#${entry.target.id}`;
                    navLinks.forEach((link) => {
                        link.classList.toggle('is-active', link.getAttribute('href') === activeHref);
                    });
                });
            },
            { rootMargin: '-30% 0px -60% 0px' }
        );

        sections.forEach((sec) => spy.observe(sec));
    }
}
