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
    <div class="s-retreat__bg" aria-hidden="true">
        <img src="{{ $retreatBg }}" alt="" loading="lazy">
        <div class="s-retreat__glow"></div>
    </div>

    <div class="s-retreat__stage">
        <div class="ldp-container s-retreat__content js-reveal">
            <h1 class="s-retreat__title font-body-bold fs-heading-lg text-uppercase">
                <span class="text-gradient-heading">{{ $retreatTitle1 }}</span>
                <span class="text-gradient-heading">{{ $retreatTitle2 }}</span>
            </h1>

            <p class="s-retreat__subtitle font-body fs-body-lg text-dark">
                {{ $retreatSubtitle1 }}<br>
                {{ $retreatSubtitle2 }}
            </p>

            <div class="s-retreat__cards">
                {{-- Card 1: 60 triệu / m² --}}
                <article class="s-retreat__card s-retreat__card--price">
                    <h2 class="s-retreat__label font-body-bold fs-xs text-primary text-uppercase">
                        BIỆT THỰ FULL NỘI THẤT
                    </h2>
                    <div class="s-retreat__metric">
                        <span class="s-retreat__number font-body-bold fs-stat-hero text-gradient-number">60</span>
                        <span class="s-retreat__unit font-body-bold fs-btn text-primary text-uppercase">
                            <span class="s-retreat__unit-top">TRIỆU</span>
                            <span>M²</span>
                        </span>
                    </div>
                </article>

                {{-- Card 2: bàn giao 2027 / vận hành 2028 --}}
                <article class="s-retreat__card s-retreat__card--timeline">
                    <div class="s-retreat__timeline">
                        <span class="s-retreat__timeline-label font-body-bold fs-xs text-primary text-uppercase">BÀN GIAO</span>
                        <span class="font-body-bold fs-stat-lg text-gradient-number">2027</span>
                        <span class="s-retreat__timeline-label font-body-bold fs-xs text-primary text-uppercase">VẬN HÀNH</span>
                        <span class="font-body-bold fs-stat-lg text-gradient-number">2028</span>
                    </div>
                </article>

                {{-- Card 3: dòng tiền cam kết trên 400 triệu / tháng --}}
                <article class="s-retreat__card s-retreat__card--cashflow">
                    <h2 class="s-retreat__label font-body-bold fs-xs text-primary text-uppercase">
                        DÒNG TIỀN CAM KẾT
                    </h2>
                    <div class="s-retreat__metric">
                        <span class="s-retreat__prefix font-body-bold fs-xs text-primary text-uppercase">TRÊN</span>
                        <span class="s-retreat__number font-body-bold fs-stat-hero text-gradient-number">400</span>
                        <span class="s-retreat__unit font-body-bold fs-btn text-primary text-uppercase">
                            <span class="s-retreat__unit-top">TRIỆU</span>
                            <span>THÁNG</span>
                        </span>
                    </div>
                    <p class="s-retreat__note font-body fs-xxs text-dark">
                        Dòng tiền cam kết theo chương trình cho thuê vận hành của chủ đầu tư, đã bao gồm các loại thuế, phí.
                    </p>
                </article>
            </div>
        </div>

        {{-- Hanging ribbons --}}
        <div class="s-retreat__ribbons js-reveal">
            <aside class="s-retreat__ribbon s-retreat__ribbon--partner">
                <div class="s-retreat__ribbon-body">
                    <img src="{{ asset('themes/ripple/images/logo-hata-homes-brown.svg') }}" alt="Hata Homes" class="s-retreat__logo-hata" loading="lazy">
                    <p class="s-retreat__ribbon-text font-sans-medium fs-xxs text-dark text-uppercase">
                        NHÀ PHÁT TRIỂN<br>BẤT ĐỘNG SẢN BOUTIQUE<br>HÀNG ĐẦU PHÚ QUỐC
                    </p>

                    <img src="{{ asset('themes/ripple/images/logo-blue-ocean-color.webp') }}" alt="Blue Ocean Hospitality" class="s-retreat__logo-ocean" loading="lazy">
                    <p class="s-retreat__ribbon-text font-sans-medium fs-xxs text-dark text-uppercase">
                        ĐƠN VỊ VẬN HÀNH<br>CÁ NHÂN HÓA<br>HƠN 10 DỰ ÁN Ở PHÚ QUỐC
                    </p>
                </div>
            </aside>

            <aside class="s-retreat__ribbon s-retreat__ribbon--award">
                <p class="s-retreat__award-title font-sans fs-body text-white text-uppercase">DOT PROPERTY<br>AWARDS</p>
                <p class="s-retreat__award-year font-sans-bold fs-heading-md text-white">2025</p>
                <p class="s-retreat__award-desc font-sans fs-xxs text-white text-uppercase">
                    DỰ ÁN KIẾN TẠO<br>LỐI SỐNG ĐÔ THỊ<br>HƯỚNG ĐẾN SỨC KHỎE<br>TỐT NHẤT ĐÔNG NAM Á
                </p>
            </aside>
        </div>

        <div class="s-retreat__footer js-reveal">
            <a href="#dang-ky-nhan-thong-tin" class="s-retreat__cta ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase" id="js-retreat-cta">
                NHẬN TÀI LIỆU DỰ ÁN
            </a>
        </div>
    </div>
</section>
