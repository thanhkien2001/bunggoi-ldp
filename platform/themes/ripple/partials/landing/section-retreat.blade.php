@php
    $retreatBg = ldp_opt_responsive_media(
        'bg_retreat_bg',
        'bg_retreat_bg_mobile',
        'themes/ripple/images/retreat-stream.webp',
        'themes/ripple/images/retreat-stream-mobile.webp'
    );
    $retreatTitle1 = ldp_opt_text('bg_retreat_title_1', 'URBAN RETREAT IN PHU QUOC');
    $retreatTitle2 = ldp_opt_text('bg_retreat_title_2', 'THUNG LŨNG XANH GIỮA LÒNG PHỐ ĐẢO');
    $retreatSubtitle1 = ldp_opt_text('bg_retreat_subtitle_1', 'Nhà vườn và biệt thự ven suối do Hata Homes phát triển,');
    $retreatSubtitle2 = ldp_opt_text('bg_retreat_subtitle_2', 'Blue Ocean Hospitality vận hành. Đất ở sở hữu lâu dài, sổ hồng từng căn.');

    $c1Label = ldp_opt_text('bg_retreat_c1_label', 'BIỆT THỰ FULL NỘI THẤT');
    $c1Num = ldp_opt_text('bg_retreat_c1_num', '60');
    $c1UnitTop = ldp_opt_text('bg_retreat_c1_unit_top', 'TRIỆU');
    $c1UnitBot = ldp_opt_text('bg_retreat_c1_unit_bot', 'M²');

    $c2Label1 = ldp_opt_text('bg_retreat_c2_label_1', 'BÀN GIAO');
    $c2Val1 = ldp_opt_text('bg_retreat_c2_val_1', '2027');
    $c2Label2 = ldp_opt_text('bg_retreat_c2_label_2', 'VẬN HÀNH');
    $c2Val2 = ldp_opt_text('bg_retreat_c2_val_2', '2028');

    $c3Label = ldp_opt_text('bg_retreat_c3_label', 'DÒNG TIỀN CAM KẾT');
    $c3Prefix = ldp_opt_text('bg_retreat_c3_prefix', 'TRÊN');
    $c3Num = ldp_opt_text('bg_retreat_c3_num', '400');
    $c3UnitTop = ldp_opt_text('bg_retreat_c3_unit_top', 'TRIỆU');
    $c3UnitBot = ldp_opt_text('bg_retreat_c3_unit_bot', 'THÁNG');
    $c3Note = ldp_opt_text('bg_retreat_c3_note', 'Dòng tiền cam kết theo chương trình cho thuê vận hành của chủ đầu tư, đã bao gồm các loại thuế, phí.');

    $p1Logo = ldp_opt_media('bg_retreat_p1_logo', 'themes/ripple/images/logo-hata-homes-brown.svg');
    $p1Lines = ldp_opt_lines('bg_retreat_p1_text', ['NHÀ PHÁT TRIỂN', 'BẤT ĐỘNG SẢN BOUTIQUE', 'HÀNG ĐẦU PHÚ QUỐC']);
    $p2Logo = ldp_opt_media('bg_retreat_p2_logo', 'themes/ripple/images/logo-blue-ocean-color.webp');
    $p2Lines = ldp_opt_lines('bg_retreat_p2_text', ['ĐƠN VỊ VẬN HÀNH', 'CÁ NHÂN HÓA', 'HƠN 10 DỰ ÁN Ở PHÚ QUỐC']);

    $defaultAwardBg = asset('themes/ripple/images/ribbon-dot-property.webp');
    $awardBg = ldp_opt_responsive_media('bg_retreat_award_bg', 'bg_retreat_award_bg_mobile', 'themes/ripple/images/ribbon-dot-property.webp');
    $awardStyleVars = [];
    if ($awardBg['desktop'] !== $defaultAwardBg) {
        $awardStyleVars[] = "--ribbon-bg-desktop: url('" . e($awardBg['desktop']) . "')";
    }
    if ($awardBg['mobile'] !== '') {
        $awardStyleVars[] = "--ribbon-bg-mobile: url('" . e($awardBg['mobile']) . "')";
    }
    $awardTitleLines = ldp_opt_lines('bg_retreat_award_title', ['DOT PROPERTY', 'AWARDS']);
    $awardYear = ldp_opt_text('bg_retreat_award_year', '2025');
    $awardDescLines = ldp_opt_lines('bg_retreat_award_desc', ['DỰ ÁN KIẾN TẠO', 'LỐI SỐNG ĐÔ THỊ', 'HƯỚNG ĐẾN SỨC KHỎE', 'TỐT NHẤT ĐÔNG NAM Á']);

    $ctaText = ldp_opt_text('bg_retreat_cta_text', 'NHẬN TÀI LIỆU DỰ ÁN');
    $ctaUrl = ldp_opt_text('bg_retreat_cta_url', '#dang-ky-nhan-thong-tin');
