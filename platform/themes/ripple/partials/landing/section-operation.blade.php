@php
    $opTitle = ldp_opt_text('bg_operation_title', 'VẬN HÀNH LƯU TRÚ DÀI NGÀY');
    $opIntroLines = ldp_opt_lines('bg_operation_intro', [
        'Từ năm 2028, dự án được định hướng vận hành theo mô hình lưu trú',
        'dài ngày (14 ngày - 3 tháng), do Blue Ocean Hospitality quản lý vận hành.',
    ]);

    $cfLabel = ldp_opt_text('bg_operation_cf_label', 'DÒNG TIỀN CAM KẾT TRÊN');
    $cfNum = ldp_opt_text('bg_operation_cf_num', '400');
    $cfUnitTop = ldp_opt_text('bg_operation_cf_unit_top', 'TRIỆU');
    $cfUnitBot = ldp_opt_text('bg_operation_cf_unit_bot', 'THÁNG');

    $tenantsTitle = ldp_opt_text('bg_operation_tenants_title', 'TỆP KHÁCH THUÊ');
    $tenantsList = ldp_opt_repeater('bg_operation_tenants_items', [
        ['text' => '1. Khách du lịch quốc tế cao cấp yêu thích sống sinh thái, gần gũi bản địa'],
        ['text' => '2. Cộng đồng expat làm việc tại Phú Quốc'],
        ['text' => '3. Người đã hoặc sắp nghỉ hưu, chủ doanh nghiệp cần nơi nghỉ dài ngày'],
    ]);

    $assetHeading = ldp_opt_text('bg_operation_asset_heading', 'GIẢI PHÁP TÀI SẢN');
    $assetCols = ldp_opt_repeater('bg_operation_asset_cols', [
        [
            'title' => '03 NĂM ĐẦU',
            'content' => 'Tiền thuê được chi trả trước, khấu trừ trực tiếp vào giá trị gói hoàn thiện nội thất.',
        ],
        [
            'title' => '02 NĂM TIẾP THEO',
            'content' => 'Nhận tiền thuê thanh toán định kỳ theo tiến độ hợp đồng.',
        ],
        [
            'title' => 'ĐẶC QUYỀN THANH TOÁN SỚM 95% (BIỆT THỰ)',
            'content' => 'Lựa chọn gói ưu đãi: Tặng gói Full nội thất + Nhận trước 05 năm tiền thuê + 15 đêm nghỉ dưỡng mỗi năm.',
        ],
        [
            'title' => "HATA HOMES ASSET CARE\n3 PHƯƠNG THỨC KHAI THÁC LINH HOẠT",
            'content' => "• Tự do an cư\n• Tự vận hành cho thuê\n• Ủy thác chủ đầu tư khai thác chuyên nghiệp.",
        ],
    ]);
@endphp

<section class="s-operation ldp-section-cream" id="luu-tru-dai-ngay">
    <div class="ldp-container">
        <div class="s-operation__header js-reveal">
            <h2 class="s-operation__title font-body-bold fs-heading-lg text-gradient-heading text-uppercase">
                {{ $opTitle }}
            </h2>
            <p class="s-operation__intro font-body fs-body-lg text-dark">
                @foreach($opIntroLines as $idx => $line)
                    @if($idx > 0)<br class="d-desktop-br">@endif
                    {{ $line }}
                @endforeach
            </p>
        </div>

        {{-- Cashflow 400 TRIỆU / THÁNG + Tệp Khách Thuê --}}
        <div class="s-operation__highlight js-reveal">
            <div class="s-operation__cashflow">
                <div class="s-operation__cashflow-label font-display text-gradient-number text-uppercase">
                    {{ $cfLabel }}
                </div>
                <div class="s-operation__cashflow-val">
                    <span class="s-operation__cashflow-num font-display text-gradient-number">{{ $cfNum }}</span>
                    <span class="s-operation__cashflow-unit">
                        <span class="s-operation__cashflow-unit-top font-display text-gradient-number text-uppercase">{{ $cfUnitTop }}</span>
                        <span class="s-operation__cashflow-line" aria-hidden="true"></span>
                        <span class="s-operation__cashflow-unit-bottom font-display text-gradient-number text-uppercase">{{ $cfUnitBot }}</span>
                    </span>
                </div>
            </div>

            <div class="s-operation__tenants">
                <h3 class="s-operation__tenants-title font-body-bold fs-body-lg text-dark text-uppercase">
                    {{ $tenantsTitle }}
                </h3>
                <ol class="s-operation__tenants-list font-body fs-body-lg text-dark">
                    @foreach($tenantsList as $tItem)
                        <li>{{ $tItem['text'] ?? '' }}</li>
                    @endforeach
                </ol>
            </div>
        </div>

        {{-- Warm Sand Card: GIẢI PHÁP TÀI SẢN --}}
        <div class="s-operation__asset-card js-reveal">
            <h3 class="s-operation__asset-heading font-body-bold fs-body-lg text-dark text-uppercase">
                {{ $assetHeading }}
            </h3>

            <div class="s-operation__asset-grid">
                @foreach($assetCols as $col)
                    @php
                        $colTitleLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $col['title'] ?? '') ?: [])));
                        $contentRaw = trim($col['content'] ?? '');
                        $contentLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $contentRaw) ?: [])));
                        $isBulletList = ! empty($contentLines) && str_starts_with($contentLines[0], '•') || (! empty($contentLines) && str_starts_with($contentLines[0], '- '));
                    @endphp
                    <div class="s-operation__asset-col">
                        <h4 class="s-operation__asset-col-title font-body-bold fs-body-lg text-dark text-uppercase">
                            {!! implode('<br>', array_map('e', $colTitleLines)) !!}
                        </h4>
                        @if($isBulletList)
                            <ul class="s-operation__asset-bullets font-body fs-body-lg text-dark">
                                @foreach($contentLines as $line)
                                    <li>{{ ltrim(substr($line, str_starts_with($line, '•') ? strlen('•') : 2)) }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="font-body fs-body-lg text-dark">
                                {{ $contentRaw }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
