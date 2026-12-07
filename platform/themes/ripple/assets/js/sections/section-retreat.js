/**
 * Section 3: Urban Retreat In Phu Quoc
 */

export function initSectionRetreat() {
    const section = document.getElementById('urban-retreat');
    if (!section) return;

    const cta = section.querySelector('.s-retreat__cta-wrap a');
    if (cta) {
        cta.addEventListener('click', () => {
            const nameInput = document.getElementById('lead-name');
            if (nameInput) {
                setTimeout(() => nameInput.focus({ preventScroll: true }), 650);
            }
        });
    }
}
