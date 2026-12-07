@php
    use Botble\Media\Facades\RvMedia;

    $devKicker = ldp_opt_text('bg_dev_kicker', 'KIẾN TẠO BỞI');
    $devLogo = ldp_opt_media('bg_dev_logo', 'themes/ripple/images/logo-hata-homes-white.svg');
    $devTagline = ldp_opt_text('bg_dev_tagline', 'NHÀ PHÁT TRIỂN BĐS BOUTIQUE HÀNG ĐẦU PHÚ QUỐC');
    $devDesc = ldp_opt_text('bg_dev_desc', 'Thương hiệu phát triển bất động sản Boutique thuộc hệ sinh thái Hata Corp với gần 2 thập kỷ kinh nghiệm tại Phú Quốc. Kết nối phát triển dự án với năng lực xây dựng và vận hành dịch vụ để tạo ra tài sản tối ưu cho khách hàng.');

    $defaultRow1 = [
        ['logo' => asset('themes/ripple/images/eco-blue-ocean.webp'), 'name' => 'Blue Ocean Hospitality'],
        ['logo' => asset('themes/ripple/images/eco-andochine.webp'), 'name' => 'Andochine Resort & Spa Phu Quoc'],
        ['logo' => asset('themes/ripple/images/eco-ando-bistro.webp'), 'name' => 'Ando Bistro & Club'],
        ['logo' => asset('themes/ripple/images/eco-bandia.webp'), 'name' => 'Bandia Coffee & Deli'],
        ['logo' => asset('themes/ripple/images/eco-lagom.webp'), 'name' => 'Lagom Phu Quoc'],
    ];
    $defaultRow2 = [
        ['logo' => asset('themes/ripple/images/eco-chillin.webp'), 'name' => 'Chillin Coffee Corner'],
        ['logo' => asset('themes/ripple/images/eco-sabai.webp'), 'name' => 'Sabai Sabai Thai Kitchen'],
        ['logo' => asset('themes/ripple/images/eco-beta.webp'), 'name' => 'Beta Cinemas'],
        ['logo' => asset('themes/ripple/images/eco-the-residence.webp'), 'name' => 'The Residence Resort & Villas Phu Quoc'],
        ['logo' => asset('themes/ripple/images/eco-tr-mall.webp'), 'name' => 'TR Mall'],
        ['logo' => asset('themes/ripple/images/eco-tr-mart.webp'), 'name' => 'TR Mart'],
    ];

    $resolveBrands = static function (string $key, array $defaults): array {
        $items = ldp_opt_repeater($key);
        if (empty($items)) {
            return $defaults;
        }
        $out = [];
        foreach ($items as $idx => $item) {
            $logoRaw = trim($item['logo'] ?? '');
            $out[] = [
                'name' => $item['name'] ?? '',
                'logo' => $logoRaw !== '' ? RvMedia::getImageUrl($logoRaw) : ($defaults[$idx]['logo'] ?? ''),
            ];
        }

        return $out;
    };

    $row1Brands = $resolveBrands('bg_dev_brands_row1', $defaultRow1);
    $row2Brands = $resolveBrands('bg_dev_brands_row2', $defaultRow2);

    $awardsTitle = ldp_opt_text('bg_dev_awards_title', '03 GIẢI THƯỞNG TIÊU BIỂU');
    $awards = ldp_opt_repeater('bg_dev_awards', [
        ['text' => 'Best Wellness Urban Lifestyle Design – Búng Gội Verdura Estate – DOT Property Awards 2025'],
        ['text' => 'Top 10 Đô thị du lịch, nghỉ dưỡng, giải trí tốt nhất Việt Nam – The Residence Resort & Villas – Real Estate Awards 2026'],
        ['text' => 'Top 10 Đô thị du lịch, nghỉ dưỡng, giải trí tiềm năng nhất Việt Nam – Lamia Garden – Real Estate Awards 2026'],
    ]);

    $projectsTitle = ldp_opt_text('bg_dev_projects_title', 'CHUỖI DỰ ÁN ĐANG VẬN HÀNH THỰC TẾ TẠI BÃI TRƯỜNG');
    $defaultProjects = [
        ['name' => 'The Residence', 'image' => asset('themes/ripple/images/project-the-residence.webp')],
        ['name' => 'Lagom', 'image' => asset('themes/ripple/images/project-lagom.webp')],
        ['name' => 'Andochine', 'image' => asset('themes/ripple/images/project-andochine.webp')],
    ];
    $rawProjects = ldp_opt_repeater('bg_dev_projects');
    $projects = [];
    if (! empty($rawProjects)) {
        foreach ($rawProjects as $idx => $p) {
            $imgRaw = trim($p['image'] ?? '');
            $projects[] = [
                'name'  => $p['name'] ?? '',
                'image' => $imgRaw !== '' ? RvMedia::getImageUrl($imgRaw) : ($defaultProjects[$idx]['image'] ?? $defaultProjects[0]['image']),
            ];
        }
    } else {
        $projects = $defaultProjects;
    }

    $ecoTitle = ldp_opt_text('bg_dev_eco_title', 'HỆ SINH THÁI KÍN');
    $ecoCols = ldp_opt_repeater('bg_dev_eco_cols', [
        ['role' => 'PHÁT TRIỂN DỰ ÁN', 'brand' => 'HATA HOMES'],
        ['role' => 'TỔNG THẦU XÂY DỰNG', 'brand' => 'HATA COS'],
        ['role' => 'QUẢN LÝ VẬN HÀNH', 'brand' => 'BLUE OCEAN HOSPITALITY'],
    ]);

    $boTitle = ldp_opt_text('bg_dev_bo_title', 'BLUE OCEAN HOSPITALITY');
    $boDesc = ldp_opt_text('bg_dev_bo_desc', 'Đơn vị quản lý, vận hành nghỉ dưỡng, ẩm thực và giải trí, mang chuẩn mực mới cho trải nghiệm du lịch cao cấp.');
    $rate1Label = ldp_opt_text('bg_dev_rate_1_label', 'TỶ LỆ LẤP ĐẦY');
    $rate1Val = ldp_opt_text('bg_dev_rate_1_val', '90%');
    $rate2Val = ldp_opt_text('bg_dev_rate_2_val', '4,8/5');
    $rate3Val = ldp_opt_text('bg_dev_rate_3_val', '4,9/5');
    $rate4Val = ldp_opt_text('bg_dev_rate_4_val', '9/10');
