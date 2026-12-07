@php
    $policyDateRange = theme_option('bg_policy_date') ?: 'Chính sách áp dụng từ 15/11/2026 đến 15/01/2027';
@endphp

<section class="s-policy ldp-section-cream" id="chinh-sach">
    <div class="ldp-container">
        <div class="s-policy__header text-center js-reveal">
            <h2 class="s-policy__title text-uppercase">
                <span class="font-body-bold fs-heading-lg text-gradient-heading">BIỆT THỰ FULL NỘI THẤT 60 TRIỆU/M²</span>
                <span class="font-body-bold fs-heading-lg text-gradient-heading">SỞ HỮU LÂU DÀI - SỔ HỒNG TỪNG CĂN</span>
            </h2>
            <p class="s-policy__date font-body fs-body-lg text-dark">{{ $policyDateRange }}</p>
        </div>

        {{-- 3 White Highlight Cards --}}
        <div class="s-policy__summary-grid js-reveal">
            <div class="s-policy__summary-card">
                <span class="font-body fs-body-lg text-dark">Ưu đãi đến</span>
                <strong class="s-policy__summary-val font-body-bold text-gradient-heading">25%</strong>
            </div>

            <div class="s-policy__summary-card">
                <span class="font-body fs-body-lg text-dark">Tặng gói nội thất đến</span>
                <strong class="s-policy__summary-val s-policy__summary-val--lg font-body-bold text-gradient-heading text-uppercase">500 TRIỆU</strong>
            </div>

            <div class="s-policy__summary-card">
                <span class="font-body fs-body-lg text-dark">Hỗ trợ lãi suất</span>
                <div class="s-policy__summary-inline">
                    <strong class="s-policy__summary-val font-body-bold text-gradient-heading">0%</strong>
                    <span class="font-body fs-body-lg text-dark">trong <strong class="font-body-bold">12 tháng</strong></span>
                </div>
            </div>
        </div>

        {{-- Payment Plans Timelines --}}
        <h3 class="s-policy__plans-heading font-body-bold fs-body-lg text-dark text-uppercase js-reveal">
            THẺ PHƯƠNG ÁN THANH TOÁN
        </h3>

        <div class="s-policy__plans">
            {{-- Plan 1: Thanh toán theo tiến độ CK 8% --}}
            <div class="s-policy__plan-row js-reveal">
                <div class="s-policy__plan-box s-policy__plan-box--std">
                    <svg class="s-policy__box-frame" viewBox="0 0 350 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M16 1 H6 A5 5 0 0 0 1 6 V58 A5 5 0 0 0 6 63 H344 A5 5 0 0 0 349 58 V6 A5 5 0 0 0 344 1 H335"
                              fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                    </svg>
                    <div class="s-policy__plan-content">
                        <span class="s-policy__plan-name font-body fs-body-lg text-dark text-uppercase">THANH TOÁN THEO<br>TIẾN ĐỘ</span>
                        <span class="s-policy__plan-badge font-body-bold text-gradient-heading text-uppercase">CK 8%</span>
                    </div>
                </div>

                <div class="s-policy__timeline">
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">70%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Chia đều trong<br>12 tháng</span>
                    </div>
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">25%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Khi nhận<br>bàn giao</span>
                    </div>
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">5%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Khi nhận<br>sổ hồng</span>
                    </div>
                </div>
            </div>

            {{-- Plan 2: Thanh toán sớm 50% CK 10% --}}
            <div class="s-policy__plan-row js-reveal">
                <div class="s-policy__plan-box s-policy__plan-box--std">
                    <svg class="s-policy__box-frame" viewBox="0 0 350 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M16 1 H6 A5 5 0 0 0 1 6 V58 A5 5 0 0 0 6 63 H344 A5 5 0 0 0 349 58 V6 A5 5 0 0 0 344 1 H335"
                              fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                    </svg>
                    <div class="s-policy__plan-content">
                        <span class="s-policy__plan-name font-body fs-body-lg text-dark text-uppercase">THANH TOÁN SỚM<br>50%</span>
                        <span class="s-policy__plan-badge font-body-bold text-gradient-heading text-uppercase">CK 10%</span>
                    </div>
                </div>

                <div class="s-policy__timeline s-policy__timeline--4">
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">50%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Trong vòng<br>30 ngày</span>
                    </div>
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">20%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Trong năm<br>2027</span>
                    </div>
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">25%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Khi nhận<br>bàn giao</span>
                    </div>
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">5%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Khi nhận<br>sổ hồng</span>
                    </div>
                </div>
            </div>

            {{-- Plan 3: Thanh toán sớm 70% CK 18% --}}
            <div class="s-policy__plan-row js-reveal">
                <div class="s-policy__plan-box s-policy__plan-box--std">
                    <svg class="s-policy__box-frame" viewBox="0 0 350 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M16 1 H6 A5 5 0 0 0 1 6 V58 A5 5 0 0 0 6 63 H344 A5 5 0 0 0 349 58 V6 A5 5 0 0 0 344 1 H335"
                              fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                    </svg>
                    <div class="s-policy__plan-content">
                        <span class="s-policy__plan-name font-body fs-body-lg text-dark text-uppercase">THANH TOÁN SỚM<br>70%</span>
                        <span class="s-policy__plan-badge font-body-bold text-gradient-heading text-uppercase">CK 18%</span>
                    </div>
                </div>

                <div class="s-policy__timeline">
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">70%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Trong vòng<br>30 ngày</span>
                    </div>
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">25%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Khi nhận<br>bàn giao</span>
                    </div>
                    <div class="s-policy__milestone">
                        <span class="s-policy__milestone-pct font-body text-dark">5%</span>
                        <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                        <span class="s-policy__milestone-desc font-body fs-caption text-dark">Khi nhận<br>sổ hồng</span>
                    </div>
                </div>
            </div>

            {{-- Plan 4: Thanh toán sớm 95% (Biệt thự) -> Ribbon 25% OR Special Package --}}
            <div class="s-policy__plan-row s-policy__plan-row--special js-reveal">
                <div class="s-policy__plan-box s-policy__plan-box--95">
                    <svg class="s-policy__box-frame" viewBox="0 0 350 64" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M16 1 H6 A5 5 0 0 0 1 6 V58 A5 5 0 0 0 6 63 H344 A5 5 0 0 0 349 58 V6 A5 5 0 0 0 344 1 H325"
                              fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
                    </svg>
                    <div class="s-policy__plan-content s-policy__plan-content--95">
                        <span class="s-policy__plan-name font-body fs-body-lg text-dark text-uppercase">THANH TOÁN SỚM</span>
                        <div class="s-policy__plan-badge-stack">
                            <span class="s-policy__plan-badge font-body-bold text-gradient-heading">95%</span>
                            <span class="s-policy__plan-sub font-body fs-body-lg text-dark text-uppercase">(BIỆT THỰ)</span>
                        </div>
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
                            <div class="s-policy__ribbon-label font-body fs-caption text-white">Chiết khấu</div>
                            <div class="s-policy__ribbon-num font-body-bold text-white">25%</div>
                        </div>
                    </div>

                    <div class="s-policy__special-or font-body fs-caption text-dark text-uppercase">
                        <span class="s-policy__special-or-top">HOẶC</span>
                        <span class="s-policy__special-or-bot">CHỌN GÓI ĐẶC QUYỀN</span>
                    </div>

                    <div class="s-policy__special-perks">
                        <div class="s-policy__perk-item">
                            <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                            <span class="s-policy__milestone-desc font-body fs-caption text-dark">Tặng gói<br>full nội thất</span>
                        </div>
                        <div class="s-policy__perk-item">
                            <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                            <span class="s-policy__milestone-desc font-body fs-caption text-dark">Nhận trước<br>5 năm tiền thuê</span>
                        </div>
                        <div class="s-policy__perk-item">
                            <span class="s-policy__milestone-dot" aria-hidden="true"></span>
                            <span class="s-policy__milestone-desc font-body fs-caption text-dark">15 đêm<br>nghỉ/ năm</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ngân Hàng Đối Tác (VietinBank) --}}
        <div class="s-policy__bank js-reveal">
            <h3 class="s-policy__bank-title font-body-bold fs-heading-lg text-gradient-heading text-uppercase">
                NGÂN HÀNG ĐỐI TÁC
            </h3>

            <img
                src="{{ asset('themes/ripple/images/logo-vietinbank.svg') }}"
                alt="VietinBank - Ngân hàng đối tác"
                class="s-policy__bank-logo"
                loading="lazy"
            >

            <div class="s-policy__bank-grid">
                <div class="s-policy__bank-col">
                    <span class="s-policy__sublabel font-body text-dark">Hỗ trợ vay</span>
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading">25%</strong>
                    <span class="s-policy__sublabel font-body text-dark">khi nhận nhà</span>
                </div>

                <div class="s-policy__bank-col">
                    <div class="s-policy__bank-inline">
                        <span class="s-policy__sublabel font-body text-dark">Lãi suất ưu đãi</span>
                        <strong class="s-policy__mid-stat font-body-bold text-gradient-heading">0%</strong>
                    </div>
                    <div class="s-policy__bank-inline">
                        <span class="s-policy__sublabel font-body text-dark">trong</span>
                        <strong class="s-policy__big-stat font-body-bold text-gradient-heading text-uppercase">12 THÁNG</strong>
                    </div>
                </div>

                <div class="s-policy__bank-col">
                    <span class="s-policy__sublabel font-body text-dark">Chiết khấu</span>
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading">3%</strong>
                    <span class="s-policy__sublabel font-body text-dark">cho khách hàng không vay</span>
                </div>
            </div>
        </div>

        {{-- Quà Tặng Hoàn Thiện Nội Thất --}}
        <div class="s-policy__gift js-reveal">
            <h3 class="s-policy__gift-title font-body-bold fs-heading-lg text-gradient-heading text-uppercase">
                QUÀ TẶNG HOÀN THIỆN NỘI THẤT
            </h3>

            <div class="s-policy__gift-grid">
                <div class="s-policy__gift-col">
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading text-uppercase">500 TRIỆU</strong>
                    <span class="s-policy__sublabel font-body text-dark">Biệt thự</span>
                    <p class="s-policy__gift-note font-body text-dark">
                        (không áp dụng đồng thời nếu biệt thự đã<br>chọn gói ưu đãi tặng Full nội thất)
                    </p>
                </div>

                <div class="s-policy__gift-col">
                    <strong class="s-policy__big-stat font-body-bold text-gradient-heading text-uppercase">300 TRIỆU</strong>
                    <span class="s-policy__sublabel font-body text-dark">Nhà vườn</span>
                </div>
            </div>

            <div class="s-policy__cta">
                <a href="#dang-ky-nhan-thong-tin" class="s-policy__cta-btn ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase">
                    NHẬN PHIẾU TÍNH DÒNG TIỀN
                </a>
            </div>
        </div>
    </div>
</section>