@endphp

<section class="s-retreat" id="urban-retreat">
    <div class="s-retreat__bg" aria-hidden="true">
        @include('theme.ripple::partials.landing.responsive-picture', [
            'desktop' => $retreatBg['desktop'],
            'mobile'  => $retreatBg['mobile'],
            'alt'     => '',
            'attrs'   => 'loading="lazy"',
        ])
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
                {{-- Card 1 --}}
                <article class="s-retreat__card s-retreat__card--price">
                    <h2 class="s-retreat__label font-body-bold fs-xs text-primary text-uppercase">
                        {{ $c1Label }}
                    </h2>
                    <div class="s-retreat__metric">
                        <span class="s-retreat__number font-body-bold fs-stat-hero text-gradient-number">{{ $c1Num }}</span>
                        <span class="s-retreat__unit font-body-bold fs-btn text-primary text-uppercase">
                            <span class="s-retreat__unit-top">{{ $c1UnitTop }}</span>
                            <span>{{ $c1UnitBot }}</span>
                        </span>
                    </div>
                </article>

                {{-- Card 2 --}}
                <article class="s-retreat__card s-retreat__card--timeline">
                    <div class="s-retreat__timeline">
                        <span class="s-retreat__timeline-label font-body-bold fs-xs text-primary text-uppercase">{{ $c2Label1 }}</span>
                        <span class="font-body-bold fs-stat-lg text-gradient-number">{{ $c2Val1 }}</span>
                        <span class="s-retreat__timeline-label font-body-bold fs-xs text-primary text-uppercase">{{ $c2Label2 }}</span>
                        <span class="font-body-bold fs-stat-lg text-gradient-number">{{ $c2Val2 }}</span>
                    </div>
                </article>

                {{-- Card 3 --}}
                <article class="s-retreat__card s-retreat__card--cashflow">
                    <h2 class="s-retreat__label font-body-bold fs-xs text-primary text-uppercase">
                        {{ $c3Label }}
                    </h2>
                    <div class="s-retreat__metric">
                        <span class="s-retreat__prefix font-body-bold fs-xs text-primary text-uppercase">{{ $c3Prefix }}</span>
                        <span class="s-retreat__number font-body-bold fs-stat-hero text-gradient-number">{{ $c3Num }}</span>
                        <span class="s-retreat__unit font-body-bold fs-btn text-primary text-uppercase">
                            <span class="s-retreat__unit-top">{{ $c3UnitTop }}</span>
                            <span>{{ $c3UnitBot }}</span>
                        </span>
                    </div>
                    <p class="s-retreat__note font-body fs-xxs text-dark">
                        {{ $c3Note }}
                    </p>
                </article>
            </div>
        </div>

        {{-- Hanging ribbons --}}
        <div class="s-retreat__ribbons js-reveal">
            <aside class="s-retreat__ribbon s-retreat__ribbon--partner">
                <div class="s-retreat__ribbon-body">
                    <img src="{{ $p1Logo }}" alt="Hata Homes" class="s-retreat__logo-hata" loading="lazy">
                    <p class="s-retreat__ribbon-text font-sans-medium fs-xxs text-dark text-uppercase">
                        {!! implode('<br>', array_map('e', $p1Lines)) !!}
                    </p>

                    <img src="{{ $p2Logo }}" alt="Blue Ocean Hospitality" class="s-retreat__logo-ocean" loading="lazy">
                    <p class="s-retreat__ribbon-text font-sans-medium fs-xxs text-dark text-uppercase">
                        {!! implode('<br>', array_map('e', $p2Lines)) !!}
                    </p>
                </div>
            </aside>

            <aside
                class="s-retreat__ribbon s-retreat__ribbon--award"
                @if(!empty($awardStyleVars)) style="{{ implode('; ', $awardStyleVars) }};" @endif
            >
                <p class="s-retreat__award-title font-sans fs-body text-white text-uppercase">{!! implode('<br>', array_map('e', $awardTitleLines)) !!}</p>
                <p class="s-retreat__award-year font-sans-bold fs-heading-md text-white">{{ $awardYear }}</p>
                <p class="s-retreat__award-desc font-sans fs-xxs text-white text-uppercase">
                    {!! implode('<br>', array_map('e', $awardDescLines)) !!}
                </p>
            </aside>
        </div>

        <div class="s-retreat__footer js-reveal">
            <a href="{{ $ctaUrl }}" class="s-retreat__cta ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase" id="js-retreat-cta">
                {{ $ctaText }}
            </a>
        </div>
    </div>
</section>
