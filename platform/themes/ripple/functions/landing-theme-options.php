<?php

use Botble\Media\Facades\RvMedia;

if (! function_exists('ldp_opt_text')) {
    /**
     * Read trimmed string Theme Option with safe default fallback.
     */
    function ldp_opt_text(string $key, string $default = ''): string
    {
        $val = theme_option($key);

        if (is_string($val)) {
            $trimmed = trim($val);

            return $trimmed !== '' ? $trimmed : $default;
        }

        return $default;
    }
}

if (! function_exists('ldp_opt_lines')) {
    /**
     * Split a multiline Theme Option into non-empty trimmed lines.
     *
     * @return array<int, string>
     */
    function ldp_opt_lines(string $key, array $default = []): array
    {
        $raw = theme_option($key);
        if (! is_string($raw) || trim($raw) === '') {
            return $default;
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $lines = array_values(array_filter(array_map('trim', $lines), static fn (string $line): bool => $line !== ''));

        return ! empty($lines) ? $lines : $default;
    }
}

if (! function_exists('ldp_resolve_storage_url')) {
    /**
     * Resolve a Theme Option media/file value against the current request origin when stored locally.
     */
    function ldp_resolve_storage_url(string $rawPath): string
    {
        $path = trim($rawPath);
        if ($path === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $path)) {
            $parsed = parse_url($path);
            $host = strtolower($parsed['host'] ?? '');
            $reqHost = strtolower(request()->getHost() ?: '');
            if (
                ! RvMedia::isUsingCloud()
                && in_array($host, ['127.0.0.1', 'localhost', $reqHost], true)
                && isset($parsed['path'])
                && str_starts_with($parsed['path'], '/storage/')
            ) {
                return asset(ltrim($parsed['path'], '/'));
            }

            return $path;
        }

        if (! RvMedia::isUsingCloud()) {
            return asset('storage/' . ltrim($path, '/'));
        }

        return RvMedia::url($path);
    }
}

if (! function_exists('ldp_opt_media')) {
    /**
     * Resolve a media Theme Option URL, falling back to a theme asset path.
     */
    function ldp_opt_media(string $key, string $fallbackAsset = ''): string
    {
        $val = theme_option($key);
        if (is_string($val) && trim($val) !== '') {
            return ldp_resolve_storage_url($val);
        }

        return $fallbackAsset !== '' ? asset($fallbackAsset) : '';
    }
}

if (! function_exists('ldp_opt_responsive_media')) {
    /**
     * Resolve desktop & optional mobile image URLs for responsive <picture> or CSS backgrounds.
     *
     * @return array{desktop: string, mobile: string}
     */
    function ldp_opt_responsive_media(
        string $desktopKey,
        string $mobileKey,
        string $fallbackDesktop = '',
        string $fallbackMobile = ''
    ): array {
        $desktop = ldp_opt_media($desktopKey, $fallbackDesktop);
        $mobileRaw = theme_option($mobileKey);
        $mobile = '';

        if (is_string($mobileRaw) && trim($mobileRaw) !== '') {
            $mobile = ldp_resolve_storage_url($mobileRaw);
        } elseif ($fallbackMobile !== '') {
            $mobile = asset($fallbackMobile);
        }

        return [
            'desktop' => $desktop,
            'mobile'  => $mobile,
        ];
    }
}

if (! function_exists('ldp_opt_repeater')) {
    /**
     * Decode Botble repeater JSON into an indexed list of associative arrays.
     *
     * @return array<int, array<string, string>>
     */
    function ldp_opt_repeater(string $key, array $default = []): array
    {
        $raw = theme_option($key);
        if (! is_string($raw) || trim($raw) === '') {
            return $default;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded) || empty($decoded)) {
            return $default;
        }

        $items = [];
        foreach ($decoded as $row) {
            if (! is_array($row)) {
                continue;
            }
            $mapped = [];
            $hasContent = false;
            foreach ($row as $col) {
                if (is_array($col) && isset($col['key'])) {
                    $v = is_string($col['value'] ?? null) ? trim($col['value']) : (string) ($col['value'] ?? '');
                    $mapped[$col['key']] = $v;
                    if ($v !== '') {
                        $hasContent = true;
                    }
                }
            }
            if ($hasContent) {
                $items[] = $mapped;
            }
        }

        return ! empty($items) ? $items : $default;
    }
}

// ─── Modular Landing Page Theme Options Registration ─────────────────────────
// Divided cleanly into per-section tabs instead of one monolithic section.

