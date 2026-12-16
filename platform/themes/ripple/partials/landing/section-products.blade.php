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

    $parseSpecs = static function (string $raw): array {
        $rows = [];
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }
            if (str_contains($trimmed, '|')) {
                [$label, $val] = array_map('trim', explode('|', $trimmed, 2));
                if ($label === '') {
                    continue;
                }
                $rows[] = [
                    'label' => $label,
                    'lines' => $val !== '' ? [$val] : [],
                ];
            } elseif (! empty($rows)) {
                $rows[count($rows) - 1]['lines'][] = $trimmed;
            }
        }

        return $rows;
    };

    $rawItems = ldp_opt_repeater('bg_products_items');
    if (! empty($rawItems)) {
        $productsData = [];
        foreach ($rawItems as $idx => $item) {
            $slug = 'product-' . $idx;
            $specs = $parseSpecs($item['specs'] ?? '');
            if (empty($specs)) {
                $locLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $item['location'] ?? '') ?: [])));
                if (trim($item['floors'] ?? '') !== '') {
                    $specs[] = ['label' => 'Số tầng', 'lines' => [trim($item['floors'])]];
                }
                if (! empty($locLines)) {
                    $specs[] = ['label' => 'Vị trí', 'lines' => $locLines];
                }
                if (trim($item['area'] ?? '') !== '') {
                    $specs[] = ['label' => 'Diện tích', 'lines' => [trim($item['area'])]];
                }
                if (trim($item['units'] ?? '') !== '') {
                    $specs[] = ['label' => 'Số căn', 'lines' => [trim($item['units'])]];
                }
            }
            $resolveImg = static fn (string $val, string $fallback): string => trim($val) !== '' ? ldp_resolve_storage_url(trim($val)) : $fallback;
            $floorplans = array_values(array_filter([
                trim($item['fp1'] ?? '') !== '' ? ldp_resolve_storage_url(trim($item['fp1'])) : null,
                trim($item['fp2'] ?? '') !== '' ? ldp_resolve_storage_url(trim($item['fp2'])) : null,
                trim($item['fp3'] ?? '') !== '' ? ldp_resolve_storage_url(trim($item['fp3'])) : null,
            ]));
            if (empty($floorplans)) {
                $floorplans = [$fpDefault1, $fpDefault2, $fpDefault3];
            }

            $productsData[$slug] = [
                'tab'        => $item['tab'] ?? ('SẢN PHẨM ' . ($idx + 1)),
                'title'      => $item['title'] ?? ($item['tab'] ?? ''),
                'specs'      => $specs,
                'exterior'   => $resolveImg($item['exterior'] ?? '', $extDefault),
                'interior1'  => $resolveImg($item['interior1'] ?? '', $intDefault1),
                'interior2'  => $resolveImg($item['interior2'] ?? '', $intDefault2),
                'floorplans' => $floorplans,
            ];
        }
    } else {
        $productsData = [
            'willow-signature' => [
                'tab' => 'WILLOW VILLA SIGNATURE',
                'title' => 'Biệt thự đơn lập ven suối',
                'specs' => [
                    ['label' => 'Số lượng', 'lines' => ['05 cặp căn']],
                    ['label' => 'Đặc điểm', 'lines' => ['100% ban công sau đón bình minh – ban công trước đón hoàng hôn', 'Vị trí ven suối – tựa núi Bà Tân', 'Thiết kế cho phép đập thông']],
                ],
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'willow-villa' => [
                'tab' => 'WILLOW VILLA',
                'title' => 'Biệt thự ven suối',
                'specs' => [
                    ['label' => 'Số lượng', 'lines' => ['28 căn']],
                    ['label' => 'Số tầng', 'lines' => ['03 tầng']],
                    ['label' => 'Số phòng ngủ', 'lines' => ['03 phòng ngủ']],
                    ['label' => 'Bể bơi', 'lines' => ['01 bể bơi / bể sục']],
                    ['label' => 'Diện tích đất', 'lines' => ['141 – 237 m²']],
                    ['label' => 'Tổng sàn xây dựng', 'lines' => ['198 – 243 m²']],
                    ['label' => 'Khoảng lùi sân vườn trước', 'lines' => ['5.7 m']],
                    ['label' => 'Khoảng lùi sân vườn sau', 'lines' => ['2.3 m']],
                    ['label' => 'Mật độ xây dựng theo thiết kế', 'lines' => ['50%']],
                ],
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'pine-town-villa' => [
                'tab' => 'PINE TOWN VILLA',
                'title' => 'Biệt thự nhà vườn',
                'specs' => [
                    ['label' => 'Số lượng', 'lines' => ['06 căn']],
                    ['label' => 'Số tầng', 'lines' => ['02 tầng']],
                    ['label' => 'Số phòng ngủ', 'lines' => ['03 phòng ngủ']],
                    ['label' => 'Bể bơi', 'lines' => ['01 bể bơi']],
                    ['label' => 'Diện tích đất', 'lines' => ['165 – 260 m²']],
                    ['label' => 'Tổng sàn xây dựng', 'lines' => ['185 m²']],
                    ['label' => 'Khoảng lùi sân vườn trước', 'lines' => ['4 – 7 m']],
                    ['label' => 'Khoảng lùi sân vườn sau', 'lines' => ['3 – 5 m']],
                    ['label' => 'Mật độ xây dựng theo thiết kế', 'lines' => ['48% – 53%']],
                ],
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2],
            ],
            'pine-townhouse' => [
                'tab' => 'PINE TOWNHOUSE',
                'title' => 'Nhà vườn liền kề 7m',
                'specs' => [
                    ['label' => 'Số lượng', 'lines' => ['40 căn']],
                    ['label' => 'Số tầng', 'lines' => ['03 tầng']],
                    ['label' => 'Số phòng ngủ', 'lines' => ['02 phòng ngủ']],
                    ['label' => 'Diện tích đất', 'lines' => ['91 – 144 m²']],
                    ['label' => 'Tổng sàn xây dựng', 'lines' => ['178 m²']],
                    ['label' => 'Khoảng lùi sân vườn trước', 'lines' => ['2.4 – 6 m']],
                    ['label' => 'Khoảng lùi sân vườn sau', 'lines' => ['1 – 3 m']],
                    ['label' => 'Mật độ xây dựng theo thiết kế', 'lines' => ['60%']],
                ],
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'fern-townhouse' => [
                'tab' => 'FERN TOWNHOUSE',
                'title' => 'Nhà vườn liền kề 6m',
                'specs' => [
                    ['label' => 'Số lượng', 'lines' => ['15 căn']],
                    ['label' => 'Số tầng', 'lines' => ['03 tầng']],
                    ['label' => 'Số phòng ngủ', 'lines' => ['02 phòng ngủ']],
                    ['label' => 'Diện tích đất', 'lines' => ['113 – 181 m²']],
                    ['label' => 'Tổng sàn xây dựng', 'lines' => ['173 – 178 m²']],
                    ['label' => 'Khoảng lùi sân vườn trước', 'lines' => ['5 – 6 m']],
                    ['label' => 'Khoảng lùi sân vườn sau', 'lines' => ['2 m']],
                    ['label' => 'Mật độ xây dựng theo thiết kế', 'lines' => ['40%']],
                ],
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2, $fpDefault3],
            ],
            'fern-townhouse-star' => [
                'tab' => 'FERN TOWNHOUSE*',
                'title' => 'Nhà vườn liền kề mặt tiền 6m',
                'specs' => [
                    ['label' => 'Số lượng', 'lines' => ['09 căn']],
                    ['label' => 'Số tầng', 'lines' => ['02 tầng']],
                    ['label' => 'Số phòng ngủ', 'lines' => ['02 phòng ngủ']],
                    ['label' => 'Diện tích đất', 'lines' => ['102 – 130 m²']],
                    ['label' => 'Tổng sàn xây dựng', 'lines' => ['133 m²']],
                    ['label' => 'Khoảng lùi sân vườn trước', 'lines' => ['4 m']],
                    ['label' => 'Khoảng lùi sân vườn sau', 'lines' => ['0.3 m']],
                    ['label' => 'Mật độ xây dựng theo thiết kế', 'lines' => ['66%']],
                ],
                'exterior' => $extDefault,
                'interior1' => $intDefault1,
                'interior2' => $intDefault2,
                'floorplans' => [$fpDefault1, $fpDefault2],
            ],
            'mint-townhouse' => [
                'tab' => 'MINT TOWNHOUSE',
                'title' => 'Nhà vườn liền kề 5m',
                'specs' => [
                    ['label' => 'Số lượng', 'lines' => ['45 căn']],
                    ['label' => 'Số tầng', 'lines' => ['03 tầng']],
                    ['label' => 'Số phòng ngủ', 'lines' => ['03 phòng ngủ']],
                    ['label' => 'Diện tích đất', 'lines' => ['100 m²']],
                    ['label' => 'Tổng sàn xây dựng', 'lines' => ['184 – 187 m²']],
                    ['label' => 'Khoảng lùi sân vườn trước', 'lines' => ['5 m']],
                    ['label' => 'Khoảng lùi sân vườn sau', 'lines' => ['2 m']],
                    ['label' => 'Mật độ xây dựng theo thiết kế', 'lines' => ['64%']],
                ],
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

                <div class="s-products__specs" id="js-product-specs">
                    @foreach($defaultProduct['specs'] as $spec)
                        @php $isMulti = count($spec['lines']) > 1; @endphp
                        <div class="s-products__spec-row {{ $isMulti ? 's-products__spec-row--top' : '' }}">
                            <div class="font-body-bold fs-caption text-dark">{{ $spec['label'] }}</div>
                            <div class="s-products__spec-val font-body-bold fs-caption text-dark">
                                @foreach($spec['lines'] as $line)
                                    <div>{{ $line }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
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
                        @foreach($defaultProduct['floorplans'] as $idx => $fpSrc)
                            <button type="button" class="s-products__fp-dot {{ $idx === 0 ? 'is-active' : '' }}" data-fp-dot="{{ $idx }}" aria-label="Tầng {{ $idx + 1 }}"></button>
                        @endforeach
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
