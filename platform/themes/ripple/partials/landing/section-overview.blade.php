@php
    $overviewTitle1 = ldp_opt_text('bg_overview_title_1', 'ĐỦ RIÊNG ĐỂ CHẬM LẠI');
    $overviewTitle2 = ldp_opt_text('bg_overview_title_2', 'ĐỦ GẦN ĐỂ SỐNG TRỌN');
    $overviewDesc = ldp_opt_text(
        'bg_overview_desc',
        'Búng Gội Verdura Estate là phát triển bởi Hata Homes và vận hành bởi Blue Ocean Hospitality gồm biệt thự và nhà vườn liền kề tại Phú Quốc. Tiên phong mô hình Urban Retreat – đô thị nghỉ dưỡng sinh thái đầu tiên tại Phú Quốc với núi bao quanh, suối chảy qua, biển gần kề. Một nơi đủ riêng để chậm lại nhưng vẫn đủ kết nối để sống, làm việc và tận hưởng theo nhịp riêng.'
    );

    $overviewStats = ldp_opt_repeater('bg_overview_stats', [
        ['value' => '73', 'label' => "CĂN GIỚI HẠN\nGIAI ĐOẠN 2", 'counter_target' => '73'],
        ['value' => '8.000m²', 'label' => 'TIỆN ÍCH', 'counter_target' => ''],
        ['value' => '4,5ha', 'label' => 'GIỮA 5 NGỌN NÚI', 'counter_target' => ''],
        ['value' => '6', 'label' => 'DÒNG SẢN PHẨM', 'counter_target' => '6'],
    ]);

    $overviewMedia = ldp_opt_responsive_media('bg_overview_image', 'bg_overview_image_mobile', 'themes/ripple/images/overview-stream.webp');

    $ctaText = ldp_opt_text('bg_overview_cta_text', 'TÌM HIỂU THÊM');
    $ctaUrl = ldp_opt_text('bg_overview_cta_url', '#vi-tri');
@endphp

