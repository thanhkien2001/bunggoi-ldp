@php
    $heroMedia = ldp_opt_responsive_media(
        'bg_hero_image',
        'bg_hero_image_mobile',
        'themes/ripple/images/hero-entrance.webp',
        'themes/ripple/images/hero-entrance-mobile.webp'
    );
    $heroAlt = ldp_opt_text('bg_hero_alt', 'Cổng chào Búng Gội Verdura Estate - Urban Retreat in Phu Quoc');
@endphp

<section class="s-hero" id="top">
    <div class="s-hero__media">
        @include('theme.ripple::partials.landing.responsive-picture', [
            'desktop' => $heroMedia['desktop'],
            'mobile'  => $heroMedia['mobile'],
            'alt'     => $heroAlt,
            'class'   => 's-hero__img',
            'attrs'   => 'fetchpriority="high"',
        ])
    </div>
</section>
