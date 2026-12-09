/**
 * Section 9: 8.000m² Tiện Ích — 4-Category Tabs & Horizontal Card Slider
 */

export function initSectionAmenities() {
    const section = document.getElementById('tien-ich');
    if (!section) return;

    let amenityGroups = {};
    try {
        amenityGroups = JSON.parse(section.getAttribute('data-amenities') || '{}');
    } catch {
        return;
    }

    const tabs = section.querySelectorAll('[data-amenity-group]');
    const viewport = document.getElementById('js-amenity-viewport');
    const track = document.getElementById('js-amenity-track');
    const prevBtn = document.getElementById('js-amenity-prev');
    const nextBtn = document.getElementById('js-amenity-next');

    if (!viewport || !track) return;

    let currentOffset = 0;

    const getStepWidth = () => {
        const card = track.querySelector('.s-amenities__card');
        if (!card) return 340;
        const style = window.getComputedStyle(track);
        const gap = parseFloat(style.gap || '22') || 22;
        return card.getBoundingClientRect().width + gap;
    };

    const getMaxOffset = () => {
        const max = track.scrollWidth - viewport.clientWidth;
        return Math.max(0, max);
    };

    const applyOffset = (offset) => {
        const max = getMaxOffset();
        currentOffset = Math.max(0, Math.min(offset, max));
        track.style.transform = `translateX(-${currentOffset}px)`;
    };

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentOffset <= 4) {
                applyOffset(getMaxOffset());
            } else {
                applyOffset(currentOffset - getStepWidth());
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const max = getMaxOffset();
            if (currentOffset >= max - 4) {
                applyOffset(0);
            } else {
                applyOffset(currentOffset + getStepWidth());
            }
        });
    }

    // Touch swipe support
    let startX = 0;
    viewport.addEventListener(
        'touchstart',
        (e) => {
            startX = e.changedTouches[0].clientX;
        },
        { passive: true }
    );
    viewport.addEventListener(
        'touchend',
        (e) => {
            const delta = e.changedTouches[0].clientX - startX;
            if (Math.abs(delta) > 40) {
                applyOffset(delta > 0 ? currentOffset - getStepWidth() : currentOffset + getStepWidth());
            }
        },
        { passive: true }
    );

    window.addEventListener('resize', () => applyOffset(currentOffset), { passive: true });

    // Switch amenity tab
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const groupKey = tab.getAttribute('data-amenity-group');
            const items = amenityGroups[groupKey];
            if (!items || tab.classList.contains('is-active')) return;

            tabs.forEach((t) => {
                t.classList.remove('is-active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('is-active');
            tab.setAttribute('aria-selected', 'true');

            track.innerHTML = items
                .map(
                    (item) => `
                    <article class="s-amenities__card js-lightbox-trigger is-fresh" data-lightbox-src="${item.img}" data-lightbox-alt="${item.title}">
                        <img src="${item.img}" alt="${item.title}" loading="lazy">
                        <h3 class="s-amenities__card-caption font-body fs-caption text-white text-uppercase">
                            ${item.title}
                        </h3>
                    </article>`
                )
                .join('');

            applyOffset(0);
        });
    });
}
