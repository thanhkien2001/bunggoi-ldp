@php
    $footerBg = theme_option('bg_footer_bg')
        ? RvMedia::getImageUrl(theme_option('bg_footer_bg'))
        : asset('themes/ripple/images/footer-pool.webp');
    $footerLogo = theme_option('bg_logo_footer')
        ? RvMedia::getImageUrl(theme_option('bg_logo_footer'))
        : asset('themes/ripple/images/logo-bunggoi-white.svg');
    $hotline = theme_option('bg_hotline') ?: '0903.40.61.86';
    $hotlineTel = preg_replace('/[^0-9+]/', '', $hotline);

    $fbUrl = theme_option('bg_social_fb') ?: '#';
    $ytUrl = theme_option('bg_social_yt') ?: '#';
    $ttUrl = theme_option('bg_social_tt') ?: '#';
    $zaloUrl = theme_option('bg_social_zalo') ?: 'https://zalo.me/' . $hotlineTel;
    $inUrl = theme_option('bg_social_in') ?: '#';
@endphp

<footer class="s-footer" id="lien-he">
    <div class="s-footer__bg">
        <img src="{{ $footerBg }}" alt="Bể bơi chuẩn resort 25m Búng Gội Verdura Estate" loading="lazy">
    </div>

    <div class="ldp-container s-footer__inner">
        <img src="{{ $footerLogo }}" alt="Búng Gội Verdura Estate" class="s-footer__logo js-reveal" loading="lazy">

        <div class="s-footer__grid js-reveal">
            {{-- Left: Project Info & Sales Galleries --}}
            <div class="s-footer__left">
                <h2 class="s-footer__brand-title font-body-bold fs-body-lg text-white text-uppercase">
                    BÚNG GỘI VERDURA ESTATE
                </h2>

                <div class="s-footer__info-list font-body fs-caption text-white">
                    <p><strong class="font-body-bold">Đơn vị phát triển:</strong> Hata Homes (thành viên Hata Corp)</p>
                    <p><strong class="font-body-bold">Địa chỉ dự án:</strong> Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc</p>
                    <p><strong class="font-body-bold">Sales Gallery:</strong></p>
                    <p>(1) Tại Búng Gội, Đặc khu Phú Quốc<br>Clubhouse 01, Búng Gội Verdura Estate, Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc, tỉnh An Giang</p>
                    <p>(2) Tại Bãi Trường, Đặc khu Phú Quốc<br>HATA Homes Gallery, tầng 1 TTTM TR Mall, Bãi Trường, đặc khu Phú Quốc, tỉnh An Giang</p>
                    <p>(3) Tại trụ sở chính Hà Nội<br>Tầng 3 - Tòa nhà Sao Mai, số 19 Lê Văn Lương, phường Thanh Xuân, Hà Nội</p>
                </div>
            </div>

            {{-- Right: Gold Pill CTA + Hotline + Green-on-White Social Icons --}}
            <div class="s-footer__right">
                <a href="#dang-ky-nhan-thong-tin" class="s-footer__cta ldp-btn ldp-btn--gold text-uppercase">
                    <span class="s-footer__cta-label font-body-bold fs-heading-md text-gradient-number">ĐẶT LỊCH HẸN</span>
                </a>

                <a href="tel:{{ $hotlineTel }}" class="s-footer__hotline font-body-bold fs-heading-md text-white">
                    {{ $hotline }}
                </a>

                <div class="s-footer__socials">
                    <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="s-footer__social-link" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7.5v4H10v9h4v-9z"/>
                        </svg>
                    </a>

                    <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" class="s-footer__social-link" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M21.58 6.19a2.5 2.5 0 0 0-1.77-1.77C18.25 4 12 4 12 4s-6.25 0-7.81.42a2.5 2.5 0 0 0-1.77 1.77C2 7.75 2 12 2 12s0 4.25.42 5.81a2.5 2.5 0 0 0 1.77 1.77C5.75 20 12 20 12 20s6.25 0 7.81-.42a2.5 2.5 0 0 0 1.77-1.77C22 16.25 22 12 22 12s0-4.25-.42-5.81zM10 15.43V8.57L15.95 12 10 15.43z"/>
                        </svg>
                    </a>

                    <a href="{{ $ttUrl }}" target="_blank" rel="noopener noreferrer" class="s-footer__social-link" aria-label="TikTok">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                    </a>

                    <a href="{{ $zaloUrl }}" target="_blank" rel="noopener noreferrer" class="s-footer__social-link" aria-label="Zalo">
                        <span class="s-footer__zalo-text font-sans-bold">Zalo</span>
                    </a>

                    <a href="{{ $inUrl }}" target="_blank" rel="noopener noreferrer" class="s-footer__social-link" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <p class="s-footer__disclaimer font-body fs-xxs text-white">
            Hình ảnh phối cảnh mang tính minh họa. Thông tin chính thức theo hợp đồng ký kết giữa chủ đầu tư và khách hàng.
        </p>
    </div>
</footer>
