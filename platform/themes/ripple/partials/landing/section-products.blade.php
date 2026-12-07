@php
    $extImg = asset('themes/ripple/images/product-exterior-1.webp');
    $intImg1 = asset('themes/ripple/images/product-interior-2.webp');
    $intImg2 = asset('themes/ripple/images/product-interior-1.webp');
    $fp1 = asset('themes/ripple/images/product-floorplan-t1.webp');
    $fp2 = asset('themes/ripple/images/product-floorplan-t2.webp');
    $fp3 = asset('themes/ripple/images/product-floorplan-t3.webp');

    $productsData = [
        'willow-signature' => [
            'tab' => 'WILLOW VILLA SIGNATURE',
            'title' => 'BIỆT THỰ ĐƠN LẬP VEN SUỐI',
            'floors' => '3 tầng',
            'location' => ['Tựa núi Bà Tân', 'Ban công sau đón bình minh', 'Ban công trước đón hoàng hôn'],
            'area' => '172 - 184m²',
            'units' => '5 cặp',
            'exterior' => $extImg,
            'interior1' => $intImg1,
            'interior2' => $intImg2,
            'floorplans' => [$fp1, $fp2, $fp3],
        ],
        'willow-villa' => [
            'tab' => 'WILLOW VILLA',
            'title' => 'BIỆT THỰ VEN SUỐI WILLOW VILLA',
            'floors' => '3 tầng',
            'location' => ['Liền kề dòng suối tự nhiên', 'Sân vườn rộng thoáng 3 mặt', 'Tầm nhìn cảnh quan thung lũng'],
            'area' => '172 - 180m²',
            'units' => '12 căn',
            'exterior' => $extImg,
            'interior1' => $intImg1,
            'interior2' => $intImg2,
            'floorplans' => [$fp1, $fp2, $fp3],
        ],
        'pine-town-villa' => [
            'tab' => 'PINE TOWN VILLA',
            'title' => 'BIỆT THỰ PHỐ VƯỜN PINE TOWN',
            'floors' => '3 tầng',
            'location' => ['Trục cảnh quan trung tâm', 'Kết nối nhanh Clubhouse & hồ bơi', 'Khoảng lùi trước sau thông thoáng'],
            'area' => '140 - 172m²',
            'units' => '12 căn',
            'exterior' => $extImg,
            'interior1' => $intImg1,
            'interior2' => $intImg2,
            'floorplans' => [$fp1, $fp2, $fp3],
        ],
        'fern-townhouse-1' => [
            'tab' => 'FERN TOWNHOUSE',
            'title' => 'NHÀ VƯỜN LIỀN KỀ FERN TOWNHOUSE',
            'floors' => '3 tầng',
            'location' => ['Nội khu yên tĩnh gần công viên', 'Sân vườn riêng đón nắng gió tự nhiên'],
            'area' => '91 - 110m²',
            'units' => '38 căn',
            'exterior' => $extImg,
            'interior1' => $intImg1,
            'interior2' => $intImg2,
            'floorplans' => [$fp1, $fp2, $fp3],
        ],
        'fern-townhouse-star' => [
            'tab' => 'FERN TOWNHOUSE*',
            'title' => 'NHÀ VƯỜN GÓC FERN TOWNHOUSE*',
            'floors' => '3 tầng',
            'location' => ['Vị trí góc 2 mặt thoáng', 'Tối ưu ánh sáng và mảng xanh sân vườn'],
            'area' => '110 - 120m²',
            'units' => '16 căn',
            'exterior' => $extImg,
            'interior1' => $intImg1,
            'interior2' => $intImg2,
            'floorplans' => [$fp1, $fp2, $fp3],
        ],
        'fern-townhouse-2' => [
            'tab' => 'FERN TOWNHOUSE',
            'title' => 'NHÀ VƯỜN LIỀN KỀ FERN GARDEN',
            'floors' => '3 tầng',
            'location' => ['Trục đường nội khu kết nối tiện ích', 'Phù hợp an cư và cho thuê dài ngày'],
            'area' => '95 - 115m²',
            'units' => '32 căn',
            'exterior' => $extImg,
            'interior1' => $intImg1,
            'interior2' => $intImg2,
            'floorplans' => [$fp1, $fp2, $fp3],
        ],
        'mint-townhouse' => [
            'tab' => 'MINT TOWNHOUSE',
            'title' => 'NHÀ VƯỜN LIỀN KỀ MINT TOWNHOUSE',
            'floors' => '3 tầng',
            'location' => ['Liền kề trục thương mại & cổng vào', 'Thuận tiện kết nối đường Búng Gội'],
            'area' => '91 - 108m²',
            'units' => '30 căn',
            'exterior' => $extImg,
            'interior1' => $intImg1,
            'interior2' => $intImg2,
            'floorplans' => [$fp1, $fp2, $fp3],
        ],
    ];

    $defaultProduct = $productsData['willow-signature'];
