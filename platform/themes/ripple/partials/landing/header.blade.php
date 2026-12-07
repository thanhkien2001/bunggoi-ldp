@php
    $headerLogo = theme_option('bg_logo_header')
        ? RvMedia::getImageUrl(theme_option('bg_logo_header'))
        : asset('themes/ripple/images/logo-bunggoi-header.svg');
    $hotline = theme_option('bg_hotline') ?: '0903.40.61.86';
    $hotlineTel = preg_replace('/[^0-9+]/', '', $hotline);
@endphp

<header class="ldp-header" id="ldp-header">
    <div class="ldp-container ldp-header__inner">
        {{-- Left Navigation --}}
        <nav class="ldp-header__nav ldp-header__nav--left" aria-label="Điều hướng trái">
            <a href="#tong-quan" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">TỔNG QUAN</a>
            <a href="#vi-tri" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">VỊ TRÍ</a>
            <a href="#san-pham" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">SẢN PHẨM</a>
            <a href="#tien-ich" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">TIỆN ÍCH</a>
        </nav>

        {{-- Center Logo --}}
        <a href="#top" class="ldp-header__logo" aria-label="Búng Gội Verdura Estate">
            <img src="{{ $headerLogo }}" alt="Búng Gội Verdura Estate">
        </a>

        {{-- Right Navigation --}}
        <nav class="ldp-header__nav ldp-header__nav--right" aria-label="Điều hướng phải">
            <a href="#luu-tru-dai-ngay" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">LƯU TRÚ DÀI NGÀY</a>
            <a href="#chinh-sach" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">CHÍNH SÁCH</a>
            <a href="#chu-dau-tu" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">CHỦ ĐẦU TƯ</a>
            <a href="#lien-he" class="ldp-header__link font-body-bold fs-nav text-dark text-uppercase">LIÊN HỆ</a>
        </nav>

        {{-- Mobile Hamburger --}}
        <button type="button" class="ldp-header__burger" id="js-mobile-menu-toggle" aria-label="Mở menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    {{-- Mobile Drawer --}}
    <nav class="ldp-header__drawer" id="js-mobile-menu-drawer" aria-label="Menu di động">
        <a href="#tong-quan" class="font-body-bold fs-body text-dark text-uppercase">TỔNG QUAN</a>
        <a href="#vi-tri" class="font-body-bold fs-body text-dark text-uppercase">VỊ TRÍ</a>
        <a href="#san-pham" class="font-body-bold fs-body text-dark text-uppercase">SẢN PHẨM</a>
        <a href="#tien-ich" class="font-body-bold fs-body text-dark text-uppercase">TIỆN ÍCH</a>
        <a href="#luu-tru-dai-ngay" class="font-body-bold fs-body text-dark text-uppercase">LƯU TRÚ DÀI NGÀY</a>
        <a href="#chinh-sach" class="font-body-bold fs-body text-dark text-uppercase">CHÍNH SÁCH</a>
        <a href="#chu-dau-tu" class="font-body-bold fs-body text-dark text-uppercase">CHỦ ĐẦU TƯ</a>
        <a href="#lien-he" class="font-body-bold fs-body text-dark text-uppercase">LIÊN HỆ</a>
    </nav>
</header>

{{-- Floating Right Contact Buttons --}}
<div class="ldp-floating-actions" aria-label="Liên hệ nhanh">
    <a href="tel:{{ $hotlineTel }}" class="ldp-floating-actions__btn" aria-label="Gọi hotline {{ $hotline }}" title="Hotline: {{ $hotline }}">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
        </svg>
    </a>
    <a href="#dang-ky-nhan-thong-tin" class="ldp-floating-actions__btn" aria-label="Đăng ký nhận bảng giá" title="Đăng ký nhận bảng giá">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M4.2 5h15.6C21 5 22 6 22 7.2v9.6c0 1.2-1 2.2-2.2 2.2H4.2C3 19 2 18 2 16.8V7.2C2 6 3 5 4.2 5zm-.3 2.5v.35l8.1 5.25 8.1-5.25V7.5L12 12.65 3.9 7.5z"/>
        </svg>
    </a>
</div>
