<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=5, user-scalable=1"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>document.documentElement.classList.add('ldp-js');</script>
    <title>{{ theme_option('bg_seo_title') ?: theme_option('site_title', 'Búng Gội Verdura Estate - Urban Retreat in Phu Quoc') }}</title>
    <meta name="description" content="{{ theme_option('bg_seo_description') ?: theme_option('site_description', 'Búng Gội Verdura Estate - Nhà vườn và biệt thự ven suối tại Phú Quốc do Hata Homes phát triển, Blue Ocean Hospitality vận hành.') }}">
    @php
        $ldpCssUrl  = asset('themes/ripple/css/landing-page.css');
        $ldpJsUrl   = asset('themes/ripple/js/landing-page.js');
        $faviconUrl = ldp_opt_media('favicon', 'themes/ripple/images/favicon-bunggoi.svg');
        $faviconExt = strtolower(pathinfo(parse_url($faviconUrl, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
        $faviconMime = match ($faviconExt) {
            'svg'   => 'image/svg+xml',
            'png'   => 'image/png',
            'webp'  => 'image/webp',
            'ico'   => 'image/x-icon',
            default => 'image/png',
        };
    @endphp
    @if ($faviconUrl)
        <link rel="icon" type="{{ $faviconMime }}" href="{{ $faviconUrl }}">
        <link rel="shortcut icon" href="{{ $faviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @endif
    <link rel="stylesheet" href="{{ $ldpCssUrl }}?v={{ file_exists(public_path('themes/ripple/css/landing-page.css')) ? filemtime(public_path('themes/ripple/css/landing-page.css')) : time() }}">
    <!-- Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WS9HKM8T"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
</head>
<body @if (BaseHelper::isRtlEnabled()) dir="rtl" @endif>

{{-- Brand intro curtain (removed by motion.js; auto-dismisses via CSS fail-safe if JS is unavailable) --}}
<div class="ldp-intro" id="js-ldp-intro" aria-hidden="true">
    <div class="ldp-intro__inner">
        <img class="ldp-intro__logo" src="{{ ldp_opt_media('bg_logo_header', 'themes/ripple/images/logo-bunggoi-header.svg') }}" alt="">
        <span class="ldp-intro__line"></span>
    </div>
</div>

<div class="landing-page-wrapper">
    {{-- Header & Floating Contact Actions --}}
    {!! Theme::partial('landing.header') !!}

    <main>
        {{-- Section 1: Hero Entrance Banner --}}
        {!! Theme::partial('landing.section-hero') !!}

        {{-- Section 2: Lead Registration Form + Villa Perspective --}}
        {!! Theme::partial('landing.section-register') !!}

        {{-- Section 3: Urban Retreat In Phu Quoc --}}
        {!! Theme::partial('landing.section-retreat') !!}

        {{-- Section 4: Tổng Quan Dự Án --}}
        {!! Theme::partial('landing.section-overview') !!}

        {{-- Section 5: Vị Trí Giao Điểm Trung Tâm --}}
        {!! Theme::partial('landing.section-location') !!}

        {{-- Section 6: 6 Dòng Sản Phẩm --}}
        {!! Theme::partial('landing.section-products') !!}

        {{-- Section 7: Mặt Bằng Tổng Thể --}}
        {!! Theme::partial('landing.section-masterplan') !!}

        {{-- Section 8: Không Gian Sống & 3 Gói Bàn Giao --}}
        {!! Theme::partial('landing.section-living-packages') !!}

        {{-- Section 9: 8.000m² Tiện Ích --}}
        {!! Theme::partial('landing.section-amenities') !!}

        {{-- Section 10: Vận Hành Lưu Trú Dài Ngày --}}
        {!! Theme::partial('landing.section-operation') !!}

        {{-- Section 11: Chính Sách Bán Hàng & Ngân Hàng Đối Tác --}}
        {!! Theme::partial('landing.section-policy') !!}

        {{-- Section 12: Chủ Đầu Tư Hata Homes & Hệ Sinh Thái --}}
        {!! Theme::partial('landing.section-developer') !!}
    </main>

    {{-- Section 13: Footer --}}
    {!! Theme::partial('landing.section-footer') !!}

    {{-- Shared Lightbox Modal for Floorplans, Map, Masterplan & Gallery --}}
    <div class="ldp-modal" id="js-ldp-lightbox" role="dialog" aria-modal="true" aria-label="Xem ảnh phóng to">
        <button type="button" class="ldp-modal__close" id="js-ldp-lightbox-close" aria-label="Đóng">&times;</button>
        <div class="ldp-modal__stage" id="js-ldp-lightbox-stage">
            <img src="" alt="" id="js-ldp-lightbox-img" draggable="false">
        </div>
        <div class="ldp-modal__controls" role="toolbar" aria-label="Điều khiển phóng to thu nhỏ">
            <button type="button" class="ldp-modal__tool-btn" id="js-ldp-lightbox-zoom-out" aria-label="Thu nhỏ" title="Thu nhỏ (-)">&minus;</button>
            <button type="button" class="ldp-modal__zoom-level" id="js-ldp-lightbox-reset" title="Đặt lại 100%">100%</button>
            <button type="button" class="ldp-modal__tool-btn" id="js-ldp-lightbox-zoom-in" aria-label="Phóng to" title="Phóng to (+)">+</button>
        </div>
    </div>

    {{-- Lead Registration Popup Modal (#dang-ky-nhan-thong-tin / #dang-ki-nhan-thong-tin) --}}
    {!! Theme::partial('landing.register-popup') !!}
</div>

<script src="{{ $ldpJsUrl }}?v={{ file_exists(public_path('themes/ripple/js/landing-page.js')) ? filemtime(public_path('themes/ripple/js/landing-page.js')) : time() }}"></script>
</body>
</html>
