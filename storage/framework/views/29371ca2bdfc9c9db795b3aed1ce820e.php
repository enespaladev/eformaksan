<?php
    $locale = App::getLocale();
    $settings = DB::table('settings')->first();
    $seoData = $seo instanceof \Illuminate\Support\Collection ? $seo->first() : $seo;

    $seoMap = [
        'tr' => [
            'route'     => route('iletisim'),
            'title'     => $seoData->iletisim_title ?? '',
            'desc'      => $seoData->iletisim_description ?? '',
            'page_desc' => $settings->iletisim_aciklama ?? '',
        ],
        'en' => [
            'route'     => route('contact'),
            'title'     => $seoData->iletisim_title_en ?? '',
            'desc'      => $seoData->iletisim_description_en ?? '',
            'page_desc' => $settings->iletisim_aciklama_en ?? '',
        ],
        'ru' => [
            'route'     => route('contact-ru'),
            'title'     => $seoData->iletisim_title_ru ?? '',
            'desc'      => $seoData->iletisim_description_ru ?? '',
            'page_desc' => $settings->iletisim_aciklama_ru ?? '',
        ],
        'ar' => [
            'route'     => route('contact-ar'),
            'title'     => $seoData->iletisim_title_ar ?? '',
            'desc'      => $seoData->iletisim_description_ar ?? '',
            'page_desc' => $settings->iletisim_aciklama_ar ?? '',
        ],
    ];

    $currentSeo = $seoMap[$locale] ?? $seoMap['tr'];

    $departments = [
        [
            'title'   => __('iletisim.muhasebe'),
            'role'    => __('iletisim.muhasebe-sorumlusu'),
            'address' => null,
            'phones'  => ['+90 531 557 39 40'],
            'email'   => 'muhasebe@eformaksan.com',
            'icon'    => 'fa-file-invoice-dollar',
        ],
        [
            'title'   => __('iletisim.yonetici'),
            'role'    => __('iletisim.yonetici'),
            'address' => null,
            'phones'  => ['+90 532 567 10 60'],
            'email'   => 'sales.management@eformaksan.com',
            'icon'    => 'fa-user-tie',
        ],
        [
            'title'   => __('iletisim.bilgi'),
            'role'    => __('iletisim.bilgi-aciklama'),
            'address' => null,
            'phones'  => ['+90 533 033 81 39'],
            'email'   => 'info@eformaksan.com',
            'icon'    => 'fa-headset',
        ],
    ];

    if ($locale === 'ru') {
        $departments[] = [
            'title'   => 'Официальное представительство и сервисный центр в России',
            'role'    => 'ООО "ПСК" ИНН 5029256572',
            'address' => 'Московская область, город Мытищи, Волковское шоссе 8.',
            'phones'  => ['+7 901 597-77-29', '8 800 350-89-43'],
            'email'   => null,
            'icon'    => 'fa-building',
        ];
    }
?>

