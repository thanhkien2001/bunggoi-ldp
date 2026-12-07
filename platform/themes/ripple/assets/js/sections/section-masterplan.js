/**
 * Section 7: Mặt Bằng Tổng Thể — Lightbox Zoom Trigger
 */
import { openLightbox } from './common';

export function initSectionMasterplan() {
    const zoomBtn = document.querySelector('.js-masterplan-zoom');
    if (!zoomBtn) return;

    zoomBtn.addEventListener('click', () => {
        const src = zoomBtn.getAttribute('data-lightbox-src');
        const alt = zoomBtn.getAttribute('data-lightbox-alt') || 'Mặt bằng tổng thể';
        if (src) openLightbox(src, alt);
    });
}
