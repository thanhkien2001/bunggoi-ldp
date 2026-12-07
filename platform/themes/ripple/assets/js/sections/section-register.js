/**
 * Section 2: Lead Registration Form
 * Rebuilt cleanly: floating label sync, demand selection, validation & AJAX submit
 */

export function initSectionRegister() {
    const form = document.getElementById('js-lead-form');
    if (!form) return;

    const demandInput = document.getElementById('js-lead-demand');
    const demandButtons = form.querySelectorAll('.s-lead__demand-btn');
    const statusEl = document.getElementById('js-lead-status');
    const submitBtn = form.querySelector('button[type="submit"]');
    const fields = form.querySelectorAll('.s-lead__field');

    // Sync floating label state when inputs have values
    const syncFieldStates = () => {
        fields.forEach((field) => {
            const input = field.querySelector('.s-lead__input');
            if (!input) return;
            field.classList.toggle('has-value', input.value.trim().length > 0);
        });
    };

    fields.forEach((field) => {
        const input = field.querySelector('.s-lead__input');
        if (!input) return;

        input.addEventListener('input', syncFieldStates);
        input.addEventListener('change', syncFieldStates);

        // Allow clicking anywhere on the field row to focus the input
        field.addEventListener('click', (e) => {
            if (e.target !== input) {
                input.focus();
            }
        });
    });
    syncFieldStates();

    // Demand button selection
    demandButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            demandButtons.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            if (demandInput) {
                demandInput.value = btn.getAttribute('data-demand') || 'Để ở';
            }
        });
    });

    const setStatus = (msg, type = '') => {
        if (!statusEl) return;
        statusEl.textContent = msg;
        statusEl.classList.remove('is-success', 'is-error');
        if (type) statusEl.classList.add(type);
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        setStatus('');

        const name = (form.querySelector('#lead-name')?.value || '').trim();
        const phone = (form.querySelector('#lead-phone')?.value || '').trim();
        const email = (form.querySelector('#lead-email')?.value || '').trim();
        const product = (form.querySelector('#lead-product')?.value || '').trim();
        const demand = (demandInput?.value || 'Để ở').trim();
        const contactTime = (form.querySelector('#lead-time')?.value || '').trim();
        const consent = form.querySelector('#lead-consent')?.checked;

        if (!name) {
            setStatus('Vui lòng nhập Họ và tên.', 'is-error');
            form.querySelector('#lead-name')?.focus();
            return;
        }

        if (!phone || !/^[0-9+\s.-]{8,15}$/.test(phone)) {
            setStatus('Vui lòng nhập Số điện thoại hợp lệ.', 'is-error');
            form.querySelector('#lead-phone')?.focus();
            return;
        }

        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setStatus('Vui lòng nhập địa chỉ Email hợp lệ.', 'is-error');
            form.querySelector('#lead-email')?.focus();
            return;
        }

        if (!consent) {
            setStatus('Vui lòng đồng ý nhận tư vấn và chấp thuận Chính sách bảo mật.', 'is-error');
            return;
        }

        const actionUrl = form.getAttribute('action');
        const originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'ĐANG GỬI...';
        }

        try {
            if (actionUrl && actionUrl !== '#') {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const payload = new FormData();
                payload.append('name', name);
                payload.append('phone', phone);
                payload.append('email', email || 'khachhang@bunggoiverdura.vn');
                payload.append('subject', 'Đăng ký nhận bảng giá Búng Gội Verdura Estate');
                payload.append(
                    'content',
                    [
                        `Nhu cầu: ${demand}`,
                        product ? `Dòng sản phẩm quan tâm: ${product}` : null,
                        contactTime ? `Khung giờ tiện liên hệ: ${contactTime}` : null,
                    ]
                        .filter(Boolean)
                        .join(' | ')
                );

                const res = await fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        Accept: 'application/json',
                    },
                    body: payload,
                });

                const data = await res.json().catch(() => ({}));
                if (res.ok && !data.error) {
                    setStatus('Đăng ký thành công! Chuyên viên sẽ liên hệ với Quý khách trong thời gian sớm nhất.', 'is-success');
                    form.reset();
                    syncFieldStates();
                    demandButtons.forEach((b, idx) => b.classList.toggle('is-active', idx === 0));
                    if (demandInput) demandInput.value = 'Để ở';
                } else {
                    setStatus(data.message || 'Gửi thông tin chưa thành công, vui lòng thử lại sau.', 'is-error');
                }
            } else {
                setStatus('Đăng ký thành công! Chuyên viên sẽ liên hệ với Quý khách trong thời gian sớm nhất.', 'is-success');
                form.reset();
                syncFieldStates();
            }
        } catch {
            setStatus('Có lỗi kết nối, vui lòng liên hệ trực tiếp Hotline 0903.40.61.86.', 'is-error');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }
    });
}
