@php
    $popupMedia = ldp_opt_responsive_media('bg_register_image', 'bg_register_image_mobile', 'themes/ripple/images/register-villa.webp');
    $popupHeading = ldp_opt_text('bg_register_heading', 'NHẬN BẢNG GIÁ VÀ GIỎ HÀNG RIÊNG');
    $popupConsent = ldp_opt_text('bg_register_consent_text', 'Tôi đồng ý nhận tư vấn và chấp thuận Chính sách bảo mật.');
    $popupBtnText = ldp_opt_text('bg_register_btn', 'NHẬN TÀI LIỆU');
    $popupDemands = ldp_opt_repeater('bg_register_demands', [
        ['label' => 'Để ở'],
        ['label' => 'Nghỉ vài ngày'],
        ['label' => 'Đầu tư cho thuê'],
    ]);
    $popupDefaultDemand = $popupDemands[0]['label'] ?? 'Để ở';
    $popupActionUrl = Route::has('public.send.contact') ? route('public.send.contact') : '#';
    $popupThankYouUrl = Route::has('public.thank-you') ? route('public.thank-you') : url('/thank-you');
    $popupFormTs = time();
    $popupFormSig = \App\Http\Middleware\ProtectContactForm::signTimestamp($popupFormTs);
@endphp

<div class="s-reg-popup" id="js-reg-popup" role="dialog" aria-modal="true" aria-labelledby="reg-popup-heading" aria-hidden="true">
    <div class="s-reg-popup__dialog">
        <button type="button" class="s-reg-popup__close" id="js-reg-popup-close" aria-label="Đóng popup đăng ký">&times;</button>

        {{-- Left Column: Architectural Perspective Visual --}}
        <div class="s-reg-popup__media">
            @include('theme.ripple::partials.landing.responsive-picture', [
                'desktop' => $popupMedia['desktop'],
                'mobile'  => $popupMedia['mobile'],
                'alt'     => 'Phối cảnh biệt thự Búng Gội Verdura Estate',
                'class'   => 's-reg-popup__img',
                'attrs'   => 'decoding="async"',
            ])
        </div>

        {{-- Right Column: Cream Registration Form --}}
        <div class="s-reg-popup__panel ldp-section-cream">
            <div class="s-reg-popup__inner">
                <h2 id="reg-popup-heading" class="s-reg-popup__heading font-body-bold text-gradient-heading text-center text-uppercase">
                    {{ $popupHeading }}
                </h2>

                <form
                    id="js-reg-popup-form"
                    class="s-reg-popup__form"
                    action="{{ $popupActionUrl }}"
                    data-thank-you-url="{{ $popupThankYouUrl }}"
                    method="POST"
                    novalidate
                >
                    @csrf
                    <input type="hidden" name="demand" id="js-reg-popup-demand" value="{{ $popupDefaultDemand }}">
                    <input type="hidden" name="_ldp_ts" value="{{ $popupFormTs }}">
                    <input type="hidden" name="_ldp_sig" value="{{ $popupFormSig }}">
                    <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;" aria-hidden="true">
                        <label for="reg-popup-website-url">Website</label>
                        <input type="text" id="reg-popup-website-url" name="website_url" tabindex="-1" autocomplete="off" value="">
                    </div>

                    <div class="s-reg-popup__field">
                        <label for="reg-popup-name" class="s-reg-popup__label font-body text-dark">
                            Họ và tên<span class="text-danger">*</span>
                        </label>
                        <input
                            id="reg-popup-name"
                            name="name"
                            type="text"
                            class="s-reg-popup__input font-body text-dark"
                            autocomplete="name"
                            maxlength="40"
                            required
                        >
                    </div>

                    <div class="s-reg-popup__field">
                        <label for="reg-popup-phone" class="s-reg-popup__label font-body text-dark">
                            Số điện thoại<span class="text-danger">*</span>
                        </label>
                        <input
                            id="reg-popup-phone"
                            name="phone"
                            type="tel"
                            class="s-reg-popup__input font-body text-dark"
                            autocomplete="tel"
                            maxlength="20"
                            required
                        >
                    </div>

                    <div class="s-reg-popup__field">
                        <label for="reg-popup-email" class="s-reg-popup__label font-body text-dark">
                            Email
                        </label>
                        <input
                            id="reg-popup-email"
                            name="email"
                            type="email"
                            class="s-reg-popup__input font-body text-dark"
                            autocomplete="email"
                            maxlength="80"
                        >
                    </div>

                    <div class="s-reg-popup__field">
                        <label for="reg-popup-product" class="s-reg-popup__label font-body text-dark">
                            Dòng sản phẩm quan tâm
                        </label>
                        <input
                            id="reg-popup-product"
                            name="product"
                            type="text"
                            class="s-reg-popup__input font-body text-dark"
                        >
                    </div>

                    <div class="s-reg-popup__field s-reg-popup__field--demand">
                        <span class="s-reg-popup__demand-label font-body text-dark">Nhu cầu</span>
                        <div class="s-reg-popup__demand-group" role="group" aria-label="Chọn nhu cầu">
                            @foreach($popupDemands as $idx => $demand)
                                <button
                                    type="button"
                                    class="s-reg-popup__demand-btn font-body {{ $idx === 0 ? 'is-active' : '' }}"
                                    data-demand="{{ $demand['label'] }}"
                                >
                                    {{ $demand['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="s-reg-popup__field">
                        <label for="reg-popup-time" class="s-reg-popup__label font-body text-dark">
                            Khung giờ tiện liên hệ
                        </label>
                        <input
                            id="reg-popup-time"
                            name="contact_time"
                            type="text"
                            class="s-reg-popup__input font-body text-dark"
                        >
                    </div>

                    <label class="s-reg-popup__consent font-body text-dark">
                        <input type="checkbox" name="consent" id="reg-popup-consent" class="s-reg-popup__checkbox" required>
                        <span class="s-reg-popup__checkbox-box" aria-hidden="true"></span>
                        <span>{{ $popupConsent }}</span>
                    </label>

                    <div class="s-reg-popup__submit-wrap">
                        <button type="submit" class="s-reg-popup__submit ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase">
                            {{ $popupBtnText }}
                        </button>
                    </div>

                    <p class="s-reg-popup__status font-body fs-body-sm text-center" id="js-reg-popup-status" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </div>
</div>
