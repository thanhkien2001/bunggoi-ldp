@php
    $livingMedia = ldp_opt_responsive_media(
        'bg_living_bg',
        'bg_living_bg_mobile',
        'themes/ripple/images/living-balcony.webp',
        'themes/ripple/images/living-balcony-mobile.webp'
    );
    $livingTitle1 = ldp_opt_text('bg_living_title_1', 'KHÔNG GIAN SỐNG');
    $livingTitle2 = ldp_opt_text('bg_living_title_2', 'GẮN KẾT THIÊN NHIÊN');
    $livingDesc = ldp_opt_text('bg_living_desc', 'Lấy cảm hứng từ triết lý Biophilic Design, mỗi không gian tại Búng Gội Verdura Estate đều đón trọn ánh sáng tự nhiên, mở tầm nhìn ra cảnh quan và đưa khoảng xanh vào đời sống thường ngày. Bố trí tiện nghi, dễ sử dụng, để gia chủ và du khách thảnh thơi nghỉ ngơi, làm việc và tận hưởng nhịp sống riêng giữa thiên nhiên Phú Quốc.');
    $pkgTitle = ldp_opt_text('bg_living_pkg_title', '3 GÓI BÀN GIAO');

    $packages = ldp_opt_repeater('bg_living_packages', [
        [
            'title' => 'Xây thô hoàn thiện mặt ngoài',
            'description' => 'Cửa nhôm Xingfa kính cường lực, sân vườn lát đá granit, hàng rào cây…',
        ],
        [
            'title' => 'Gói bàn giao nội thất cơ bản',
            'description' => 'Sơn, trần, sàn, ốp lát, điện chiếu sáng hoàn thiện; chờ sẵn điều hòa.',
        ],
        [
            'title' => 'Gói bàn giao full nội thất vận hành',
            'description' => 'Nội thất gỗ An Cường, bếp Teka/Malloca, tivi – tủ lạnh LG, điều hòa, thiết bị vệ sinh Toto/Inax, rèm, tranh và gói setup đón khách thuê (hoặc tương đương).',
        ],
    ]);

    $bentoBedroom = ldp_opt_media('bg_living_bento_top', 'themes/ripple/images/bento-bedroom.webp');
    $bentoLiving = ldp_opt_media('bg_living_bento_sub1', 'themes/ripple/images/bento-living.webp');
    $bentoKitchen = ldp_opt_media('bg_living_bento_sub2', 'themes/ripple/images/bento-kitchen.webp');
    $bentoDoorway = ldp_opt_media('bg_living_bento_tall', 'themes/ripple/images/bento-doorway.webp');
@endphp

<section class="s-living ldp-section-cream" id="khong-gian-song">
    {{-- Part A: Biophilic Living Hero (Blended Stream & Balcony Cutout) --}}
    <div class="s-living__hero">
        <div class="s-living__hero-bg" aria-hidden="true">
            @include('theme.ripple::partials.landing.responsive-picture', [
                'desktop' => $livingMedia['desktop'],
                'mobile'  => $livingMedia['mobile'],
                'alt'     => 'Không gian sống gắn kết thiên nhiên tại Búng Gội Verdura Estate',
                'attrs'   => 'loading="lazy"',
            ])
        </div>

        <div class="ldp-container">
            <div class="s-living__hero-content js-reveal">
                <h2 class="s-living__title font-body-bold fs-heading-lg text-uppercase">
                    <span class="text-gradient-heading">{{ $livingTitle1 }}</span>
                    <span class="text-gradient-heading">{{ $livingTitle2 }}</span>
                </h2>
                <p class="s-living__desc font-body fs-body-lg text-dark">
                    {{ $livingDesc }}
                </p>
            </div>
        </div>
    </div>

    {{-- Part B: 3 Gói Bàn Giao + Asymmetric Bento Photo Grid --}}
    <div class="s-living__packages">
        <div class="ldp-container">
            <h2 class="s-living__pkg-title font-body-bold fs-heading-lg text-gradient-heading text-center text-uppercase js-reveal">
                {{ $pkgTitle }}
            </h2>

            <div class="s-living__pkg-grid js-reveal">
                @foreach($packages as $pkg)
                    <div class="s-living__pkg-col">
                        <h3 class="s-living__pkg-heading font-body-bold fs-body-lg text-dark">
                            {{ rtrim($pkg['title'] ?? '', ':') }}<span class="font-body">:</span>
                        </h3>
                        <p class="font-body fs-body-lg text-dark">
                            {{ $pkg['description'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="s-living__bento js-reveal">
                <div class="s-living__bento-left">
                    <div
                        class="s-living__bento-item s-living__bento-item--top js-lightbox-trigger"
                        data-lightbox-src="{{ $bentoBedroom }}"
                        data-lightbox-alt="Phòng ngủ Master"
                    >
                        <img src="{{ $bentoBedroom }}" alt="Phòng ngủ Master ấm cúng" loading="lazy">
                    </div>

                    <div class="s-living__bento-bottom">
                        <div
                            class="s-living__bento-item s-living__bento-item--sub js-lightbox-trigger"
                            data-lightbox-src="{{ $bentoLiving }}"
                            data-lightbox-alt="Phòng khách liên thông"
                        >
                            <img src="{{ $bentoLiving }}" alt="Phòng khách hiện đại" loading="lazy">
                        </div>
                        <div
                            class="s-living__bento-item s-living__bento-item--sub js-lightbox-trigger"
                            data-lightbox-src="{{ $bentoKitchen }}"
                            data-lightbox-alt="Không gian bếp mở"
                        >
                            <img src="{{ $bentoKitchen }}" alt="Không gian bếp đảo tiện nghi" loading="lazy">
                        </div>
                    </div>
                </div>

                <div
                    class="s-living__bento-item s-living__bento-item--tall js-lightbox-trigger"
                    data-lightbox-src="{{ $bentoDoorway }}"
                    data-lightbox-alt="Khoảng hiên xanh đón nắng"
                >
                    <img src="{{ $bentoDoorway }}" alt="Không gian hiên cửa gỗ mở ra vườn xanh" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
