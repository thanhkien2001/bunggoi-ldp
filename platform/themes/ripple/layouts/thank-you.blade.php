<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=5, user-scalable=1"/>
    <meta name="robots" content="noindex, nofollow">
    @php
        $seoTitle = ldp_opt_text('bg_thankyou_seo_title', 'Cảm ơn Quý khách - Búng Gội Verdura Estate');
        $seoDesc  = theme_option('bg_seo_description') ?: theme_option('site_description', 'Cảm ơn Quý khách đã đăng ký nhận tư vấn thông tin dự án Búng Gội Verdura Estate.');
        $line1    = ldp_opt_text('bg_thankyou_line_1', 'Thank');
        $line2    = ldp_opt_text('bg_thankyou_line_2', 'you');
        $msg1     = ldp_opt_text('bg_thankyou_message_1', 'Cảm ơn Quý khách đã đăng ký nhận tư vấn thông tin dự án Bung Goi Verdura Estate');
        $msg2     = ldp_opt_text('bg_thankyou_message_2', 'Tư vấn viên chúng tôi sẽ sớm liên hệ với bạn sớm nhất có thể.');
        $backText = trim((string) (theme_option('bg_thankyou_back_text') ?? 'QUAY LẠI TRANG CHỦ'));
        $ldpCssUrl = asset('themes/ripple/css/landing-page.css');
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
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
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
<div class="landing-page-wrapper">
    <main class="s-thankyou ldp-section-cream">
        <div class="s-thankyou__inner">
            <h1 class="s-thankyou__script" aria-label="{{ trim($line1 . ' ' . $line2) }}">
                {{ $line1 }}@if ($line2 !== '')<br>{{ $line2 }}@endif
            </h1>

            <div class="s-thankyou__message font-body">
                @if ($msg1 !== '')
                    <p>{{ $msg1 }}</p>
                @endif
                @if ($msg2 !== '')
                    <p>{{ $msg2 }}</p>
                @endif
            </div>

            @if ($backText !== '')
                <div class="s-thankyou__actions">
                    <a href="{{ url('/') }}" class="s-thankyou__back ldp-btn ldp-btn--green font-body-bold text-uppercase">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>
                        <span>{{ $backText }}</span>
                    </a>
                </div>
            @endif
        </div>
    </main>
</div>
</body>
</html>
