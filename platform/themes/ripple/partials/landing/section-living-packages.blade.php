@php
    $livingBg = theme_option('bg_living_bg')
        ? RvMedia::getImageUrl(theme_option('bg_living_bg'))
        : asset('themes/ripple/images/living-balcony.webp');
    $bentoBedroom = asset('themes/ripple/images/bento-bedroom.webp');
    $bentoLiving = asset('themes/ripple/images/bento-living.webp');
    $bentoKitchen = asset('themes/ripple/images/bento-kitchen.webp');
    $bentoDoorway = asset('themes/ripple/images/bento-doorway.webp');
@endphp

<section class="s-living ldp-section-cream" id="khong-gian-song">
    {{-- Part A: Biophilic Living Hero (Blended Stream & Balcony Cutout) --}}
    <div class="s-living__hero">
        <div class="s-living__hero-bg" aria-hidden="true">
            <img src="{{ $livingBg }}" alt="Không gian sống gắn kết thiên nhiên tại Búng Gội Verdura Estate" loading="lazy">
        </div>

        <div class="ldp-container">
            <div class="s-living__hero-content js-reveal">
                <h2 class="s-living__title font-body-bold fs-heading-lg text-uppercase">
                    <span class="text-gradient-heading">KHÔNG GIAN SỐNG</span>
                    <span class="text-gradient-heading">GẮN KẾT THIÊN NHIÊN</span>
                </h2>
                <p class="s-living__desc font-body fs-body-lg text-dark">
                    Lấy cảm hứng từ triết lý Biophilic Design, mỗi không gian tại Búng Gội Verdura Estate đều đón trọn ánh sáng tự nhiên, mở tầm nhìn ra cảnh quan và đưa khoảng xanh vào đời sống thường ngày. Bố trí tiện nghi, dễ sử dụng, để gia chủ và du khách thảnh thơi nghỉ ngơi, làm việc và tận hưởng nhịp sống riêng giữa thiên nhiên Phú Quốc.
                </p>
            </div>
        </div>
    </div>

    {{-- Part B: 3 Gói Bàn Giao + Asymmetric Bento Photo Grid --}}
    <div class="s-living__packages">
        <div class="ldp-container">
            <h2 class="s-living__pkg-title font-body-bold fs-heading-lg text-gradient-heading text-center text-uppercase js-reveal">
                3 GÓI BÀN GIAO
            </h2>

            <div class="s-living__pkg-grid js-reveal">
                <div class="s-living__pkg-col">
                    <h3 class="s-living__pkg-heading font-body-bold fs-body-lg text-dark">
                        Xây thô hoàn thiện mặt ngoài<span class="font-body">:</span>
                    </h3>
                    <p class="font-body fs-body-lg text-dark">
                        Cửa nhôm Xingfa kính cường lực, sân vườn lát đá granit, hàng rào cây…
                    </p>
                </div>

                <div class="s-living__pkg-col">
                    <h3 class="s-living__pkg-heading font-body-bold fs-body-lg text-dark">
                        Gói bàn giao nội thất cơ bản<span class="font-body">:</span>
                    </h3>
                    <p class="font-body fs-body-lg text-dark">
                        Sơn, trần, sàn, ốp lát, điện chiếu sáng hoàn thiện; chờ sẵn điều hòa.
                    </p>
                </div>

                <div class="s-living__pkg-col">
                    <h3 class="s-living__pkg-heading font-body-bold fs-body-lg text-dark">
                        Gói bàn giao full nội thất vận hành<span class="font-body">:</span>
                    </h3>
                    <p class="font-body fs-body-lg text-dark">
                        Nội thất gỗ An Cường, bếp Teka/Malloca, tivi – tủ lạnh LG, điều hòa, thiết bị vệ sinh Toto/Inax, rèm, tranh và gói setup đón khách thuê (hoặc tương đương).
                    </p>
                </div>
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
