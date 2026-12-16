@php
    $policyTitle1 = ldp_opt_text('bg_policy_title_1', 'BIỆT THỰ FULL NỘI THẤT 60 TRIỆU/M²');
    $policyTitle2 = ldp_opt_text('bg_policy_title_2', 'SỞ HỮU LÂU DÀI - SỔ HỒNG TỪNG CĂN');
    $policyDateRange = ldp_opt_text('bg_policy_date', 'Chính sách áp dụng từ 15/11/2026 đến 15/01/2027');

    $c1Label = ldp_opt_text('bg_policy_c1_label', 'Ưu đãi đến');
    $c1Val = ldp_opt_text('bg_policy_c1_val', '25%');
    $c2Label = ldp_opt_text('bg_policy_c2_label', 'Tặng gói nội thất đến');
    $c2Val = ldp_opt_text('bg_policy_c2_val', '500 TRIỆU');
    $c3Label = ldp_opt_text('bg_policy_c3_label', 'Hỗ trợ lãi suất');
    $c3Val = ldp_opt_text('bg_policy_c3_val', '0%');
    $c3Suffix = ldp_opt_text('bg_policy_c3_suffix', 'trong');
    $c3SuffixBold = ldp_opt_text('bg_policy_c3_suffix_bold', '12 tháng');

    $plansHeading = ldp_opt_text('bg_policy_plans_heading', 'PHƯƠNG THỨC THANH TOÁN');

    $defaultStdPlans = [
        [
            'name' => "THANH TOÁN THEO\nTIẾN ĐỘ",
            'badge' => 'CK 8%',
            'milestones' => "70% | Chia đều trong / 12 tháng\n25% | Khi nhận / bàn giao\n5% | Khi nhận / sổ hồng",
        ],
        [
            'name' => "THANH TOÁN SỚM\n50%",
            'badge' => 'CK 10%',
            'milestones' => "50% | Trong vòng / 30 ngày\n20% | Trong năm / 2027\n25% | Khi nhận / bàn giao\n5% | Khi nhận / sổ hồng",
        ],
        [
            'name' => "THANH TOÁN SỚM\n70%",
            'badge' => 'CK 18%',
            'milestones' => "70% | Trong vòng / 30 ngày\n25% | Khi nhận / bàn giao\n5% | Khi nhận / sổ hồng",
        ],
    ];
    $stdPlans = ldp_opt_repeater('bg_policy_std_plans', $defaultStdPlans);

    $p4Name = ldp_opt_text('bg_policy_p4_name', 'THANH TOÁN SỚM');
    $p4Badge = ldp_opt_text('bg_policy_p4_badge', '95%');
    $p4Sub = ldp_opt_text('bg_policy_p4_sub', '(BIỆT THỰ)');
    $p4RibbonLabel = ldp_opt_text('bg_policy_p4_ribbon_label', 'Chiết khấu');
    $p4RibbonVal = ldp_opt_text('bg_policy_p4_ribbon_val', '25%');
    $p4OrTop = ldp_opt_text('bg_policy_p4_or_top', 'HOẶC');
    $p4OrBot = ldp_opt_text('bg_policy_p4_or_bot', 'CHỌN GÓI ĐẶC QUYỀN');
    $p4PerksLines = ldp_opt_lines('bg_policy_p4_perks', [
        'Tặng gói / full nội thất',
        'Nhận trước / 5 năm tiền thuê',
        '15 đêm / nghỉ/ năm',
    ]);

    $bankTitle = ldp_opt_text('bg_policy_bank_title', 'NGÂN HÀNG ĐỐI TÁC');
    $bankLogo = ldp_opt_media('bg_policy_bank_logo', 'themes/ripple/images/logo-vietinbank.svg');
    $bankC1Top = ldp_opt_text('bg_policy_bank_c1_top', 'Hỗ trợ vay');
    $bankC1Val = ldp_opt_text('bg_policy_bank_c1_val', '25%');
    $bankC1Bot = ldp_opt_text('bg_policy_bank_c1_bot', 'khi nhận nhà');
    $bankC2R1Label = ldp_opt_text('bg_policy_bank_c2_r1_label', 'Lãi suất ưu đãi');
    $bankC2R1Val = ldp_opt_text('bg_policy_bank_c2_r1_val', '0%');
    $bankC2R2Label = ldp_opt_text('bg_policy_bank_c2_r2_label', 'trong');
    $bankC2R2Val = ldp_opt_text('bg_policy_bank_c2_r2_val', '12 THÁNG');
    $bankC3Top = ldp_opt_text('bg_policy_bank_c3_top', 'Chiết khấu');
    $bankC3Val = ldp_opt_text('bg_policy_bank_c3_val', '3%');
    $bankC3Bot = ldp_opt_text('bg_policy_bank_c3_bot', 'cho khách hàng không vay');

    $giftTitle = ldp_opt_text('bg_policy_gift_title', 'QUÀ TẶNG HOÀN THIỆN NỘI THẤT');
    $gift1Val = ldp_opt_text('bg_policy_gift1_val', '500 TRIỆU');
    $gift1Label = ldp_opt_text('bg_policy_gift1_label', 'Biệt thự');
    $gift1NoteLines = ldp_opt_lines('bg_policy_gift1_note', [
        '(không áp dụng đồng thời nếu biệt thự đã',
        'chọn gói ưu đãi tặng Full nội thất)',
    ]);
    $gift2Val = ldp_opt_text('bg_policy_gift2_val', '300 TRIỆU');
    $gift2Label = ldp_opt_text('bg_policy_gift2_label', 'Nhà vườn');

    $policyCtaText = ldp_opt_text('bg_policy_cta_text', 'NHẬN PHIẾU TÍNH DÒNG TIỀN');
    $policyCtaUrl = ldp_opt_text('bg_policy_cta_url', '#dang-ky-nhan-thong-tin');