(function (): void {
    $textField = static fn (string $id, string $label, string $placeholder = '', string $helper = ''): array => array_filter([
        'id'         => $id,
        'type'       => 'text',
        'label'      => $label,
        'helper'     => $helper ?: null,
        'attributes' => [
            'name'    => $id,
            'value'   => null,
            'options' => array_filter([
                'class'       => 'form-control',
                'placeholder' => $placeholder ?: null,
            ]),
        ],
    ], static fn ($v) => $v !== null);

    $textareaField = static fn (string $id, string $label, string $placeholder = '', int $rows = 3, string $helper = ''): array => array_filter([
        'id'         => $id,
        'type'       => 'textarea',
        'label'      => $label,
        'helper'     => $helper ?: null,
        'attributes' => [
            'name'    => $id,
            'value'   => null,
            'options' => array_filter([
                'class'       => 'form-control',
                'rows'        => $rows,
                'placeholder' => $placeholder ?: null,
            ]),
        ],
    ], static fn ($v) => $v !== null);

    $mediaField = static fn (string $id, string $label, string $helper = ''): array => array_filter([
        'id'         => $id,
        'type'       => 'mediaImage',
        'label'      => $label,
        'helper'     => $helper ?: null,
        'attributes' => [
            'name'  => $id,
            'value' => null,
        ],
    ], static fn ($v) => $v !== null);

    $fileField = static fn (string $id, string $label, string $helper = ''): array => array_filter([
        'id'         => $id,
        'type'       => 'mediaFile',
        'label'      => $label,
        'helper'     => $helper ?: null,
        'attributes' => [
            'name'  => $id,
            'value' => null,
        ],
    ], static fn ($v) => $v !== null);

    $responsiveMediaFields = static fn (string $desktopId, string $mobileId, string $labelBase): array => [
        $mediaField($desktopId, $labelBase . ' (Desktop >= 768px)', 'Ảnh hiển thị trên màn hình Desktop/Tablet.'),
        $mediaField($mobileId, $labelBase . ' (Mobile <= 767px)', 'Tùy chọn ảnh dọc/tối ưu cho điện thoại. Để trống sẽ tự dùng ảnh Desktop.'),
    ];

    $repeaterField = static fn (string $id, string $label, array $fields, string $helper = ''): array => array_filter([
        'id'         => $id,
        'type'       => 'repeater',
        'label'      => $label,
        'helper'     => $helper ?: null,
        'attributes' => [
            'name'   => $id,
            'value'  => null,
            'fields' => $fields,
        ],
    ], static fn ($v) => $v !== null);

    theme_option()
        // ── 00: Chung, SEO, Logo & Menu Header ───────────────────────────────
        ->setSection([
            'title'      => 'LDP 00: Chung, SEO & Header',
            'desc'       => 'SEO meta, Logo Header, Hotline và thanh điều hướng trên cùng.',
            'priority'   => 10,
            'id'         => 'opt-section-bg-general',
            'subsection' => true,
            'icon'       => 'fa fa-leaf',
            'fields'     => [
                $textField('bg_seo_title', 'SEO Title', 'Búng Gội Verdura Estate - Urban Retreat in Phu Quoc'),
                $textareaField('bg_seo_description', 'SEO Description', 'Búng Gội Verdura Estate - Nhà vườn và biệt thự ven suối tại Phú Quốc do Hata Homes phát triển, Blue Ocean Hospitality vận hành.', 3),
                $mediaField('bg_logo_header', 'Logo Header'),
                $textField('bg_hotline', 'Số Hotline (Header & Footer)', '0867.90.37.04'),
                $repeaterField('bg_nav_left', 'Menu Trái (4 mục)', [
                    $textField('label', 'Nhãn hiển thị', 'TỔNG QUAN'),
                    $textField('href', 'Đường dẫn neo (#id hoặc URL)', '#tong-quan'),
                ], 'Để trống để dùng mặc định: TỔNG QUAN, VỊ TRÍ, SẢN PHẨM, TIỆN ÍCH.'),
                $repeaterField('bg_nav_right', 'Menu Phải (4 mục)', [
                    $textField('label', 'Nhãn hiển thị', 'LƯU TRÚ DÀI NGÀY'),
                    $textField('href', 'Đường dẫn neo (#id hoặc URL)', '#luu-tru-dai-ngay'),
                ], 'Để trống để dùng mặc định: LƯU TRÚ DÀI NGÀY, CHÍNH SÁCH, CHỦ ĐẦU TƯ, LIÊN HỆ.'),
            ],
        ])

        // ── S1: Hero Entrance Banner ─────────────────────────────────────────
        ->setSection([
            'title'      => 'LDP S1: Hero Banner',
            'desc'       => 'Ảnh cổng chào đầu trang (hỗ trợ upload riêng bản Desktop và bản Mobile).',
            'priority'   => 11,
            'id'         => 'opt-section-bg-s1',
            'subsection' => true,
            'icon'       => 'fa fa-image',
            'fields'     => array_merge(
                $responsiveMediaFields('bg_hero_image', 'bg_hero_image_mobile', 'Ảnh Banner Hero'),
                [
                    $textField('bg_hero_alt', 'Alt text ảnh Hero', 'Cổng chào Búng Gội Verdura Estate - Urban Retreat in Phu Quoc'),
                ]
            ),
        ])

        // ── S2: Form Đăng Ký Nhận Thông Tin ──────────────────────────────────
        ->setSection([
            'title'      => 'LDP S2: Form Đăng Ký',
            'desc'       => 'Ảnh phối cảnh và toàn bộ tiêu đề, tùy chọn nhu cầu, nút gửi form.',
            'priority'   => 12,
            'id'         => 'opt-section-bg-s2',
            'subsection' => true,
            'icon'       => 'fa fa-edit',
            'fields'     => array_merge(
                $responsiveMediaFields('bg_register_image', 'bg_register_image_mobile', 'Ảnh Phối Cảnh Bên Form'),
                [
                    $textField('bg_register_heading', 'Tiêu đề Form', 'NHẬN BẢNG GIÁ VÀ GIỎ HÀNG RIÊNG'),
                    $repeaterField('bg_register_demands', 'Các nút chọn Nhu cầu', [
                        $textField('label', 'Tên nhu cầu', 'Để ở'),
                    ], 'Mặc định: Để ở, Nghỉ vài ngày, Đầu tư cho thuê.'),
                    $textField('bg_register_consent_text', 'Chữ checkbox đồng ý bảo mật', 'Tôi đồng ý nhận tư vấn và chấp thuận Chính sách bảo mật.'),
                    $textField('bg_register_btn', 'Chữ nút Gửi Form', 'NHẬN TÀI LIỆU'),
                ]
            ),
        ])

        // ── S3: Urban Retreat In Phu Quoc ────────────────────────────────────
        ->setSection([
            'title'      => 'LDP S3: Urban Retreat',
            'desc'       => 'Ảnh nền Desktop/Mobile, tiêu đề, 3 thẻ thông số giá/tiến độ/dòng tiền và 2 ribbon đối tác/giải thưởng.',
            'priority'   => 13,
            'id'         => 'opt-section-bg-s3',
            'subsection' => true,
            'icon'       => 'fa fa-star',
            'fields'     => array_merge(
                $responsiveMediaFields('bg_retreat_bg', 'bg_retreat_bg_mobile', 'Ảnh Nền Urban Retreat'),
                [
                    $textField('bg_retreat_title_1', 'Tiêu đề dòng 1', 'URBAN RETREAT IN PHU QUOC'),
                    $textField('bg_retreat_title_2', 'Tiêu đề dòng 2', 'THUNG LŨNG XANH GIỮA LÒNG PHỐ ĐẢO'),
                    $textField('bg_retreat_subtitle_1', 'Mô tả dòng 1', 'Nhà vườn và biệt thự ven suối do Hata Homes phát triển,'),
                    $textField('bg_retreat_subtitle_2', 'Mô tả dòng 2', 'Blue Ocean Hospitality vận hành. Đất ở sở hữu lâu dài, sổ hồng từng căn.'),
                    $textField('bg_retreat_c1_label', 'Thẻ 1 - Nhãn trên', 'BIỆT THỰ FULL NỘI THẤT'),
                    $textField('bg_retreat_c1_num', 'Thẻ 1 - Số lớn', '60'),
                    $textField('bg_retreat_c1_unit_top', 'Thẻ 1 - Đơn vị trên', 'TRIỆU'),
                    $textField('bg_retreat_c1_unit_bot', 'Thẻ 1 - Đơn vị dưới', 'M²'),
                    $textField('bg_retreat_c2_label_1', 'Thẻ 2 - Nhãn trên', 'BÀN GIAO'),
                    $textField('bg_retreat_c2_val_1', 'Thẻ 2 - Năm bàn giao', '2027'),
                    $textField('bg_retreat_c2_label_2', 'Thẻ 2 - Nhãn dưới', 'VẬN HÀNH'),
                    $textField('bg_retreat_c2_val_2', 'Thẻ 2 - Năm vận hành', '2028'),
                    $textField('bg_retreat_c3_label', 'Thẻ 3 - Nhãn trên', 'DÒNG TIỀN CAM KẾT'),
                    $textField('bg_retreat_c3_prefix', 'Thẻ 3 - Tiền tố', 'TRÊN'),
                    $textField('bg_retreat_c3_num', 'Thẻ 3 - Số lớn', '400'),
                    $textField('bg_retreat_c3_unit_top', 'Thẻ 3 - Đơn vị trên', 'TRIỆU'),
                    $textField('bg_retreat_c3_unit_bot', 'Thẻ 3 - Đơn vị dưới', 'THÁNG'),
                    $textareaField('bg_retreat_c3_note', 'Thẻ 3 - Ghi chú dưới', 'Dòng tiền cam kết theo chương trình cho thuê vận hành của chủ đầu tư, đã bao gồm các loại thuế, phí.', 2),
                    $mediaField('bg_retreat_p1_logo', 'Ribbon Đối Tác - Logo 1 (Hata Homes)'),
                    $textareaField('bg_retreat_p1_text', 'Ribbon Đối Tác - Chữ dưới Logo 1 (xuống dòng = ngắt dòng)', "NHÀ PHÁT TRIỂN\nBẤT ĐỘNG SẢN BOUTIQUE\nHÀNG ĐẦU PHÚ QUỐC", 3),
                    $mediaField('bg_retreat_p2_logo', 'Ribbon Đối Tác - Logo 2 (Blue Ocean)'),
                    $textareaField('bg_retreat_p2_text', 'Ribbon Đối Tác - Chữ dưới Logo 2', "ĐƠN VỊ VẬN HÀNH\nCÁ NHÂN HÓA\nHƠN 10 DỰ ÁN Ở PHÚ QUỐC", 3),
                ],
                $responsiveMediaFields('bg_retreat_award_bg', 'bg_retreat_award_bg_mobile', 'Ribbon Giải Thưởng - Ảnh Nền'),
                [
                    $textareaField('bg_retreat_award_title', 'Ribbon Giải Thưởng - Tên giải', "DOT PROPERTY\nAWARDS", 2),
                    $textField('bg_retreat_award_year', 'Ribbon Giải Thưởng - Năm', '2025'),
                    $textareaField('bg_retreat_award_desc', 'Ribbon Giải Thưởng - Mô tả', "DỰ ÁN KIẾN TẠO\nLỐI SỐNG ĐÔ THỊ\nHƯỚNG ĐẾN SỨC KHỎE\nTỐT NHẤT ĐÔNG NAM Á", 4),
                    $textField('bg_retreat_cta_text', 'Nút CTA - Chữ hiển thị', 'NHẬN TÀI LIỆU DỰ ÁN'),
                    $textField('bg_retreat_cta_url', 'Nút CTA - Link', '#dang-ky-nhan-thong-tin'),
                ]
            ),
        ])

        // ── S4: Tổng Quan Dự Án ──────────────────────────────────────────────
        ->setSection([
            'title'      => 'LDP S4: Tổng Quan Dự Án',
            'desc'       => 'Tiêu đề, 4 con số lớn, ảnh cảnh quan suối (Desktop/Mobile) và bảng thông số dự án.',
            'priority'   => 14,
            'id'         => 'opt-section-bg-s4',
            'subsection' => true,
            'icon'       => 'fa fa-list-alt',
            'fields'     => array_merge(
                [
                    $textField('bg_overview_title_1', 'Tiêu đề dòng 1', 'ĐỦ RIÊNG ĐỂ CHẬM LẠI'),
                    $textField('bg_overview_title_2', 'Tiêu đề dòng 2', 'ĐỦ GẦN ĐỂ SỐNG TRỌN'),
                    $textareaField('bg_overview_desc', 'Đoạn giới thiệu dự án', 'Búng Gội Verdura Estate là phát triển bởi Hata Homes và vận hành bởi Blue Ocean Hospitality gồm biệt thự và nhà vườn liền kề tại Phú Quốc...', 4),
                    $repeaterField('bg_overview_stats', '4 Chỉ số nổi bật', [
                        $textField('value', 'Giá trị (VD: 73, 8.000m², 4,5ha, 6)', '73'),
                        $textareaField('label', 'Nhãn dưới (mỗi dòng 1 ý)', "CĂN GIỚI HẠN\nGIAI ĐOẠN 2", 2),
                        $textField('counter_target', 'Số đếm hiệu ứng (để trống nếu không chạy số)', '73'),
                    ]),
                ],
                $responsiveMediaFields('bg_overview_image', 'bg_overview_image_mobile', 'Ảnh Cảnh Quan Suối Tổng Quan'),
                [
                    $textField('bg_ov_dev_label', 'Bảng - Nhãn Đơn vị phát triển', 'Đơn vị phát triển'),
                    $textField('bg_ov_dev_val', 'Bảng - Giá trị Đơn vị phát triển', 'Hata Homes (thành viên Hata Corp)'),
                    $textField('bg_ov_op_label', 'Bảng - Nhãn Vận hành', 'Vận hành'),
                    $textField('bg_ov_op_val', 'Bảng - Giá trị Vận hành', 'Blue Ocean Hospitality'),
                    $textField('bg_ov_loc_label', 'Bảng - Nhãn Vị trí', 'Vị trí'),
                    $textField('bg_ov_loc_val', 'Bảng - Giá trị Vị trí', 'Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc'),
                    $textField('bg_ov_scale_label', 'Bảng - Nhãn Quy mô', 'Quy mô'),
                    $textField('bg_ov_scale_num', 'Bảng - Số Quy mô', '4,5'),
                    $textField('bg_ov_scale_unit', 'Bảng - Đơn vị Quy mô', 'ha'),
                    $textField('bg_ov_amen_label', 'Bảng - Nhãn Tiện ích', 'Tiện ích'),
                    $textField('bg_ov_amen_num', 'Bảng - Số Tiện ích', '8.000'),
                    $textField('bg_ov_amen_unit', 'Bảng - Đơn vị Tiện ích', 'm²'),
                    $textField('bg_ov_total_label', 'Bảng - Nhãn Tổng số căn', 'Tổng số căn'),
                    $textField('bg_ov_total_num', 'Bảng - Số Tổng số căn', '150'),
                    $textField('bg_ov_total_unit', 'Bảng - Đơn vị Tổng số căn', 'căn'),
                    $textField('bg_ov_prod_label', 'Bảng - Nhãn Sản phẩm', 'Sản phẩm'),
                    $textField('bg_ov_prod1_num', 'Bảng - Sản phẩm 1 Số lượng', '116'),
                    $textField('bg_ov_prod1_name', 'Bảng - Sản phẩm 1 Tên', 'nhà vườn liền kề'),
                    $textField('bg_ov_prod1_area', 'Bảng - Sản phẩm 1 Diện tích', '(91-120m²)'),
                    $textField('bg_ov_prod2_num', 'Bảng - Sản phẩm 2 Số lượng', '34'),
                    $textField('bg_ov_prod2_name', 'Bảng - Sản phẩm 2 Tên', 'biệt thự'),
                    $textField('bg_ov_prod2_area', 'Bảng - Sản phẩm 2 Diện tích', '(172-184m²)'),
                    $textField('bg_ov_legal_label', 'Bảng - Nhãn Pháp lý', 'Pháp lý'),
                    $textField('bg_ov_legal_val', 'Bảng - Giá trị Pháp lý', 'Đất ở sở hữu lâu dài, sổ hồng từng căn'),
                    $textField('bg_ov_prog_label', 'Bảng - Nhãn Tiến độ', 'Tiến độ'),
                    $textField('bg_ov_prog_val', 'Bảng - Giá trị Tiến độ', 'Bàn giao 2027 - vận hành 2028'),
                    $textField('bg_ov_handover_label', 'Bảng - Nhãn Tiêu chuẩn bàn giao', 'Tiêu chuẩn bàn giao'),
                    $textareaField('bg_ov_handover_val', 'Bảng - Giá trị Tiêu chuẩn bàn giao', 'Xây thô, hoàn thiện mặt ngoài và sân vườn; nhà vườn và biệt thự đều được chọn thêm Gói Cơ bản hoặc Gói Full nội thất vận hành.', 3),
                    $textField('bg_overview_cta_text', 'Nút CTA - Chữ hiển thị', 'TÌM HIỂU THÊM'),
                    $textField('bg_overview_cta_url', 'Nút CTA - Link', '#vi-tri'),
                ]
            ),
        ])

        // ── S5: Vị Trí Giao Điểm Trung Tâm ───────────────────────────────────
        ->setSection([
            'title'      => 'LDP S5: Vị Trí & Kết Nối',
            'desc'       => 'Tiêu đề vị trí, nội dung liên kết vùng, các mốc thời gian di chuyển và ảnh bản đồ (Desktop/Mobile).',
            'priority'   => 15,
            'id'         => 'opt-section-bg-s5',
            'subsection' => true,
            'icon'       => 'fa fa-map-marker-alt',
            'fields'     => array_merge(
                [
                    $textField('bg_location_title_1', 'Tiêu đề dòng 1', 'GIAO ĐIỂM TRUNG TÂM'),
                    $textField('bg_location_title_2', 'Tiêu đề dòng 2', 'DƯ ĐỊA CAO TẠI PHÚ QUỐC'),
                    $textField('bg_location_tagline', 'Tagline nổi bật', 'VEN SUỐI - KỀ RỪNG - CẬN BIỂN - LIỀN PHỐ'),
                    $textareaField('bg_location_p1', 'Đoạn mô tả 1', 'Tọa lạc tại giao điểm hai trục xuyên đảo ĐT45 – ĐT973...', 4),
                    $textareaField('bg_location_p2', 'Đoạn mô tả 2', 'Giữa hai vùng phát triển ấy, dự án giữ trọn cảnh quan nhiều lớp nguyên bản...', 4),
                    $repeaterField('bg_location_times', 'Các mốc thời gian di chuyển', [
                        $textField('number', 'Số phút (VD: 05)', '05'),
                        $textField('unit', 'Đơn vị', 'PHÚT'),
                        $textareaField('destinations', 'Điểm đến (mỗi dòng 1 địa điểm)', "Bãi biển Ông Lang", 2),
                    ]),
                ],
                $responsiveMediaFields('bg_location_map', 'bg_location_map_mobile', 'Ảnh Bản Đồ Vị Trí')
            ),
        ])

        // ── S6: 6 Dòng Sản Phẩm ──────────────────────────────────────────────
        ->setSection([
            'title'      => 'LDP S6: 6 Dòng Sản Phẩm',
            'desc'       => 'Tiêu đề, mô tả và danh sách từng dòng sản phẩm (thông số, ngoại thất, nội thất, mặt bằng tầng).',
            'priority'   => 16,
            'id'         => 'opt-section-bg-s6',
            'subsection' => true,
            'icon'       => 'fa fa-home',
            'fields'     => [
                $textField('bg_products_title_1', 'Tiêu đề dòng 1', '6 DÒNG SẢN PHẨM'),
                $textField('bg_products_title_2', 'Tiêu đề dòng 2', '1 NHỊP SỐNG GIAO HOÀ VỚI THIÊN NHIÊN'),
                $textareaField('bg_products_desc', 'Đoạn giới thiệu sản phẩm', '6 dòng sản phẩm nhà vườn và biệt thự cho những nhu cầu sống và nghỉ dưỡng khác nhau...', 3),
                $textField('bg_products_row1_count', 'Số nút Tab ở hàng đầu tiên', '3', 'Số nút tab hiển thị trên hàng 1 (mặc định 3 nút đầu ở hàng 1, các nút còn lại ở hàng 2).'),
                $repeaterField('bg_products_items', 'Danh sách Dòng Sản Phẩm', [
                    $textField('tab', 'Tên nút Tab', 'WILLOW VILLA SIGNATURE'),
                    $textField('title', 'Tên chi tiết sản phẩm', 'BIỆT THỰ ĐƠN LẬP VEN SUỐI'),
                    $textareaField(
                        'specs',
                        'Bảng thông số chi tiết (mỗi dòng: Nhãn | Giá trị)',
                        "Số lượng | 28 căn\nSố tầng | 03 tầng\nSố phòng ngủ | 03 phòng ngủ\nDiện tích đất | 141 – 237 m²",
                        9,
                        'Mỗi dòng dạng "Nhãn | Giá trị". Nếu một thông số có nhiều dòng (như Đặc điểm), viết tiếp các dòng sau không có dấu "|".'
                    ),
                    $mediaField('exterior', 'Ảnh Ngoại Thất Chính'),
                    $mediaField('interior1', 'Ảnh Nội Thất Trái'),
                    $mediaField('interior2', 'Ảnh Nội Thất Phải'),
                    $mediaField('fp1', 'Mặt Bằng 3D - Tầng 1'),
                    $mediaField('fp2', 'Mặt Bằng 3D - Tầng 2'),
                    $mediaField('fp3', 'Mặt Bằng 3D - Tầng 3'),
                ], 'Mỗi tab có thể tùy biến số dòng thông số khác nhau. Để trống toàn bộ repeater nếu muốn dùng 7 dòng sản phẩm mặc định.'),
            ],
        ])

        // ── S7: Mặt Bằng Tổng Thể ────────────────────────────────────────────
        ->setSection([
            'title'      => 'LDP S7: Mặt Bằng Tổng Thể',
            'desc'       => 'Tiêu đề, ảnh tổng mặt bằng (Desktop/Mobile) và nút CTA xem chi tiết.',
            'priority'   => 17,
            'id'         => 'opt-section-bg-s7',
            'subsection' => true,
            'icon'       => 'fa fa-map',
            'fields'     => array_merge(
                [
                    $textField('bg_masterplan_title', 'Tiêu đề Section', 'MẶT BẰNG TỔNG THỂ'),
                ],
                $responsiveMediaFields('bg_masterplan_image', 'bg_masterplan_image_mobile', 'Ảnh Mặt Bằng Tổng Thể'),
                [
                    $textField('bg_masterplan_cta_text', 'Chữ nút Xem chi tiết', 'XEM CHI TIẾT TỔNG MẶT BẰNG'),
                    $fileField(
                        'bg_masterplan_cta_url',
                        'File Mặt Bằng Tổng Thể (PDF)',
                        'Upload hoặc chọn file PDF từ Media để khách tải về khi bấm nút. Để trống sẽ dùng file Google Drive mặc định.'
                    ),
                ]
            ),
        ])

        // ── S8: Không Gian Sống & 3 Gói Bàn Giao ─────────────────────────────
        ->setSection([
            'title'      => 'LDP S8: Không Gian Sống',
            'desc'       => 'Ảnh ban công ven suối (Desktop/Mobile), khối Không gian sống, 3 gói bàn giao và 4 ảnh nội thất Bento.',
            'priority'   => 18,
            'id'         => 'opt-section-bg-s8',
            'subsection' => true,
            'icon'       => 'fa fa-couch',
            'fields'     => array_merge(
                $responsiveMediaFields('bg_living_bg', 'bg_living_bg_mobile', 'Ảnh Nền Không Gian Sống Ven Suối'),
                [
                    $textField('bg_living_title_1', 'Tiêu đề dòng 1', 'KHÔNG GIAN SỐNG'),
                    $textField('bg_living_title_2', 'Tiêu đề dòng 2', 'GẮN KẾT THIÊN NHIÊN'),
                    $textareaField('bg_living_desc', 'Đoạn mô tả triết lý sống', 'Lấy cảm hứng từ triết lý Biophilic Design, mỗi không gian tại Búng Gội Verdura Estate đều đón trọn ánh sáng tự nhiên...', 3),
                    $textField('bg_living_pkg_title', 'Tiêu đề khối Gói Bàn Giao', '3 GÓI BÀN GIAO'),
                    $repeaterField('bg_living_packages', 'Danh sách Gói Bàn Giao (3 cột)', [
                        $textField('title', 'Tên gói', 'Xây thô hoàn thiện mặt ngoài'),
                        $textareaField('description', 'Mô tả chi tiết', 'Cửa nhôm Xingfa kính cường lực, sân vườn lát đá granit, hàng rào cây…', 3),
                    ]),
                    $mediaField('bg_living_bento_top', 'Ảnh Bento 1 (Phòng ngủ trên trái)'),
                    $mediaField('bg_living_bento_sub1', 'Ảnh Bento 2 (Phòng khách dưới trái)'),
                    $mediaField('bg_living_bento_sub2', 'Ảnh Bento 3 (Bếp dưới giữa)'),
                    $mediaField('bg_living_bento_tall', 'Ảnh Bento 4 (Hiên cửa cao bên phải)'),
                ]
            ),
        ])

        // ── S9: 8.000m² Tiện Ích ─────────────────────────────────────────────
        ->setSection([
            'title'      => 'LDP S9: 8.000m² Tiện Ích',
            'desc'       => 'Tiêu đề, mô tả và danh sách slide ảnh cho từng nhóm trong 4 tab tiện ích.',
            'priority'   => 19,
            'id'         => 'opt-section-bg-s9',
            'subsection' => true,
            'icon'       => 'fa fa-swimming-pool',
            'fields'     => [
                $textField('bg_amenities_title_1', 'Tiêu đề dòng 1', '8.000M² TIỆN ÍCH'),
                $textField('bg_amenities_title_2', 'Tiêu đề dòng 2', 'BẮT ĐẦU TỪ NHU CẦU SỐNG'),
                $textareaField('bg_amenities_desc', 'Đoạn mô tả tiện ích', 'Sống gần thiên nhiên không có nghĩa phải rời xa những tiện nghi quen thuộc...', 3),
                $textField('bg_amenities_tab_1', 'Tên Tab 1', 'SỐNG KHOẺ'),
                $repeaterField('bg_amenities_items_1', 'Slide Ảnh - Tab 1', [
                    $textField('title', 'Tiêu đề tiện ích', 'BỂ BƠI CHUẨN RESORT 25 M (SEMI-OLYMPIC)'),
                    $mediaField('img', 'Ảnh Tiện Ích'),
                ]),
                $textField('bg_amenities_tab_2', 'Tên Tab 2', 'SỐNG CÙNG THIÊN NHIÊN'),
                $repeaterField('bg_amenities_items_2', 'Slide Ảnh - Tab 2', [
                    $textField('title', 'Tiêu đề tiện ích', 'VƯỜN ZEN THƯ GIÃN'),
                    $mediaField('img', 'Ảnh Tiện Ích'),
                ]),
                $textField('bg_amenities_tab_3', 'Tên Tab 3', 'SỐNG KẾT NỐI'),
                $repeaterField('bg_amenities_items_3', 'Slide Ảnh - Tab 3', [
                    $textField('title', 'Tiêu đề tiện ích', 'SÂN PICKLEBALL 1.100 M²'),
                    $mediaField('img', 'Ảnh Tiện Ích'),
                ]),
                $textField('bg_amenities_tab_4', 'Tên Tab 4', 'ẨM THỰC VÀ TIỆN ÍCH NGÀY'),
                $repeaterField('bg_amenities_items_4', 'Slide Ảnh - Tab 4', [
                    $textField('title', 'Tiêu đề tiện ích', 'NHÀ HÀNG & LOUNGE THƯỞNG TRÀ'),
                    $mediaField('img', 'Ảnh Tiện Ích'),
                ]),
            ],
        ])

        // ── S10: Vận Hành Lưu Trú Dài Ngày ───────────────────────────────────
        ->setSection([
            'title'      => 'LDP S10: Lưu Trú Dài Ngày',
            'desc'       => 'Tiêu đề vận hành, thông số dòng tiền 400 triệu/tháng, tệp khách thuê và 4 cột Giải pháp tài sản.',
            'priority'   => 20,
            'id'         => 'opt-section-bg-s10',
            'subsection' => true,
            'icon'       => 'fa fa-chart-line',
            'fields'     => [
                $textField('bg_operation_title', 'Tiêu đề Section', 'VẬN HÀNH LƯU TRÚ DÀI NGÀY'),
                $textareaField('bg_operation_intro', 'Đoạn giới thiệu (ngắt dòng = xuống hàng)', "Từ năm 2028, dự án được định hướng vận hành theo mô hình lưu trú\ndài ngày (14 ngày - 3 tháng), do Blue Ocean Hospitality quản lý vận hành.", 2),
                $textField('bg_operation_cf_label', 'Nhãn dòng tiền', 'DÒNG TIỀN CAM KẾT TRÊN'),
                $textField('bg_operation_cf_num', 'Số lớn dòng tiền', '400'),
                $textField('bg_operation_cf_unit_top', 'Đơn vị trên', 'TRIỆU'),
                $textField('bg_operation_cf_unit_bot', 'Đơn vị dưới', 'THÁNG'),
                $textField('bg_operation_tenants_title', 'Tiêu đề Tệp khách thuê', 'TỆP KHÁCH THUÊ'),
                $repeaterField('bg_operation_tenants_items', 'Danh sách Tệp khách thuê', [
                    $textField('text', 'Nội dung dòng (bao gồm số thứ tự nếu muốn)', '1. Khách du lịch quốc tế cao cấp yêu thích sống sinh thái, gần gũi bản địa'),
                ]),
                $textField('bg_operation_asset_heading', 'Tiêu đề thẻ Giải pháp tài sản', 'GIẢI PHÁP TÀI SẢN'),
                $repeaterField('bg_operation_asset_cols', 'Các cột Giải pháp tài sản (4 cột)', [
                    $textareaField('title', 'Tiêu đề cột', '03 NĂM ĐẦU', 2),
                    $textareaField('content', 'Nội dung (dòng bắt đầu bằng "• " sẽ hiển thị dạng bullet)', 'Tiền thuê được chi trả trước, khấu trừ trực tiếp vào giá trị gói hoàn thiện nội thất.', 4),
                ]),
            ],
        ])

        // ── S11: Chính Sách Bán Hàng & Ngân Hàng Đối Tác ─────────────────────
        ->setSection([
            'title'      => 'LDP S11: Chính Sách Bán Hàng',
            'desc'       => 'Tiêu đề, 3 thẻ ưu đãi, các phương án thanh toán, ngân hàng đối tác, quà tặng nội thất và nút CTA.',
            'priority'   => 21,
            'id'         => 'opt-section-bg-s11',
            'subsection' => true,
            'icon'       => 'fa fa-file-invoice-dollar',
            'fields'     => [
                $textField('bg_policy_title_1', 'Tiêu đề dòng 1', 'BIỆT THỰ FULL NỘI THẤT 60 TRIỆU/M²'),
                $textField('bg_policy_title_2', 'Tiêu đề dòng 2', 'SỞ HỮU LÂU DÀI - SỔ HỒNG TỪNG CĂN'),
                $textField('bg_policy_date', 'Thời gian áp dụng', 'Chính sách áp dụng từ 15/11/2026 đến 15/01/2027'),
                $textField('bg_policy_c1_label', 'Thẻ 1 - Nhãn', 'Ưu đãi đến'),
                $textField('bg_policy_c1_val', 'Thẻ 1 - Giá trị', '25%'),
                $textField('bg_policy_c2_label', 'Thẻ 2 - Nhãn', 'Tặng gói nội thất đến'),
                $textField('bg_policy_c2_val', 'Thẻ 2 - Giá trị', '500 TRIỆU'),
                $textField('bg_policy_c3_label', 'Thẻ 3 - Nhãn', 'Hỗ trợ lãi suất'),
                $textField('bg_policy_c3_val', 'Thẻ 3 - Số lớn', '0%'),
                $textField('bg_policy_c3_suffix', 'Thẻ 3 - Chữ phụ', 'trong'),
                $textField('bg_policy_c3_suffix_bold', 'Thẻ 3 - Chữ đậm', '12 tháng'),
                $textField('bg_policy_plans_heading', 'Tiêu đề Phương án thanh toán', 'PHƯƠNG THỨC THANH TOÁN'),
                $repeaterField('bg_policy_std_plans', '3 Phương án thanh toán tiêu chuẩn (có mốc timeline)', [
                    $textareaField('name', 'Tên phương án (2 dòng)', "THANH TOÁN THEO\nTIẾN ĐỘ", 2),
                    $textField('badge', 'Nhãn chiết khấu nổi bật', 'CK 8%'),
                    $textareaField('milestones', 'Các mốc (mỗi dòng: % | Mô tả dòng 1 / Mô tả dòng 2)', "70% | Chia đều trong\\n12 tháng\n25% | Khi nhận\\nbàn giao\n5% | Khi nhận\\nsổ hồng", 4),
                ], 'Mỗi mốc nằm trên 1 dòng dạng: "Tỷ lệ% | Mô tả", dùng "\n" hoặc "/" trong phần mô tả nếu muốn xuống dòng.'),
                $textField('bg_policy_p4_name', 'Phương án đặc biệt (Hàng 4) - Tên hộp', 'THANH TOÁN SỚM'),
                $textField('bg_policy_p4_badge', 'Hàng 4 - Tỷ lệ', '95%'),
                $textField('bg_policy_p4_sub', 'Hàng 4 - Chú thích hộp', '(BIỆT THỰ)'),
                $textField('bg_policy_p4_ribbon_label', 'Hàng 4 - Nhãn Ribbon xanh', 'Chiết khấu'),
                $textField('bg_policy_p4_ribbon_val', 'Hàng 4 - Số Ribbon xanh', '25%'),
                $textField('bg_policy_p4_or_top', 'Hàng 4 - Chữ trên đường kẻ', 'HOẶC'),
                $textField('bg_policy_p4_or_bot', 'Hàng 4 - Chữ dưới đường kẻ', 'CHỌN GÓI ĐẶC QUYỀN'),
                $textareaField('bg_policy_p4_perks', 'Hàng 4 - 3 Đặc quyền (mỗi dòng 1 ý, dùng / để ngắt hàng)', "Tặng gói / full nội thất\nNhận trước / 5 năm tiền thuê\n15 đêm / nghỉ/ năm", 3),
                $textField('bg_policy_bank_title', 'Ngân hàng - Tiêu đề', 'NGÂN HÀNG ĐỐI TÁC'),
                $mediaField('bg_policy_bank_logo', 'Ngân hàng - Logo'),
                $textField('bg_policy_bank_c1_top', 'Ngân hàng Cột 1 - Dòng trên', 'Hỗ trợ vay'),
                $textField('bg_policy_bank_c1_val', 'Ngân hàng Cột 1 - Số lớn', '25%'),
                $textField('bg_policy_bank_c1_bot', 'Ngân hàng Cột 1 - Dòng dưới', 'khi nhận nhà'),
                $textField('bg_policy_bank_c2_r1_label', 'Ngân hàng Cột 2 - Dòng 1 chữ', 'Lãi suất ưu đãi'),
                $textField('bg_policy_bank_c2_r1_val', 'Ngân hàng Cột 2 - Dòng 1 số', '0%'),
                $textField('bg_policy_bank_c2_r2_label', 'Ngân hàng Cột 2 - Dòng 2 chữ', 'trong'),
                $textField('bg_policy_bank_c2_r2_val', 'Ngân hàng Cột 2 - Dòng 2 số', '12 THÁNG'),
                $textField('bg_policy_bank_c3_top', 'Ngân hàng Cột 3 - Dòng trên', 'Chiết khấu'),
                $textField('bg_policy_bank_c3_val', 'Ngân hàng Cột 3 - Số lớn', '3%'),
                $textField('bg_policy_bank_c3_bot', 'Ngân hàng Cột 3 - Dòng dưới', 'cho khách hàng không vay'),
                $textField('bg_policy_gift_title', 'Quà tặng nội thất - Tiêu đề', 'QUÀ TẶNG HOÀN THIỆN NỘI THẤT'),
                $textField('bg_policy_gift1_val', 'Quà tặng 1 - Giá trị', '500 TRIỆU'),
                $textField('bg_policy_gift1_label', 'Quà tặng 1 - Đối tượng', 'Biệt thự'),
                $textareaField('bg_policy_gift1_note', 'Quà tặng 1 - Ghi chú', "(không áp dụng đồng thời nếu biệt thự đã\nchọn gói ưu đãi tặng Full nội thất)", 2),
                $textField('bg_policy_gift2_val', 'Quà tặng 2 - Giá trị', '300 TRIỆU'),
                $textField('bg_policy_gift2_label', 'Quà tặng 2 - Đối tượng', 'Nhà vườn'),
                $textField('bg_policy_cta_text', 'Nút CTA - Chữ hiển thị', 'NHẬN PHIẾU TÍNH DÒNG TIỀN'),
                $textField('bg_policy_cta_url', 'Nút CTA - Link', '#dang-ky-nhan-thong-tin'),
            ],
        ])

        // ── S12: Chủ Đầu Tư, Giải Thưởng & Hệ Sinh Thái ─────────────────────
        ->setSection([
            'title'      => 'LDP S12: Chủ Đầu Tư & Hata',
            'desc'       => 'Giới thiệu Hata Homes, 2 hàng logo hệ sinh thái, 03 giải thưởng, chuỗi dự án Bãi Trường, bảng hệ sinh thái và chỉ số Blue Ocean.',
            'priority'   => 22,
            'id'         => 'opt-section-bg-s12',
            'subsection' => true,
            'icon'       => 'fa fa-award',
            'fields'     => [
                $textField('bg_dev_kicker', 'Khối 1 - Tiêu đề trên logo', 'KIẾN TẠO BỞI'),
                $mediaField('bg_dev_logo', 'Khối 1 - Logo Chủ đầu tư (Trắng)'),
                $textField('bg_dev_tagline', 'Khối 1 - Tagline', 'NHÀ PHÁT TRIỂN BĐS BOUTIQUE HÀNG ĐẦU PHÚ QUỐC'),
                $textareaField('bg_dev_desc', 'Khối 1 - Mô tả chủ đầu tư', 'Thương hiệu phát triển bất động sản Boutique thuộc hệ sinh thái Hata Corp với gần 2 thập kỷ kinh nghiệm tại Phú Quốc...', 3),
                $repeaterField('bg_dev_brands_row1', 'Logo thương hiệu - Hàng 1 (5 logo)', [
                    $textField('name', 'Tên thương hiệu', 'Blue Ocean Hospitality'),
                    $mediaField('logo', 'Logo (Trắng PNG/WebP/SVG)'),
                ]),
                $repeaterField('bg_dev_brands_row2', 'Logo thương hiệu - Hàng 2 (6 logo)', [
                    $textField('name', 'Tên thương hiệu', 'Chillin Coffee Corner'),
                    $mediaField('logo', 'Logo (Trắng PNG/WebP/SVG)'),
                ]),
                $textField('bg_dev_awards_title', 'Khối 2 - Tiêu đề Giải thưởng', '03 GIẢI THƯỞNG TIÊU BIỂU'),
                $repeaterField('bg_dev_awards', 'Danh sách Giải thưởng (3 thẻ)', [
                    $textareaField('text', 'Nội dung giải thưởng', 'Best Wellness Urban Lifestyle Design – Búng Gội Verdura Estate – DOT Property Awards 2025', 3),
                ]),
                $textField('bg_dev_projects_title', 'Khối 2 - Tiêu đề Chuỗi dự án', 'CHUỖI DỰ ÁN ĐANG VẬN HÀNH THỰC TẾ TẠI BÃI TRƯỜNG'),
                $repeaterField('bg_dev_projects', 'Danh sách Dự án thực tế (3 thẻ)', [
                    $textField('name', 'Tên dự án', 'The Residence'),
                    $mediaField('image', 'Ảnh Dự Án'),
                ]),
                $textField('bg_dev_eco_title', 'Khối 3 - Tiêu đề Hệ sinh thái kín', 'HỆ SINH THÁI KÍN'),
                $repeaterField('bg_dev_eco_cols', 'Bảng Hệ sinh thái (3 cột)', [
                    $textField('role', 'Vai trò (hàng trên)', 'PHÁT TRIỂN DỰ ÁN'),
                    $textField('brand', 'Đơn vị (hàng dưới)', 'HATA HOMES'),
                ]),
                $textField('bg_dev_bo_title', 'Khối 3 - Tiêu đề Vận hành', 'BLUE OCEAN HOSPITALITY'),
                $textareaField('bg_dev_bo_desc', 'Khối 3 - Mô tả Vận hành', 'Đơn vị quản lý, vận hành nghỉ dưỡng, ẩm thực và giải trí, mang chuẩn mực mới cho trải nghiệm du lịch cao cấp.', 2),
                $textField('bg_dev_rate_1_label', 'Đánh giá 1 - Nhãn', 'TỶ LỆ LẤP ĐẦY'),
                $textField('bg_dev_rate_1_val', 'Đánh giá 1 - Giá trị', '90%'),
                $textField('bg_dev_rate_2_val', 'Đánh giá 2 (Google) - Điểm', '4,8/5'),
                $textField('bg_dev_rate_3_val', 'Đánh giá 3 (Tripadvisor) - Điểm', '4,9/5'),
                $textField('bg_dev_rate_4_val', 'Đánh giá 4 (Agoda/Booking) - Điểm', '9/10'),
            ],
        ])

        // ── S13: Footer & Mạng Xã Hội ────────────────────────────────────────
        ->setSection([
            'title'      => 'LDP S13: Footer & MXH',
            'desc'       => 'Ảnh nền hồ bơi Footer (Desktop/Mobile), Logo trắng, Sales Gallery, CTA Đặt lịch hẹn, MXH và disclaimer.',
            'priority'   => 23,
            'id'         => 'opt-section-bg-s13',
            'subsection' => true,
            'icon'       => 'fa fa-address-card',
            'fields'     => array_merge(
                $responsiveMediaFields('bg_footer_bg', 'bg_footer_bg_mobile', 'Ảnh Nền Footer'),
                [
                    $mediaField('bg_logo_footer', 'Logo Footer (Trắng)'),
                    $textField('bg_footer_brand', 'Tên dự án Footer', 'BÚNG GỘI VERDURA ESTATE'),
                    $textField('bg_footer_dev', 'Đơn vị phát triển', 'Hata Homes (thành viên Hata Corp)'),
                    $textField('bg_footer_addr', 'Địa chỉ dự án', 'Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc'),
                    $textField('bg_footer_gallery_heading', 'Tiêu đề mục Sales Gallery', 'Sales Gallery:'),
                    $repeaterField('bg_footer_galleries', 'Danh sách Sales Gallery', [
                        $textField('title', 'Tên địa điểm', '(1) Tại Búng Gội, Đặc khu Phú Quốc'),
                        $textField('address', 'Địa chỉ chi tiết', 'Clubhouse 01, Búng Gội Verdura Estate, Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc, tỉnh An Giang'),
                    ]),
                    $textField('bg_footer_cta_text', 'Nút CTA Footer - Chữ hiển thị', 'ĐẶT LỊCH HẸN'),
                    $textField('bg_footer_cta_url', 'Nút CTA Footer - Link', '#dang-ky-nhan-thong-tin'),
                    $textField('bg_social_fb', 'Link Facebook', 'https://facebook.com/...'),
                    $textField('bg_social_yt', 'Link YouTube', 'https://youtube.com/...'),
                    $textField('bg_social_tt', 'Link TikTok', 'https://tiktok.com/...'),
                    $textField('bg_social_zalo', 'Link Zalo', 'https://zalo.me/0867903704'),
                    $textField('bg_social_in', 'Link LinkedIn', 'https://linkedin.com/...'),
                    $textField('bg_footer_disclaimer', 'Dòng chú thích cuối trang', 'Hình ảnh phối cảnh mang tính minh họa. Thông tin chính thức theo hợp đồng ký kết giữa chủ đầu tư và khách hàng.'),
                ]
            ),
        ])

        // ── S14: Trang Cảm Ơn (/thank-you) ───────────────────────────────────
        ->setSection([
            'title'      => 'LDP S14: Trang Cảm Ơn',
            'desc'       => 'Nội dung trang cảm ơn hiển thị sau khi khách hàng gửi form đăng ký thành công (/thank-you).',
            'priority'   => 24,
            'id'         => 'opt-section-bg-thankyou',
            'subsection' => true,
            'icon'       => 'fa fa-heart',
            'fields'     => [
                $textField('bg_thankyou_seo_title', 'SEO Title trang Cảm ơn', 'Cảm ơn Quý khách - Búng Gội Verdura Estate'),
                $textField('bg_thankyou_line_1', 'Chữ viết tay - Dòng 1', 'Thank'),
                $textField('bg_thankyou_line_2', 'Chữ viết tay - Dòng 2', 'you'),
                $textField('bg_thankyou_message_1', 'Nội dung cảm ơn - Dòng 1', 'Cảm ơn Quý khách đã đăng ký nhận tư vấn thông tin dự án Bung Goi Verdura Estate'),
                $textField('bg_thankyou_message_2', 'Nội dung cảm ơn - Dòng 2', 'Tư vấn viên chúng tôi sẽ sớm liên hệ với bạn sớm nhất có thể.'),
                $textField('bg_thankyou_back_text', 'Chữ nút Quay lại (để trống để ẩn nút)', 'QUAY LẠI TRANG CHỦ'),
            ],
        ]);
})();
