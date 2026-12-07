/**
 * Section 11: Chính Sách Bán Hàng, Phương Án Thanh Toán & Ngân Hàng Đối Tác
 */

export function initSectionPolicy() {
    const section = document.getElementById('chinh-sach');
    if (!section) return;

    const cta = section.querySelector('.s-policy__cta a');
    if (cta) {
        cta.addEventListener('click', () => {
            const nameInput = document.getElementById('lead-name');
            if (nameInput) {
                setTimeout(() => nameInput.focus({ preventScroll: true }), 650);
            }
        });
    }
}
