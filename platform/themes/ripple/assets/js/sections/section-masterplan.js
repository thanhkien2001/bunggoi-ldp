/**
 * Section 7: Mặt Bằng Tổng Thể
 * Opens lightbox zoom modal when clicking CTA button or masterplan frame.
 */
import { openLightbox } from './common';

export function initSectionMasterplan() {
    const zoomBtn = document.querySelector('.js-masterplan-zoom');
    if (!zoomBtn) return;

    zoomBtn.addEventListener('click', () => {
        const src = zoomBtn.getAttribute('data-lightbox-src');
        const alt = zoomBtn.getAttribute('data-lightbox-alt') || 'Mặt bằng tổng thể Búng Gội Verdura Estate';
        if (src) {
            openLightbox(src, alt);
        }
    });
}