<?php $__env->startSection('meta'); ?>
    <title><?php echo e($currentSeo['title']); ?></title>
    <meta name="title" content="<?php echo e($currentSeo['title']); ?>">
    <meta name="description" content="<?php echo e($currentSeo['desc']); ?>">
    <meta property="fb:app_id" content="381881550781665">
    <meta property="og:url" content="<?php echo e($currentSeo['route']); ?>">
    <meta property="og:title" content="<?php echo e($currentSeo['title']); ?>">
    <meta property="og:description" content="<?php echo e($currentSeo['desc']); ?>">
    <meta name="content-language" content="<?php echo e($locale); ?>"/>
    <meta name="robots" content="all,index,follow" />
    <meta name="author" content="Efor Makina">
    <meta name="copyright" content="©<?php echo e(date('Y')); ?> <?php echo app('translator')->get('anasayfa.copyright'); ?>" />
    <link rel="canonical" href="<?php echo e($currentSeo['route']); ?>" />
    <link rel="alternate" hreflang="x-default" href="<?php echo e(route('contact')); ?>" />
    <link rel="alternate" hreflang="tr" href="<?php echo e(route('iletisim')); ?>" />
    <link rel="alternate" hreflang="en" href="<?php echo e(route('contact')); ?>" />
    <link rel="alternate" hreflang="ru" href="<?php echo e(route('contact-ru')); ?>" />
    <link rel="alternate" hreflang="ar" href="<?php echo e(route('contact-ar')); ?>" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/build/css/intlTelInput.css?newcache01')); ?>">
    <style>
        #efContactRoot {
            --ef-primary: #d97706;
            --ef-primary-hover: #b45309;
            --ef-primary-soft: #fffbeb;
            --ef-dark: #0f172a;
            --ef-slate: #334155;
            --ef-muted: #64748b;
            --ef-border: #e2e8f0;
            --ef-bg: #f8fafc;

            display: block;
            width: 100%;
            background-color: var(--ef-bg);
            padding-top: 95px;
            padding-bottom: 80px;
            overflow-x: hidden;
        }

        #efContactRoot *,
        #efContactRoot *::before,
        #efContactRoot *::after {
            box-sizing: border-box;
        }

        #efContactRoot .ef-wrap {
            width: 100%;
            max-width: 1240px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 16px;
            padding-right: 16px;
        }

        /* Breadcrumb */
        #efContactRoot .ef-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px 0 24px 0;
            font-size: 13.5px;
            color: var(--ef-muted);
        }
        #efContactRoot .ef-breadcrumb a {
            color: var(--ef-slate);
            text-decoration: none;
            font-weight: 500;
        }
        #efContactRoot .ef-breadcrumb a:hover {
            color: var(--ef-primary);
        }

        /* Başlık */
        #efContactRoot .ef-head {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 40px auto;
        }
        #efContactRoot .ef-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: var(--ef-primary-soft);
            color: var(--ef-primary);
            border: 1px solid #fde68a;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        #efContactRoot .ef-head h1 {
            font-size: clamp(24px, 3.5vw, 36px);
            font-weight: 700;
            color: var(--ef-dark);
            margin: 0 0 12px 0;
            line-height: 1.25;
        }
        #efContactRoot .ef-head p {
            font-size: 15px;
            line-height: 1.65;
            color: var(--ef-muted);
            margin: 0;
        }

        /* Ana Kart (Flex ile 100% stabil yapı) */
        #efContactRoot .ef-main-card {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.08);
            border: 1px solid var(--ef-border);
            overflow: hidden;
            margin-bottom: 36px;
        }
        @media (min-width: 992px) {
            #efContactRoot .ef-main-card {
                flex-direction: row;
                align-items: stretch;
            }
        }

        /* Sol Bilgi Kutusu */
        #efContactRoot .ef-info-side {
            width: 100%;
            background: linear-gradient(155deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 32px 24px;
            flex-shrink: 0;
        }
        @media (min-width: 992px) {
            #efContactRoot .ef-info-side {
                width: 390px;
                padding: 40px 32px;
            }
        }
        #efContactRoot .ef-info-side h2 {
            font-size: 21px;
            font-weight: 700;
            color: #ffffff !important;
            margin: 0 0 26px 0;
        }
        #efContactRoot .ef-info-list {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }
        #efContactRoot .ef-info-row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        #efContactRoot .ef-info-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #fbbf24;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }
        #efContactRoot .ef-info-content {
            min-width: 0;
            flex: 1;
        }
        #efContactRoot .ef-info-content strong {
            display: block;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            margin-bottom: 4px;
        }
        #efContactRoot .ef-info-content p,
        #efContactRoot .ef-info-content a {
            margin: 0;
            font-size: 14.5px;
            line-height: 1.55;
            color: #f8fafc !important;
            text-decoration: none;
            display: block;
            word-break: break-word;
        }
        #efContactRoot .ef-info-content a:hover {
            color: #fbbf24 !important;
        }

        /* Sağ Form Alanı */
        #efContactRoot .ef-form-side {
            flex: 1;
            min-width: 0;
            padding: 32px 20px;
            background: #ffffff;
        }
        @media (min-width: 768px) {
            #efContactRoot .ef-form-side {
                padding: 40px 44px;
            }
        }
        #efContactRoot .ef-form-side h3 {
            font-size: 21px;
            font-weight: 700;
            color: var(--ef-dark);
            margin: 0 0 24px 0;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--ef-border);
        }

        #efContactRoot .ef-fields {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }
        @media (min-width: 768px) {
            #efContactRoot .ef-fields {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            #efContactRoot .ef-full {
                grid-column: 1 / -1;
            }
        }

        #efContactRoot .ef-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }
        #efContactRoot .ef-label {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--ef-slate);
            margin: 0;
        }

        /* Input & Textarea İzolasyonu */
        #efContactRoot .ef-input,
        #efContactRoot .ef-textarea {
            display: block !important;
            width: 100% !important;
            height: 46px !important;
            padding: 0 14px !important;
            margin: 0 !important;
            font-size: 14.5px !important;
            color: var(--ef-dark) !important;
            background-color: #ffffff !important;
            border: 1.5px solid var(--ef-border) !important;
            border-radius: 10px !important;
            box-shadow: none !important;
            outline: none !important;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        #efContactRoot .ef-textarea {
            height: auto !important;
            min-height: 120px !important;
            padding: 12px 14px !important;
            resize: vertical;
        }
        #efContactRoot .ef-input:focus,
        #efContactRoot .ef-textarea:focus {
            border-color: var(--ef-primary) !important;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14) !important;
        }

        /* intlTelInput Bayrak & Input Kayma Düzeltmesi */
        #efContactRoot .iti {
            display: block !important;
            width: 100% !important;
        }
        #efContactRoot .iti__flag-container {
            z-index: 5;
        }
        #efContactRoot .iti input,
        #efContactRoot .iti input[type=tel] {
            width: 100% !important;
            height: 46px !important;
            padding-left: 52px !important;
            padding-right: 14px !important;
            border: 1.5px solid var(--ef-border) !important;
            border-radius: 10px !important;
            font-size: 14.5px !important;
            background: #ffffff !important;
        }
        [dir="rtl"] #efContactRoot .iti input,
        [dir="rtl"] #efContactRoot .iti input[type=tel] {
            padding-left: 14px !important;
            padding-right: 52px !important;
        }
        #efContactRoot .iti input:focus {
            border-color: var(--ef-primary) !important;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14) !important;
            outline: none !important;
        }

        /* Gönder Butonu */
        #efContactRoot .ef-btn-area {
            margin-top: 22px;
            display: flex;
            justify-content: flex-end;
        }
        #efContactRoot .ef-btn-send {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 48px;
            padding: 0 30px;
            background: var(--ef-primary) !important;
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 600;
            border: none !important;
            border-radius: 11px !important;
            cursor: pointer;
            box-shadow: 0 8px 20px -6px rgba(217, 119, 6, 0.45);
            transition: background 0.2s, transform 0.15s;
        }
        @media (min-width: 640px) {
            #efContactRoot .ef-btn-send {
                width: auto;
                min-width: 200px;
            }
        }
        #efContactRoot .ef-btn-send:hover {
            background: var(--ef-primary-hover) !important;
            transform: translateY(-1px);
        }
        #efContactRoot .ef-btn-send:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* Departman Kartları */
        #efContactRoot .ef-dept-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
            margin-bottom: 36px;
        }
        @media (min-width: 640px) {
            #efContactRoot .ef-dept-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            #efContactRoot .ef-dept-grid.is-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            #efContactRoot .ef-dept-grid.is-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        #efContactRoot .ef-dept-card {
            background: #ffffff;
            border: 1px solid var(--ef-border);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }
        #efContactRoot .ef-dept-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.08);
            border-color: #fde68a;
        }
        #efContactRoot .ef-dept-top {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
        }
        #efContactRoot .ef-dept-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--ef-primary-soft);
            color: var(--ef-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        #efContactRoot .ef-dept-top h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--ef-dark);
            line-height: 1.35;
        }
        #efContactRoot .ef-dept-role {
            font-size: 14px;
            color: var(--ef-muted);
            margin: 0 0 14px 0;
            line-height: 1.5;
        }
        #efContactRoot .ef-dept-footer {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
        }
        #efContactRoot .ef-dept-link {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--ef-slate);
            text-decoration: none;
            word-break: break-all;
        }
        #efContactRoot .ef-dept-link i {
            color: var(--ef-primary);
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }
        #efContactRoot .ef-dept-link:hover {
            color: var(--ef-primary);
        }

        /* Harita */
        #efContactRoot .ef-map-box {
            background: #ffffff;
            padding: 10px;
            border-radius: 20px;
            border: 1px solid var(--ef-border);
            box-shadow: 0 10px 25px -10px rgba(15, 23, 42, 0.06);
        }
        #efContactRoot .ef-map-box iframe {
            display: block;
            width: 100% !important;
            height: 380px !important;
            border: 0;
            border-radius: 14px;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<?php echo $__env->make('sweetalert::alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div id="efContactRoot" dir="<?php echo e($locale === 'ar' ? 'rtl' : 'ltr'); ?>">
    <div class="ef-wrap">

        <!-- Breadcrumb -->
        <nav class="ef-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a>
            <span>/</span>
            <span><?php echo app('translator')->get('anasayfa.iletisim'); ?></span>
        </nav>

        <!-- Başlık -->
        <div class="ef-head">
            <span class="ef-badge">
                <i class="fa-solid fa-envelope-open-text"></i>
                Eformaksan
            </span>
            <h1><?php echo app('translator')->get('anasayfa.iletisim'); ?></h1>
            <p><?php echo e($currentSeo['page_desc']); ?></p>
        </div>

        <!-- Ana İletişim Kartı -->
        <div class="ef-main-card">

            <!-- Sol Bilgi Paneli -->
            <aside class="ef-info-side">
                <h2><?php echo app('translator')->get('iletisim.baslik'); ?></h2>

                <div class="ef-info-list">
                    <div class="ef-info-row">
                        <div class="ef-info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="ef-info-content">
                            <strong><?php echo app('translator')->get('iletisim.adres'); ?></strong>
                            <p>Eskihisar Mah. 8016 Sok. No:8 Merkezefendi / Denizli</p>
                        </div>
                    </div>

                    <div class="ef-info-row">
                        <div class="ef-info-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div class="ef-info-content">
                            <strong><?php echo app('translator')->get('iletisim.telefon'); ?></strong>
                            <a href="tel:+902582411060">+90 (258) 241 10 60</a>
                            <a href="tel:+905325671060">+90 (532) 567 10 60</a>
                        </div>
                    </div>

                    <div class="ef-info-row">
                        <div class="ef-info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="ef-info-content">
                            <strong><?php echo app('translator')->get('iletisim.e-posta'); ?></strong>
                            <a href="mailto:info@eformaksan.com">info@eformaksan.com</a>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Sağ Form Alanı -->
            <div class="ef-form-side">
                <h3><?php echo app('translator')->get('iletisim.iletisim-formu'); ?></h3>
                <div id="form-message-warning" style="margin-bottom: 14px;"></div>

                <form method="POST" action="<?php echo e(route('iletisim.store')); ?>" id="contactForm" name="contactForm" class="contactForm">
                    <?php echo csrf_field(); ?>
                    <div class="ef-fields">
                        <div class="ef-group">
                            <label class="ef-label" for="ad_soyad"><?php echo app('translator')->get('iletisim.ad-soyad'); ?> *</label>
                            <input type="text" class="ef-input" name="ad_soyad" id="ad_soyad" placeholder="<?php echo app('translator')->get('iletisim.ad-soyad'); ?>" required>
                        </div>

                        <div class="ef-group">
                            <label class="ef-label" for="e_posta"><?php echo app('translator')->get('iletisim.e-posta'); ?> *</label>
                            <input type="email" class="ef-input" name="e_posta" id="e_posta" placeholder="<?php echo app('translator')->get('iletisim.e-posta'); ?>" required>
                        </div>

                        <div class="ef-group ef-full">
                            <label class="ef-label" for="telefon2"><?php echo app('translator')->get('iletisim.telefon'); ?> *</label>
                            <input type="hidden" name="telefon" id="telefon">
                            <input type="tel" class="ef-input" id="telefon2" inputmode="tel" name="telefon2" placeholder="<?php echo app('translator')->get('iletisim.telefon'); ?>" required>
                        </div>

                        <div class="ef-group ef-full">
                            <label class="ef-label" for="message"><?php echo app('translator')->get('iletisim.mesaj'); ?></label>
                            <textarea name="message" id="message" class="ef-textarea" rows="4" placeholder="<?php echo app('translator')->get('iletisim.mesaj-yaz'); ?>"></textarea>
                        </div>
                    </div>

                    <div class="ef-btn-area">
                        <button id="btn-submit" type="submit" class="ef-btn-send">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span><?php echo app('translator')->get('iletisim.gonder'); ?></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Departman Kartları -->
        <div class="ef-dept-grid <?php echo e(count($departments) === 4 ? 'is-4' : 'is-3'); ?>">
            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="ef-dept-card">
                    <div>
                        <div class="ef-dept-top">
                            <div class="ef-dept-icon">
                                <i class="fa-solid <?php echo e($dept['icon']); ?>"></i>
                            </div>
                            <h4><?php echo e($dept['title']); ?></h4>
                        </div>
                        <p class="ef-dept-role">
                            <?php echo e($dept['role']); ?>

                            <?php if(!empty($dept['address'])): ?>
                                <br><?php echo e($dept['address']); ?>

                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="ef-dept-footer">
                        <?php $__currentLoopData = $dept['phones']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a class="ef-dept-link" href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $phone)); ?>">
                                <i class="fa-solid fa-phone"></i>
                                <span><?php echo e($phone); ?></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php if(!empty($dept['email'])): ?>
                            <a class="ef-dept-link" href="mailto:<?php echo e($dept['email']); ?>">
                                <i class="fa-solid fa-envelope"></i>
                                <span><?php echo e($dept['email']); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Google Harita -->
        <div class="ef-map-box">
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12608.230450696554!2d29.0946986!3d37.8121195!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x5964a66857e1e011!2sEfor%20Kuruyemi%C5%9F%20Makina%20%C4%B0malat!5e0!3m2!1str!2str!4v1609526283832!5m2!1str!2str"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('frontend/build/js/intlTelInput.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js"></script>
<script src="<?php echo e(asset('frontend/js/telscript.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('#contactForm');
    if (form && typeof gtag === 'function') {
        form.addEventListener('submit', function () {
            gtag('event', 'form_gonderimi', {
                'event_category': 'iletisim_formu',
                'event_label': 'Eformaksan İletişim Formu',
                'value': 1
            });
        });
    }
});

$('#contactForm').on('submit', function (e) {
    e.preventDefault();

    const btn = $('#btn-submit');
    btn.prepend('<i class="fa fa-spinner fa-spin"></i> ');
    btn.prop('disabled', true);

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: {
            ad_soyad: $('#ad_soyad').val(),
            e_posta: $('#e_posta').val(),
            telefon: $('#telefon').val(),
            telefon2: $('#telefon2').val(),
            message: $('#message').val()
        },
        success: function (response) {
            if (response.code == 200) {
                Swal.fire(response.title, response.msg, 'success');
                $('#contactForm')[0].reset();
            } else {
                Swal.fire(response.title, response.msg, 'error');
            }
        },
        error: function (xhr) {
            const res = xhr.responseJSON || {};
            Swal.fire(res.title || 'Hata', res.msg || 'Bir hata oluştu, lütfen tekrar deneyin.', 'error');
        },
        complete: function () {
            btn.find('.fa-spinner').remove();
            btn.prop('disabled', false);
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/iletisim.blade.php ENDPATH**/ ?>