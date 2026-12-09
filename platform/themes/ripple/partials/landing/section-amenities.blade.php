@php
    use Botble\Media\Facades\RvMedia;

    $imgPool = asset('themes/ripple/images/amenity-pool.webp');
    $imgPickleball = asset('themes/ripple/images/amenity-pickleball.webp');
    $imgWellness = asset('themes/ripple/images/amenity-wellness.webp');
    $imgZen = asset('themes/ripple/images/amenity-zen.webp');
    $imgStream = asset('themes/ripple/images/overview-stream.webp');
    $imgLiving = asset('themes/ripple/images/living-balcony.webp');

    $amenitiesTitle1 = ldp_opt_text('bg_amenities_title_1', '8.000M² TIỆN ÍCH');
    $amenitiesTitle2 = ldp_opt_text('bg_amenities_title_2', 'BẮT ĐẦU TỪ NHU CẦU SỐNG');
    $amenitiesDesc = ldp_opt_text('bg_amenities_desc', 'Sống gần thiên nhiên không có nghĩa phải rời xa những tiện nghi quen thuộc. Tại Búng Gội Verdura Estate, mọi tiện ích đều gắn với đời sống hằng ngày: chậm lại khi cần, nhưng vẫn giữ được nhịp sống của riêng mình.');

    $tabLabels = [
        'song-khoe'             => ldp_opt_text('bg_amenities_tab_1', 'SỐNG KHOẺ'),
        'song-cung-thien-nhien' => ldp_opt_text('bg_amenities_tab_2', 'SỐNG CÙNG THIÊN NHIÊN'),
        'song-ket-noi'          => ldp_opt_text('bg_amenities_tab_3', 'SỐNG KẾT NỐI'),
        'am-thuc-tien-ich'      => ldp_opt_text('bg_amenities_tab_4', 'ẨM THỰC VÀ TIỆN ÍCH NGÀY'),
    ];

    $buildGroup = static function (string $optKey, array $defaults): array {
        $items = ldp_opt_repeater($optKey);
        if (empty($items)) {
            return $defaults;
        }
        $mapped = [];
        foreach ($items as $idx => $row) {
            $imgRaw = trim($row['img'] ?? '');
            $fallbackImg = $defaults[$idx % count($defaults)]['img'] ?? ($defaults[0]['img'] ?? '');
            $mapped[] = [
                'img'   => $imgRaw !== '' ? ldp_resolve_storage_url($imgRaw) : $fallbackImg,
                'title' => $row['title'] ?? '',
            ];
        }

        return $mapped;
    };

    $amenityGroups = [
        'song-khoe' => $buildGroup('bg_amenities_items_1', [
            ['img' => $imgPool, 'title' => 'BỂ BƠI CHUẨN RESORT 25 M (SEMI-OLYMPIC)'],
            ['img' => $imgPickleball, 'title' => 'SÂN PICKLEBALL 1.100 M²'],
            ['img' => $imgWellness, 'title' => 'PHÒNG CHĂM SÓC SỨC KHỎE CHỦ ĐỘNG'],
            ['img' => $imgZen, 'title' => 'VƯỜN ZEN'],
        ]),
        'song-cung-thien-nhien' => $buildGroup('bg_amenities_items_2', [
            ['img' => $imgZen, 'title' => 'VƯỜN ZEN THƯ GIÃN'],
            ['img' => $imgStream, 'title' => 'ĐƯỜNG DẠO BỘ VEN SUỐI TỰ NHIÊN'],
            ['img' => $imgPool, 'title' => 'BỂ BƠI SINH THÁI DƯỚI TÁN CÂY'],
            ['img' => $imgLiving, 'title' => 'CÔNG VIÊN CÂY XANH ĐA TẦNG'],
        ]),
        'song-ket-noi' => $buildGroup('bg_amenities_items_3', [
            ['img' => $imgPickleball, 'title' => 'SÂN PICKLEBALL 1.100 M²'],
            ['img' => $imgWellness, 'title' => 'CLUBHOUSE & KHÔNG GIAN CỘNG ĐỒNG'],
            ['img' => $imgPool, 'title' => 'KHU VUI CHƠI GIA ĐÌNH & HỒ BƠI'],
            ['img' => $imgZen, 'title' => 'CHÒI NGHỈ & KHÔNG GIAN GIAO LƯU'],
        ]),
        'am-thuc-tien-ich' => $buildGroup('bg_amenities_items_4', [
            ['img' => $imgWellness, 'title' => 'NHÀ HÀNG & LOUNGE THƯỞNG TRÀ'],
            ['img' => $imgPool, 'title' => 'POOL BAR CHUẨN RESORT'],
            ['img' => $imgZen, 'title' => 'CAFÉ SÂN VƯỜN VIEW NÚI'],
            ['img' => $imgPickleball, 'title' => 'TIỆN ÍCH CƯ DÂN HÀNG NGÀY'],
        ]),
    ];
@endphp

<section class="s-amenities ldp-section-cream" id="tien-ich" data-amenities='@json($amenityGroups, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'>
    <div class="ldp-container">
        <div class="s-amenities__header js-reveal">
            <h2 class="s-amenities__title font-body-bold fs-heading-lg text-uppercase">
                <span class="text-gradient-heading">{{ $amenitiesTitle1 }}</span>
                <span class="text-gradient-heading">{{ $amenitiesTitle2 }}</span>
            </h2>
            <p class="font-body fs-body-lg text-dark">
                {{ $amenitiesDesc }}
            </p>
        </div>

        {{-- 4 Amenity Category Tabs --}}
        <div class="s-amenities__tabs js-reveal" role="tablist" aria-label="Nhóm tiện ích">
            @foreach($tabLabels as $groupKey => $tabLabel)
                <button type="button" class="ldp-tab font-body-bold fs-caption text-uppercase {{ $loop->first ? 'is-active' : '' }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-amenity-group="{{ $groupKey }}">{{ $tabLabel }}</button>
            @endforeach
        </div>
    </div>

    {{-- Full-width Horizontal Card Slider --}}
    <div class="s-amenities__slider-wrap js-reveal">
        <button type="button" class="s-amenities__arrow s-amenities__arrow--prev" id="js-amenity-prev" aria-label="Tiện ích trước">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M15 18l-6-6 6-6"/>
            </svg>
        </button>

        <div class="s-amenities__viewport" id="js-amenity-viewport">
            <div class="s-amenities__track" id="js-amenity-track">
                @foreach($amenityGroups['song-khoe'] as $item)
                    <article class="s-amenities__card js-lightbox-trigger" data-lightbox-src="{{ $item['img'] }}" data-lightbox-alt="{{ $item['title'] }}">
                        <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" loading="lazy">
                        <h3 class="s-amenities__card-caption font-body fs-caption text-white text-uppercase">
                            {{ $item['title'] }}
                        </h3>
                    </article>
                @endforeach
            </div>
        </div>

        <button type="button" class="s-amenities__arrow s-amenities__arrow--next" id="js-amenity-next" aria-label="Tiện ích tiếp theo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M9 18l6-6-6-6"/>
            </svg>
        </button>
    </div>
</section>
