<?php

use Botble\Base\Facades\Form;
use Botble\Base\Facades\MetaBox;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Forms\FormHelper;
use Botble\Blog\Models\Post;
use Botble\Media\Facades\RvMedia;
use Botble\Page\Models\Page;
use Botble\Theme\Facades\Theme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request as IlluminateRequest;
use Theme\Ripple\Fields\ThemeIconField;

register_page_template([
    'no-sidebar' => __('No sidebar'),
    'landing-page' => __('Landing Page'),
]);

register_sidebar([
    'id' => 'top_sidebar',
    'name' => __('Top sidebar'),
    'description' => __('Area for widgets on the top sidebar'),
]);

register_sidebar([
    'id' => 'footer_sidebar',
    'name' => __('Footer sidebar'),
    'description' => __('Area for footer widgets'),
]);

RvMedia::setUploadPathAndURLToPublic();
RvMedia::addSize('featured', 565, 375)->addSize('medium', 540, 360);

add_filter(BASE_FILTER_BEFORE_RENDER_FORM, function (FormAbstract $form, Model $data): FormAbstract {
    switch (get_class($data)) {
        case Post::class:
        case Page::class:
            $bannerImage = MetaBox::getMetaData($data, 'banner_image', true);

            $form
                ->addAfter('image', 'banner_image', is_in_admin(true) ? 'mediaImage' : 'customImage', [
                    'label' => __('Banner image (1920x170px)'),
                    'label_attr' => ['class' => 'control-label'],
                    'value' => $bannerImage,
                ]);

            break;
    }

    return $form;
}, 124, 3);

add_action(
    [BASE_ACTION_AFTER_CREATE_CONTENT, BASE_ACTION_AFTER_UPDATE_CONTENT],
    function (string $type, IlluminateRequest $request, Model $object): void {
        switch (get_class($object)) {
            case Post::class:
            case Page::class:
                if ($request->has('banner_image')) {
                    MetaBox::saveMetaBoxData($object, 'banner_image', $request->input('banner_image'));
                }

                break;
        }
    },
    175,
    3
);

Form::component('themeIcon', Theme::getThemeNamespace() . '::partials.icons-field', [
    'name',
    'value' => null,
    'attributes' => [],
]);

add_filter('form_custom_fields', function (FormAbstract $form, FormHelper $formHelper): FormAbstract {
    if (! $formHelper->hasCustomField('themeIcon')) {
        $form->addCustomField('themeIcon', ThemeIconField::class);
    }

    return $form;
}, 29, 2);

app()->booted(function () {
    \Botble\Base\Facades\DashboardMenu::removeItem('cms-plugins-block')
        ->removeItem('cms-core-member')
        ->removeItem('cms-core-plugins');
});

// ─── Búng Gội Verdura Estate Landing Page Theme Options ───────────────────────

