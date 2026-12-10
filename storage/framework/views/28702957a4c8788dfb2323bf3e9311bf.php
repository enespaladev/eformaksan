<?php $__env->startSection('meta'); ?>
    <?php
        $locale = App::getLocale();
        $seoData = $seo instanceof \Illuminate\Support\Collection ? $seo->first() : $seo;

        // Dile göre veritabanı sütun ve rota eşleştirmesi
        $titleField = $locale === 'tr' ? 'urunler_title' : "urunler_title_{$locale}";
        $descField  = $locale === 'tr' ? 'urunler_description' : "urunler_description_{$locale}";

        $routes = [
            'tr' => 'urunler',
            'en' => 'product-lists',
            'ru' => 'product-lists-ru',
            'ar' => 'product-lists-ar',
        ];

        $currentRoute = isset($routes[$locale]) ? route($routes[$locale]) : url()->current();
        $pageTitle = $seoData->$titleField ?? '';
        $pageDesc  = $seoData->$descField ?? '';
    ?>

    <title><?php echo e($pageTitle); ?></title>
    <meta name="title" content="<?php echo e($pageTitle); ?>">
    <meta name="description" content="<?php echo e($pageDesc); ?>">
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

    
    <link rel="alternate" hreflang="x-default" href="<?php echo e(route('product-lists')); ?>" />
    <link rel="alternate" hreflang="tr" href="<?php echo e(route('urunler')); ?>" />
    <link rel="alternate" hreflang="en" href="<?php echo e(route('product-lists')); ?>" />
    <link rel="alternate" hreflang="ru" href="<?php echo e(route('product-lists-ru')); ?>" />
    <link rel="alternate" hreflang="ar" href="<?php echo e(route('product-lists-ar')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
    <style>
        :root {
            --efor-primary: #d9232e; /* Kurumsal ana vurgu rengi (sitenize göre değiştirebilirsiniz) */
            --efor-dark: #1e293b;
            --efor-muted: #64748b;
            --efor-bg: #f8fafc;
            --efor-border: #e2e8f0;
        }

        .modern-products-section {
            padding: 110px 0 90px;
            background-color: var(--efor-bg);
        }

        /* Başlık Alanı */
        .modern-section-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 55px;
        }

        .modern-section-header h1 {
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
            margin: 0 auto 18px;
            border-radius: 99px;
        }

        .modern-section-subtitle {
            color: var(--efor-muted);
            font-size: 1.05rem;
            line-height: 1.6;
            margin: 0;
        }

        /* Modern Grid Sistemi */
        .modern-category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        @media (max-width: 991px) {
            .modern-category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }
        }

        @media (max-width: 575px) {
            .modern-products-section {
                padding: 85px 0 65px;
            }
            .modern-category-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* Kart Tasarımı */
        .modern-cat-link {
            text-decoration: none !important;
            color: inherit;
            display: flex;
        }

        .modern-cat-card {
            background: #ffffff;
            border: 1px solid var(--efor-border);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            width: 100%;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.35s ease;
        }

        .modern-cat-link:hover .modern-cat-card {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.12);
            border-color: rgba(217, 35, 46, 0.35);
        }

        /* Görsel Kapsayıcı */
        .modern-cat-img-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background-color: #f1f5f9;
        }

        .modern-cat-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modern-cat-link:hover .modern-cat-img-wrap img {
            transform: scale(1.07);
        }

        .modern-cat-img-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.25) 0%, transparent 45%);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .modern-cat-link:hover .modern-cat-img-overlay {
            opacity: 1;
        }

        /* Kart İçeriği */
        .modern-cat-body {
            padding: 24px 26px 26px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            text-align: <?php echo e(App::getLocale() === 'ar' ? 'right' : 'left'); ?>;
        }

        .modern-cat-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--efor-dark);
            margin: 0 0 10px;
            line-height: 1.35;
            transition: color 0.25s ease;
        }

        .modern-cat-link:hover .modern-cat-title {
            color: var(--efor-primary);
        }

        .modern-cat-summary {
            font-size: 0.94rem;
            color: var(--efor-muted);
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
        }

        .modern-cat-summary p {
            margin: 0;
            font-size: inherit;
            color: inherit;
            line-height: inherit;
        }

        /* Alt Aksiyon Şeridi */
        .modern-cat-footer {
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--efor-dark);
            transition: color 0.25s ease;
        }

        .modern-cat-link:hover .modern-cat-footer {
            color: var(--efor-primary);
        }

        .modern-cat-arrow {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f1f5f9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.25s ease, transform 0.25s ease, color 0.25s ease;
        }

        .modern-cat-link:hover .modern-cat-arrow {
            background: var(--efor-primary);
            color: #ffffff;
            transform: translateX(<?php echo e(App::getLocale() === 'ar' ? '-4px' : '4px'); ?>);
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

    <!--=========== İÇERİK ALANI BAŞLANGIÇ ==========-->
    <section class="modern-products-section">
        <div class="container">

            
            <div class="modern-section-header">
                <h1><?php echo e($pageTitle); ?></h1>
                <div class="modern-header-divider"></div>
                <?php if(!empty($pageDesc)): ?>
                    <p class="modern-section-subtitle"><?php echo e($pageDesc); ?></p>
                <?php endif; ?>
            </div>

            <?php
                $locale = App::getLocale();
                $menu = App\Models\Category::getAllParentWithChild();

                $catRoutes = [
                    'tr' => 'urun-kategori',
                    'en' => 'product-cat',
                    'ru' => 'product-cat-ru',
                    'ar' => 'product-cat-ar',
                ];
                $catRouteName = $catRoutes[$locale] ?? 'product-cat';

                $exploreLabels = [
                    'tr' => 'Ürünleri İncele',
                    'en' => 'Explore Products',
                    'ru' => 'Смотреть продукцию',
                    'ar' => 'استكشف المنتجات',
                ];
                $exploreText = $exploreLabels[$locale] ?? 'Explore Products';
            ?>

            <?php if($menu && count($menu) > 0): ?>
                <div class="modern-category-grid">
                    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat_info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $slugField    = "slug_{$locale}";
                            $titleField   = "title_{$locale}";
                            $summaryField = "summary_{$locale}";
                            $photoField   = $locale === 'tr' ? 'photo' : "photo_{$locale}";

                            $catSlug    = $cat_info->$slugField ?? $cat_info->slug_tr;
                            $catTitle   = $cat_info->$titleField ?? $cat_info->title_tr;
                            $catSummary = $cat_info->$summaryField ?? $cat_info->summary_tr;
                            $catPhoto   = !empty($cat_info->$photoField) ? $cat_info->$photoField : $cat_info->photo;
                            $photos     = explode(',', $catPhoto);
                        ?>

                        <a href="<?php echo e(route($catRouteName, $catSlug)); ?>" title="<?php echo e($catTitle); ?>" class="modern-cat-link">
                            <article class="modern-cat-card">
                                <div class="modern-cat-img-wrap">
                                    <img src="<?php echo e($photos[0] ?? ''); ?>" alt="<?php echo e($catTitle); ?>" title="<?php echo e($catTitle); ?>" loading="lazy">
                                    <div class="modern-cat-img-overlay"></div>
                                </div>

                                <div class="modern-cat-body">
                                    <h2 class="modern-cat-title"><?php echo e($catTitle); ?></h2>

                                    <div class="modern-cat-summary">
                                        <?php echo html_entity_decode($catSummary); ?>

                                    </div>

                                    <div class="modern-cat-footer">
                                        <span><?php echo e($exploreText); ?></span>
                                        <span class="modern-cat-arrow" aria-hidden="true">
                                            <?php if($locale === 'ar'): ?>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                                            <?php else: ?>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

        </div>
    </section>
    <!--=========== İÇERİK ALANI SON ==================-->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/urun-listesi.blade.php ENDPATH**/ ?>