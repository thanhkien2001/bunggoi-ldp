@php
    /**
     * Reusable responsive <picture> helper for Landing Page sections.
     * Uses Mobile asset <= 767px when provided, cleanly falling back to Desktop.
     */
    $tagClass = $class ?? '';
    $desktopSrc = $desktop ?? '';
    $mobileSrc = $mobile ?? '';
    $altText = $alt ?? '';
    $extraAttrs = $attrs ?? '';
@endphp

<picture>
    @if ($mobileSrc !== '')
        <source media="(max-width: 767px)" srcset="{{ $mobileSrc }}">
    @endif
    <img
        src="{{ $desktopSrc }}"
        alt="{{ $altText }}"
        @if ($tagClass !== '') class="{{ $tagClass }}" @endif
        {!! $extraAttrs !!}
    >
</picture>
