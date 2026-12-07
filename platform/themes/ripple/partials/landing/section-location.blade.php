@php
    $locationMap = theme_option('bg_location_map')
        ? RvMedia::getImageUrl(theme_option('bg_location_map'))
        : asset('themes/ripple/images/location-map.webp');
@endphp

<section class="s-location ldp-section-cream" id="vi-tri">
    <div class="s-location__stage">
        <div class="s-location__content js-reveal">
            <h2 class="s-location__title font-body-bold fs-heading-lg text-uppercase">
                <span class="text-gradient-heading">GIAO ĐIỂM TRUNG TÂM</span>
                <span class="text-gradient-heading">DƯ ĐỊA CAO TẠI PHÚ QUỐC</span>
            </h2>

            <p class="s-location__tagline font-body-bold fs-body-lg text-primary text-uppercase">
                VEN SUỐI - KỀ RỪNG - CẬN BIỂN - LIỀN PHỐ
            </p>

            <div class="s-location__body font-body fs-body-lg text-dark">
                <p>
                    Tọa lạc tại giao điểm hai trục xuyên đảo ĐT45 – ĐT973, Búng Gội Verdura Estate nối trung tâm đô thị Dương Đông với Ông Lang – Cửa Cạn, không gian phát triển mới phía Bắc đảo, đồng thời hướng ra bờ biển phía Tây. Một bên là thương mại, dịch vụ, tiện ích đô thị quanh năm; một bên là du lịch, sinh thái và các chức năng đô thị mới.
                </p>
                <p>
                    Giữa hai vùng phát triển ấy, dự án giữ trọn cảnh quan nhiều lớp nguyên bản: 5 ngọn núi bao quanh, dòng suối tự nhiên chảy qua, cây xanh và mặt nước hiện diện ngay trong không gian sống. Hạ tầng có thể mở rộng theo thời gian, nhưng địa thế thung lũng tự nhiên thì không thể tái tạo.
                </p>
            </div>

            <div class="s-location__times">
                <div class="s-location__time-row">
                    <div class="s-location__time-num">
                        <span class="font-body-bold fs-stat-lg text-gradient-number">05</span>
                        <span class="font-body-bold fs-body text-primary text-uppercase">PHÚT</span>
                    </div>
                    <div class="s-location__time-dest font-body-bold fs-title text-dark">
                        <span>Bãi biển Ông Lang</span>
                    </div>
                </div>

                <div class="s-location__time-row">
                    <div class="s-location__time-num">
                        <span class="font-body-bold fs-stat-lg text-gradient-number">10</span>
                        <span class="font-body-bold fs-body text-primary text-uppercase">PHÚT</span>
                    </div>
                    <div class="s-location__time-dest font-body-bold fs-title text-dark">
                        <span>Đô thị Dương Đông</span>
                    </div>
                </div>

                <div class="s-location__time-row">
                    <div class="s-location__time-num">
                        <span class="font-body-bold fs-stat-lg text-gradient-number">15</span>
                        <span class="font-body-bold fs-body text-primary text-uppercase">PHÚT</span>
                    </div>
                    <div class="s-location__time-dest font-body-bold fs-title text-dark">
                        <span>Vườn quốc gia Phú Quốc</span>
                        <span>Đô thị Cửa Cạn</span>
                    </div>
                </div>

                <div class="s-location__time-row">
                    <div class="s-location__time-num">
                        <span class="font-body-bold fs-stat-lg text-gradient-number">20</span>
                        <span class="font-body-bold fs-body text-primary text-uppercase">PHÚT</span>
                    </div>
                    <div class="s-location__time-dest font-body-bold fs-title text-dark">
                        <span>Sân bay Quốc tế Phú quốc</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="s-location__map-wrap js-reveal">
            <div
                class="s-location__map-frame js-lightbox-trigger"
                data-lightbox-src="{{ $locationMap }}"
                data-lightbox-alt="Bản đồ liên kết vùng Búng Gội Verdura Estate"
            >
                <img
                    src="{{ $locationMap }}"
                    alt="Bản đồ vị trí Búng Gội Verdura Estate tại Phú Quốc"
                    loading="lazy"
                >
            </div>
        </div>
    </div>
</section>
