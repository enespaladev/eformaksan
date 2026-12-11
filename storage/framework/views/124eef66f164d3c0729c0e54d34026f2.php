<?php
    $locale = App::getLocale();
    $settings = DB::table('settings')->first();
    $seoData = $seo->first(); // Tek $seo koleksiyonundan ilk kaydı alıyoruz

    // Dil bazlı SEO ve rota haritası
    $seoMap = [
        'tr' => [
            'route'   => route('insan-kaynaklari'),
            'title'   => $seoData->insan_kaynaklari_title ?? '',
            'desc'    => $seoData->insan_kaynaklari_description ?? '',
            'ik_desc' => $settings->ik_aciklama ?? '',
        ],
        'en' => [
            'route'   => route('human-resource'),
            'title'   => $seoData->insan_kaynaklari_title_en ?? '',
            'desc'    => $seoData->insan_kaynaklari_description_en ?? '',
            'ik_desc' => $settings->ik_aciklama_en ?? '',
        ],
        'ru' => [
            'route'   => route('human-resource-ru'),
            'title'   => $seoData->insan_kaynaklari_title_ru ?? '',
            'desc'    => $seoData->insan_kaynaklari_description_ru ?? '',
            'ik_desc' => $settings->ik_aciklama_ru ?? '',
        ],
        'ar' => [
            'route'   => route('human-resource-ar'),
            'title'   => $seoData->insan_kaynaklari_title_ar ?? '',
            'desc'    => $seoData->insan_kaynaklari_description_ar ?? '',
            'ik_desc' => $settings->ik_aciklama_ar ?? '',
        ],
    ];

    $currentSeo = $seoMap[$locale] ?? $seoMap['tr'];

    // Form Seçenekleri (Çok Dilli)
    $positions = [
        'tr' => ['pazarlama' => 'Pazarlama', 'elektrik' => 'Elektrik / Otomasyon', 'tasarim' => 'Tasarım', 'uretim' => 'Üretim'],
        'en' => ['pazarlama' => 'Marketing', 'elektrik' => 'Electrical / Automation', 'tasarim' => 'Design', 'uretim' => 'Production'],
        'ru' => ['pazarlama' => 'Маркетинг', 'elektrik' => 'Электротехника / Автоматизация', 'tasarim' => 'Дизайн', 'uretim' => 'Производство'],
        'ar' => ['pazarlama' => 'التسويق', 'elektrik' => 'الكهربائية / الأتمتة', 'tasarim' => 'التصميم', 'uretim' => 'الإنتاج'],
    ][$locale] ?? [];

    $educations = [
        'tr' => ['ilkokul' => 'İlkokul', 'ortaokul' => 'Ortaokul', 'lise' => 'Lise', 'onlisans' => 'Ön Lisans', 'lisans' => 'Lisans', 'yuksek_lisans' => 'Yüksek Lisans'],
        'en' => ['ilkokul' => 'Primary School', 'ortaokul' => 'Middle School', 'lise' => 'High School', 'onlisans' => 'Associate Degree', 'lisans' => 'Bachelor\'s Degree', 'yuksek_lisans' => 'Master\'s / Doctorate'],
        'ru' => ['ilkokul' => 'Начальная школа', 'ortaokul' => 'Средняя школа', 'lise' => 'Старшая школа', 'onlisans' => 'Среднее специальное', 'lisans' => 'Бакалавриат', 'yuksek_lisans' => 'Магистратура'],
        'ar' => ['ilkokul' => 'المدرسة الابتدائية', 'ortaokul' => 'المدرسة الإعدادية', 'lise' => 'المدرسة الثانوية', 'onlisans' => 'دبلوم / كلية متوسطة', 'lisans' => 'بكالوريوس', 'yuksek_lisans' => 'ماجستير / دراسات عليا'],
    ][$locale] ?? [];

    $militaries = [
        'tr' => ['yapti' => 'Yaptı', 'yapmadi' => 'Yapmadı', 'tecilli' => 'Tecilli', 'muaf' => 'Muaf'],
        'en' => ['yapti' => 'Completed', 'yapmadi' => 'Not Completed', 'tecilli' => 'Postponed', 'muaf' => 'Exempt'],
        'ru' => ['yapti' => 'Служил', 'yapmadi' => 'Не служил', 'tecilli' => 'Отсрочка', 'muaf' => 'Освобожден'],
        'ar' => ['yapti' => 'أدى الخدمة', 'yapmadi' => 'لم يؤد الخدمة', 'tecilli' => 'مؤجل', 'muaf' => 'معفى'],
    ][$locale] ?? [];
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
    <link rel="alternate" hreflang="x-default" href="<?php echo e(route('human-resource')); ?>" />
    <link rel="alternate" hreflang="tr" href="<?php echo e(route('insan-kaynaklari')); ?>" />
    <link rel="alternate" hreflang="en" href="<?php echo e(route('human-resource')); ?>" />
    <link rel="alternate" hreflang="ru" href="<?php echo e(route('human-resource-ru')); ?>" />
    <link rel="alternate" hreflang="ar" href="<?php echo e(route('human-resource-ar')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/build/css/intlTelInput.css')); ?>">
    <style>
        :root {
            --ef-primary: #d97706;
            --ef-primary-hover: #b45309;
            --ef-primary-soft: #fffbeb;
            --ef-dark: #0f172a;
            --ef-slate: #334155;
            --ef-muted: #64748b;
            --ef-border: #e2e8f0;
            --ef-bg: #f8fafc;
        }

        .ef-hr-page {
            background-color: var(--ef-bg);
            padding-top: 96px; /* Fixed header boşluğu */
            padding-bottom: 80px;
            min-height: 100vh;
            font-family: inherit;
        }

        .ef-hr-page * {
            box-sizing: border-box;
        }

        .ef-hr-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Breadcrumb */
        .ef-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 16px 0 28px 0;
            font-size: 13.5px;
            color: var(--ef-muted);
        }
        .ef-breadcrumb a {
            color: var(--ef-slate);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .ef-breadcrumb a:hover {
            color: var(--ef-primary);
        }

        /* Sayfa Başlık Alanı */
        .ef-hr-header {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 44px auto;
        }
        .ef-hr-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: var(--ef-primary-soft);
            color: var(--ef-primary);
            border: 1px solid #fde68a;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .ef-hr-header h1 {
            font-size: clamp(26px, 4vw, 38px);
            font-weight: 700;
            color: var(--ef-dark);
            margin: 0 0 14px 0;
            line-height: 1.2;
        }
        .ef-hr-header p {
            font-size: 15.5px;
            line-height: 1.65;
            color: var(--ef-muted);
            margin: 0;
        }

        /* Ana Kart (Split Layout) */
        .ef-hr-card {
            display: grid;
            grid-template-columns: 1fr;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.08);
            border: 1px solid var(--ef-border);
            overflow: hidden;
        }
        @media (min-width: 992px) {
            .ef-hr-card {
                grid-template-columns: 380px 1fr;
            }
        }

        /* Sol Bilgi Paneli */
        .ef-hr-aside {
            background: linear-gradient(155deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .ef-hr-aside::before {
            content: "";
            position: absolute;
            top: -60px;
            right: -60px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(217, 119, 6, 0.25) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .ef-hr-aside-img {
            width: 100%;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.04);
        }
        .ef-hr-aside-img img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }
        .ef-hr-aside h3 {
            font-size: 20px;
            font-weight: 600;
            color: #ffffff;
            margin: 0 0 12px 0;
        }
        .ef-hr-aside-list {
            list-style: none;
            padding: 0;
            margin: 20px 0 0 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .ef-hr-aside-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 14px;
            color: #cbd5e1;
            line-height: 1.5;
        }
        .ef-hr-aside-list i {
            color: #fbbf24;
            margin-top: 3px;
            font-size: 15px;
        }

        /* Sağ Form Alanı */
        .ef-hr-form-wrap {
            padding: 32px 24px;
        }
        @media (min-width: 768px) {
            .ef-hr-form-wrap {
                padding: 44px 48px;
            }
        }
        .ef-hr-form-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--ef-dark);
            margin: 0 0 24px 0;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--ef-border);
        }

        .ef-form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        @media (min-width: 768px) {
            .ef-form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .ef-col-span-2 {
                grid-column: span 2;
            }
        }

        .ef-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .ef-label {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--ef-slate);
        }
        .ef-input,
        .ef-select,
        .ef-textarea {
            width: 100%;
            height: 46px;
            padding: 0 15px;
            font-size: 14.5px;
            color: var(--ef-dark);
            background-color: #ffffff;
            border: 1.5px solid var(--ef-border);
            border-radius: 10px;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .ef-textarea {
            height: auto;
            min-height: 115px;
            padding: 12px 15px;
            resize: vertical;
        }
        .ef-input:focus,
        .ef-select:focus,
        .ef-textarea:focus {
            border-color: var(--ef-primary);
            box-shadow: 0 0 0 3.5px rgba(217, 119, 6, 0.12);
        }

        /* intlTelInput Uyum Ayarı */
        .ef-field .iti {
            width: 100%;
        }
        .ef-field .iti input {
            width: 100%;
            height: 46px;
            border: 1.5px solid var(--ef-border);
            border-radius: 10px;
            font-size: 14.5px;
        }
        .ef-field .iti input:focus {
            border-color: var(--ef-primary);
            box-shadow: 0 0 0 3.5px rgba(217, 119, 6, 0.12);
            outline: none;
        }

        /* Modern Dosya / CV Yükleme Kutusu */
        .ef-file-drop {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 46px;
            padding: 8px 14px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s;
        }
        .ef-file-drop:hover {
            border-color: var(--ef-primary);
            background: var(--ef-primary-soft);
        }
        .ef-file-drop input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .ef-file-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #ffffff;
            color: var(--ef-primary);
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            flex-shrink: 0;
        }
        .ef-file-name {
            font-size: 13.5px;
            color: var(--ef-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Gönder Butonu */
        .ef-submit-wrap {
            margin-top: 28px;
            display: flex;
            justify-content: flex-end;
        }
        .ef-submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 32px;
            background: var(--ef-primary);
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 8px 20px -6px rgba(217, 119, 6, 0.5);
            transition: background 0.2s, transform 0.15s;
        }
        @media (min-width: 640px) {
            .ef-submit-btn {
                width: auto;
                min-width: 210px;
            }
        }
        .ef-submit-btn:hover {
            background: var(--ef-primary-hover);
            transform: translateY(-1px);
        }
        .ef-submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<?php echo $__env->make('sweetalert::alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<section class="ef-hr-page" dir="<?php echo e($locale === 'ar' ? 'rtl' : 'ltr'); ?>">
    <div class="ef-hr-container">

        <!-- Breadcrumb -->
        <nav class="ef-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a>
            <span>/</span>
            <span><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></span>
        </nav>

        <!-- Üst Başlık & Açıklama -->
        <div class="ef-hr-header">
            <span class="ef-hr-badge">
                <i class="fa-solid fa-briefcase"></i>
                Eformaksan Kariyer
            </span>
            <h1><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></h1>
            <p><?php echo e($currentSeo['ik_desc']); ?></p>
        </div>

        <!-- Ana Başvuru Kartı -->
        <div class="ef-hr-card">

            <!-- Sol Kurumsal Bilgi Paneli -->
            <aside class="ef-hr-aside">
                <div>
                    <div class="ef-hr-aside-img">
                        <img src="<?php echo e(asset('frontend/images/insan-kaynaklari/human-resource.webp')); ?>" alt="<?php echo app('translator')->get('anasayfa.insankaynaklari'); ?>">
                    </div>
                    <h3><?php echo app('translator')->get('ik.basvuru-formu'); ?></h3>
                    <ul class="ef-hr-aside-list">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span><?php echo e($currentSeo['ik_desc'] ?: __('anasayfa.insankaynaklari')); ?></span>
                        </li>
                        <li>
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>KVKK / GDPR kapsamında tüm kişisel verileriniz ve özgeçmişiniz gizlilikle değerlendirilir.</span>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- Sağ Başvuru Formu -->
            <div class="ef-hr-form-wrap">
                <h2 class="ef-hr-form-title"><?php echo app('translator')->get('ik.basvuru-formu'); ?></h2>
                <div id="form-message-warning" class="mb-4"></div>

                <form class="contactForm" id="ik-form" method="post" action="<?php echo e(route('insan-kaynaklari.message')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="ef-form-grid">

                        <!-- Ad Soyad -->
                        <div class="ef-field">
                            <label class="ef-label" for="ad_soyad"><?php echo app('translator')->get('ik.ad-soyad'); ?> *</label>
                            <input class="ef-input" type="text" name="ad_soyad" id="ad_soyad" placeholder="<?php echo app('translator')->get('ik.ad-soyad'); ?>" required>
                        </div>

                        <!-- E-Posta -->
                        <div class="ef-field">
                            <label class="ef-label" for="e_posta"><?php echo app('translator')->get('ik.e-posta'); ?> *</label>
                            <input class="ef-input" type="email" name="e_posta" id="e_posta" placeholder="<?php echo app('translator')->get('ik.e-posta'); ?>" required>
                        </div>

                        <!-- Telefon -->
                        <div class="ef-field">
                            <label class="ef-label" for="telefon2"><?php echo app('translator')->get('ik.telefon'); ?> *</label>
                            <input type="hidden" name="telefon" id="telefon">
                            <input class="ef-input" id="telefon2" name="telefon2" inputmode="tel" placeholder="<?php echo app('translator')->get('ik.telefon'); ?>" required>
                        </div>

                        <!-- Pozisyon -->
                        <div class="ef-field">
                            <label class="ef-label" for="pozisyon"><?php echo app('translator')->get('ik.pozisyon'); ?></label>
                            <select class="ef-select" name="pozisyon" id="pozisyon">
                                <option value=""><?php echo app('translator')->get('ik.pozisyon-sec'); ?></option>
                                <?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($val); ?>"><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Öğrenim Durumu -->
                        <div class="ef-field">
                            <label class="ef-label" for="ogrenim"><?php echo app('translator')->get('ik.ogrenim'); ?></label>
                            <select class="ef-select" name="ogrenim" id="ogrenim">
                                <option value=""><?php echo app('translator')->get('ik.ogrenim-sec'); ?></option>
                                <?php $__currentLoopData = $educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($val); ?>"><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Askerlik Durumu -->
                        <div class="ef-field">
                            <label class="ef-label" for="askerlik"><?php echo app('translator')->get('ik.askerlik'); ?></label>
                            <select class="ef-select" name="askerlik" id="askerlik">
                                <option value=""><?php echo app('translator')->get('ik.askerlik-sec'); ?></option>
                                <?php $__currentLoopData = $militaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($val); ?>"><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Doğum Tarihi -->
                        <div class="ef-field">
                            <label class="ef-label" for="dogum_tarihi"><?php echo app('translator')->get('ik.dogum'); ?></label>
                            <input type="date" id="dogum_tarihi" name="dogum_tarihi" class="ef-input">
                        </div>

                        <!-- Yaşadığı Yer -->
                        <div class="ef-field">
                            <label class="ef-label" for="yasadigi_yer"><?php echo app('translator')->get('ik.yasadigi-yer'); ?></label>
                            <input class="ef-input" type="text" id="yasadigi_yer" name="yasadigi_yer" placeholder="<?php echo app('translator')->get('ik.yasadigi-yer'); ?>">
                        </div>

                        <!-- CV Yükleme -->
                        <div class="ef-field ef-col-span-2">
                            <label class="ef-label" for="attachment"><?php echo app('translator')->get('ik.cv'); ?></label>
                            <div class="ef-file-drop">
                                <span class="ef-file-icon">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </span>
                                <span class="ef-file-name" id="efFileName">PDF, DOC, DOCX (Max. 5MB)</span>
                                <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx">
                            </div>
                        </div>

                        <!-- Mesaj / Ön Yazı -->
                        <div class="ef-field ef-col-span-2">
                            <label class="ef-label" for="message"><?php echo app('translator')->get('ik.mesaj'); ?></label>
                            <textarea class="ef-textarea" name="message" id="message" placeholder="<?php echo app('translator')->get('ik.mesaj-yaz'); ?>"></textarea>
                        </div>

                    </div>

                    <div class="ef-submit-wrap">
                        <button type="submit" id="btn-submit" class="ef-submit-btn">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span><?php echo app('translator')->get('ik.gonder'); ?></span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('frontend/js/jquery.form.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/jquery.validate.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js"></script>
<script src="<?php echo e(asset('frontend/build/js/intlTelInput.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/telscript.js')); ?>"></script>

<script>
    // Dosya seçildiğinde dosya adını kutuda göster
    document.getElementById('attachment')?.addEventListener('change', function (e) {
        const fileNameEl = document.getElementById('efFileName');
        if (this.files && this.files.length > 0) {
            fileNameEl.textContent = this.files[0].name;
            fileNameEl.style.color = '#0f172a';
            fileNameEl.style.fontWeight = '500';
        } else {
            fileNameEl.textContent = 'PDF, DOC, DOCX (Max. 5MB)';
        }
    });

    // Form gönderilirken butonu kilitle ve spinner ekle
    $('#ik-form').on('submit', function () {
        const btn = $('#btn-submit');
        if (!btn.prop('disabled')) {
            btn.prepend('<i class="fa fa-spinner fa-spin"></i> ');
            btn.prop('disabled', true);
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/ik.blade.php ENDPATH**/ ?>