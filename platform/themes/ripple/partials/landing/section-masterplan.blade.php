@php
    $masterplanMedia = ldp_opt_responsive_media('bg_masterplan_image', 'bg_masterplan_image_mobile', 'themes/ripple/images/masterplan.webp');
    $masterplanTitle = ldp_opt_text('bg_masterplan_title', 'MẶT BẰNG TỔNG THỂ');
    $masterplanCta = ldp_opt_text('bg_masterplan_cta_text', 'XEM CHI TIẾT TỔNG MẶT BẰNG');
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
            <button
                type="button"
                class="s-masterplan__cta ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase js-masterplan-zoom"
                data-lightbox-src="{{ $masterplanMedia['desktop'] }}"
                @if($masterplanMedia['mobile'] !== '') data-lightbox-mobile-src="{{ $masterplanMedia['mobile'] }}" @endif
                data-lightbox-alt="Chi tiết tổng mặt bằng Búng Gội Verdura Estate"
            >
                <span>{{ $masterplanCta }}</span>
                <svg class="ldp-btn__icon ldp-btn__icon--right" width="26" height="16" viewBox="0 0 28 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 8h25M20 2l6 6-6 6"/>
                </svg>
            </button>
        </div>
    </div>
</section>
