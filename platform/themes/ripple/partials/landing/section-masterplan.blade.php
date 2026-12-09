@php
    $masterplanMedia = ldp_opt_responsive_media('bg_masterplan_image', 'bg_masterplan_image_mobile', 'themes/ripple/images/masterplan.webp');
    $masterplanTitle = ldp_opt_text('bg_masterplan_title', 'MẶT BẰNG TỔNG THỂ');
    $masterplanCta = ldp_opt_text('bg_masterplan_cta_text', 'XEM CHI TIẾT TỔNG MẶT BẰNG');
    $defaultMasterplanPdf = 'https://drive.google.com/uc?export=download&id=1DgnCgvsKSELL_wgRV7YCLVvlQHIJeCyb';

    $uploadedMasterplanRaw = theme_option('bg_masterplan_cta_url');
    if (is_string($uploadedMasterplanRaw) && trim($uploadedMasterplanRaw) !== '') {
        $rawPath = trim($uploadedMasterplanRaw);
        $masterplanCtaUrl = ldp_resolve_storage_url($rawPath);
        if (preg_match('#^https?://drive\.google\.com/file/d/([A-Za-z0-9_-]+)#i', $masterplanCtaUrl, $m)) {
            $masterplanCtaUrl = 'https://drive.google.com/uc?export=download&id=' . $m[1];
        }
        $resolvedHost = strtolower(parse_url($masterplanCtaUrl, PHP_URL_HOST) ?? '');
        $currentHost = strtolower(request()->getHost() ?: '');
        $isExternalDownload = $resolvedHost !== '' && $resolvedHost !== $currentHost;
    } else {
        $masterplanCtaUrl = $defaultMasterplanPdf;
        $isExternalDownload = true;
    }
    $downloadFilename = basename(parse_url($masterplanCtaUrl, PHP_URL_PATH) ?: '') ?: 'Tong-Mat-Bang-Bung-Goi-Verdura-Estate.pdf';
    if ($downloadFilename === 'uc') {
        $downloadFilename = 'Tong-Mat-Bang-Bung-Goi-Verdura-Estate.pdf';
    }
@endphp

<section class="s-masterplan ldp-section-cream" id="mat-bang-tong-the">
    <div class="ldp-container">
        <h2 class="s-masterplan__title font-body-bold fs-heading-lg text-gradient-heading text-center text-uppercase js-reveal">
            {{ $masterplanTitle }}
        </h2>

        <div
            class="s-masterplan__frame js-reveal js-lightbox-trigger"
            data-lightbox-src="{{ $masterplanMedia['desktop'] }}"
            @if($masterplanMedia['mobile'] !== '') data-lightbox-mobile-src="{{ $masterplanMedia['mobile'] }}" @endif
            data-lightbox-alt="Mặt bằng tổng thể Búng Gội Verdura Estate"
        >
            @include('theme.ripple::partials.landing.responsive-picture', [
                'desktop' => $masterplanMedia['desktop'],
                'mobile'  => $masterplanMedia['mobile'],
                'alt'     => 'Mặt bằng tổng thể Búng Gội Verdura Estate',
                'attrs'   => 'loading="lazy"',
            ])
        </div>

        <div class="s-masterplan__cta-wrap js-reveal">
            <a
                href="{{ $masterplanCtaUrl }}"
                @if($isExternalDownload) target="_blank" rel="noopener noreferrer" @endif
                download="{{ $downloadFilename }}"
                class="s-masterplan__cta ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase"
            >
                <span>{{ $masterplanCta }}</span>
                <svg class="ldp-btn__icon ldp-btn__icon--right" width="26" height="16" viewBox="0 0 28 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 8h25M20 2l6 6-6 6"/>
                </svg>
            </a>
        </div>
    </div>
</section>
