<?php $__env->startSection('meta'); ?>
    <?php
        $locale = App::getLocale();
        $seoData = $seo instanceof \Illuminate\Support\Collection ? $seo->first() : $seo;

        // Dile göre veritabanı sütun ve rota eşleştirmesi
        $titleField   = $locale === 'tr' ? 'bayilik_title'       : "bayilik_title_{$locale}";
        $descField    = $locale === 'tr' ? 'bayilik_description' : "bayilik_description_{$locale}";
        $keywordField = $locale === 'tr' ? 'bayilik_keywords'    : "bayilik_keywords_{$locale}";

        $routes = [
            'tr' => 'bayilik',
            'en' => 'dealership',
            'ru' => 'dealership-ru',
            'ar' => 'dealership-ar',
        ];

        $currentRoute = isset($routes[$locale]) ? route($routes[$locale]) : url()->current();
        $pageTitle    = $seoData->$titleField ?? __('bayilik.title');
        $pageDesc     = $seoData->$descField ?? '';
        $pageKeywords = $seoData->$keywordField ?? '';
    ?>

    <meta charset="utf-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e($pageTitle); ?></title>
    <meta name="title" content="<?php echo e($pageTitle); ?>">
    <meta name="description" content="<?php echo e($pageDesc); ?>">
    <?php if(!empty($pageKeywords)): ?>
        <meta name="keywords" content="<?php echo e($pageKeywords); ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?php echo e($currentRoute); ?>" />

    
    <meta property="fb:app_id" content="381881550781665">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e($currentRoute); ?>">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDesc); ?>">
    <meta property="og:site_name" content="Efor Makina">

    
    <meta name="content-language" content="<?php echo e($locale); ?>" />
    <meta name="robots" content="index, follow, all" />
    <meta name="googlebot" content="index, follow, all" />
    <meta name="author" content="Efor Makina">
    <meta name="copyright" content="©<?php echo e(date('Y')); ?> <?php echo app('translator')->get('anasayfa.copyright'); ?>" />

    
    <link rel="alternate" hreflang="x-default" href="<?php echo e(route('dealership')); ?>" />
    <link rel="alternate" hreflang="tr" href="<?php echo e(route('bayilik')); ?>" />
    <link rel="alternate" hreflang="en" href="<?php echo e(route('dealership')); ?>" />
    <link rel="alternate" hreflang="ru" href="<?php echo e(route('dealership-ru')); ?>" />
    <link rel="alternate" hreflang="ar" href="<?php echo e(route('dealership-ar')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/build/css/intlTelInput.css?newcache01')); ?>">
    <style>
        :root {
            --efor-primary: #d9232e;
            --efor-primary-hover: #b91c26;
            --efor-dark: #1e293b;
            --efor-muted: #64748b;
            --efor-bg: #f8fafc;
            --efor-border: #e2e8f0;
        }

        .modern-dealership-page {
            background-color: var(--efor-bg);
            padding-top: 95px;
            padding-bottom: 95px;
        }

        /* Breadcrumb */
        .modern-breadcrumb {
            background: #ffffff;
            border-bottom: 1px solid var(--efor-border);
            padding: 14px 0;
            margin-bottom: 50px;
            font-size: 0.9rem;
        }

        .modern-breadcrumb a {
            color: var(--efor-muted);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .modern-breadcrumb a:hover {
            color: var(--efor-primary);
        }

        .modern-breadcrumb .sep {
            margin: 0 10px;
            color: #cbd5e1;
        }

        .modern-breadcrumb .current {
            color: var(--efor-dark);
            font-weight: 600;
        }

        /* Sayfa Üst Başlık */
        .modern-page-header {
            text-align: center;
            max-width: 780px;
            margin: 0 auto 50px;
        }

        .modern-page-header h1 {
            font-size: clamp(1.85rem, 3vw, 2.5rem);
            font-weight: 700;
            color: var(--efor-dark);
            letter-spacing: -0.02em;
            margin-bottom: 16px;
            line-height: 1.25;
        }

        .modern-header-divider {
            width: 64px;
            height: 4px;
            background: var(--efor-primary);
            margin: 0 auto 20px;
            border-radius: 99px;
        }

        .modern-page-desc {
            color: var(--efor-muted);
            font-size: 1.02rem;
            line-height: 1.7;
            margin: 0;
        }

        /* Ana Kart (Sol Görsel + Sağ Form) */
        .modern-dealership-card {
            background: #ffffff;
            border: 1px solid var(--efor-border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px -15px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: 38% 62%;
        }

        @media (max-width: 991px) {
            .modern-dealership-card {
                grid-template-columns: 1fr;
            }
        }

        /* Sol Görsel / Marka Paneli */
        .modern-dealership-aside {
            position: relative;
            background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #ffffff;
            overflow: hidden;
        }

        .modern-dealership-aside::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(217, 35, 46, 0.35) 0%, transparent 70%);
            pointer-events: none;
        }

        .modern-aside-img-box {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 310px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: #ffffff;
        }

        .modern-aside-img-box img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }

        .modern-aside-img-box:hover img {
            transform: scale(1.04);
        }

        .modern-aside-badge {
            position: relative;
            z-index: 1;
            margin-top: 26px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.85rem;
            font-weight: 500;
            color: #e2e8f0;
        }

        .modern-aside-badge span.dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--efor-primary);
        }

        /* Sağ Form Alanı */
        .modern-dealership-form-wrap {
            padding: 46px 48px;
            text-align: <?php echo e($locale === 'ar' ? 'right' : 'left'); ?>;
        }

        @media (max-width: 575px) {
            .modern-dealership-form-wrap {
                padding: 30px 22px;
            }
        }

        .modern-form-title {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--efor-dark);
            margin-bottom: 28px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .modern-field-group {
            margin-bottom: 22px;
        }

        .modern-field-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--efor-dark);
            margin-bottom: 8px;
        }

        .modern-input,
        .modern-select,
        .modern-textarea {
            width: 100%;
            height: 48px;
            padding: 0 16px;
            font-size: 0.95rem;
            color: var(--efor-dark);
            background-color: #f8fafc;
            border: 1.5px solid var(--efor-border);
            border-radius: 10px;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            outline: none;
        }

        .modern-textarea {
            height: auto;
            min-height: 120px;
            padding: 14px 16px;
            resize: vertical;
        }

        .modern-input:focus,
        .modern-select:focus,
        .modern-textarea:focus {
            background-color: #ffffff;
            border-color: var(--efor-primary);
            box-shadow: 0 0 0 4px rgba(217, 35, 46, 0.1);
        }

        /* intlTelInput Uyum Ayarı */
        .modern-field-group .iti {
            width: 100%;
            display: block;
        }

        .modern-field-group .iti input {
            width: 100%;
            height: 48px;
            border-radius: 10px;
            background-color: #f8fafc;
            border: 1.5px solid var(--efor-border);
            font-size: 0.95rem;
            color: var(--efor-dark);
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .modern-field-group .iti input:focus {
            background-color: #ffffff;
            border-color: var(--efor-primary);
            box-shadow: 0 0 0 4px rgba(217, 35, 46, 0.1);
        }

        /* Select2 varsa görünüm uyumu */
        .modern-field-group .select2-container {
            width: 100% !important;
        }

        .modern-field-group .select2-container--default .select2-selection--single {
            height: 48px;
            background-color: #f8fafc;
            border: 1.5px solid var(--efor-border);
            border-radius: 10px;
            display: flex;
            align-items: center;
            padding: 0 10px;
        }

        .modern-field-group .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px;
        }

        /* Gönder Butonu */
        .modern-submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background-color: var(--efor-primary);
            color: #ffffff;
            font-size: 0.98rem;
            font-weight: 600;
            padding: 14px 34px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 8px 20px -6px rgba(217, 35, 46, 0.55);
            transition: background-color 0.25s ease, transform 0.2s ease, box-shadow 0.25s ease;
        }

        .modern-submit-btn:hover:not(:disabled) {
            background-color: var(--efor-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(217, 35, 46, 0.65);
        }

        .modern-submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<?php echo $__env->make('sweetalert::alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php
    $locale = App::getLocale();
    $settingData = DB::table('settings')->first();
    $descColumn = $locale === 'tr' ? 'bayilik_aciklama' : "bayilik_aciklama_{$locale}";
    $dealershipDesc = $settingData->$descColumn ?? ($settingData->bayilik_aciklama ?? '');
?>

<!--=========== İÇERİK BAŞLANGIÇ ==========-->
<section class="modern-dealership-page">

    
    <nav class="modern-breadcrumb" aria-label="Breadcrumb">
        <div class="container">
            <a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a>
            <span class="sep">/</span>
            <span class="current"><?php echo app('translator')->get('bayilik.title'); ?></span>
        </div>
    </nav>

    <div class="container">

        
        <div class="modern-page-header">
            <h1><?php echo app('translator')->get('bayilik.title'); ?></h1>
            <div class="modern-header-divider"></div>
            <?php if(!empty($dealershipDesc)): ?>
                <p class="modern-page-desc"><?php echo e($dealershipDesc); ?></p>
            <?php endif; ?>
        </div>

        
        <div class="modern-dealership-card">

            
            <aside class="modern-dealership-aside">
                <div class="modern-aside-img-box" data-tilt>
                    <img src="<?php echo e(asset('frontend/images/bayilik/dealership.webp')); ?>" alt="<?php echo app('translator')->get('bayilik.title'); ?>" loading="lazy">
                </div>
                <div class="modern-aside-badge">
                    <span class="dot"></span>
                    <span>Efor Makina Global</span>
                </div>
            </aside>

            
            <div class="modern-dealership-form-wrap">
                <h2 class="modern-form-title"><?php echo app('translator')->get('bayilik.form-baslik'); ?></h2>
                <div id="form-message-warning" class="mb-3"></div>

                <form class="contactForm" id="bayilik-form" method="post" action="<?php echo e(route('bayilik.store')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="modern-field-group">
                                <label class="modern-field-label" for="ad_soyad"><?php echo app('translator')->get('bayilik.ad-soyad'); ?></label>
                                <input type="text" class="modern-input" name="ad_soyad" id="ad_soyad" placeholder="<?php echo app('translator')->get('bayilik.ad-soyad'); ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modern-field-group">
                                <label class="modern-field-label" for="e_posta"><?php echo app('translator')->get('bayilik.e-posta'); ?></label>
                                <input type="email" class="modern-input" name="e_posta" id="e_posta" placeholder="<?php echo app('translator')->get('bayilik.e-posta'); ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modern-field-group">
                                <label class="modern-field-label" for="telefon2"><?php echo app('translator')->get('bayilik.telefon'); ?></label>
                                <input type="hidden" name="telefon" id="telefon">
                                <input type="tel" class="modern-input" name="telefon2" id="telefon2" placeholder="<?php echo app('translator')->get('bayilik.telefon'); ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modern-field-group">
                                <label class="modern-field-label" for="country-dd"><?php echo app('translator')->get('bayilik.ülke'); ?></label>
                                <select class="selection-1 modern-select" name="ulke" id="country-dd">
                                    <option value=""><?php echo app('translator')->get('bayilik.ulkesec'); ?></option>
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($country->id); ?>"><?php echo e($country->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modern-field-group">
                                <label class="modern-field-label" for="state-dd"><?php echo app('translator')->get('bayilik.şehir'); ?></label>
                                <select class="selection-1 modern-select" name="sehir" id="state-dd">
                                    <option value=""><?php echo app('translator')->get('bayilik.şehirsec'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="modern-field-group">
                                <label class="modern-field-label" for="city-dd"><?php echo app('translator')->get('bayilik.ilçe'); ?></label>
                                <select class="selection-1 modern-select" name="ilce" id="city-dd">
                                    <option value=""><?php echo app('translator')->get('bayilik.ilçesec'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="modern-field-group">
                                <label class="modern-field-label" for="message"><?php echo app('translator')->get('bayilik.mesaj'); ?></label>
                                <textarea name="message" class="modern-textarea" id="message" rows="4" placeholder="<?php echo app('translator')->get('bayilik.mesajyaz'); ?>"></textarea>
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
                            <button type="submit" id="btn-submit" class="modern-submit-btn">
                                <span><?php echo app('translator')->get('iletisim.gonder'); ?></span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>

<div id="dropDownSelect1"></div>
<!--=========== İÇERİK SON ==========-->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.0/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js"></script>
<script src="<?php echo e(asset('frontend/js/telscript.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('#country-dd').on('change', function () {
            var idCountry = this.value;
            $("#state-dd").html('');
            $.ajax({
                url: "<?php echo e(url('api/fetch-states')); ?>",
                type: "POST",
                data: {
                    country_id: idCountry,
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                dataType: 'json',
                success: function (result) {
                    $('#state-dd').html('<option value=""><?php echo app('translator')->get('bayilik.şehirsec'); ?></option>');
                    $.each(result.states, function (key, value) {
                        $("#state-dd").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                    $('#city-dd').html('<option value=""><?php echo app('translator')->get('bayilik.ilçesec'); ?></option>');
                }
            });
        });

        $('#state-dd').on('change', function () {
            var idState = this.value;
            $("#city-dd").html('');
            $.ajax({
                url: "<?php echo e(url('api/fetch-cities')); ?>",
                type: "POST",
                data: {
                    state_id: idState,
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                dataType: 'json',
                success: function (res) {
                    $('#city-dd').html('<option value=""><?php echo app('translator')->get('bayilik.ilçesec'); ?></option>');
                    $.each(res.cities, function (key, value) {
                        $("#city-dd").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        });
    });
</script>

<script>
    $('#bayilik-form').submit(function (e) {
        e.preventDefault();

        var $btn = $("#btn-submit");
        $btn.prepend('<i class="fa fa-spinner fa-spin"></i>');
        $btn.attr("disabled", "disabled");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let url = $(this).attr('action');
        var data = $('#bayilik-form').serialize();

        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            success: function (response) {
                if (response.code == 200) {
                    swal.fire(response.title, response.msg, 'success');
                    $('#bayilik-form')[0].reset();
                } else if (response.code == 400) {
                    swal.fire(response.title, response.msg, 'error');
                }

                $btn.find(".fa-spinner").remove();
                $btn.removeAttr("disabled");
            },
            error: function () {
                swal.fire('Hata', 'Bir Hatayla Karşılaşıldı', 'error');
                $btn.find(".fa-spinner").remove();
                $btn.removeAttr("disabled");
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/bayilik.blade.php ENDPATH**/ ?>