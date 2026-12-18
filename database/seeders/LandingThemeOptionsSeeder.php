<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\Setting\Facades\Setting;
use Botble\Theme\Facades\ThemeOption;

class LandingThemeOptionsSeeder extends BaseSeeder
{
    /**
     * Encode an indexed list of associative rows into Botble's repeater JSON format,
     * preserving the exact field key ordering defined on each repeater field.
     */
    protected function encodeRepeater(array $rows): string
    {
        $encoded = [];
        foreach ($rows as $row) {
            $item = [];
            foreach ($row as $key => $value) {
                $item[] = [
                    'key'   => (string) $key,
                    'value' => (string) $value,
                ];
            }
            $encoded[] = $item;
        }

        return json_encode($encoded, JSON_UNESCAPED_UNICODE);
    }

    public function run(): void
    {
        $scalars = [
            // ── 00: Chung, SEO & Header ────────────────────────────────────────
            'bg_seo_title'       => 'Búng Gội Verdura Estate - Urban Retreat in Phu Quoc',
            'bg_seo_description' => 'Búng Gội Verdura Estate - Nhà vườn và biệt thự ven suối tại Phú Quốc do Hata Homes phát triển, Blue Ocean Hospitality vận hành.',
            'bg_hotline'         => '0867.90.37.04',

            // ── S1: Hero ───────────────────────────────────────────────────────
            'bg_hero_alt' => 'Cổng chào Búng Gội Verdura Estate - Urban Retreat in Phu Quoc',

            // ── S2: Form Đăng Ký ───────────────────────────────────────────────
            'bg_register_heading'      => 'NHẬN BẢNG GIÁ VÀ GIỎ HÀNG RIÊNG',
            'bg_register_consent_text' => 'Tôi đồng ý nhận tư vấn và chấp thuận Chính sách bảo mật.',
            'bg_register_btn'          => 'NHẬN TÀI LIỆU',

            // ── S3: Urban Retreat ──────────────────────────────────────────────
            'bg_retreat_title_1'    => 'URBAN RETREAT IN PHU QUOC',
            'bg_retreat_title_2'    => 'THUNG LŨNG XANH GIỮA LÒNG PHỐ ĐẢO',
            'bg_retreat_subtitle_1' => 'Nhà vườn và biệt thự ven suối do Hata Homes phát triển,',
            'bg_retreat_subtitle_2' => 'Blue Ocean Hospitality vận hành. Đất ở sở hữu lâu dài, sổ hồng từng căn.',
            'bg_retreat_c1_label'    => 'BIỆT THỰ FULL NỘI THẤT',
            'bg_retreat_c1_num'      => '60',
            'bg_retreat_c1_unit_top' => 'TRIỆU',
            'bg_retreat_c1_unit_bot' => 'M²',
            'bg_retreat_c2_label_1'  => 'BÀN GIAO',
            'bg_retreat_c2_val_1'    => '2027',
            'bg_retreat_c2_label_2'  => 'VẬN HÀNH',
            'bg_retreat_c2_val_2'    => '2028',
            'bg_retreat_c3_label'    => 'DÒNG TIỀN CAM KẾT',
            'bg_retreat_c3_prefix'   => 'TRÊN',
            'bg_retreat_c3_num'      => '400',
            'bg_retreat_c3_unit_top' => 'TRIỆU',
            'bg_retreat_c3_unit_bot' => 'THÁNG',
            'bg_retreat_c3_note'     => 'Dòng tiền cam kết theo chương trình cho thuê vận hành của chủ đầu tư, đã bao gồm các loại thuế, phí.',
            'bg_retreat_p1_text'     => "NHÀ PHÁT TRIỂN\nBẤT ĐỘNG SẢN BOUTIQUE\nHÀNG ĐẦU PHÚ QUỐC",
            'bg_retreat_p2_text'     => "ĐƠN VỊ VẬN HÀNH\nCÁ NHÂN HÓA\nHƠN 10 DỰ ÁN Ở PHÚ QUỐC",
            'bg_retreat_award_title' => "DOT PROPERTY\nAWARDS",
            'bg_retreat_award_year'  => '2025',
            'bg_retreat_award_desc'  => "DỰ ÁN KIẾN TẠO\nLỐI SỐNG ĐÔ THỊ\nHƯỚNG ĐẾN SỨC KHỎE\nTỐT NHẤT ĐÔNG NAM Á",
            'bg_retreat_cta_text'    => 'NHẬN TÀI LIỆU DỰ ÁN',
            'bg_retreat_cta_url'     => '#dang-ky-nhan-thong-tin',

            // ── S4: Tổng Quan Dự Án ────────────────────────────────────────────
            'bg_overview_title_1'   => 'ĐỦ RIÊNG ĐỂ CHẬM LẠI',
            'bg_overview_title_2'   => 'ĐỦ GẦN ĐỂ SỐNG TRỌN',
            'bg_overview_desc'      => 'Búng Gội Verdura Estate là phát triển bởi Hata Homes và vận hành bởi Blue Ocean Hospitality gồm biệt thự và nhà vườn liền kề tại Phú Quốc. Tiên phong mô hình Urban Retreat – đô thị nghỉ dưỡng sinh thái đầu tiên tại Phú Quốc với núi bao quanh, suối chảy qua, biển gần kề. Một nơi đủ riêng để chậm lại nhưng vẫn đủ kết nối để sống, làm việc và tận hưởng theo nhịp riêng.',
            'bg_ov_dev_label'       => 'Đơn vị phát triển',
            'bg_ov_dev_val'         => 'Hata Homes (thành viên Hata Corp)',
            'bg_ov_op_label'        => 'Vận hành',
            'bg_ov_op_val'          => 'Blue Ocean Hospitality',
            'bg_ov_loc_label'       => 'Vị trí',
            'bg_ov_loc_val'         => 'Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc',
            'bg_ov_scale_label'     => 'Quy mô',
            'bg_ov_scale_num'       => '4,5',
            'bg_ov_scale_unit'      => 'ha',
            'bg_ov_amen_label'      => 'Tiện ích',
            'bg_ov_amen_num'        => '8.000',
            'bg_ov_amen_unit'       => 'm²',
            'bg_ov_total_label'     => 'Tổng số căn',
            'bg_ov_total_num'       => '150',
            'bg_ov_total_unit'      => 'căn',
            'bg_ov_prod_label'      => 'Sản phẩm',
            'bg_ov_prod1_num'       => '116',
            'bg_ov_prod1_name'      => 'nhà vườn liền kề',
            'bg_ov_prod1_area'      => '(91-120m²)',
            'bg_ov_prod2_num'       => '34',
            'bg_ov_prod2_name'      => 'biệt thự',
            'bg_ov_prod2_area'      => '(172-184m²)',
            'bg_ov_legal_label'     => 'Pháp lý', 
            'bg_ov_legal_val'       => 'Đất ở sở hữu lâu dài, sổ hồng từng căn',
            'bg_ov_prog_label'      => 'Tiến độ',
            'bg_ov_prog_val'        => 'Bàn giao 2027 - vận hành 2028',
            'bg_ov_handover_label'  => 'Tiêu chuẩn bàn giao',
            'bg_ov_handover_val'    => 'Xây thô, hoàn thiện mặt ngoài và sân vườn; nhà vườn và biệt thự đều được chọn thêm Gói Cơ bản hoặc Gói Full nội thất vận hành.',
            'bg_overview_cta_text'  => 'TÌM HIỂU THÊM',
            'bg_overview_cta_url'   => '#vi-tri',

            // ── S5: Vị Trí & Kết Nối ───────────────────────────────────────────
            'bg_location_title_1' => 'GIAO ĐIỂM TRUNG TÂM',
            'bg_location_title_2' => 'DƯ ĐỊA CAO TẠI PHÚ QUỐC',
            'bg_location_tagline' => 'VEN SUỐI - KỀ RỪNG - CẬN BIỂN - LIỀN PHỐ',
            'bg_location_p1'      => 'Tọa lạc tại giao điểm hai trục xuyên đảo ĐT45 – ĐT973, Búng Gội Verdura Estate nối trung tâm đô thị Dương Đông với Ông Lang – Cửa Cạn, không gian phát triển mới phía Bắc đảo, đồng thời hướng ra bờ biển phía Tây. Một bên là thương mại, dịch vụ, tiện ích đô thị quanh năm; một bên là du lịch, sinh thái và các chức năng đô thị mới.',
            'bg_location_p2'      => 'Giữa hai vùng phát triển ấy, dự án giữ trọn cảnh quan nhiều lớp nguyên bản: 5 ngọn núi bao quanh, dòng suối tự nhiên chảy qua, cây xanh và mặt nước hiện diện ngay trong không gian sống. Hạ tầng có thể mở rộng theo thời gian, nhưng địa thế thung lũng tự nhiên thì không thể tái tạo.',

            // ── S6: 6 Dòng Sản Phẩm ────────────────────────────────────────────
            'bg_products_title_1'    => '6 DÒNG SẢN PHẨM',
            'bg_products_title_2'    => '1 NHỊP SỐNG GIAO HOÀ VỚI THIÊN NHIÊN',
            'bg_products_desc'       => '6 dòng sản phẩm nhà vườn và biệt thự cho những nhu cầu sống và nghỉ dưỡng khác nhau. Thiết kế sân vườn, ban công rộng cùng khoảng lùi trước – sau hợp lý giúp đưa trọn ánh sáng tự nhiên, gió trời và mảng xanh vào từng không gian, nhưng vẫn đảm bảo sự riêng tư tuyệt đối cho gia chủ.',
            'bg_products_row1_count' => '3',

            // ── S7: Mặt Bằng Tổng Thể ──────────────────────────────────────────
            'bg_masterplan_title'    => 'MẶT BẰNG TỔNG THỂ',
            'bg_masterplan_cta_text' => 'XEM CHI TIẾT TỔNG MẶT BẰNG',

            // ── S8: Không Gian Sống & Bàn Giao ─────────────────────────────────
            'bg_living_title_1'   => 'KHÔNG GIAN SỐNG',
            'bg_living_title_2'   => 'GẮN KẾT THIÊN NHIÊN',
            'bg_living_desc'      => 'Lấy cảm hứng từ triết lý Biophilic Design, mỗi không gian tại Búng Gội Verdura Estate đều đón trọn ánh sáng tự nhiên, mở tầm nhìn ra cảnh quan và đưa khoảng xanh vào đời sống thường ngày. Bố trí tiện nghi, dễ sử dụng, để gia chủ và du khách thảnh thơi nghỉ ngơi, làm việc và tận hưởng nhịp sống riêng giữa thiên nhiên Phú Quốc.',
            'bg_living_pkg_title' => '3 GÓI BÀN GIAO',

            // ── S9: 8.000m² Tiện Ích ───────────────────────────────────────────
            'bg_amenities_title_1' => '8.000M² TIỆN ÍCH',
            'bg_amenities_title_2' => 'BẮT ĐẦU TỪ NHU CẦU SỐNG',
            'bg_amenities_desc'    => 'Sống gần thiên nhiên không có nghĩa phải rời xa những tiện nghi quen thuộc. Tại Búng Gội Verdura Estate, mọi tiện ích đều gắn với đời sống hằng ngày: chậm lại khi cần, nhưng vẫn giữ được nhịp sống của riêng mình.',
            'bg_amenities_tab_1'   => 'SỐNG KHOẺ',
            'bg_amenities_tab_2'   => 'SỐNG CÙNG THIÊN NHIÊN',
            'bg_amenities_tab_3'   => 'SỐNG KẾT NỐI',
            'bg_amenities_tab_4'   => 'ẨM THỰC VÀ TIỆN ÍCH NGÀY',

            // ── S10: Vận Hành Lưu Trú Dài Ngày ─────────────────────────────────
            'bg_operation_title'         => 'VẬN HÀNH LƯU TRÚ DÀI NGÀY',
            'bg_operation_intro'         => "Từ năm 2028, dự án được định hướng vận hành theo mô hình lưu trú\ndài ngày (14 ngày - 3 tháng), do Blue Ocean Hospitality quản lý vận hành.",
            'bg_operation_cf_label'      => 'DÒNG TIỀN CAM KẾT TRÊN',
            'bg_operation_cf_num'        => '400',
            'bg_operation_cf_unit_top'   => 'TRIỆU',
            'bg_operation_cf_unit_bot'   => 'THÁNG',
            'bg_operation_tenants_title' => 'TỆP KHÁCH THUÊ',
            'bg_operation_asset_heading' => 'GIẢI PHÁP TÀI SẢN',

            // ── S11: Chính Sách Bán Hàng ───────────────────────────────────────
            'bg_policy_title_1'        => 'BIỆT THỰ FULL NỘI THẤT 60 TRIỆU/M²',
            'bg_policy_title_2'        => 'SỞ HỮU LÂU DÀI - SỔ HỒNG TỪNG CĂN',
            'bg_policy_date'           => 'Chính sách áp dụng từ 15/11/2026 đến 15/01/2027',
            'bg_policy_c1_label'       => 'Ưu đãi đến',
            'bg_policy_c1_val'         => '25%',
            'bg_policy_c2_label'       => 'Tặng gói nội thất đến',
            'bg_policy_c2_val'         => '500 TRIỆU',
            'bg_policy_c3_label'       => 'Hỗ trợ lãi suất',
            'bg_policy_c3_val'         => '0%',
            'bg_policy_c3_suffix'      => 'trong',
            'bg_policy_c3_suffix_bold' => '12 tháng',
            'bg_policy_plans_heading'  => 'THẺ PHƯƠNG ÁN THANH TOÁN',
            'bg_policy_p4_name'        => 'THANH TOÁN SỚM',
            'bg_policy_p4_badge'       => '95%',
            'bg_policy_p4_sub'         => '(BIỆT THỰ)',
            'bg_policy_p4_ribbon_label' => 'Chiết khấu',
            'bg_policy_p4_ribbon_val'  => '25%',
            'bg_policy_p4_or_top'      => 'HOẶC',
            'bg_policy_p4_or_bot'      => 'CHỌN GÓI ĐẶC QUYỀN',
            'bg_policy_p4_perks'       => "Tặng gói / full nội thất\nNhận trước / 5 năm tiền thuê\n15 đêm / nghỉ/ năm",
            'bg_policy_bank_title'     => 'NGÂN HÀNG ĐỐI TÁC',
            'bg_policy_bank_c1_top'    => 'Hỗ trợ vay',
            'bg_policy_bank_c1_val'    => '25%',
            'bg_policy_bank_c1_bot'    => 'khi nhận nhà',
            'bg_policy_bank_c2_r1_label' => 'Lãi suất ưu đãi',
            'bg_policy_bank_c2_r1_val' => '0%',
            'bg_policy_bank_c2_r2_label' => 'trong',
            'bg_policy_bank_c2_r2_val' => '12 THÁNG',
            'bg_policy_bank_c3_top'    => 'Chiết khấu',
            'bg_policy_bank_c3_val'    => '3%',
            'bg_policy_bank_c3_bot'    => 'cho khách hàng không vay',
            'bg_policy_gift_title'     => 'QUÀ TẶNG HOÀN THIỆN NỘI THẤT',
            'bg_policy_gift1_val'      => '500 TRIỆU',
            'bg_policy_gift1_label'    => 'Biệt thự',
            'bg_policy_gift1_note'     => "(không áp dụng đồng thời nếu biệt thự đã\nchọn gói ưu đãi tặng Full nội thất)",
            'bg_policy_gift2_val'      => '300 TRIỆU',
            'bg_policy_gift2_label'    => 'Nhà vườn',
            'bg_policy_cta_text'       => 'NHẬN PHIẾU TÍNH DÒNG TIỀN',
            'bg_policy_cta_url'        => '#dang-ky-nhan-thong-tin',

            // ── S12: Chủ Đầu Tư & Hệ Sinh Thái ─────────────────────────────────
            'bg_dev_kicker'         => 'KIẾN TẠO BỞI',
            'bg_dev_tagline'        => 'NHÀ PHÁT TRIỂN BĐS BOUTIQUE HÀNG ĐẦU PHÚ QUỐC',
            'bg_dev_desc'           => 'Thương hiệu phát triển bất động sản Boutique thuộc hệ sinh thái Hata Corp với gần 2 thập kỷ kinh nghiệm tại Phú Quốc. Kết nối phát triển dự án với năng lực xây dựng và vận hành dịch vụ để tạo ra tài sản tối ưu cho khách hàng.',
            'bg_dev_awards_title'   => '03 GIẢI THƯỞNG TIÊU BIỂU',
            'bg_dev_projects_title' => 'CHUỖI DỰ ÁN ĐANG VẬN HÀNH THỰC TẾ TẠI BÃI TRƯỜNG',
            'bg_dev_eco_title'      => 'HỆ SINH THÁI KÍN',
            'bg_dev_bo_title'       => 'BLUE OCEAN HOSPITALITY',
            'bg_dev_bo_desc'        => 'Đơn vị quản lý, vận hành nghỉ dưỡng, ẩm thực và giải trí, mang chuẩn mực mới cho trải nghiệm du lịch cao cấp.',
            'bg_dev_rate_1_label'   => 'TỶ LỆ LẤP ĐẦY',
            'bg_dev_rate_1_val'     => '90%',
            'bg_dev_rate_2_val'     => '4,8/5',
            'bg_dev_rate_3_val'     => '4,9/5',
            'bg_dev_rate_4_val'     => '9/10',

            // ── S13: Footer & MXH ──────────────────────────────────────────────
            'bg_footer_brand'           => 'BÚNG GỘI VERDURA ESTATE',
            'bg_footer_dev'             => 'Hata Homes (thành viên Hata Corp)',
            'bg_footer_addr'            => 'Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc',
            'bg_footer_gallery_heading' => 'Sales Gallery:',
            'bg_footer_cta_text'        => 'ĐẶT LỊCH HẸN',
            'bg_footer_cta_url'         => '#dang-ky-nhan-thong-tin',
            'bg_social_fb'              => '#',
            'bg_social_yt'              => '#',
            'bg_social_tt'              => '#',
            'bg_social_zalo'            => 'https://zalo.me/0867903704',
            'bg_social_in'              => '#',
            'bg_footer_disclaimer'      => 'Hình ảnh phối cảnh mang tính minh họa. Thông tin chính thức theo hợp đồng ký kết giữa chủ đầu tư và khách hàng.',

            // ── S14: Trang Cảm Ơn ──────────────────────────────────────────────
            'bg_thankyou_seo_title'     => 'Cảm ơn Quý khách - Búng Gội Verdura Estate',
            'bg_thankyou_line_1'        => 'Thank',
            'bg_thankyou_line_2'        => 'you',
            'bg_thankyou_message_1'     => 'Cảm ơn Quý khách đã đăng ký nhận tư vấn thông tin dự án Bung Goi Verdura Estate',
            'bg_thankyou_message_2'     => 'Tư vấn viên chúng tôi sẽ sớm liên hệ với bạn sớm nhất có thể.',
            'bg_thankyou_back_text'     => 'QUAY LẠI TRANG CHỦ',
        ];

        $repeaters = [
            'bg_nav_left' => [
                ['label' => 'TỔNG QUAN', 'href' => '#tong-quan'],
                ['label' => 'VỊ TRÍ', 'href' => '#vi-tri'],
                ['label' => 'SẢN PHẨM', 'href' => '#san-pham'],
                ['label' => 'TIỆN ÍCH', 'href' => '#tien-ich'],
            ],
            'bg_nav_right' => [
                ['label' => 'LƯU TRÚ DÀI NGÀY', 'href' => '#luu-tru-dai-ngay'],
                ['label' => 'CHÍNH SÁCH', 'href' => '#chinh-sach'],
                ['label' => 'CHỦ ĐẦU TƯ', 'href' => '#chu-dau-tu'],
                ['label' => 'LIÊN HỆ', 'href' => '#lien-he'],
            ],
            'bg_register_demands' => [
                ['label' => 'Để ở'],
                ['label' => 'Nghỉ vài ngày'],
                ['label' => 'Đầu tư cho thuê'],
            ],
            'bg_overview_stats' => [
                ['value' => '73', 'label' => "CĂN GIỚI HẠN\nGIAI ĐOẠN 2", 'counter_target' => '73'],
                ['value' => '8.000m²', 'label' => 'TIỆN ÍCH', 'counter_target' => ''],
                ['value' => '4,5ha', 'label' => 'GIỮA 5 NGỌN NÚI', 'counter_target' => ''],
                ['value' => '6', 'label' => 'DÒNG SẢN PHẨM', 'counter_target' => '6'],
            ],
            'bg_location_times' => [
                ['number' => '05', 'unit' => 'PHÚT', 'destinations' => 'Bãi biển Ông Lang'],
                ['number' => '10', 'unit' => 'PHÚT', 'destinations' => 'Đô thị Dương Đông'],
                ['number' => '15', 'unit' => 'PHÚT', 'destinations' => "Vườn quốc gia Phú Quốc\nĐô thị Cửa Cạn"],
                ['number' => '20', 'unit' => 'PHÚT', 'destinations' => 'Sân bay Quốc tế Phú quốc'],
            ],
            // Image sub-slots inside repeaters stay empty '' so default theme assets remain active
            'bg_products_items' => [
                [
                    'tab' => 'WILLOW VILLA SIGNATURE',
                    'title' => 'Biệt thự đơn lập ven suối',
                    'specs' => "Số lượng | 05 cặp căn\nĐặc điểm | 100% ban công sau đón bình minh – ban công trước đón hoàng hôn\nVị trí ven suối – tựa núi Bà Tân\nThiết kế cho phép đập thông",
                    'exterior' => '', 'interior1' => '', 'interior2' => '', 'fp1' => '', 'fp2' => '', 'fp3' => '',
                ],
                [
                    'tab' => 'WILLOW VILLA',
                    'title' => 'Biệt thự ven suối',
                    'specs' => "Số lượng | 28 căn\nSố tầng | 03 tầng\nSố phòng ngủ | 03 phòng ngủ\nBể bơi | 01 bể bơi / bể sục\nDiện tích đất | 141 – 237 m²\nTổng sàn xây dựng | 198 – 243 m²\nKhoảng lùi sân vườn trước | 5.7 m\nKhoảng lùi sân vườn sau | 2.3 m\nMật độ xây dựng theo thiết kế | 50%",
                    'exterior' => '', 'interior1' => '', 'interior2' => '', 'fp1' => '', 'fp2' => '', 'fp3' => '',
                ],
                [
                    'tab' => 'PINE TOWN VILLA',
                    'title' => 'Biệt thự nhà vườn',
                    'specs' => "Số lượng | 06 căn\nSố tầng | 02 tầng\nSố phòng ngủ | 03 phòng ngủ\nBể bơi | 01 bể bơi\nDiện tích đất | 165 – 260 m²\nTổng sàn xây dựng | 185 m²\nKhoảng lùi sân vườn trước | 4 – 7 m\nKhoảng lùi sân vườn sau | 3 – 5 m\nMật độ xây dựng theo thiết kế | 48% – 53%",
                    'exterior' => '', 'interior1' => '', 'interior2' => '', 'fp1' => '', 'fp2' => '', 'fp3' => '',
                ],
                [
                    'tab' => 'PINE TOWNHOUSE',
                    'title' => 'Nhà vườn liền kề 7m',
                    'specs' => "Số lượng | 40 căn\nSố tầng | 03 tầng\nSố phòng ngủ | 02 phòng ngủ\nDiện tích đất | 91 – 144 m²\nTổng sàn xây dựng | 178 m²\nKhoảng lùi sân vườn trước | 2.4 – 6 m\nKhoảng lùi sân vườn sau | 1 – 3 m\nMật độ xây dựng theo thiết kế | 60%",
                    'exterior' => '', 'interior1' => '', 'interior2' => '', 'fp1' => '', 'fp2' => '', 'fp3' => '',
                ],
                [
                    'tab' => 'FERN TOWNHOUSE',
                    'title' => 'Nhà vườn liền kề 6m',
                    'specs' => "Số lượng | 15 căn\nSố tầng | 03 tầng\nSố phòng ngủ | 02 phòng ngủ\nDiện tích đất | 113 – 181 m²\nTổng sàn xây dựng | 173 – 178 m²\nKhoảng lùi sân vườn trước | 5 – 6 m\nKhoảng lùi sân vườn sau | 2 m\nMật độ xây dựng theo thiết kế | 40%",
                    'exterior' => '', 'interior1' => '', 'interior2' => '', 'fp1' => '', 'fp2' => '', 'fp3' => '',
                ],
                [
                    'tab' => 'FERN TOWNHOUSE*',
                    'title' => 'Nhà vườn liền kề mặt tiền 6m',
                    'specs' => "Số lượng | 09 căn\nSố tầng | 02 tầng\nSố phòng ngủ | 02 phòng ngủ\nDiện tích đất | 102 – 130 m²\nTổng sàn xây dựng | 133 m²\nKhoảng lùi sân vườn trước | 4 m\nKhoảng lùi sân vườn sau | 0.3 m\nMật độ xây dựng theo thiết kế | 66%",
                    'exterior' => '', 'interior1' => '', 'interior2' => '', 'fp1' => '', 'fp2' => '', 'fp3' => '',
                ],
                [
                    'tab' => 'MINT TOWNHOUSE',
                    'title' => 'Nhà vườn liền kề 5m',
                    'specs' => "Số lượng | 45 căn\nSố tầng | 03 tầng\nSố phòng ngủ | 03 phòng ngủ\nDiện tích đất | 100 m²\nTổng sàn xây dựng | 184 – 187 m²\nKhoảng lùi sân vườn trước | 5 m\nKhoảng lùi sân vườn sau | 2 m\nMật độ xây dựng theo thiết kế | 64%",
                    'exterior' => '', 'interior1' => '', 'interior2' => '', 'fp1' => '', 'fp2' => '', 'fp3' => '',
                ],
            ],
            'bg_living_packages' => [
                ['title' => 'Xây thô hoàn thiện mặt ngoài', 'description' => 'Cửa nhôm Xingfa kính cường lực, sân vườn lát đá granit, hàng rào cây…'],
                ['title' => 'Gói bàn giao nội thất cơ bản', 'description' => 'Sơn, trần, sàn, ốp lát, điện chiếu sáng hoàn thiện; chờ sẵn điều hòa.'],
                ['title' => 'Gói bàn giao full nội thất vận hành', 'description' => 'Nội thất gỗ An Cường, bếp Teka/Malloca, tivi – tủ lạnh LG, điều hòa, thiết bị vệ sinh Toto/Inax, rèm, tranh và gói setup đón khách thuê (hoặc tương đương).'],
            ],
            'bg_amenities_items_1' => [
                ['title' => 'BỂ BƠI CHUẨN RESORT 25 M (SEMI-OLYMPIC)', 'img' => ''],
                ['title' => 'SÂN PICKLEBALL 1.100 M²', 'img' => ''],
                ['title' => 'PHÒNG CHĂM SÓC SỨC KHỎE CHỦ ĐỘNG', 'img' => ''],
                ['title' => 'VƯỜN ZEN', 'img' => ''],
            ],
            'bg_amenities_items_2' => [
                ['title' => 'VƯỜN ZEN THƯ GIÃN', 'img' => ''],
                ['title' => 'ĐƯỜNG DẠO BỘ VEN SUỐI TỰ NHIÊN', 'img' => ''],
                ['title' => 'BỂ BƠI SINH THÁI DƯỚI TÁN CÂY', 'img' => ''],
                ['title' => 'CÔNG VIÊN CÂY XANH ĐA TẦNG', 'img' => ''],
            ],
            'bg_amenities_items_3' => [
                ['title' => 'SÂN PICKLEBALL 1.100 M²', 'img' => ''],
                ['title' => 'CLUBHOUSE & KHÔNG GIAN CỘNG ĐỒNG', 'img' => ''],
                ['title' => 'KHU VUI CHƠI GIA ĐÌNH & HỒ BƠI', 'img' => ''],
                ['title' => 'CHÒI NGHỈ & KHÔNG GIAN GIAO LƯU', 'img' => ''],
            ],
            'bg_amenities_items_4' => [
                ['title' => 'NHÀ HÀNG & LOUNGE THƯỞNG TRÀ', 'img' => ''],
                ['title' => 'POOL BAR CHUẨN RESORT', 'img' => ''],
                ['title' => 'CAFÉ SÂN VƯỜN VIEW NÚI', 'img' => ''],
                ['title' => 'TIỆN ÍCH CƯ DÂN HÀNG NGÀY', 'img' => ''],
            ],
            'bg_operation_tenants_items' => [
                ['text' => '1. Khách du lịch quốc tế cao cấp yêu thích sống sinh thái, gần gũi bản địa'],
                ['text' => '2. Cộng đồng expat làm việc tại Phú Quốc'],
                ['text' => '3. Người đã hoặc sắp nghỉ hưu, chủ doanh nghiệp cần nơi nghỉ dài ngày'],
            ],
            'bg_operation_asset_cols' => [
                ['title' => '03 NĂM ĐẦU', 'content' => 'Tiền thuê được chi trả trước, khấu trừ trực tiếp vào giá trị gói hoàn thiện nội thất.'],
                ['title' => '02 NĂM TIẾP THEO', 'content' => 'Nhận tiền thuê thanh toán định kỳ theo tiến độ hợp đồng.'],
                ['title' => 'ĐẶC QUYỀN THANH TOÁN SỚM 95% (BIỆT THỰ)', 'content' => 'Lựa chọn gói ưu đãi: Tặng gói Full nội thất + Nhận trước 05 năm tiền thuê + 15 đêm nghỉ dưỡng mỗi năm.'],
                ['title' => "HATA HOMES ASSET CARE\n3 PHƯƠNG THỨC KHAI THÁC LINH HOẠT", 'content' => "• Tự do an cư\n• Tự vận hành cho thuê\n• Ủy thác chủ đầu tư khai thác chuyên nghiệp."],
            ],
            'bg_policy_std_plans' => [
                [
                    'name' => "THANH TOÁN THEO\nTIẾN ĐỘ",
                    'badge' => 'CK 8%',
                    'milestones' => "70% | Chia đều trong / 12 tháng\n25% | Khi nhận / bàn giao\n5% | Khi nhận / sổ hồng",
                ],
                [
                    'name' => "THANH TOÁN SỚM\n50%",
                    'badge' => 'CK 10%',
                    'milestones' => "50% | Trong vòng / 30 ngày\n20% | Trong năm / 2027\n25% | Khi nhận / bàn giao\n5% | Khi nhận / sổ hồng",
                ],
                [
                    'name' => "THANH TOÁN SỚM\n70%",
                    'badge' => 'CK 18%',
                    'milestones' => "70% | Trong vòng / 30 ngày\n25% | Khi nhận / bàn giao\n5% | Khi nhận / sổ hồng",
                ],
            ],
            'bg_dev_brands_row1' => [
                ['name' => 'Blue Ocean Hospitality', 'logo' => ''],
                ['name' => 'Andochine Resort & Spa Phu Quoc', 'logo' => ''],
                ['name' => 'Ando Bistro & Club', 'logo' => ''],
                ['name' => 'Bandia Coffee & Deli', 'logo' => ''],
                ['name' => 'Lagom Phu Quoc', 'logo' => ''],
            ],
            'bg_dev_brands_row2' => [
                ['name' => 'Chillin Coffee Corner', 'logo' => ''],
                ['name' => 'Sabai Sabai Thai Kitchen', 'logo' => ''],
                ['name' => 'Beta Cinemas', 'logo' => ''],
                ['name' => 'The Residence Resort & Villas Phu Quoc', 'logo' => ''],
                ['name' => 'TR Mall', 'logo' => ''],
                ['name' => 'TR Mart', 'logo' => ''],
            ],
            'bg_dev_awards' => [
                ['text' => 'Best Wellness Urban Lifestyle Design – Búng Gội Verdura Estate – DOT Property Awards 2025'],
                ['text' => 'Top 10 Đô thị du lịch, nghỉ dưỡng, giải trí tốt nhất Việt Nam – The Residence Resort & Villas – Real Estate Awards 2026'],
                ['text' => 'Top 10 Đô thị du lịch, nghỉ dưỡng, giải trí tiềm năng nhất Việt Nam – Lamia Garden – Real Estate Awards 2026'],
            ],
            'bg_dev_projects' => [
                ['name' => 'The Residence', 'image' => ''],
                ['name' => 'Lagom', 'image' => ''],
                ['name' => 'Andochine', 'image' => ''],
            ],
            'bg_dev_eco_cols' => [
                ['role' => 'PHÁT TRIỂN DỰ ÁN', 'brand' => 'HATA HOMES'],
                ['role' => 'TỔNG THẦU XÂY DỰNG', 'brand' => 'HATA COS'],
                ['role' => 'QUẢN LÝ VẬN HÀNH', 'brand' => 'BLUE OCEAN HOSPITALITY'],
            ],
            'bg_footer_galleries' => [
                [
                    'title'   => '(1) Tại Búng Gội, Đặc khu Phú Quốc',
                    'address' => 'Clubhouse 01, Búng Gội Verdura Estate, Mặt đường Búng Gội, xã Cửa Dương, đặc khu Phú Quốc, tỉnh An Giang',
                ],
                [
                    'title'   => '(2) Tại Bãi Trường, Đặc khu Phú Quốc',
                    'address' => 'HATA Homes Gallery, tầng 1 TTTM TR Mall, Bãi Trường, đặc khu Phú Quốc, tỉnh An Giang',
                ],
                [
                    'title'   => '(3) Tại trụ sở chính Hà Nội',
                    'address' => 'Tầng 3 - Tòa nhà Sao Mai, số 19 Lê Văn Lương, phường Thanh Xuân, Hà Nội',
                ],
            ],
        ];

        $seededCount = 0;

        foreach ($scalars as $key => $value) {
            $optKey = ThemeOption::getOptionKey($key);
            if (! Setting::has($optKey) || trim((string) Setting::get($optKey)) === '') {
                Setting::set($optKey, $value);
                $seededCount++;
            }
        }

        foreach ($repeaters as $key => $rows) {
            $optKey = ThemeOption::getOptionKey($key);
            if (! Setting::has($optKey) || trim((string) Setting::get($optKey)) === '' || trim((string) Setting::get($optKey)) === '[]') {
                Setting::set($optKey, $this->encodeRepeater($rows));
                $seededCount++;
            }
        }

        Setting::save();

        $this->command?->info(sprintf('LandingThemeOptionsSeeder: seeded %d option keys.', $seededCount));
    }
}
