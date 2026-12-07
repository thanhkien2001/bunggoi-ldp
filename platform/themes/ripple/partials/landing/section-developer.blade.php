@php
    $row1Brands = [
        ['src' => asset('themes/ripple/images/eco-blue-ocean.webp'), 'alt' => 'Blue Ocean Hospitality'],
        ['src' => asset('themes/ripple/images/eco-andochine.webp'), 'alt' => 'Andochine Resort & Spa Phu Quoc'],
        ['src' => asset('themes/ripple/images/eco-ando-bistro.webp'), 'alt' => 'Ando Bistro & Club'],
        ['src' => asset('themes/ripple/images/eco-bandia.webp'), 'alt' => 'Bandia Coffee & Deli'],
        ['src' => asset('themes/ripple/images/eco-lagom.webp'), 'alt' => 'Lagom Phu Quoc'],
    ];

    $row2Brands = [
        ['src' => asset('themes/ripple/images/eco-chillin.webp'), 'alt' => 'Chillin Coffee Corner'],
        ['src' => asset('themes/ripple/images/eco-sabai.webp'), 'alt' => 'Sabai Sabai Thai Kitchen'],
        ['src' => asset('themes/ripple/images/eco-beta.webp'), 'alt' => 'Beta Cinemas'],
        ['src' => asset('themes/ripple/images/eco-the-residence.webp'), 'alt' => 'The Residence Resort & Villas Phu Quoc'],
        ['src' => asset('themes/ripple/images/eco-tr-mall.webp'), 'alt' => 'TR Mall'],
        ['src' => asset('themes/ripple/images/eco-tr-mart.webp'), 'alt' => 'TR Mart'],
    ];
@endphp

