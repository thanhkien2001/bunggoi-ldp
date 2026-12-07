@php
    $locationMedia = ldp_opt_responsive_media('bg_location_map', 'bg_location_map_mobile', 'themes/ripple/images/location-map.webp');
    $locTitle1 = ldp_opt_text('bg_location_title_1', 'GIAO ĐIỂM TRUNG TÂM');
    $locTitle2 = ldp_opt_text('bg_location_title_2', 'DƯ ĐỊA CAO TẠI PHÚ QUỐC');
    $locTagline = ldp_opt_text('bg_location_tagline', 'VEN SUỐI - KỀ RỪNG - CẬN BIỂN - LIỀN PHỐ');
    $locP1 = ldp_opt_text('bg_location_p1', 'Tọa lạc tại giao điểm hai trục xuyên đảo ĐT45 – ĐT973, Búng Gội Verdura Estate nối trung tâm đô thị Dương Đông với Ông Lang – Cửa Cạn, không gian phát triển mới phía Bắc đảo, đồng thời hướng ra bờ biển phía Tây. Một bên là thương mại, dịch vụ, tiện ích đô thị quanh năm; một bên là du lịch, sinh thái và các chức năng đô thị mới.');
    $locP2 = ldp_opt_text('bg_location_p2', 'Giữa hai vùng phát triển ấy, dự án giữ trọn cảnh quan nhiều lớp nguyên bản: 5 ngọn núi bao quanh, dòng suối tự nhiên chảy qua, cây xanh và mặt nước hiện diện ngay trong không gian sống. Hạ tầng có thể mở rộng theo thời gian, nhưng địa thế thung lũng tự nhiên thì không thể tái tạo.');

    $locationTimes = ldp_opt_repeater('bg_location_times', [
        ['number' => '05', 'unit' => 'PHÚT', 'destinations' => 'Bãi biển Ông Lang'],
        ['number' => '10', 'unit' => 'PHÚT', 'destinations' => 'Đô thị Dương Đông'],
        ['number' => '15', 'unit' => 'PHÚT', 'destinations' => "Vườn quốc gia Phú Quốc\nĐô thị Cửa Cạn"],
        ['number' => '20', 'unit' => 'PHÚT', 'destinations' => 'Sân bay Quốc tế Phú quốc'],
    ]);
@endphp

<section class="s-location ldp-section-cream" id="vi-tri">
    <div class="s-location__stage">
        <div class="s-location__content js-reveal">
            <h2 class="s-location__title font-body-bold fs-heading-lg text-uppercase">
                <span class="text-gradient-heading">{{ $locTitle1 }}</span>
                <span class="text-gradient-heading">{{ $locTitle2 }}</span>
            </h2>

            <p class="s-location__tagline font-body-bold fs-body-lg text-primary text-uppercase">
                {{ $locTagline }}
            </p>

            <div class="s-location__body font-body fs-body-lg text-dark">
                <p>{{ $locP1 }}</p>
                <p>{{ $locP2 }}</p>
            </div>

            <div class="s-location__times">
                @foreach($locationTimes as $row)
                    @php
                        $destLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $row['destinations'] ?? '') ?: [])));
                    @endphp
                    <div class="s-location__time-row">
                        <div class="s-location__time-num">
                            <span class="font-body-bold fs-stat-lg text-gradient-number">{{ $row['number'] ?? '' }}</span>
                            <span class="font-body-bold fs-body text-primary text-uppercase">{{ $row['unit'] ?? 'PHÚT' }}</span>
                        </div>
                        <div class="s-location__time-dest font-body-bold fs-title text-dark">
                            @foreach($destLines as $dest)
                                <span>{{ $dest }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="s-location__map-wrap js-reveal">
            <div
                class="s-location__map-frame js-lightbox-trigger"
                data-lightbox-src="{{ $locationMedia['desktop'] }}"
                @if($locationMedia['mobile'] !== '') data-lightbox-mobile-src="{{ $locationMedia['mobile'] }}" @endif
                data-lightbox-alt="Bản đồ liên kết vùng Búng Gội Verdura Estate"
            >
                @include('theme.ripple::partials.landing.responsive-picture', [
                    'desktop' => $locationMedia['desktop'],
                    'mobile'  => $locationMedia['mobile'],
                    'alt'     => 'Bản đồ vị trí Búng Gội Verdura Estate tại Phú Quốc',
                    'attrs'   => 'loading="lazy"',
                ])
            </div>
        </div>
    </div>
</section>