@endphp

<section class="s-developer" id="chu-dau-tu">
    {{-- Band 1: KIẾN TẠO BỞI HATA HOMES + 11 Ecosystem Logos --}}
    <div class="s-developer__band s-developer__band--hata">
        <div class="ldp-container">
            <div class="s-developer__intro text-center js-reveal">
                <h2 class="s-developer__kicker font-body-bold fs-heading-lg text-white text-uppercase">
                    {{ $devKicker }}
                </h2>
                <img
                    src="{{ $devLogo }}"
                    alt="Hata Homes"
                    class="s-developer__logo-hata"
                    loading="lazy"
                >
                <p class="s-developer__tagline font-body-bold fs-title text-white text-uppercase">
                    {{ $devTagline }}
                </p>
                <p class="s-developer__desc font-body fs-body-lg text-white">
                    {{ $devDesc }}
                </p>
            </div>

            <div class="s-developer__brands js-reveal">
                <div class="s-developer__brands-row">
                    @foreach($row1Brands as $brand)
                        <div class="s-developer__brand-item">
                            <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
                <div class="s-developer__brands-row">
                    @foreach($row2Brands as $brand)
                        <div class="s-developer__brand-item">
                            <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Band 2: 03 GIẢI THƯỞNG TIÊU BIỂU + CHUỖI DỰ ÁN TẠI BÃI TRƯỜNG --}}
    <div class="s-developer__band s-developer__band--awards">
        <div class="ldp-container">
            <h3 class="s-developer__block-title font-body-bold fs-heading-lg text-white text-center text-uppercase js-reveal">
                {{ $awardsTitle }}
            </h3>

            <div class="s-developer__awards js-reveal">
                @foreach($awards as $idx => $award)
                    <article class="s-developer__award-card">
                        <div class="s-developer__award-icon" aria-hidden="true">
                            @if($idx === 0)
                                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="square" stroke-linejoin="miter">
                                    <path d="M14 54V16l18-7v45"/>
                                    <path d="M32 28l18 7v19"/>
                                    <path d="M21 23h5M21 32h5M21 41h5"/>
                                    <path d="M40 42v12"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="square" stroke-linejoin="miter">
                                    <path d="M18 54V26l7 4v24"/>
                                    <path d="M27 54V11l9 6v37"/>
                                    <path d="M39 54V29l7 5v20"/>
                                </svg>
                            @endif
                        </div>
                        <p class="s-developer__award-text font-body fs-body-lg text-white">
                            {{ $award['text'] ?? '' }}
                        </p>
                    </article>
                @endforeach
            </div>

            <h3 class="s-developer__block-title font-body-bold fs-heading-lg text-white text-center text-uppercase js-reveal">
                {{ $projectsTitle }}
            </h3>

            <div class="s-developer__projects js-reveal">
                @foreach($projects as $proj)
                    <article class="s-developer__project-card">
                        <img src="{{ $proj['image'] }}" alt="{{ $proj['name'] }}" loading="lazy">
                        <span class="s-developer__project-name font-body fs-body-lg text-white">{{ $proj['name'] }}</span>
                    </article>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Band 3: HỆ SINH THÁI KÍN + BLUE OCEAN HOSPITALITY --}}
    <div class="s-developer__band s-developer__band--ecosystem">
        <div class="ldp-container">
            <h3 class="s-developer__block-title font-body-bold fs-heading-lg text-white text-center text-uppercase js-reveal">
                {{ $ecoTitle }}
            </h3>

            <div class="s-developer__ecosystem js-reveal">
                @foreach($ecoCols as $col)
                    <div class="s-developer__eco-col">
                        <div class="s-developer__eco-cell font-body fs-body-lg text-white text-uppercase">{{ $col['role'] ?? '' }}</div>
                        <div class="s-developer__eco-cell font-body-bold fs-body-lg text-white text-uppercase">{{ $col['brand'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>

            <h3 class="s-developer__block-title s-developer__block-title--bo font-body-bold fs-heading-lg text-white text-center text-uppercase js-reveal">
                {{ $boTitle }}
            </h3>
            <p class="s-developer__bo-desc font-body fs-body-lg text-white text-center js-reveal">
                {{ $boDesc }}
            </p>

            <div class="s-developer__ratings js-reveal">
                <div class="s-developer__rating-item">
                    <div class="s-developer__rating-brand font-body-bold fs-body-lg text-white text-uppercase">
                        {{ $rate1Label }}
                    </div>
                    <strong class="font-body-bold fs-heading-lg text-gold">{{ $rate1Val }}</strong>
                </div>

                <div class="s-developer__rating-item">
                    <div class="s-developer__rating-brand text-white" aria-label="Google">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/>
                        </svg>
                    </div>
                    <strong class="font-body-bold fs-heading-lg text-gold">{{ $rate2Val }}</strong>
                </div>

                <div class="s-developer__rating-item">
                    <div class="s-developer__rating-brand text-white">
                        <svg width="42" height="28" viewBox="0 0 48 30" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <circle cx="14" cy="17" r="8"/>
                            <circle cx="34" cy="17" r="8"/>
                            <circle cx="14" cy="17" r="3" fill="currentColor"/>
                            <circle cx="34" cy="17" r="3" fill="currentColor"/>
                            <path d="M6 10c4-4 12-6 18-6s14 2 18 6"/>
                            <path d="M24 20l-3 5h6l-3-5z" fill="currentColor"/>
                        </svg>
                        <span class="font-sans-bold fs-body">Tripadvisor</span>
                    </div>
                    <strong class="font-body-bold fs-heading-lg text-gold">{{ $rate3Val }}</strong>
                </div>

                <div class="s-developer__rating-item">
                    <div class="s-developer__rating-brand text-white">
                        <span class="font-sans-medium fs-body">agoda</span>
                        <span class="s-developer__agoda-dots" aria-hidden="true">
                            <span></span><span></span><span></span><span></span><span></span>
                        </span>
                        <span class="font-sans-bold fs-body">Booking.com</span>
                    </div>
                    <strong class="font-body-bold fs-heading-lg text-gold">{{ $rate4Val }}</strong>
                </div>
            </div>
        </div>
    </div>
</section>