<section class="s-developer" id="chu-dau-tu">
    {{-- Band 1: KIẾN TẠO BỞI HATA HOMES + 11 Ecosystem Logos --}}
    <div class="s-developer__band s-developer__band--hata">
        <div class="ldp-container">
            <div class="s-developer__intro text-center js-reveal">
                <h2 class="s-developer__kicker font-body-bold fs-heading-lg text-white text-uppercase">
                    KIẾN TẠO BỞI
                </h2>
                <img
                    src="{{ asset('themes/ripple/images/logo-hata-homes-white.svg') }}"
                    alt="Hata Homes"
                    class="s-developer__logo-hata"
                    loading="lazy"
                >
                <p class="s-developer__tagline font-body-bold fs-title text-white text-uppercase">
                    NHÀ PHÁT TRIỂN BĐS BOUTIQUE HÀNG ĐẦU PHÚ QUỐC
                </p>
                <p class="s-developer__desc font-body fs-body-lg text-white">
                    Thương hiệu phát triển bất động sản Boutique thuộc hệ sinh thái Hata Corp với gần 2 thập kỷ kinh nghiệm tại Phú Quốc. Kết nối phát triển dự án với năng lực xây dựng và vận hành dịch vụ để tạo ra tài sản tối ưu cho khách hàng.
                </p>
            </div>

            <div class="s-developer__brands js-reveal">
                <div class="s-developer__brands-row">
                    @foreach($row1Brands as $brand)
                        <div class="s-developer__brand-item">
                            <img src="{{ $brand['src'] }}" alt="{{ $brand['alt'] }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
                <div class="s-developer__brands-row">
                    @foreach($row2Brands as $brand)
                        <div class="s-developer__brand-item">
                            <img src="{{ $brand['src'] }}" alt="{{ $brand['alt'] }}" loading="lazy">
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
                03 GIẢI THƯỞNG TIÊU BIỂU
            </h3>

            <div class="s-developer__awards js-reveal">
                <article class="s-developer__award-card">
                    <div class="s-developer__award-icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="square" stroke-linejoin="miter">
                            <path d="M14 54V16l18-7v45"/>
                            <path d="M32 28l18 7v19"/>
                            <path d="M21 23h5M21 32h5M21 41h5"/>
                            <path d="M40 42v12"/>
                        </svg>
                    </div>
                    <p class="s-developer__award-text font-body fs-body-lg text-white">
                        Best Wellness Urban Lifestyle Design – Búng Gội Verdura Estate – DOT Property Awards 2025
                    </p>
                </article>

                <article class="s-developer__award-card">
                    <div class="s-developer__award-icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="square" stroke-linejoin="miter">
                            <path d="M18 54V26l7 4v24"/>
                            <path d="M27 54V11l9 6v37"/>
                            <path d="M39 54V29l7 5v20"/>
                        </svg>
                    </div>
                    <p class="s-developer__award-text font-body fs-body-lg text-white">
                        Top 10 Đô thị du lịch, nghỉ dưỡng, giải trí tốt nhất Việt Nam – The Residence Resort &amp; Villas – Real Estate Awards 2026
                    </p>
                </article>

                <article class="s-developer__award-card">
                    <div class="s-developer__award-icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="square" stroke-linejoin="miter">
                            <path d="M18 54V26l7 4v24"/>
                            <path d="M27 54V11l9 6v37"/>
                            <path d="M39 54V29l7 5v20"/>
                        </svg>
                    </div>
                    <p class="s-developer__award-text font-body fs-body-lg text-white">
                        Top 10 Đô thị du lịch, nghỉ dưỡng, giải trí tiềm năng nhất Việt Nam – Lamia Garden – Real Estate Awards 2026
                    </p>
                </article>
            </div>

            <h3 class="s-developer__block-title font-body-bold fs-heading-lg text-white text-center text-uppercase js-reveal">
                CHUỖI DỰ ÁN ĐANG VẬN HÀNH THỰC TẾ TẠI BÃI TRƯỜNG
            </h3>

            <div class="s-developer__projects js-reveal">
                <article class="s-developer__project-card">
                    <img src="{{ asset('themes/ripple/images/project-the-residence.webp') }}" alt="The Residence" loading="lazy">
                    <span class="s-developer__project-name font-body fs-body-lg text-white">The Residence</span>
                </article>

                <article class="s-developer__project-card">
                    <img src="{{ asset('themes/ripple/images/project-lagom.webp') }}" alt="Lagom" loading="lazy">
                    <span class="s-developer__project-name font-body fs-body-lg text-white">Lagom</span>
                </article>

                <article class="s-developer__project-card">
                    <img src="{{ asset('themes/ripple/images/project-andochine.webp') }}" alt="Andochine" loading="lazy">
                    <span class="s-developer__project-name font-body fs-body-lg text-white">Andochine</span>
                </article>
            </div>
        </div>
    </div>

    {{-- Band 3: HỆ SINH THÁI KÍN + BLUE OCEAN HOSPITALITY --}}
    <div class="s-developer__band s-developer__band--ecosystem">
        <div class="ldp-container">
            <h3 class="s-developer__block-title font-body-bold fs-heading-lg text-white text-center text-uppercase js-reveal">
                HỆ SINH THÁI KÍN
            </h3>

            <div class="s-developer__ecosystem js-reveal">
                <div class="s-developer__eco-col">
                    <div class="s-developer__eco-cell font-body fs-body-lg text-white text-uppercase">PHÁT TRIỂN DỰ ÁN</div>
                    <div class="s-developer__eco-cell font-body-bold fs-body-lg text-white text-uppercase">HATA HOMES</div>
                </div>
                <div class="s-developer__eco-col">
                    <div class="s-developer__eco-cell font-body fs-body-lg text-white text-uppercase">TỔNG THẦU XÂY DỰNG</div>
                    <div class="s-developer__eco-cell font-body-bold fs-body-lg text-white text-uppercase">HATA COS</div>
                </div>
                <div class="s-developer__eco-col">
                    <div class="s-developer__eco-cell font-body fs-body-lg text-white text-uppercase">QUẢN LÝ VẬN HÀNH</div>
                    <div class="s-developer__eco-cell font-body-bold fs-body-lg text-white text-uppercase">BLUE OCEAN HOSPITALITY</div>
                </div>
            </div>

            <h3 class="s-developer__block-title s-developer__block-title--bo font-body-bold fs-heading-lg text-white text-center text-uppercase js-reveal">
                BLUE OCEAN HOSPITALITY
            </h3>
            <p class="s-developer__bo-desc font-body fs-body-lg text-white text-center js-reveal">
                Đơn vị quản lý, vận hành nghỉ dưỡng, ẩm thực và giải trí, mang chuẩn mực mới cho trải nghiệm du lịch cao cấp.
            </p>

            <div class="s-developer__ratings js-reveal">
                <div class="s-developer__rating-item">
                    <div class="s-developer__rating-brand font-body-bold fs-body-lg text-white text-uppercase">
                        TỶ LỆ LẤP ĐẦY
                    </div>
                    <strong class="font-body-bold fs-heading-lg text-gold">90%</strong>
                </div>

                <div class="s-developer__rating-item">
                    <div class="s-developer__rating-brand text-white" aria-label="Google">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/>
                        </svg>
                    </div>
                    <strong class="font-body-bold fs-heading-lg text-gold">4,8/5</strong>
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
                    <strong class="font-body-bold fs-heading-lg text-gold">4,9/5</strong>
                </div>

                <div class="s-developer__rating-item">
                    <div class="s-developer__rating-brand text-white">
                        <span class="font-sans-medium fs-body">agoda</span>
                        <span class="s-developer__agoda-dots" aria-hidden="true">
                            <span></span><span></span><span></span><span></span><span></span>
                        </span>
                        <span class="font-sans-bold fs-body">Booking.com</span>
                    </div>
                    <strong class="font-body-bold fs-heading-lg text-gold">9/10</strong>
                </div>
            </div>
        </div>
    </div>
</section>
