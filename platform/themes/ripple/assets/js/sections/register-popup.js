/**
 * Standalone Lead Registration Popup Modal
 * Completely independent from Section 2 (section-register.js)
 * Opens on click for links/buttons pointing to #dang-ky-nhan-thong-tin or #dang-ki-nhan-thong-tin
 */
import { showLeadToast } from './common';

export function initRegisterPopup() {
    const modal = document.getElementById('js-reg-popup');
    const closeBtn = document.getElementById('js-reg-popup-close');
    const form = document.getElementById('js-reg-popup-form');
    if (!modal || !form) return;

    const demandInput = document.getElementById('js-reg-popup-demand');
    const demandButtons = form.querySelectorAll('.s-reg-popup__demand-btn');
    const statusEl = document.getElementById('js-reg-popup-status');
    const submitBtn = form.querySelector('button[type="submit"]');
    const fields = form.querySelectorAll('.s-reg-popup__field');
    const defaultDemand = demandButtons[0]?.getAttribute('data-demand') || 'Để ở';
    const triggerHashes = new Set(['#dang-ky-nhan-thong-tin', '#dang-ki-nhan-thong-tin']);
    const frame4 = document.getElementById('san-pham');
    const MIN_DELAY_MS = 10000;
    const AUTO_DELAY_MS = 45000;
    const mountAt = Date.now();
    let cooldownUntil = 0;
    let autoConsumed = false;
    let passedFrame4 = false;
    let minTimerId = 0;
    let autoTimerId = 0;
    let retryTimerId = 0;

    const syncFieldStates = () => {
        fields.forEach((field) => {
            const input = field.querySelector('.s-reg-popup__input');
            if (!input) return;
            field.classList.toggle('has-value', input.value.trim().length > 0);
        });
    };

    fields.forEach((field) => {
        const input = field.querySelector('.s-reg-popup__input');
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

    const closeDrawerIfOpen = () => {
        const drawer = document.getElementById('js-mobile-menu-drawer');
        const toggle = document.getElementById('js-mobile-menu-toggle');
        if (drawer?.classList.contains('is-open')) {
            drawer.classList.remove('is-open');
            toggle?.classList.remove('is-open');
            toggle?.setAttribute('aria-expanded', 'false');
        }
    };

    let closeTimerId = 0;
    let openSeq = 0;
    let imgWarmed = false;
    const dialog = modal.querySelector('.s-reg-popup__dialog');
    const popupImg = modal.querySelector('.s-reg-popup__img');

    const warmPopupAssets = () => {
        if (imgWarmed) return Promise.resolve();
        if (popupImg && typeof popupImg.decode === 'function') {
            return Promise.race([
                popupImg.decode().catch(() => {}),
                new Promise((resolve) => window.setTimeout(resolve, 120)),
            ]).then(() => {
                imgWarmed = true;
            });
        }
        imgWarmed = true;
        return Promise.resolve();
    };

    // Pre-decode the popup image quietly after initial settle so mobile slide-up never stalls on first frame
    window.setTimeout(() => {
        if (!autoConsumed) warmPopupAssets();
    }, 3000);

    const openPopup = (opts = {}) => {
        const isAuto = !!opts.auto;
        const seq = ++openSeq;
        consumeAutoTrigger();
        if (closeTimerId) {
            window.clearTimeout(closeTimerId);
            closeTimerId = 0;
        }
        closeDrawerIfOpen();
        setStatus('');
        syncFieldStates();

        const startSlide = () => {
            if (seq !== openSeq) return;
            modal.classList.add('is-active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            // Commit the closed offscreen translate3d(0, 100%, 0) layout frame before transitioning
            if (dialog) void dialog.getBoundingClientRect();

            window.requestAnimationFrame(() => {
                if (seq !== openSeq) return;
                window.requestAnimationFrame(() => {
                    if (seq !== openSeq || !modal.classList.contains('is-active')) return;
                    modal.classList.add('is-open');
                    if (!isAuto && window.innerWidth > 768) {
                        window.setTimeout(() => {
                            document.getElementById('reg-popup-name')?.focus();
                        }, 180);
                    }
                });
            });
        };

        if (imgWarmed) {
            startSlide();
        } else {
            warmPopupAssets().then(startSlide);
        }
    };

    const closePopup = () => {
        openSeq++;
        if (!modal.classList.contains('is-open') && !modal.classList.contains('is-active')) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (closeTimerId) window.clearTimeout(closeTimerId);
        closeTimerId = window.setTimeout(() => {
            closeTimerId = 0;
            if (!modal.classList.contains('is-open')) {
                modal.classList.remove('is-active');
            }
        }, 600);
    };

    const hasScrolledPastFrame4 = () => {
        if (!frame4) return false;
        const rect = frame4.getBoundingClientRect();
        // Frame 4 ("6 DÒNG SẢN PHẨM") ends in/above viewport -> user scrolled through it
        return rect.height > 0 && rect.bottom <= window.innerHeight + 24;
    };

    const isSafeToAutoOpen = () => {
        if (modal.classList.contains('is-open')) return false;
        if (document.querySelector('.ldp-lightbox.is-open')) return false;
        const active = document.activeElement;
        if (active && active.closest('#js-lead-form') && /^(INPUT|TEXTAREA|SELECT)$/i.test(active.tagName)) {
            return false;
        }
        return true;
    };

    function consumeAutoTrigger() {
        if (autoConsumed) return;
        autoConsumed = true;
        if (minTimerId) {
            window.clearTimeout(minTimerId);
            minTimerId = 0;
        }
        if (autoTimerId) {
            window.clearTimeout(autoTimerId);
            autoTimerId = 0;
        }
        if (retryTimerId) {
            window.clearTimeout(retryTimerId);
            retryTimerId = 0;
        }
        window.removeEventListener('scroll', onScrollCheckFrame4);
    }

    const tryAutoOpen = () => {
        if (autoConsumed) return;
        if (Date.now() - mountAt < MIN_DELAY_MS) return;
        if (!isSafeToAutoOpen()) {
            if (!retryTimerId) {
                retryTimerId = window.setTimeout(() => {
                    retryTimerId = 0;
                    tryAutoOpen();
                }, 1500);
            }
            return;
        }
        openPopup({ auto: true });
    };

    function onScrollCheckFrame4() {
        if (autoConsumed) return;
        if (hasScrolledPastFrame4()) {
            passedFrame4 = true;
            if (Date.now() - mountAt >= MIN_DELAY_MS) {
                tryAutoOpen();
            }
        }
    }

    // Do not auto-open during initial 10s; afterwards trigger once at 45s OR when passing Frame 4
    window.addEventListener('scroll', onScrollCheckFrame4, { passive: true });
    minTimerId = window.setTimeout(() => {
        minTimerId = 0;
        if (!autoConsumed && (passedFrame4 || hasScrolledPastFrame4())) {
            tryAutoOpen();
        }
    }, MIN_DELAY_MS);
    autoTimerId = window.setTimeout(() => {
        autoTimerId = 0;
        tryAutoOpen();
    }, AUTO_DELAY_MS);

    document.addEventListener('ldp:lead-submitted', consumeAutoTrigger);

    document.addEventListener(
        'click',
        (e) => {
            const trigger = e.target.closest('a[href], [data-open-register-popup]');
            if (!trigger) return;

            if (trigger.hasAttribute('data-open-register-popup')) {
                e.preventDefault();
                e.stopPropagation();
                openPopup();
                return;
            }

            const rawHref = (trigger.getAttribute('href') || '').trim();
            const hashIdx = rawHref.indexOf('#');
            const hash = hashIdx >= 0 ? rawHref.slice(hashIdx) : '';
            if (triggerHashes.has(hash)) {
                e.preventDefault();
                e.stopPropagation();
                openPopup();
            }
        },
        true
    );

    if (closeBtn) {
        closeBtn.addEventListener('click', closePopup);
    }

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closePopup();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closePopup();
        }
    });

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

        const nameEl = document.getElementById('reg-popup-name');
        const phoneEl = document.getElementById('reg-popup-phone');
        const emailEl = document.getElementById('reg-popup-email');
        const productEl = document.getElementById('reg-popup-product');
        const timeEl = document.getElementById('reg-popup-time');
        const consentEl = document.getElementById('reg-popup-consent');

        const name = (nameEl?.value || '').trim();
        const phone = (phoneEl?.value || '').trim();
        const email = (emailEl?.value || '').trim();
        const product = (productEl?.value || '').trim();
        const demand = (demandInput?.value || defaultDemand).trim();
        const contactTime = (timeEl?.value || '').trim();
        const consent = !!consentEl?.checked;
        const honeypot = (form.querySelector('input[name="website_url"]')?.value || '').trim();
        const ldpTs = form.querySelector('input[name="_ldp_ts"]')?.value || '';
        const ldpSig = form.querySelector('input[name="_ldp_sig"]')?.value || '';

        if (honeypot !== '') return;

        if (!name || hasUrlPattern(name)) {
            setStatus('Vui lòng nhập Họ và tên hợp lệ.', 'is-error');
            nameEl?.focus();
            return;
        }

        if (!phone || !isValidPhone(phone)) {
            setStatus('Vui lòng nhập Số điện thoại di động hợp lệ.', 'is-error');
            phoneEl?.focus();
            return;
        }

        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setStatus('Vui lòng nhập địa chỉ Email hợp lệ.', 'is-error');
            emailEl?.focus();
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
