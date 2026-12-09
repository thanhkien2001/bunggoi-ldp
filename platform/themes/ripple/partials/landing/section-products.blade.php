@php
    use Botble\Media\Facades\RvMedia;

    $extDefault = asset('themes/ripple/images/product-exterior-1.webp');
    $intDefault1 = asset('themes/ripple/images/product-interior-2.webp');
    $intDefault2 = asset('themes/ripple/images/product-interior-1.webp');
    $fpDefault1 = asset('themes/ripple/images/product-floorplan-t1.webp');
    $fpDefault2 = asset('themes/ripple/images/product-floorplan-t2.webp');
    $fpDefault3 = asset('themes/ripple/images/product-floorplan-t3.webp');

    $productsTitle1 = ldp_opt_text('bg_products_title_1', '6 DÒNG SẢN PHẨM');
    $productsTitle2 = ldp_opt_text('bg_products_title_2', '1 NHỊP SỐNG GIAO HOÀ VỚI THIÊN NHIÊN');
    $productsDesc = ldp_opt_text(
        'bg_products_desc',
        '6 dòng sản phẩm nhà vườn và biệt thự cho những nhu cầu sống và nghỉ dưỡng khác nhau. Thiết kế sân vườn, ban công rộng cùng khoảng lùi trước – sau hợp lý giúp đưa trọn ánh sáng tự nhiên, gió trời và mảng xanh vào từng không gian, nhưng vẫn đảm bảo sự riêng tư tuyệt đối cho gia chủ.'
    );
    $row1Count = max(1, (int) ldp_opt_text('bg_products_row1_count', '3'));

    $rawItems = ldp_opt_repeater('bg_products_items');
    if (! empty($rawItems)) {
        $productsData = [];
        foreach ($rawItems as $idx => $item) {
            $slug = 'product-' . $idx;
            $locLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $item['location'] ?? '') ?: [])));
            $resolveImg = static fn (string $val, string $fallback): string => trim($val) !== '' ? ldp_resolve_storage_url(trim($val)) : $fallback;
            $productsData[$slug] = [
                'tab'        => $item['tab'] ?? ('SẢN PHẨM ' . ($idx + 1)),
                'title'      => $item['title'] ?? ($item['tab'] ?? ''),
                'floors'     => $item['floors'] ?? '3 tầng',
                'location'   => $locLines,
                'area'       => $item['area'] ?? '',
                'units'      => $item['units'] ?? '',
                'exterior'   => $resolveImg($item['exterior'] ?? '', $extDefault),
                'interior1'  => $resolveImg($item['interior1'] ?? '', $intDefault1),
                'interior2'  => $resolveImg($item['interior2'] ?? '', $intDefault2),
                'floorplans' => [
                    $resolveImg($item['fp1'] ?? '', $fpDefault1),
                    $resolveImg($item['fp2'] ?? '', $fpDefault2),
                    $resolveImg($item['fp3'] ?? '', $fpDefault3),
                ],
            ];
        }
    } else {
        $productsData = [
            'willow-signature' => [
                'tab' => 'WILLOW VILLA SIGNATURE',
                'title' => 'BIỆT THỰ ĐƠN LẬP VEN SUỐI',
                'floors' => '3 tầng',
                'location' => ['Tựa núi Bà Tân', 'Ban công sau đón bình minh', 'Ban công trước đón hoàng hôn'],
                'area' => '172 - 184m²',
                'units' => '5 cặp',
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'willow-villa' => [
                'tab' => 'WILLOW VILLA',
                'title' => 'BIỆT THỰ VEN SUỐI WILLOW VILLA',
                'floors' => '3 tầng',
                'location' => ['Liền kề dòng suối tự nhiên', 'Sân vườn rộng thoáng 3 mặt', 'Tầm nhìn cảnh quan thung lũng'],
                'area' => '172 - 180m²',
                'units' => '12 căn',
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'pine-town-villa' => [
                'tab' => 'PINE TOWN VILLA',
                'title' => 'BIỆT THỰ PHỐ VƯỜN PINE TOWN',
                'floors' => '3 tầng',
                'location' => ['Trục cảnh quan trung tâm', 'Kết nối nhanh Clubhouse & hồ bơi', 'Khoảng lùi trước sau thông thoáng'],
                'area' => '140 - 172m²',
                'units' => '12 căn',
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'fern-townhouse-1' => [
                'tab' => 'FERN TOWNHOUSE',
                'title' => 'NHÀ VƯỜN LIỀN KỀ FERN TOWNHOUSE',
                'floors' => '3 tầng',
                'location' => ['Nội khu yên tĩnh gần công viên', 'Sân vườn riêng đón nắng gió tự nhiên'],
                'area' => '91 - 110m²',
                'units' => '38 căn',
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'fern-townhouse-star' => [
                'tab' => 'FERN TOWNHOUSE*',
                'title' => 'NHÀ VƯỜN GÓC FERN TOWNHOUSE*',
                'floors' => '3 tầng',
                'location' => ['Vị trí góc 2 mặt thoáng', 'Tối ưu ánh sáng và mảng xanh sân vườn'],
                'area' => '110 - 120m²',
                'units' => '16 căn',
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'fern-townhouse-2' => [
                'tab' => 'FERN TOWNHOUSE',
                'title' => 'NHÀ VƯỜN LIỀN KỀ FERN GARDEN',
                'floors' => '3 tầng',
                'location' => ['Trục đường nội khu kết nối tiện ích', 'Phù hợp an cư và cho thuê dài ngày'],
                'area' => '95 - 115m²',
                'units' => '32 căn',
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'mint-townhouse' => [
                'tab' => 'MINT TOWNHOUSE',
                'title' => 'NHÀ VƯỜN LIỀN KỀ MINT TOWNHOUSE',
                'floors' => '3 tầng',
                'location' => ['Liền kề trục thương mại & cổng vào', 'Thuận tiện kết nối đường Búng Gội'],
                'area' => '91 - 108m²',
                'units' => '30 căn',
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
        ];
    }

    $productKeys = array_keys($productsData);
    $row1Keys = array_slice($productKeys, 0, $row1Count);
    $row2Keys = array_slice($productKeys, $row1Count);
    $defaultProduct = reset($productsData);
@endphp

<section class="s-products ldp-section-cream" id="san-pham" data-products='@json($productsData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)'>
    <div class="ldp-container">
        {{-- Section Header --}}
        <header class="s-products__header text-center js-reveal">
            <h2 class="s-products__title font-body-bold fs-heading-lg text-uppercase">
                <span class="text-gradient-heading">{{ $productsTitle1 }}</span>
                <span class="text-gradient-heading">{{ $productsTitle2 }}</span>
            </h2>
            <p class="s-products__desc font-body fs-body-lg text-dark">
                {{ $productsDesc }}
            </p>
        </header>

        {{-- 2-Row Product Tabs --}}
        <div class="s-products__tabs js-reveal" role="tablist" aria-label="Các dòng sản phẩm">
            <div class="s-products__tabs-row">
                @foreach($row1Keys as $idx => $key)
                    <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase {{ $idx === 0 ? 'is-active' : '' }}" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" data-product-key="{{ $key }}">{{ $productsData[$key]['tab'] }}</button>
                @endforeach
            </div>
            @if(! empty($row2Keys))
                <div class="s-products__tabs-row">
                    @foreach($row2Keys as $key)
                        <button type="button" class="s-products__tab font-body-bold fs-caption text-uppercase" role="tab" aria-selected="false" data-product-key="{{ $key }}">{{ $productsData[$key]['tab'] }}</button>
                    @endforeach
                </div>
            @endif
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

                {{-- 3D Isometric Floor Plan Carousel --}}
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