@endphp

<section class="s-policy ldp-section-cream" id="chinh-sach">
    <div class="ldp-container">
        <div class="s-policy__header text-center js-reveal">
            <h2 class="s-policy__title text-uppercase">
                <span class="font-body-bold fs-heading-lg text-gradient-heading">{{ $policyTitle1 }}</span>
                <span class="font-body-bold fs-heading-lg text-gradient-heading">{{ $policyTitle2 }}</span>
            </h2>
            <p class="s-policy__date font-body fs-body-lg text-dark">{{ $policyDateRange }}</p>
        </div>

        {{-- 3 White Highlight Cards --}}
        <div class="s-policy__summary-grid js-reveal">
            <div class="s-policy__summary-card">
                <span class="font-body fs-body-lg text-dark">{{ $c1Label }}</span>
                <strong class="s-policy__summary-val font-body-bold text-gradient-heading">{{ $c1Val }}</strong>
            </div>

            <div class="s-policy__summary-card">
                <span class="font-body fs-body-lg text-dark">{{ $c2Label }}</span>
                <strong class="s-policy__summary-val s-policy__summary-val--lg font-body-bold text-gradient-heading text-uppercase">{{ $c2Val }}</strong>
            </div>

            <div class="s-policy__summary-card">
                <span class="font-body fs-body-lg text-dark">{{ $c3Label }}</span>
                <div class="s-policy__summary-inline">
                    <strong class="s-policy__summary-val font-body-bold text-gradient-heading">{{ $c3Val }}</strong>
                    <span class="font-body fs-body-lg text-dark">{{ $c3Suffix }} <strong class="font-body-bold">{{ $c3SuffixBold }}</strong></span>
                </div>
            </div>
        </div>

        {{-- Payment Plans Timelines --}}
        <h3 class="s-policy__plans-heading font-body-bold fs-body-lg text-dark text-uppercase js-reveal">
            {{ $plansHeading }}
        </h3>

        <div class="s-policy__plans">
            @foreach($stdPlans as $plan)
                @php
                    $nameLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $plan['name'] ?? '') ?: [])));
                    $msLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', str_replace('\n', '/', $plan['milestones'] ?? '')) ?: [])));
                    $milestones = [];
                    foreach ($msLines as $msLine) {
                        $parts = array_map('trim', explode('|', $msLine, 2));
                        $descParts = array_values(array_filter(array_map('trim', explode('/', $parts[1] ?? ''))));
                        $milestones[] = [
                            'pct'  => $parts[0] ?? '',
                            'desc' => $descParts,
                        ];
                    }
                    $isFour = count($milestones) >= 4;
                @endphp
                <div class="s-policy__plan-row js-reveal">
                    <div class="s-policy__plan-box s-policy__plan-box--std">
                        <svg class="s-policy__box-frame" viewBox="0 0 350 64" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M16 1 H6 A5 5 0 0 0 1 6 V58 A5 5 0 0 0 6 63 H344 A5 5 0 0 0 349 58 V6 A5 5 0 0 0 344 1 H335"
                                  fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                        </svg>
                        <div class="s-policy__plan-content">
                            <span class="s-policy__plan-name font-body fs-body-lg text-dark text-uppercase">{!! implode('<br>', array_map('e', $nameLines)) !!}</span>
                            <span class="s-policy__plan-badge font-body-bold text-gradient-heading text-uppercase">{{ $plan['badge'] ?? '' }}</span>
                        </div>
                    </div>

                    <div class="s-policy__timeline {{ $isFour ? 's-policy__timeline--4' : '' }}">
                        @foreach($milestones as $ms)
                            <div class="s-policy__milestone">
                                <span class="s-policy__milestone-pct font-body text-dark">{{ $ms['pct'] }}</span>
                                <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                                <span class="s-policy__milestone-desc font-body fs-caption text-dark">{!! implode(' <br>', array_map('e', $ms['desc'])) !!}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Plan 4: Special Ribbon & Privileges --}}
            <div class="s-policy__plan-row s-policy__plan-row--special js-reveal">
                <div class="s-policy__plan-box s-policy__plan-box--95">
                    <svg class="s-policy__box-frame" viewBox="0 0 350 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M16 1 H6 A5 5 0 0 0 1 6 V58 A5 5 0 0 0 6 63 H344 A5 5 0 0 0 349 58 V6 A5 5 0 0 0 344 1 H325"
                              fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                    </svg>
                    <div class="s-policy__plan-content s-policy__plan-content--95">
                        <span class="s-policy__plan-name font-body fs-body-lg text-dark text-uppercase">
                            {{ $p4Name }}<span class="s-policy__plan-name-95-extra"><br>{{ $p4Badge }} <span class="s-policy__plan-sub-inline">{{ $p4Sub }}</span></span>
                        </span>
                        <div class="s-policy__plan-badge-stack">
                            <span class="s-policy__plan-badge font-body-bold text-gradient-heading">{{ $p4Badge }}</span>
                            <span class="s-policy__plan-sub font-body fs-body-lg text-dark text-uppercase">{{ $p4Sub }}</span>
                        </div>
                        @if(trim($p4RibbonVal) !== '')
                            <span class="s-policy__plan-badge s-policy__plan-badge--mobile-ck font-body-bold text-gradient-heading text-uppercase">
                                CK {{ $p4RibbonVal }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="s-policy__special-track">
                    <svg class="s-policy__special-line" viewBox="0 0 851 112" preserveAspectRatio="none" aria-hidden="true">
                        <polyline points="0,42 62,42 89,4 275,4 303,42 354,42"
                                  fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                        <polyline points="420,42 851,42"
                                  fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                    </svg>

                    <div class="s-policy__ribbon-wrap">
                        <div class="s-policy__ribbon-25">
                            <div class="s-policy__ribbon-label font-body fs-caption text-white">{{ $p4RibbonLabel }}</div>
                            <div class="s-policy__ribbon-num font-body-bold text-white">{{ $p4RibbonVal }}</div>
                        </div>
                    </div>

                    <div class="s-policy__special-or font-body fs-caption text-dark text-uppercase">
                        <span class="s-policy__special-or-top">{{ $p4OrTop }}</span>
                        <span class="s-policy__special-or-bot">{{ $p4OrBot }}</span>
                    </div>

                    <div class="s-policy__special-perks">
                        @foreach($p4PerksLines as $perkLine)
                            @php
                                $perkParts = array_values(array_filter(array_map('trim', explode(' / ', $perkLine))));
                            @endphp
                            <div class="s-policy__perk-item">
                                <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                                <span class="s-policy__milestone-desc font-body fs-caption text-dark">{!! implode(' <br>', array_map('e', $perkParts)) !!}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Ngân Hàng Đối Tác --}}
        <div class="s-policy__bank js-reveal">
            <h3 class="s-policy__bank-title font-body-bold fs-heading-lg text-gradient-heading text-uppercase">
                {{ $bankTitle }}
            </h3>

            <img
                src="{{ $bankLogo }}"
                alt="VietinBank - Ngân hàng đối tác"
                class="s-policy__bank-logo"
                loading="lazy"
            >

            <div class="s-policy__bank-grid">
                <div class="s-policy__bank-col">
                    <span class="s-policy__sublabel font-body text-dark">{{ $bankC1Top }}</span>
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading">{{ $bankC1Val }}</strong>
                    <span class="s-policy__sublabel font-body text-dark">{{ $bankC1Bot }}</span>
                </div>

                <div class="s-policy__bank-col">
                    <div class="s-policy__bank-inline">
                        <span class="s-policy__sublabel font-body text-dark">{{ $bankC2R1Label }}</span>
                        <strong class="s-policy__mid-stat font-body-bold text-gradient-heading">{{ $bankC2R1Val }}</strong>
                    </div>
                    <div class="s-policy__bank-inline">
                        <span class="s-policy__sublabel font-body text-dark">{{ $bankC2R2Label }}</span>
                        <strong class="s-policy__big-stat font-body-bold text-gradient-heading text-uppercase">{{ $bankC2R2Val }}</strong>
                    </div>
                </div>

                <div class="s-policy__bank-col">
                    <span class="s-policy__sublabel font-body text-dark">{{ $bankC3Top }}</span>
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading">{{ $bankC3Val }}</strong>
                    <span class="s-policy__sublabel font-body text-dark">{{ $bankC3Bot }}</span>
                </div>
            </div>
        </div>

        {{-- Quà Tặng Hoàn Thiện Nội Thất --}}
        <div class="s-policy__gift js-reveal">
            <h3 class="s-policy__gift-title font-body-bold fs-heading-lg text-gradient-heading text-uppercase">
                {{ $giftTitle }}
            </h3>

            <div class="s-policy__gift-grid">
                <div class="s-policy__gift-col">
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading text-uppercase">{{ $gift1Val }}</strong>
                    <span class="s-policy__sublabel font-body text-dark">{{ $gift1Label }}</span>
                    <p class="s-policy__gift-note font-body text-dark">
                        {!! implode('<br>', array_map('e', $gift1NoteLines)) !!}
                    </p>
                </div>

                <div class="s-policy__gift-col">
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading text-uppercase">{{ $gift2Val }}</strong>
                    <span class="s-policy__sublabel font-body text-dark">{{ $gift2Label }}</span>
                </div>
            </div>

            <div class="s-policy__cta">
                <a href="{{ $policyCtaUrl }}" class="s-policy__cta-btn ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase">
                    {{ $policyCtaText }}
                </a>
            </div>
        </div>
    </div>
</section>
