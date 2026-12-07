/**
 * Section 3: Urban Retreat In Phu Quoc
 * The CTA scrolls to the lead form (handled globally by header.js) and focuses its first field.
 */

export function initSectionRetreat() {
    const cta = document.getElementById('js-retreat-cta');
    if (!cta) return;

    cta.addEventListener('click', () => {
        const nameInput = document.getElementById('lead-name');
        if (nameInput) {
            window.setTimeout(() => nameInput.focus({ preventScroll: true }), 650);
        }
    });
}
