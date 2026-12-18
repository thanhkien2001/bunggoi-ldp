@php
    $registerMedia = ldp_opt_responsive_media('bg_register_image', 'bg_register_image_mobile', 'themes/ripple/images/register-villa.webp');
    $registerHeading = ldp_opt_text('bg_register_heading', 'NHẬN BẢNG GIÁ VÀ GIỎ HÀNG RIÊNG');
    $registerConsent = ldp_opt_text('bg_register_consent_text', 'Tôi đồng ý nhận tư vấn và chấp thuận Chính sách bảo mật.');
    $registerBtnText = ldp_opt_text('bg_register_btn', 'NHẬN TÀI LIỆU');
    $demands = ldp_opt_repeater('bg_register_demands', [
        ['label' => 'Để ở'],
        ['label' => 'Nghỉ vài ngày'],
        ['label' => 'Đầu tư cho thuê'],
    ]);
    $defaultDemand = $demands[0]['label'] ?? 'Để ở';
    $contactEndpoint = Route::has('public.send.contact') ? route('public.send.contact') : '#';
    $thankYouUrl = Route::has('public.thank-you') ? route('public.thank-you') : url('/thank-you');
    $formTs = time();
    $formSig = \App\Http\Middleware\ProtectContactForm::signTimestamp($formTs);
@endphp

<section class="s-lead" id="dang-ky-nhan-thong-tin">
    {{-- Left Villa Perspective Visual --}}
    <div class="s-lead__media">
        @include('theme.ripple::partials.landing.responsive-picture', [
            'desktop' => $registerMedia['desktop'],
            'mobile'  => $registerMedia['mobile'],
            'alt'     => 'Phối cảnh biệt thự Búng Gội Verdura Estate',
            'class'   => 's-lead__img',
            'attrs'   => 'loading="lazy"',
        ])
    </div>

    {{-- Right Cream Registration Panel --}}
    <div class="s-lead__panel ldp-section-cream">
        <div class="s-lead__inner js-reveal">
            <h2 class="s-lead__heading font-body-bold fs-form-heading text-gradient-heading text-center text-uppercase">
                {{ $registerHeading }}
            </h2>

            <form
                id="js-lead-form"
                class="s-lead__form"
                action="{{ $contactEndpoint }}"
                data-thank-you-url="{{ $thankYouUrl }}"
                method="POST"
                novalidate
            >
                @csrf
                <input type="hidden" name="demand" id="js-lead-demand" value="{{ $defaultDemand }}">
                <input type="hidden" name="_ldp_ts" value="{{ $formTs }}">
                <input type="hidden" name="_ldp_sig" value="{{ $formSig }}">
                <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;" aria-hidden="true">
                    <label for="lead-website-url">Website</label>
                    <input type="text" id="lead-website-url" name="website_url" tabindex="-1" autocomplete="off" value="">
                </div>

                {{-- Họ và tên* --}}
                <div class="s-lead__field">
                    <label for="lead-name" class="s-lead__label font-body fs-body-lg text-dark">
                        Họ và tên<span class="text-danger">*</span>
                    </label>
                    <input
                        id="lead-name"
                        name="name"
                        type="text"
                        class="s-lead__input font-body fs-body-lg text-dark"
                        autocomplete="name"
                        maxlength="40"
                        required
                    >
                </div>

                {{-- Số điện thoại* --}}
                <div class="s-lead__field">
                    <label for="lead-phone" class="s-lead__label font-body fs-body-lg text-dark">
                        Số điện thoại<span class="text-danger">*</span>
                    </label>
                    <input
                        id="lead-phone"
                        name="phone"
                        type="tel"
                        class="s-lead__input font-body fs-body-lg text-dark"
                        autocomplete="tel"
                        maxlength="20"
                        required
                    >
                </div>

                {{-- Email --}}
                <div class="s-lead__field">
                    <label for="lead-email" class="s-lead__label font-body fs-body-lg text-dark">
                        Email
                    </label>
                    <input
                        id="lead-email"
                        name="email"
                        type="email"
                        class="s-lead__input font-body fs-body-lg text-dark"
                        autocomplete="email"
                        maxlength="80"
                    >
                </div>

                {{-- Dòng sản phẩm quan tâm --}}
                <div class="s-lead__field">
                    <label for="lead-product" class="s-lead__label font-body fs-body-lg text-dark">
                        Dòng sản phẩm quan tâm
                    </label>
                    <input
                        id="lead-product"
                        name="product"
                        type="text"
                        class="s-lead__input font-body fs-body-lg text-dark"
                    >
                </div>

                {{-- Nhu cầu --}}
                <div class="s-lead__field s-lead__field--demand">
                    <span class="s-lead__demand-label font-body fs-body-lg text-dark">Nhu cầu</span>
                    <div class="s-lead__demand-group" role="group" aria-label="Chọn nhu cầu">
                        @foreach($demands as $idx => $demand)
                            <button type="button" class="s-lead__demand-btn font-body fs-body-lg {{ $idx === 0 ? 'is-active' : '' }}" data-demand="{{ $demand['label'] }}">
                                {{ $demand['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Khung giờ tiện liên hệ --}}
                <div class="s-lead__field">
                    <label for="lead-time" class="s-lead__label font-body fs-body-lg text-dark">
                        Khung giờ tiện liên hệ
                    </label>
                    <input
                        id="lead-time"
                        name="contact_time"
                        type="text"
                        class="s-lead__input font-body fs-body-lg text-dark"
                    >
                </div>

                {{-- Checkbox Chính sách bảo mật --}}
                <label class="s-lead__consent font-body fs-caption text-dark">
                    <input type="checkbox" name="consent" id="lead-consent" class="s-lead__checkbox" required>
                    <span class="s-lead__checkbox-box" aria-hidden="true"></span>
                    <span>{{ $registerConsent }}</span>
                </label>

                {{-- CTA Button --}}
                <div class="s-lead__submit-wrap">
                    <button type="submit" class="s-lead__submit ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase">
                        {{ $registerBtnText }}
                    </button>
                </div>

                <p class="s-lead__status font-body fs-body-sm text-center" id="js-lead-status" aria-live="polite"></p>
            </form>
        </div>
    </div>
</section>
