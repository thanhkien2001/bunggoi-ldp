@php
    $registerImage = theme_option('bg_register_image')
        ? RvMedia::getImageUrl(theme_option('bg_register_image'))
        : asset('themes/ripple/images/register-villa.webp');
    $registerHeading = theme_option('bg_register_heading') ?: 'NHẬN BẢNG GIÁ VÀ GIỎ HÀNG RIÊNG';
    $registerBtnText = theme_option('bg_register_btn') ?: 'NHẬN TÀI LIỆU';
    $contactEndpoint = Route::has('public.send.contact') ? route('public.send.contact') : '#';
@endphp

<section class="s-register" id="dang-ky-nhan-thong-tin">
    <div class="s-register__visual">
        <img src="{{ $registerImage }}" alt="Phối cảnh biệt thự Búng Gội Verdura Estate" loading="lazy">
    </div>

    <div class="s-register__panel ldp-section-cream">
        <div class="s-register__form-wrap js-reveal">
            <h2 class="s-register__heading font-display-semibold fs-heading-md text-primary text-center text-uppercase">
                {{ $registerHeading }}
            </h2>

            <form
                id="js-lead-register-form"
                class="s-register__form"
                action="{{ $contactEndpoint }}"
                method="POST"
                novalidate
            >
                @csrf
                <input type="hidden" name="demand" id="js-demand-input" value="Để ở">

                <div class="s-register__field">
                    <label for="lead-name" class="sr-only">Họ và tên*</label>
                    <input
                        id="lead-name"
                        name="name"
                        type="text"
                        class="s-register__input font-body fs-body-lg"
                        placeholder="Họ và tên*"
                        required
                    >
                </div>

                <div class="s-register__field">
                    <label for="lead-phone" class="sr-only">Số điện thoại*</label>
                    <input
                        id="lead-phone"
                        name="phone"
                        type="tel"
                        class="s-register__input font-body fs-body-lg"
                        placeholder="Số điện thoại*"
                        required
                    >
                </div>

                <div class="s-register__field">
                    <label for="lead-email" class="sr-only">Email</label>
                    <input
                        id="lead-email"
                        name="email"
                        type="email"
                        class="s-register__input font-body fs-body-lg"
                        placeholder="Email"
                    >
                </div>

                <div class="s-register__field">
                    <label for="lead-product" class="sr-only">Dòng sản phẩm quan tâm</label>
                    <input
                        id="lead-product"
                        name="product"
                        type="text"
                        class="s-register__input font-body fs-body-lg"
                        placeholder="Dòng sản phẩm quan tâm"
                    >
                </div>

                <div class="s-register__demand">
                    <span class="font-body fs-body-lg text-dark">Nhu cầu</span>
                    <div class="s-register__demand-options" role="group" aria-label="Chọn nhu cầu">
                        <button type="button" class="s-register__demand-btn font-body fs-body-lg is-active" data-demand="Để ở">Để ở</button>
                        <button type="button" class="s-register__demand-btn font-body fs-body-lg" data-demand="Nghỉ vài ngày">Nghỉ vài ngày</button>
                        <button type="button" class="s-register__demand-btn font-body fs-body-lg" data-demand="Đầu tư cho thuê">Đầu tư cho thuê</button>
                    </div>
                </div>

                <div class="s-register__field">
                    <label for="lead-time" class="sr-only">Khung giờ tiện liên hệ</label>
                    <input
                        id="lead-time"
                        name="contact_time"
                        type="text"
                        class="s-register__input font-body fs-body-lg"
                        placeholder="Khung giờ tiện liên hệ"
                    >
                </div>

                <label class="s-register__consent font-body fs-caption text-dark">
                    <input type="checkbox" name="consent" id="lead-consent" required>
                    <span>Tôi đồng ý nhận tư vấn và chấp thuận Chính sách bảo mật.</span>
                </label>

                <div class="s-register__actions">
                    <button type="submit" class="ldp-btn ldp-btn--green font-body-bold fs-btn text-uppercase">
                        {{ $registerBtnText }}
                    </button>
                </div>

                <p class="s-register__status font-body fs-body-sm" id="js-lead-form-status" aria-live="polite"></p>
            </form>
        </div>
    </div>
</section>
