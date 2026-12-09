<?php $__env->startSection('meta'); ?>
    <?php
        $seoData = $seo->first();
        $pageTitle = $seoData->kurumsal_title ?? __('anasayfa.kurumsal') . ' | Efor Makina';
        $pageDescription = $seoData->kurumsal_description ?? __('kurumsal.aciklama');
        $pageUrl = route('kurumsal');
        $ogImage = asset('frontend/images/kurumsal/kurumsal-bg-2.webp');
    ?>

    <title><?php echo e($pageTitle); ?></title>
    <meta name="title" content="<?php echo e($pageTitle); ?>">
    <meta name="description" content="<?php echo e($pageDescription); ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
    <meta name="author" content="Efor Makina">
    <meta name="copyright" content="©<?php echo e(date('Y')); ?> <?php echo e(__('anasayfa.copyright')); ?>" />
    <link rel="canonical" href="<?php echo e($pageUrl); ?>" />

    <!-- Open Graph / Facebook -->
    <meta property="fb:app_id" content="381881550781665">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Efor Makina">
    <meta property="og:locale" content="<?php echo e(str_replace('-', '_', App::getLocale())); ?>">
    <meta property="og:url" content="<?php echo e($pageUrl); ?>">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDescription); ?>">
    <meta property="og:image" content="<?php echo e($ogImage); ?>">
    <meta property="og:image:alt" content="<?php echo e(__('anasayfa.kurumsal')); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo e($pageUrl); ?>">
    <meta name="twitter:title" content="<?php echo e($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo e($pageDescription); ?>">
    <meta name="twitter:image" content="<?php echo e($ogImage); ?>">

    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "AboutPage",
                "@id": "<?php echo e($pageUrl); ?>#webpage",
                "url": "<?php echo e($pageUrl); ?>",
                "name": <?php echo json_encode($pageTitle, JSON_UNESCAPED_UNICODE); ?>,
                "description": <?php echo json_encode($pageDescription, JSON_UNESCAPED_UNICODE); ?>,
                "inLanguage": "<?php echo e(App::getLocale()); ?>",
                "primaryImageOfPage": {
                    "@type": "ImageObject",
                    "url": "<?php echo e($ogImage); ?>"
                }
            },
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": <?php echo json_encode(__('anasayfa.anasayfa'), JSON_UNESCAPED_UNICODE); ?>,
                        "item": "<?php echo e(route('home')); ?>"
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "name": <?php echo json_encode(__('anasayfa.kurumsal'), JSON_UNESCAPED_UNICODE); ?>,
                        "item": "<?php echo e($pageUrl); ?>"
                    }
                ]
            },
            {
                "@type": "VideoObject",
                "name": <?php echo json_encode(__('kurumsal.videobaslik-üst') . ' - ' . __('kurumsal.videobaslik-alt'), JSON_UNESCAPED_UNICODE); ?>,
                "description": <?php echo json_encode($pageDescription, JSON_UNESCAPED_UNICODE); ?>,
                "thumbnailUrl": "<?php echo e(asset('frontend/images/kurumsal/video.webp')); ?>",
                "embedUrl": "https://www.youtube.com/embed/a3v2DX-4buQ"
            }
        ]
    }
    </script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
    <style>
        :root {
            --efor-primary: #d61c22;
            --efor-dark: #0f172a;
            --efor-slate: #475569;
            --efor-surface: #f8fafc;
            --efor-border: #e2e8f0;
        }

        /* 1. Modern Hero Alanı */
        .efor-hero {
            position: relative;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
            padding: 170px 15px 95px;
            overflow: hidden;
        }

        .efor-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.86) 0%, rgba(15, 23, 42, 0.55) 100%);
            z-index: 1;
        }

        .efor-hero-content {
            position: relative;
            z-index: 2;
            max-width: 760px;
            text-align: center;
        }

        .efor-hero-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(6px);
            color: #f8fafc;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .efor-hero-title {
            color: #ffffff;
            font-size: clamp(2rem, 4vw, 3.1rem);
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0;
            line-height: 1.2;
        }

        /* 2. Şık Breadcrumb Şeridi */
        .efor-breadcrumb-bar {
            background: #ffffff;
            border-bottom: 1px solid var(--efor-border);
            padding: 14px 0;
            font-size: 0.88rem;
        }

        .efor-breadcrumb-bar a {
            color: var(--efor-slate);
            font-weight: 500;
            transition: color 0.2s;
        }

        .efor-breadcrumb-bar a:hover {
            color: var(--efor-primary);
            text-decoration: none;
        }

        .efor-breadcrumb-current {
            color: var(--efor-dark);
            font-weight: 600;
        }

        /* 3. Ana Kurumsal Hikaye (Split Layout) */
        .efor-about-section {
            padding: 95px 0;
            background-color: #ffffff;
        }

        .efor-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--efor-primary);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .efor-eyebrow::before {
            content: "";
            width: 28px;
            height: 2px;
            background: var(--efor-primary);
            display: inline-block;
        }

        .efor-section-title {
            color: var(--efor-dark);
            font-size: clamp(1.75rem, 3vw, 2.4rem);
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 24px;
        }

        .efor-lead-text {
            color: var(--efor-slate);
            font-size: 1.05rem;
            line-height: 1.9;
            margin-bottom: 32px;
        }

        .efor-visual-frame {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.12);
        }

        .efor-visual-frame img {
            width: 100%;
            height: 440px;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }

        .efor-visual-frame:hover img {
            transform: scale(1.03);
        }

        .efor-floating-badge {
            position: absolute;
            bottom: 24px;
            left: 24px;
            right: 24px;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 18px 22px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        /* 4. Rakamlarla Güven & Değer Kartları */
        .efor-pillars-section {
            padding: 80px 0 95px;
            background: var(--efor-surface);
            border-top: 1px solid var(--efor-border);
        }

        .efor-pillar-card {
            background: #ffffff;
            border: 1px solid var(--efor-border);
            border-radius: 16px;
            padding: 32px 26px;
            height: 100%;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .efor-pillar-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.07);
            border-color: rgba(214, 28, 34, 0.25);
        }

        .efor-pillar-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: rgba(214, 28, 34, 0.08);
            color: var(--efor-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 20px;
        }

        .efor-pillar-title {
            color: var(--efor-dark);
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .efor-pillar-desc {
            color: var(--efor-slate);
            font-size: 0.94rem;
            line-height: 1.7;
            margin: 0;
        }

        /* 5. Sinematik Video Alanı */
        .efor-video-banner {
            position: relative;
            min-height: 520px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 150px 15px;
            text-align: center;
            color: #ffffff;
        }

        .efor-video-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(15, 23, 42, 0.62) 0%, rgba(15, 23, 42, 0.88) 100%);
            z-index: 1;
        }

        #modal-video-01 .modal-dialog {
            max-width: 960px !important;
            width: 92% !important;
            margin: 1.75rem auto !important;
        }

        #modal-video-01 .modal-content {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            width: 100% !important;
        }

        .efor-video-inner {
            position: relative;
            z-index: 2;
            max-width: 720px;
            margin: 0 auto;
        }

        .efor-video-sub {
            display: block;
            color: #f87171;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .efor-video-heading {
            color: #ffffff;
            font-size: clamp(1.8rem, 3.5vw, 2.75rem);
            font-weight: 700;
            margin-bottom: 36px;
        }

        .efor-play-trigger {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--efor-primary);
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: transform 0.3s ease, background 0.3s ease, color 0.3s ease;
            box-shadow: 0 0 0 14px rgba(255, 255, 255, 0.14);
        }

        .efor-play-trigger:hover {
            transform: scale(1.08);
            background: var(--efor-primary);
            color: #ffffff;
            box-shadow: 0 0 0 22px rgba(214, 28, 34, 0.22);
        }

        /* CTA Butonları */
        .efor-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--efor-primary);
            color: #ffffff !important;
            padding: 13px 28px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            text-decoration: none !important;
        }

        .efor-btn-primary:hover {
            background: #b5151a;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(214, 28, 34, 0.28);
        }

        .efor-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            color: var(--efor-dark) !important;
            border: 1.5px solid var(--efor-border);
            padding: 12px 26px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            text-decoration: none !important;
        }

        .efor-btn-outline:hover {
            border-color: var(--efor-dark);
            background: var(--efor-surface);
        }

        /* Video Modal */
        .video-aspect-box {
            position: relative !important;
            display: block !important;
            width: 100% !important;
            padding-top: 56.25% !important; /* 16:9 Geniş Ekran Oranı */
            height: 0 !important;
            overflow: hidden !important;
            border-radius: 16px !important;
            background: #000000 !important;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.75) !important;
        }

        .video-aspect-box iframe {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            min-width: 100% !important;
            min-height: 100% !important;
            border: 0 !important;
            display: block !important;
        }

        @media (max-width: 991px) {
            .efor-visual-frame img {
                height: 340px;
            }
            .efor-video-banner {
                background-attachment: scroll;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <!-- Modern Hero Banner -->
    <header class="efor-hero"
        style="background-image: url(<?php echo e(asset('frontend/images/kurumsal/kurumsal-bg-2.webp')); ?>);">
        <div class="efor-hero-content">
            <span class="efor-hero-badge">EFOR MAKİNA</span>
            <h1 class="efor-hero-title">
                <?php echo e(__('anasayfa.kurumsal')); ?>

            </h1>
        </div>
    </header>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="efor-breadcrumb-bar">
        <div class="container d-flex align-items-center">
            <a href="<?php echo e(route('home')); ?>"><?php echo e(__('anasayfa.anasayfa')); ?></a>
            <span class="mx-2 text-muted" aria-hidden="true">/</span>
            <span class="efor-breadcrumb-current" aria-current="page"><?php echo e(__('anasayfa.kurumsal')); ?></span>
        </div>
    </nav>

    <main id="kurumsal-icerik">
        <!-- 1. Kurumsal Hikaye & Vizyon (2 Sütunlu Modern Düzen) -->
        <section class="efor-about-section" aria-labelledby="kurumsal-ana-baslik">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0 pr-lg-5">
                        <span class="efor-eyebrow">
                            <?php echo e(__('kurumsal.baslik-üst')); ?>

                        </span>

                        <h2 id="kurumsal-ana-baslik" class="efor-section-title">
                            <?php echo e(__('kurumsal.baslik-alt')); ?>

                        </h2>

                        <p class="efor-lead-text">
                            <?php echo e(__('kurumsal.aciklama')); ?>

                        </p>

                        <div class="d-flex flex-wrap" style="gap: 14px;">
                            <a href="<?php echo e(route('urunler')); ?>" class="efor-btn-primary">
                                <span><?php echo e(__('anasayfa.urunler')); ?></span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="<?php echo e(route('iletisim')); ?>" class="efor-btn-outline">
                                <span><?php echo e(__('anasayfa.iletisim')); ?></span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="efor-visual-frame">
                            <img src="<?php echo e(asset('frontend/images/kurumsal/kurumsal-bg-2.webp')); ?>"
                                 alt="<?php echo e(__('kurumsal.baslik-alt')); ?>"
                                 loading="lazy">
                            <div class="efor-floating-badge">
                                <div>
                                    <div class="font-weight-bold" style="font-size: 1rem;">Efor Makina</div>
                                    <small style="color: #cbd5e1;">Yüksek Mühendislik & Endüstriyel Çözümler</small>
                                </div>
                                <span style="background: var(--efor-primary); padding: 6px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;">
                                    ISO Kalite
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Üretim Gücü & Temel Değerler Kartları -->
        <section class="efor-pillars-section" aria-label="Kurumsal Değerlerimiz">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="efor-pillar-card">
                            <div class="efor-pillar-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h3 class="efor-pillar-title">Modern Üretim Teknolojisi</h3>
                            <p class="efor-pillar-desc">
                                Yüksek hassasiyetli mühendislik standartları ve yenilikçi Ar-Ge altyapısıyla uzun ömürlü makine çözümleri üretiyoruz.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="efor-pillar-card">
                            <div class="efor-pillar-icon">
                                <i class="fas fa-globe-europe"></i>
                            </div>
                            <h3 class="efor-pillar-title">Küresel İhracat Ağı</h3>
                            <p class="efor-pillar-desc">
                                Denizli'deki üretim tesisimizden dünyanın dört bir yanındaki iş ortaklarımıza anahtar teslim kurulum ve destek sağlıyoruz.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="efor-pillar-card">
                            <div class="efor-pillar-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h3 class="efor-pillar-title">Kesintisiz Teknik Destek</h3>
                            <p class="efor-pillar-desc">
                                Satış sonrası servis, yedek parça tedariği ve uzman teknik kadromuzla üretim süreçlerinizin her aşamasında yanınızdayız.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Tanıtım Videosu Alanı -->
        <section class="efor-video-banner"
            style="background-image: url(<?php echo e(asset('frontend/images/kurumsal/video.webp')); ?>);"
            aria-labelledby="video-baslik">
            <div class="efor-video-inner">
                <span class="efor-video-sub">
                    <?php echo e(__('kurumsal.videobaslik-üst')); ?>

                </span>

                <h2 id="video-baslik" class="efor-video-heading">
                    <?php echo e(__('kurumsal.videobaslik-alt')); ?>

                </h2>

                <button type="button"
                    class="efor-play-trigger"
                    data-toggle="modal"
                    data-target="#modal-video-01"
                    data-video-src="https://www.youtube.com/embed/a3v2DX-4buQ?autoplay=1&rel=0"
                    aria-label="<?php echo e(__('kurumsal.videobaslik-alt')); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="-1 0 24 24"
                        fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M3 5.49686C3 3.17662 5.52116 1.73465 7.52106 2.91106L18.5764 9.41423C20.5484 10.5742 20.5484 13.4259 18.5764 14.5858L7.52106 21.089C5.52116 22.2654 3 20.8234 3 18.5032V5.49686Z" />
                    </svg>
                </button>
            </div>
        </section>
    </main>

    <!-- Video Modal -->
    <div class="modal fade" id="modal-video-01" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content bg-transparent border-0">
                <div class="d-flex justify-content-end mb-2">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3 font-weight-bold" data-dismiss="modal" aria-label="Kapat">
                        &times; Kapat
                    </button>
                </div>
                <div class="video-aspect-box">
                    <iframe id="corporate-youtube-iframe" src="" title="<?php echo e(__('kurumsal.videobaslik-alt')); ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var videoModal = $('#modal-video-01');
            var iframe = document.getElementById('corporate-youtube-iframe');
            var playBtn = document.querySelector('[data-target="#modal-video-01"]');

            if (videoModal.length && iframe && playBtn) {
                videoModal.on('show.bs.modal', function() {
                    iframe.src = playBtn.getAttribute('data-video-src');
                });

                videoModal.on('hidden.bs.modal', function() {
                    iframe.src = '';
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/kurumsal.blade.php ENDPATH**/ ?>