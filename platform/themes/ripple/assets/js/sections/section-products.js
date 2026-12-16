/**
 * Section 6: 6 Dòng Sản Phẩm
 * Handles product tab switching & 3D isometric floorplan carousel.
 */

export function initSectionProducts() {
    const section = document.getElementById('san-pham');
    if (!section) return;

    let productsData = {};
    try {
        productsData = JSON.parse(section.getAttribute('data-products') || '{}');
    } catch {
        return;
    }

    const tabs = section.querySelectorAll('[data-product-key]');
    const showcase = document.getElementById('js-product-showcase');
    const titleEl = document.getElementById('js-product-title');
    const specsEl = document.getElementById('js-product-specs');
    const extEl = document.getElementById('js-product-ext');
    const int1El = document.getElementById('js-product-int1');
    const int2El = document.getElementById('js-product-int2');

    const fpStage = document.getElementById('js-fp-stage');
    const fpPrev = document.getElementById('js-fp-prev');
    const fpNext = document.getElementById('js-fp-next');
    const fpDotsWrap = document.getElementById('js-fp-dots');

    let currentFpIndex = 0;

    const showFloorplan = (index) => {
        if (!fpStage) return;
        const slides = fpStage.querySelectorAll('.s-products__fp-slide');
        const dots = fpDotsWrap ? fpDotsWrap.querySelectorAll('.s-products__fp-dot') : [];
        if (!slides.length) return;

        currentFpIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, idx) => {
            slide.classList.toggle('is-active', idx === currentFpIndex);
        });
        dots.forEach((dot, idx) => {
            dot.classList.toggle('is-active', idx === currentFpIndex);
        });
    };

    const bindDotClicks = () => {
        if (!fpDotsWrap) return;
        fpDotsWrap.querySelectorAll('.s-products__fp-dot').forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = parseInt(dot.getAttribute('data-fp-dot') || '0', 10);
                showFloorplan(idx);
            });
        });
    };

    bindDotClicks();

    if (fpPrev) {
        fpPrev.addEventListener('click', () => showFloorplan(currentFpIndex - 1));
    }
    if (fpNext) {
        fpNext.addEventListener('click', () => showFloorplan(currentFpIndex + 1));
    }

    if (fpStage) {
        let touchStartX = 0;
        fpStage.addEventListener(
            'touchstart',
            (e) => {
                touchStartX = e.changedTouches[0].clientX;
            },
            { passive: true }
        );
        fpStage.addEventListener(
            'touchend',
            (e) => {
                const delta = e.changedTouches[0].clientX - touchStartX;
                if (Math.abs(delta) > 40) {
                    showFloorplan(delta > 0 ? currentFpIndex - 1 : currentFpIndex + 1);
                }
            },
            { passive: true }
        );
    }

    const renderProduct = (key) => {
        const item = productsData[key];
        if (!item) return;

        if (showcase) showcase.classList.add('is-switching');

        window.setTimeout(() => {
            if (titleEl) titleEl.textContent = item.title;

            if (specsEl && Array.isArray(item.specs)) {
                specsEl.replaceChildren(
                    ...item.specs.map((spec) => {
                        const lines = Array.isArray(spec.lines) ? spec.lines : [];
                        const row = document.createElement('div');
                        row.className = `s-products__spec-row${lines.length > 1 ? ' s-products__spec-row--top' : ''}`;

                        const label = document.createElement('div');
                        label.className = 'font-body-bold fs-caption text-dark';
                        label.textContent = spec.label || '';

                        const val = document.createElement('div');
                        val.className = 's-products__spec-val font-body-bold fs-caption text-dark';
                        lines.forEach((line) => {
                            const lineEl = document.createElement('div');
                            lineEl.textContent = line;
                            val.appendChild(lineEl);
                        });

                        row.append(label, val);
                        return row;
                    })
                );
            }

            if (extEl && item.exterior) {
                extEl.src = item.exterior;
                extEl.setAttribute('data-lightbox-src', item.exterior);
            }
            if (int1El && item.interior1) {
                int1El.src = item.interior1;
                int1El.setAttribute('data-lightbox-src', item.interior1);
            }
            if (int2El && item.interior2) {
                int2El.src = item.interior2;
                int2El.setAttribute('data-lightbox-src', item.interior2);
            }

            const galleryEl = section.querySelector('.s-products__gallery');
            if (galleryEl && window.matchMedia('(max-width: 768px)').matches) {
                galleryEl.scrollTo({ left: 0, behavior: 'smooth' });
            }

            if (fpStage && Array.isArray(item.floorplans)) {
                fpStage.innerHTML = item.floorplans
                    .map(
                        (src, idx) => `
                        <div class="s-products__fp-slide ${idx === 0 ? 'is-active' : ''}" data-fp-index="${idx}">
                            <img src="${src}" alt="Mặt bằng tầng ${idx + 1} - ${item.title}" class="js-lightbox-trigger" data-lightbox-src="${src}" data-lightbox-alt="Mặt bằng tầng ${idx + 1}">
                        </div>`
                    )
                    .join('');

                if (fpDotsWrap) {
                    fpDotsWrap.innerHTML = item.floorplans
                        .map(
                            (_, idx) =>
                                `<button type="button" class="s-products__fp-dot ${idx === 0 ? 'is-active' : ''}" data-fp-dot="${idx}" aria-label="Tầng ${idx + 1}"></button>`
                        )
                        .join('');
                    bindDotClicks();
                }
                currentFpIndex = 0;
            }

            if (showcase) showcase.classList.remove('is-switching');
        }, 150);
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const key = tab.getAttribute('data-product-key');
            if (!key || tab.classList.contains('is-active')) return;

            tabs.forEach((t) => {
                t.classList.remove('is-active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('is-active');
            tab.setAttribute('aria-selected', 'true');

            renderProduct(key);
        });
    });
}
