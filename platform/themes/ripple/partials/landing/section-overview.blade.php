@php
    $overviewImg = theme_option('bg_overview_image')
        ? RvMedia::getImageUrl(theme_option('bg_overview_image'))
        : asset('themes/ripple/images/overview-stream.webp');
@endphp

<section class="s-overview ldp-section-green" id="tong-quan">
    <div class="ldp-container">
        <div class="s-overview__header text-center js-reveal">
            <h2 class="s-overview__title font-body-bold fs-heading-xl text-white text-uppercase">
                <span>ĐỦ RIÊNG ĐỂ CHẬM LẠI</span>
                <span>ĐỦ GẦN ĐỂ SỐNG TRỌN</span>
            </h2>
            <p class="s-overview__desc font-body fs-body-lg text-white">
                Búng Gội Verdura Estate là phát triển bởi Hata Homes và vận hành bởi Blue Ocean Hospitality gồm biệt thự và nhà vườn liền kề tại Phú Quốc. Tiên phong mô hình Urban Retreat – đô thị nghỉ dưỡng sinh thái đầu tiên tại Phú Quốc với núi bao quanh, suối chảy qua, biển gần kề. Một nơi đủ riêng để chậm lại nhưng vẫn đủ kết nối để sống, làm việc và tận hưởng theo nhịp riêng.
            </p>
        </div>

        {{-- 4 Highlight Stats --}}
        <div class="s-overview__stats js-reveal">
            <div class="s-overview__stat">
                <span class="s-overview__stat-num font-body-bold fs-stat-xl text-gold js-counter" data-target="73">73</span>
                <span class="s-overview__stat-label font-body fs-heading-sm text-gold text-uppercase">
                    CĂN GIỚI HẠN<br>GIAI ĐOẠN 2
                </span>
            </div>

            <div class="s-overview__stat">
                <span class="s-overview__stat-num font-body-bold fs-stat-xl text-gold">8.000m²</span>
                <span class="s-overview__stat-label font-body fs-heading-sm text-gold text-uppercase">TIỆN ÍCH</span>
            </div>

            <div class="s-overview__stat">
                <span class="s-overview__stat-num font-body-bold fs-stat-xl text-gold">4,5ha</span>
                <span class="s-overview__stat-label font-body fs-heading-sm text-gold text-uppercase">GIỮA 5 NGỌN NÚI</span>
            </div>

            <div class="s-overview__stat">
                <span class="s-overview__stat-num font-body-bold fs-stat-xl text-gold js-counter" data-target="6">6</span>
                <span class="s-overview__stat-label font-body fs-heading-sm text-gold text-uppercase">DÒNG SẢN PHẨM</span>
            </div>
        </div>
    </div>

    {{-- Full-width Blended Stream View --}}
    <div class="s-overview__visual js-reveal">
        <img src="{{ $overviewImg }}" alt="Cảnh quan suối tự nhiên Búng Gội Verdura Estate" loading="lazy">
    </div>

    {{-- Project Specification Table --}}
    <div class="ldp-container">
        <div class="s-overview__table js-reveal">
            <div class="s-overview__row">
                <div class="font-body fs-body-lg text-white">Đơn vị phát triển</div>
                <div class="font-body fs-body-lg text-white">Hata Homes (thành viên Hata Corp)</div>
            </div>

            <div class="s-overview__row">
                <div class="font-body fs-body-lg text-white">Vận hành</div>
                <div class="font-body fs-body-lg text-white">Blue Ocean Hospitality</div>
            </div>

            <div class="s-overview__row s-overview__row--top">
                <div class="font-body fs-body-lg text-white">Vị trí</div>
                <div class="font-body fs-body-lg text-white">Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc</div>
            </div>

            <div class="s-overview__row s-overview__row--metrics">
                <div class="s-overview__metric-col">
                    <span class="font-body fs-body-lg text-white">Quy mô</span>
                    <span class="s-overview__metric-val text-gold">
                        <strong class="font-body-bold fs-heading-md">4,5</strong>
                        <span class="font-body-bold fs-title">ha</span>
                    </span>
                </div>
                <div class="s-overview__metric-col">
                    <span class="font-body fs-body-lg text-white">Tiện ích</span>
                    <span class="s-overview__metric-val text-gold">
                        <strong class="font-body-bold fs-heading-md">8.000</strong>
                        <span class="font-body-bold fs-title">m²</span>
                    </span>
                </div>
                <div class="s-overview__metric-col">
                    <span class="font-body fs-body-lg text-white">Tổng số căn</span>
                    <span class="s-overview__metric-val text-gold">
                        <strong class="font-body-bold fs-heading-md">150</strong>
                        <span class="font-body-bold fs-title">căn</span>
                    </span>
                </div>
            </div>

            <div class="s-overview__row">
                <div class="font-body fs-body-lg text-white">Sản phẩm</div>
                <div class="s-overview__products-split">
                    <div class="s-overview__product-chip">
                        <strong class="font-body-bold fs-heading-md text-gold">116</strong>
                        <div class="s-overview__product-meta">
                            <span class="font-body fs-body-lg text-gold">nhà vườn liền kề</span>
                            <span class="font-body fs-xs text-white">(91-120m²)</span>
                        </div>
                    </div>
                    <div class="s-overview__product-chip">
                        <strong class="font-body-bold fs-heading-md text-gold">34</strong>
                        <div class="s-overview__product-meta">
                            <span class="font-body fs-body-lg text-gold">biệt thự</span>
                            <span class="font-body fs-xs text-white">(172-184m²)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="s-overview__row">
                <div class="font-body fs-body-lg text-white">Pháp lý</div>
                <div class="font-body fs-body-lg text-white">Đất ở sở hữu lâu dài, sổ hồng từng căn</div>
            </div>

            <div class="s-overview__row">
                <div class="font-body fs-body-lg text-white">Tiến độ</div>
                <div class="font-body fs-body-lg text-white">Bàn giao 2027 - vận hành 2028</div>
            </div>

            <div class="s-overview__row s-overview__row--top">
                <div class="font-body fs-body-lg text-white">Tiêu chuẩn bàn giao</div>
                <div class="font-body fs-body-lg text-white">
                    Xây thô, hoàn thiện mặt ngoài và sân vườn; nhà vườn và biệt thự đều được chọn thêm Gói Cơ bản hoặc Gói Full nội thất vận hành.
                </div>
            </div>
        </div>

        <div class="s-overview__cta js-reveal">
            <a href="#vi-tri" class="ldp-btn ldp-btn--gold font-body-bold fs-btn text-uppercase">
                <span>TÌM HIỂU THÊM</span>
                <svg class="ldp-btn__icon ldp-btn__icon--down" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12l7 7 7-7"/>
                </svg>
            </a>
        </div>
    </div>
</section>
