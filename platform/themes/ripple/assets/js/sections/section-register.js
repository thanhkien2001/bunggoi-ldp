/**
 * Section 2: Lead Registration Form
 * Floating label sync, demand selection, validation, anti-spam tokens & AJAX submit
 */
import { showLeadToast } from './common';

export function initSectionRegister() {
    const form = document.getElementById('js-lead-form');
    if (!form) return;

    const demandInput = document.getElementById('js-lead-demand');
    const demandButtons = form.querySelectorAll('.s-lead__demand-btn');
    const statusEl = document.getElementById('js-lead-status');
    const submitBtn = form.querySelector('button[type="submit"]');
    const fields = form.querySelectorAll('.s-lead__field');
    const defaultDemand = demandButtons[0]?.getAttribute('data-demand') || 'Để ở';
    let cooldownUntil = 0;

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
                demandInput.value = btn.getAttribute('data-demand') || defaultDemand;
            }
        });
    });

    const setStatus = (msg, type = '') => {
        if (!statusEl) return;
        statusEl.textContent = msg;
        statusEl.classList.remove('is-success', 'is-error');
        if (type) statusEl.classList.add(type);
    };

    const extractErrorMessage = (data, status) => {
        if (data?.errors && typeof data.errors === 'object') {
            const firstErr = Object.values(data.errors).flat()[0];
            if (firstErr) return String(firstErr);
        }
        if (data?.message) return String(data.message);
        if (status === 429) return 'Bạn thao tác quá nhanh. Vui lòng thử lại sau ít phút.';
        return 'Gửi thông tin chưa thành công, vui lòng thử lại sau.';
    };

    const isValidPhone = (val) => {
        const clean = val.replace(/[\s.\-()]+/g, '');
        const digits = clean.replace(/\D+/g, '');
        if (/^(\d)\1{7,}$/.test(digits)) return false;
        return /^(?:0|\+?84)(?:3|5|7|8|9)[0-9]{8}$/.test(clean) || /^\+[1-9][0-9]{7,14}$/.test(clean);
    };

    const hasUrlPattern = (val) =>
        /(https?:\/\/|www\.|<a\s|<script|t\.me\/|bit\.ly\/)/i.test(val);

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        setStatus('');

        if (Date.now() < cooldownUntil) {
            const waitSec = Math.max(1, Math.ceil((cooldownUntil - Date.now()) / 1000));
            setStatus(`Quý khách vừa gửi thông tin. Vui lòng thử lại sau ${waitSec} giây.`, 'is-error');
            return;
        }

        const name = (form.querySelector('#lead-name')?.value || '').trim();
        const phone = (form.querySelector('#lead-phone')?.value || '').trim();
        const email = (form.querySelector('#lead-email')?.value || '').trim();
        const product = (form.querySelector('#lead-product')?.value || '').trim();
        const demand = (demandInput?.value || defaultDemand).trim();
        const contactTime = (form.querySelector('#lead-time')?.value || '').trim();
        const consent = form.querySelector('#lead-consent')?.checked;
        const honeypot = (form.querySelector('input[name="website_url"]')?.value || '').trim();
        const ldpTs = form.querySelector('input[name="_ldp_ts"]')?.value || '';
        const ldpSig = form.querySelector('input[name="_ldp_sig"]')?.value || '';

        if (honeypot !== '') return;

        if (!name || hasUrlPattern(name)) {
            setStatus('Vui lòng nhập Họ và tên hợp lệ.', 'is-error');
            form.querySelector('#lead-name')?.focus();
            return;
        }

        if (!phone || !isValidPhone(phone)) {
            setStatus('Vui lòng nhập Số điện thoại di động hợp lệ.', 'is-error');
            form.querySelector('#lead-phone')?.focus();
            return;
        }

        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setStatus('Vui lòng nhập địa chỉ Email hợp lệ.', 'is-error');
            form.querySelector('#lead-email')?.focus();
            return;
        }

        if (hasUrlPattern(product) || hasUrlPattern(contactTime)) {
            setStatus('Thông tin nhập vào chứa ký tự hoặc liên kết không hợp lệ.', 'is-error');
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

        const handleSuccess = () => {
            const successMsg = 'Đăng ký thành công! Chuyên viên sẽ liên hệ với Quý khách trong thời gian sớm nhất.';
            setStatus(successMsg, 'is-success');
            document.dispatchEvent(new CustomEvent('ldp:lead-submitted'));
            cooldownUntil = Date.now() + 60000;
            form.reset();
            syncFieldStates();
            demandButtons.forEach((b, idx) => b.classList.toggle('is-active', idx === 0));
            if (demandInput) demandInput.value = defaultDemand;

            const thankYouUrl = form.getAttribute('data-thank-you-url');
            if (thankYouUrl) {
                window.location.assign(thankYouUrl);
                return;
            }

            showLeadToast('Gửi thông tin thành công!', successMsg, false);
        };

        try {
            if (actionUrl && actionUrl !== '#') {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const payload = new FormData();
                payload.append('name', name);
                payload.append('phone', phone);
                payload.append('email', email || 'khachhang@bunggoiverdura.vn');
                payload.append('subject', 'Đăng ký nhận bảng giá Búng Gội Verdura Estate');
                payload.append('consent', '1');
                payload.append('_ldp_ts', ldpTs);
                payload.append('_ldp_sig', ldpSig);
                payload.append('website_url', honeypot);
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
                    handleSuccess();
                } else {
                    setStatus(extractErrorMessage(data, res.status), 'is-error');
                }
            } else {
                handleSuccess();
            }
        } catch {
            setStatus('Có lỗi kết nối, vui lòng liên hệ trực tiếp Hotline 0867.90.37.04.', 'is-error');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }
    });
}