theme_option()
    ->setSection([
        'title'      => 'LDP Búng Gội: Chung & Liên Hệ',
        'desc'       => 'Cấu hình chung, SEO, Logo, Hotline & Mạng xã hội cho Landing Page',
        'priority'   => 10,
        'id'         => 'opt-section-bg-general',
        'subsection' => true,
        'icon'       => 'fa fa-leaf',
        'fields'     => [
            [
                'id'         => 'bg_seo_title',
                'type'       => 'text',
                'label'      => 'SEO Title',
                'attributes' => [
                    'name'    => 'bg_seo_title',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'Búng Gội Verdura Estate - Urban Retreat in Phu Quoc',
                    ],
                ],
            ],
            [
                'id'         => 'bg_seo_description',
                'type'       => 'textarea',
                'label'      => 'SEO Description',
                'attributes' => [
                    'name'    => 'bg_seo_description',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'rows'        => 3,
                        'placeholder' => 'Nhà vườn và biệt thự ven suối do Hata Homes phát triển, Blue Ocean Hospitality vận hành tại Phú Quốc.',
                    ],
                ],
            ],
            [
                'id'         => 'bg_logo_header',
                'type'       => 'mediaImage',
                'label'      => 'Logo Header',
                'attributes' => [
                    'name'  => 'bg_logo_header',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'bg_logo_footer',
                'type'       => 'mediaImage',
                'label'      => 'Logo Footer (Trắng)',
                'attributes' => [
                    'name'  => 'bg_logo_footer',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'bg_hotline',
                'type'       => 'text',
                'label'      => 'Hotline',
                'attributes' => [
                    'name'    => 'bg_hotline',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => '0903.40.61.86',
                    ],
                ],
            ],
            [
                'id'         => 'bg_social_fb',
                'type'       => 'url',
                'label'      => 'Link Facebook',
                'attributes' => [
                    'name'    => 'bg_social_fb',
                    'value'   => null,
                    'options' => ['class' => 'form-control', 'placeholder' => 'https://facebook.com/...'],
                ],
            ],
            [
                'id'         => 'bg_social_yt',
                'type'       => 'url',
                'label'      => 'Link YouTube',
                'attributes' => [
                    'name'    => 'bg_social_yt',
                    'value'   => null,
                    'options' => ['class' => 'form-control', 'placeholder' => 'https://youtube.com/...'],
                ],
            ],
            [
                'id'         => 'bg_social_tt',
                'type'       => 'url',
                'label'      => 'Link TikTok',
                'attributes' => [
                    'name'    => 'bg_social_tt',
                    'value'   => null,
                    'options' => ['class' => 'form-control', 'placeholder' => 'https://tiktok.com/...'],
                ],
            ],
            [
                'id'         => 'bg_social_zalo',
                'type'       => 'url',
                'label'      => 'Link Zalo',
                'attributes' => [
                    'name'    => 'bg_social_zalo',
                    'value'   => null,
                    'options' => ['class' => 'form-control', 'placeholder' => 'https://zalo.me/0903406186'],
                ],
            ],
            [
                'id'         => 'bg_social_in',
                'type'       => 'url',
                'label'      => 'Link LinkedIn',
                'attributes' => [
                    'name'    => 'bg_social_in',
                    'value'   => null,
                    'options' => ['class' => 'form-control', 'placeholder' => 'https://linkedin.com/...'],
                ],
            ],
        ],
    ])
    ->setSection([
        'title'      => 'LDP Búng Gội: Hình Ảnh & Nội Dung',
        'desc'       => 'Tùy chỉnh hình ảnh chính và thông điệp từng Section của Landing Page',
        'priority'   => 11,
        'id'         => 'opt-section-bg-media',
        'subsection' => true,
        'icon'       => 'fa fa-image',
        'fields'     => [
            [
                'id'         => 'bg_hero_image',
                'type'       => 'mediaImage',
                'label'      => 'S1 - Ảnh Hero Cổng Chào',
                'attributes' => ['name' => 'bg_hero_image', 'value' => null],
            ],
            [
                'id'         => 'bg_register_image',
                'type'       => 'mediaImage',
                'label'      => 'S2 - Ảnh Phối Cảnh Bên Form Đăng Ký',
                'attributes' => ['name' => 'bg_register_image', 'value' => null],
            ],
            [
                'id'         => 'bg_register_heading',
                'type'       => 'text',
                'label'      => 'S2 - Tiêu Đề Form',
                'attributes' => [
                    'name'    => 'bg_register_heading',
                    'value'   => null,
                    'options' => ['class' => 'form-control', 'placeholder' => 'NHẬN BẢNG GIÁ VÀ GIỎ HÀNG RIÊNG'],
                ],
            ],
            [
                'id'         => 'bg_retreat_bg',
                'type'       => 'mediaImage',
                'label'      => 'S3 - Ảnh Nền Urban Retreat',
                'attributes' => ['name' => 'bg_retreat_bg', 'value' => null],
            ],
            [
                'id'         => 'bg_overview_image',
                'type'       => 'mediaImage',
                'label'      => 'S4 - Ảnh Cảnh Quan Suối Tổng Quan',
                'attributes' => ['name' => 'bg_overview_image', 'value' => null],
            ],
            [
                'id'         => 'bg_location_map',
                'type'       => 'mediaImage',
                'label'      => 'S5 - Ảnh Bản Đồ Vị Trí',
                'attributes' => ['name' => 'bg_location_map', 'value' => null],
            ],
            [
                'id'         => 'bg_masterplan_image',
                'type'       => 'mediaImage',
                'label'      => 'S7 - Ảnh Mặt Bằng Tổng Thể',
                'attributes' => ['name' => 'bg_masterplan_image', 'value' => null],
            ],
            [
                'id'         => 'bg_living_bg',
                'type'       => 'mediaImage',
                'label'      => 'S8 - Ảnh Không Gian Sống Ven Suối',
                'attributes' => ['name' => 'bg_living_bg', 'value' => null],
            ],
            [
                'id'         => 'bg_policy_date',
                'type'       => 'text',
                'label'      => 'S11 - Thời Gian Áp Dụng Chính Sách',
                'attributes' => [
                    'name'    => 'bg_policy_date',
                    'value'   => null,
                    'options' => ['class' => 'form-control', 'placeholder' => 'Chính sách áp dụng từ 15/11/2026 đến 15/01/2027'],
                ],
            ],
            [
                'id'         => 'bg_footer_bg',
                'type'       => 'mediaImage',
                'label'      => 'S13 - Ảnh Nền Footer',
                'attributes' => ['name' => 'bg_footer_bg', 'value' => null],
            ],
        ],
    ]);
