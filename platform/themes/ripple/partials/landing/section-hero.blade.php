@php
    $heroImage = theme_option('bg_hero_image')
        ? RvMedia::getImageUrl(theme_option('bg_hero_image'))
        : asset('themes/ripple/images/hero-entrance.webp');
@endphp

<section class="s-hero" id="top">
    <div class="s-hero__media">
        <img
            src="{{ $heroImage }}"
            alt="Cổng chào Búng Gội Verdura Estate - Urban Retreat in Phu Quoc"
            class="s-hero__img"
            fetchpriority="high"
        >
    </div>
</section>
