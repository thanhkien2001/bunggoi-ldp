@php
    $masterplanImg = theme_option('bg_masterplan_image')
        ? RvMedia::getImageUrl(theme_option('bg_masterplan_image'))
        : asset('themes/ripple/images/masterplan.webp');
@endphp

<section class="s-masterplan ldp-section-cream" id="mat-bang-tong-the">
    <div class="ldp-container">
        <h2 class="s-masterplan__title font-display-semibold fs-heading-xl text-primary text-center text-uppercase js-reveal">
            MẶT BẰNG TỔNG THỂ
        </h2>

        <div
            class="s-masterplan__frame js-reveal js-lightbox-trigger"
            data-lightbox-src="{{ $masterplanImg }}"
            data-lightbox-alt="Mặt bằng tổng thể Búng Gội Verdura Estate"
        >
            <img src="{{ $masterplanImg }}" alt="Mặt bằng tổng thể Búng Gội Verdura Estate" loading="lazy">
        </div>

        <div class="s-masterplan__cta js-reveal">
            <button
                type="button"
                class="ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase js-masterplan-zoom"
                data-lightbox-src="{{ $masterplanImg }}"
                data-lightbox-alt="Chi tiết tổng mặt bằng Búng Gội Verdura Estate"
            >
                <span>XEM CHI TIẾT TỔNG MẶT BẰNG</span>
                <svg class="ldp-btn__icon ldp-btn__icon--right" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 12h14M13 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</section>
