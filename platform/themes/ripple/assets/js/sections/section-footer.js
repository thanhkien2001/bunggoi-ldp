/**
 * Section 13: Footer CTA
 */

export function initSectionFooter() {
    const cta = document.querySelector('.s-footer__cta');
    if (!cta) return;

    cta.addEventListener('click', () => {
        const nameInput = document.getElementById('lead-name');
        if (nameInput) {
            setTimeout(() => nameInput.focus({ preventScroll: true }), 650);
        }
    });
}