@endphp

<section class="s-products ldp-section-cream" id="san-pham" data-products='@json($productsData)'>
    <div class="ldp-container">
        {{-- Section Header --}}
        <header class="s-products__header text-center js-reveal">
            <h2 class="s-products__title font-body-bold fs-heading-lg text-uppercase">
                <span class="text-gradient-heading">6 DÒNG SẢN PHẨM</span>
                <span class="text-gradient-heading">1 NHỊP SỐNG GIAO HOÀ VỚI THIÊN NHIÊN</span>
            </h2>
            <p class="s-products__desc font-body fs-body-lg text-dark">
                6 dòng sản phẩm nhà vườn và biệt thự cho những nhu cầu sống và nghỉ dưỡng khác nhau. Thiết kế sân vườn, ban công rộng cùng khoảng lùi trước – sau hợp lý giúp đưa trọn ánh sáng tự nhiên, gió trời và mảng xanh vào từng không gian, nhưng vẫn đảm bảo sự riêng tư tuyệt đối cho gia chủ.
            </p>
        </header>

        {{-- 2-Row Product Tabs --}}
        <div class="s-products__tabs js-reveal" role="tablist" aria-label="Các dòng sản phẩm">
            <div class="s-products__tabs-row">
                <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase is-active" role="tab" aria-selected="true" data-product-key="willow-signature">WILLOW VILLA SIGNATURE</button>
                <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase" role="tab" aria-selected="false" data-product-key="willow-villa">WILLOW VILLA</button>
                <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase" role="tab" aria-selected="false" data-product-key="pine-town-villa">PINE TOWN VILLA</button>
            </div>
            <div class="s-products__tabs-row">
                <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase" role="tab" aria-selected="false" data-product-key="fern-townhouse-1">FERN TOWNHOUSE</button>
                <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase" role="tab" aria-selected="false" data-product-key="fern-townhouse-star">FERN TOWNHOUSE*</button>
                <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase" role="tab" aria-selected="false" data-product-key="fern-townhouse-2">FERN TOWNHOUSE</button>
                <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase" role="tab" aria-selected="false" data-product-key="mint-townhouse">MINT TOWNHOUSE</button>
            </div>
        </div>

        {{-- Product Showcase Grid --}}
        <div class="s-products__showcase js-reveal" id="js-product-showcase">
            {{-- Left Column: Title, Specs & Large 3D Floor Plan Carousel --}}
            <div class="s-products__left">
                <h3 class="s-products__name font-body-bold fs-body-lg text-gradient-heading text-uppercase" id="js-product-title">
                    {{ $defaultProduct['title'] }}
                </h3>

                <div class="s-products__specs">
                    <div class="s-products__spec-row">
                        <div class="font-body-bold fs-caption text-dark">Số tầng</div>
                        <div class="s-products__spec-val font-body-bold fs-caption text-dark" id="js-product-floors">{{ $defaultProduct['floors'] }}</div>
                    </div>
                    <div class="s-products__spec-row s-products__spec-row--top">
                        <div class="font-body-bold fs-caption text-dark">Vị trí</div>
                        <div class="s-products__spec-val font-body-bold fs-caption text-dark" id="js-product-location">
                            @foreach($defaultProduct['location'] as $line)
                                <div>{{ $line }}</div>
                            @endforeach
                        </div>
                    </div>
                    <div class="s-products__spec-row">
                        <div class="font-body-bold fs-caption text-dark">Diện tích</div>
                        <div class="s-products__spec-val font-body-bold fs-caption text-dark" id="js-product-area">{{ $defaultProduct['area'] }}</div>
                    </div>
                    <div class="s-products__spec-row">
                        <div class="font-body-bold fs-caption text-dark">Số căn</div>
                        <div class="s-products__spec-val font-body-bold fs-caption text-dark" id="js-product-units">{{ $defaultProduct['units'] }}</div>
                    </div>
                </div>

                {{-- 3D Isometric Floor Plan Carousel (Large 438x395 stage + Crisp Tall Chevrons) --}}
                <div class="s-products__floorplan" id="js-floorplan-carousel">
                    <button type="button" class="s-products__fp-arrow s-products__fp-arrow--prev" id="js-fp-prev" aria-label="Mặt bằng tầng trước">
                        <svg viewBox="0 0 22 38" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 2L3 19L19 36"/>
                        </svg>
                    </button>

                    <div class="s-products__fp-stage" id="js-fp-stage">
                        @foreach($defaultProduct['floorplans'] as $idx => $fpSrc)
                            <div class="s-products__fp-slide {{ $idx === 0 ? 'is-active' : '' }}" data-fp-index="{{ $idx }}">
                                <img
                                    src="{{ $fpSrc }}"
                                    alt="Mặt bằng tầng {{ $idx + 1 }} - {{ $defaultProduct['title'] }}"
                                    class="js-lightbox-trigger"
                                    data-lightbox-src="{{ $fpSrc }}"
                                    data-lightbox-alt="Mặt bằng tầng {{ $idx + 1 }}"
                                    loading="lazy"
                                >
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="s-products__fp-arrow s-products__fp-arrow--next" id="js-fp-next" aria-label="Mặt bằng tầng tiếp theo">
                        <svg viewBox="0 0 22 38" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 2L19 19L3 36"/>
                        </svg>
                    </button>

                    <div class="s-products__fp-dots" id="js-fp-dots" aria-label="Chọn tầng">
                        <button type="button" class="s-products__fp-dot is-active" data-fp-dot="0" aria-label="Tầng 1"></button>
                        <button type="button" class="s-products__fp-dot" data-fp-dot="1" aria-label="Tầng 2"></button>
                        <button type="button" class="s-products__fp-dot" data-fp-dot="2" aria-label="Tầng 3"></button>
                    </div>
                </div>
            </div>

            {{-- Right Column: Exterior + 2 Interior Photos --}}
            <div class="s-products__gallery">
                <div class="s-products__gallery-main">
                    <img
                        id="js-product-ext"
                        src="{{ $defaultProduct['exterior'] }}"
                        alt="Phối cảnh ngoại thất {{ $defaultProduct['title'] }}"
                        class="js-lightbox-trigger"
                        data-lightbox-src="{{ $defaultProduct['exterior'] }}"
                        loading="lazy"
                    >
                </div>
                <div class="s-products__gallery-sub">
                    <div class="s-products__gallery-thumb">
                        <img
                            id="js-product-int1"
                            src="{{ $defaultProduct['interior1'] }}"
                            alt="Nội thất phòng khách Classic Japandi"
                            class="js-lightbox-trigger"
                            data-lightbox-src="{{ $defaultProduct['interior1'] }}"
                            loading="lazy"
                        >
                    </div>
                    <div class="s-products__gallery-thumb">
                        <img
                            id="js-product-int2"
                            src="{{ $defaultProduct['interior2'] }}"
                            alt="Nội thất phòng bếp Classic Japandi"
                            class="js-lightbox-trigger"
                            data-lightbox-src="{{ $defaultProduct['interior2'] }}"
                            loading="lazy"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