<section class="s-overview" id="tong-quan">
    {{-- Subtle Dark Leaf Watermarks Matching Design Artboard --}}
    <div class="s-overview__watermark s-overview__watermark--center" aria-hidden="true"></div>
    <div class="s-overview__watermark s-overview__watermark--right" aria-hidden="true"></div>

    <div class="s-overview__stage">
        {{-- Top Title, Paragraph & 4 Stats --}}
        <div class="ldp-container s-overview__top">
            <header class="s-overview__header text-center js-reveal">
                <h2 class="s-overview__title font-body-bold fs-heading-xl text-white text-uppercase">
                    <span>{{ $overviewTitle1 }}</span>
                    <span>{{ $overviewTitle2 }}</span>
                </h2>
                <p class="s-overview__desc font-body fs-body-lg text-white">
                    {{ $overviewDesc }}
                </p>
            </header>

            <div class="s-overview__stats js-reveal">
                @foreach($overviewStats as $stat)
                    @php
                        $counter = trim($stat['counter_target'] ?? '');
                        $statLabelLines = preg_split('/\r\n|\r|\n/', $stat['label'] ?? '') ?: [];
                    @endphp
                    <div class="s-overview__stat">
                        <span
                            class="s-overview__stat-num font-body-bold fs-stat-xl text-gold {{ $counter !== '' ? 'js-overview-counter' : '' }}"
                            @if($counter !== '') data-target="{{ $counter }}" @endif
                        >{{ $stat['value'] ?? '' }}</span>
                        <span class="s-overview__stat-label font-body fs-heading-sm text-gold text-uppercase">
                            {!! implode('<br>', array_map('e', array_filter(array_map('trim', $statLabelLines)))) !!}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Full-bleed Blended Stream Park Cutout --}}
        <div class="s-overview__visual js-reveal">
            @include('theme.ripple::partials.landing.responsive-picture', [
                'desktop' => $overviewMedia['desktop'],
                'mobile'  => $overviewMedia['mobile'],
                'alt'     => 'Cảnh quan công viên suối tự nhiên Búng Gội Verdura Estate',
                'attrs'   => 'loading="lazy"',
            ])
        </div>

        {{-- Project Specification Table + Bottom CTA --}}
        <div class="s-overview__bottom">
            <div class="s-overview__table js-reveal">
                <div class="s-overview__row">
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_dev_label', 'Đơn vị phát triển') }}</div>
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_dev_val', 'Hata Homes (thành viên Hata Corp)') }}</div>
                </div>

                <div class="s-overview__row">
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_op_label', 'Vận hành') }}</div>
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_op_val', 'Blue Ocean Hospitality') }}</div>
                </div>

                <div class="s-overview__row s-overview__row--top">
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_loc_label', 'Vị trí') }}</div>
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_loc_val', 'Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc') }}</div>
                </div>

                <div class="s-overview__row s-overview__row--metrics">
                    <div class="s-overview__metric-col">
                        <span class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_scale_label', 'Quy mô') }}</span>
                        <span class="s-overview__metric-val text-gold">
                            <strong class="font-body-bold fs-heading-md">{{ ldp_opt_text('bg_ov_scale_num', '4,5') }}</strong>
                            <span class="font-body-bold fs-title">{{ ldp_opt_text('bg_ov_scale_unit', 'ha') }}</span>
                        </span>
                    </div>
                    <div class="s-overview__metric-col s-overview__metric-col--mid">
                        <span class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_amen_label', 'Tiện ích') }}</span>
                        <span class="s-overview__metric-val text-gold">
                            <strong class="font-body-bold fs-heading-md">{{ ldp_opt_text('bg_ov_amen_num', '8.000') }}</strong>
                            <span class="font-body-bold fs-title">{{ ldp_opt_text('bg_ov_amen_unit', 'm²') }}</span>
                        </span>
                    </div>
                    <div class="s-overview__metric-col s-overview__metric-col--end">
                        <span class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_total_label', 'Tổng số căn') }}</span>
                        <span class="s-overview__metric-val text-gold">
                            <strong class="font-body-bold fs-heading-md">{{ ldp_opt_text('bg_ov_total_num', '150') }}</strong>
                            <span class="font-body-bold fs-title">{{ ldp_opt_text('bg_ov_total_unit', 'căn') }}</span>
                        </span>
                    </div>
                </div>

                <div class="s-overview__row">
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_prod_label', 'Sản phẩm') }}</div>
                    <div class="s-overview__products">
                        <div class="s-overview__product-item">
                            <strong class="font-body-bold fs-heading-md text-gold">{{ ldp_opt_text('bg_ov_prod1_num', '116') }}</strong>
                            <div class="s-overview__product-meta">
                                <span class="font-body fs-body-lg text-gold">{{ ldp_opt_text('bg_ov_prod1_name', 'nhà vườn liền kề') }}</span>
                                <span class="font-body fs-xs text-white">{{ ldp_opt_text('bg_ov_prod1_area', '(91-120m²)') }}</span>
                            </div>
                        </div>
                        <div class="s-overview__product-item">
                            <strong class="font-body-bold fs-heading-md text-gold">{{ ldp_opt_text('bg_ov_prod2_num', '34') }}</strong>
                            <div class="s-overview__product-meta">
                                <span class="font-body fs-body-lg text-gold">{{ ldp_opt_text('bg_ov_prod2_name', 'biệt thự') }}</span>
                                <span class="font-body fs-xs text-white">{{ ldp_opt_text('bg_ov_prod2_area', '(172-184m²)') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="s-overview__row">
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_legal_label', 'Pháp lý') }}</div>
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_legal_val', 'Đất ở sở hữu lâu dài, sổ hồng từng căn') }}</div>
                </div>

                <div class="s-overview__row">
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_prog_label', 'Tiến độ') }}</div>
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_prog_val', 'Bàn giao 2027 - vận hành 2028') }}</div>
                </div>

                <div class="s-overview__row s-overview__row--top">
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_handover_label', 'Tiêu chuẩn bàn giao') }}</div>
                    <div class="font-body fs-body-lg text-white">{{ ldp_opt_text('bg_ov_handover_val', 'Xây thô, hoàn thiện mặt ngoài và sân vườn; nhà vườn và biệt thự đều được chọn thêm Gói Cơ bản hoặc Gói Full nội thất vận hành.') }}</div>
                </div>
            </div>

            <div class="s-overview__cta-wrap js-reveal">
                <a href="{{ $ctaUrl }}" class="s-overview__cta ldp-btn ldp-btn--gold font-body-bold fs-btn text-uppercase">
                    <span class="text-gradient-number">{{ $ctaText }}</span>
                    <svg class="ldp-btn__icon ldp-btn__icon--down" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="overview-arrow-grad" x1="0" y1="0" x2="24" y2="0" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#1f5938"/>
                                <stop offset="100%" stop-color="#17693d"/>
                            </linearGradient>
                        </defs>
                        <path d="M12 4v15M6 13l6 6 6-6" stroke="url(#overview-arrow-grad)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
