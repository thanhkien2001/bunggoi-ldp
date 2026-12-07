@php
    $retreatBg = theme_option('bg_retreat_bg')
        ? RvMedia::getImageUrl(theme_option('bg_retreat_bg'))
        : asset('themes/ripple/images/retreat-stream.webp');
    $retreatTitle1 = theme_option('bg_retreat_title_1') ?: 'URBAN RETREAT IN PHU QUOC';
    $retreatTitle2 = theme_option('bg_retreat_title_2') ?: 'THUNG LŨNG XANH GIỮA LÒNG PHỐ ĐẢO';
    $retreatSubtitle1 = theme_option('bg_retreat_subtitle_1') ?: 'Nhà vườn và biệt thự ven suối do Hata Homes phát triển,';
    $retreatSubtitle2 = theme_option('bg_retreat_subtitle_2') ?: 'Blue Ocean Hospitality vận hành. Đất ở sở hữu lâu dài, sổ hồng từng căn.';
@endphp

<section class="s-retreat" id="urban-retreat">
    <div class="s-retreat__bg">
        <img src="{{ $retreatBg }}" alt="Búng Gội Verdura Estate ven suối" loading="lazy">
    </div>

    <div class="ldp-container s-retreat__top">
        {{-- Left Headline + 3 Frosted Highlight Cards --}}
        <div class="s-retreat__content js-reveal">
            <h1 class="s-retreat__title font-display-semibold fs-heading-xl text-primary text-uppercase">
                <span>{{ $retreatTitle1 }}</span>
                <span>{{ $retreatTitle2 }}</span>
            </h1>

            <p class="s-retreat__subtitle font-body fs-body-lg text-dark">
                {{ $retreatSubtitle1 }}<br>
                {{ $retreatSubtitle2 }}
            </p>

            <div class="s-retreat__cards">
                {{-- Card 1: 60 TRIỆU / M2 --}}
                <div class="s-retreat__card">
                    <div class="s-retreat__card-label font-display-semibold fs-xs text-primary text-uppercase">
                        BIỆT THỰ FULL NỘI THẤT
                    </div>
                    <div class="s-retreat__metric">
                        <span class="font-display-semibold fs-stat-xl text-primary">60</span>
                        <span class="s-retreat__metric-unit s-retreat__metric-unit--divided font-display-semibold fs-body text-primary text-uppercase">
                            <span>TRIỆU</span>
                            <span>M²</span>
                        </span>
                    </div>
                </div>

                {{-- Card 2: BÀN GIAO 2027 / VẬN HÀNH 2028 --}}
                <div class="s-retreat__card">
                    <div class="s-retreat__timeline-row">
                        <span class="font-display-semibold fs-xs text-primary text-uppercase">BÀN GIAO</span>
                        <span class="font-display-semibold fs-stat-lg text-primary">2027</span>
                    </div>
                    <div class="s-retreat__timeline-row">
                        <span class="font-display-semibold fs-xs text-primary text-uppercase">VẬN HÀNH</span>
                        <span class="font-display-semibold fs-stat-lg text-primary">2028</span>
                    </div>
                </div>

                {{-- Card 3: DÒNG TIỀN CAM KẾT TRÊN 400 TRIỆU / THÁNG --}}
                <div class="s-retreat__card">
                    <div class="s-retreat__card-label font-display-semibold fs-xs text-primary text-uppercase">
                        DÒNG TIỀN CAM KẾT
                    </div>
                    <div class="s-retreat__metric">
                        <span class="s-retreat__metric-prefix font-display-semibold fs-xxs text-primary text-uppercase">TRÊN</span>
                        <span class="font-display-semibold fs-stat-xl text-primary">400</span>
                        <span class="s-retreat__metric-unit s-retreat__metric-unit--divided font-display-semibold fs-body text-primary text-uppercase">
                            <span>TRIỆU</span>
                            <span>THÁNG</span>
                        </span>
                    </div>
                    <p class="s-retreat__card-note font-body fs-xxs text-dark">
                        Dòng tiền cam kết theo chương trình cho thuê vận hành của chủ đầu tư, đã bao gồm các loại thuế, phí.
                    </p>
                </div>
            </div>
        </div>

        {{-- Right Hanging Partner & Award Ribbons --}}
        <div class="s-retreat__ribbons js-reveal">
            <div class="s-retreat__ribbon s-retreat__ribbon--white">
                <img
                    src="{{ asset('themes/ripple/images/logo-hata-homes-brown.svg') }}"
                    alt="Hata Homes"
                    class="s-retreat__ribbon-logo-hata"
                >
                <p class="s-retreat__ribbon-desc font-sans-medium fs-xxs text-dark text-uppercase">
                    NHÀ PHÁT TRIỂN<br>
                    BẤT ĐỘNG SẢN BOUTIQUE<br>
                    HÀNG ĐẦU PHÚ QUỐC
                </p>

                <img
                    src="{{ asset('themes/ripple/images/logo-blue-ocean-color.png') }}"
                    alt="Blue Ocean Hospitality"
                    class="s-retreat__ribbon-logo-bo"
                >
                <p class="s-retreat__ribbon-desc font-sans-medium fs-xxs text-dark text-uppercase">
                    ĐƠN VỊ VẬN HÀNH<br>
                    CÁ NHÂN HÓA<br>
                    HƠN 10 DỰ ÁN Ở PHÚ QUỐC
                </p>
            </div>

            <div class="s-retreat__ribbon s-retreat__ribbon--dot">
                <div class="font-sans fs-body text-white text-uppercase">
                    DOT PROPERTY<br>AWARDS
                </div>
                <div class="s-retreat__dot-year font-sans-bold fs-heading-sm text-white">2025</div>
                <p class="s-retreat__dot-desc font-sans fs-xxs text-white text-uppercase">
                    DỰ ÁN KIẾN TẠO<br>
                    LỐI SỐNG ĐÔ THỊ<br>
                    HƯỚNG ĐẾN SỨC KHỎE<br>
                    TỐT NHẤT ĐÔNG NAM Á
                </p>
            </div>
        </div>
    </div>

    <div class="s-retreat__cta-wrap js-reveal">
        <a href="#dang-ky-nhan-thong-tin" class="ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase">
            NHẬN TÀI LIỆU DỰ ÁN
        </a>
    </div>
</section>
