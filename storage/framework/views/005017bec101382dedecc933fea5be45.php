<?php $__env->startSection('meta'); ?>
    <?php
        $locale = App::getLocale();
        $seoData = $seo instanceof \Illuminate\Support\Collection ? $seo->first() : $seo;

        // Dile göre veritabanı sütun ve web.php rota eşleştirmesi
        $titleField = $locale === 'tr' ? 'blog_title'       : "blog_title_{$locale}";
        $descField  = $locale === 'tr' ? 'blog_description' : "blog_description_{$locale}";

        $routes = [
            'tr' => 'blog',
            'en' => 'blog',
            'ru' => 'blog-ru',
            'ar' => 'blog-ar',
        ];

        $currentRoute = isset($routes[$locale]) ? route($routes[$locale]) : url()->current();
        $pageTitle    = $seoData->$titleField ?? __('anasayfa.blog');
        $pageDesc     = $seoData->$descField ?? '';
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

    
    <link rel="alternate" hreflang="x-default" href="<?php echo e(route('blog', ['locale' => 'en'])); ?>" />
    <link rel="alternate" hreflang="tr" href="<?php echo e(route('blog', ['locale' => 'tr'])); ?>" />
    <link rel="alternate" hreflang="en" href="<?php echo e(route('blog', ['locale' => 'en'])); ?>" />
    <link rel="alternate" hreflang="ru" href="<?php echo e(route('blog-ru', ['locale' => 'ru'])); ?>" />
    <link rel="alternate" hreflang="ar" href="<?php echo e(route('blog-ar', ['locale' => 'ar'])); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
    <style>
        :root {
            --efor-primary: #d9232e;
            --efor-primary-hover: #b91c26;
            --efor-dark: #1e293b;
            --efor-muted: #64748b;
            --efor-bg: #f8fafc;
            --efor-border: #e2e8f0;
        }

        .modern-blog-page {
            background-color: var(--efor-bg);
            padding-bottom: 90px;
        }

        /* Hero / Sayfa Başlığı */
        .modern-blog-hero {
            position: relative;
            background-size: cover;
            background-position: center;
            padding: 155px 15px 85px;
            text-align: center;
            color: #ffffff;
            overflow: hidden;
        }

        .modern-blog-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.82) 0%, rgba(30, 41, 59, 0.72) 100%);
        }

        .modern-blog-hero-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
            margin: 0 auto;
        }

        .modern-blog-hero h1 {
            font-size: clamp(2rem, 3.5vw, 2.75rem);
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
            margin-bottom: 14px;
        }

        .modern-hero-divider {
            width: 64px;
            height: 4px;
            background: var(--efor-primary);
            margin: 0 auto;
            border-radius: 99px;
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

        /* Blog Kartları */
        .modern-blog-list {
            display: flex;
            flex-direction: column;
            gap: 36px;
        }

        .modern-blog-card {
            background: #ffffff;
            border: 1px solid var(--efor-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.35s ease;
        }

        .modern-blog-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 36px -12px rgba(15, 23, 42, 0.11);
            border-color: rgba(217, 35, 46, 0.3);
        }

        .modern-blog-thumb {
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            max-height: 420px;
            overflow: hidden;
            background-color: #f1f5f9;
        }

        .modern-blog-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modern-blog-card:hover .modern-blog-thumb img {
            transform: scale(1.04);
        }

        /* Tarih Rozeti */
        .modern-blog-date {
            position: absolute;
            top: 20px;
            <?php echo e(App::getLocale() === 'ar' ? 'right' : 'left'); ?>: 20px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(6px);
            padding: 10px 15px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.15);
            border-bottom: 3px solid var(--efor-primary);
            line-height: 1.15;
        }

        .modern-blog-date .day {
            display: block;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--efor-dark);
        }

        .modern-blog-date .month-year {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--efor-muted);
            margin-top: 2px;
        }

        /* Kart İçeriği */
        .modern-blog-body {
            padding: 30px 34px 34px;
            text-align: <?php echo e(App::getLocale() === 'ar' ? 'right' : 'left'); ?>;
        }

        @media (max-width: 575px) {
            .modern-blog-body {
                padding: 22px 20px 26px;
            }
        }

        .modern-blog-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--efor-muted);
            margin-bottom: 14px;
        }

        .modern-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .modern-meta-dot {
            color: #cbd5e1;
        }

        .modern-tag-pill {
            background: #f1f5f9;
            color: var(--efor-dark);
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .modern-blog-title {
            font-size: clamp(1.3rem, 2.2vw, 1.65rem);
            font-weight: 700;
            line-height: 1.35;
            margin: 0 0 14px;
        }

        .modern-blog-title a {
            color: var(--efor-dark);
            text-decoration: none !important;
            transition: color 0.25s ease;
        }

        .modern-blog-title a:hover {
            color: var(--efor-primary);
        }

        .modern-blog-excerpt {
            color: var(--efor-muted);
            font-size: 0.98rem;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .modern-blog-excerpt p {
            margin: 0;
            color: inherit;
            font-size: inherit;
            line-height: inherit;
        }

        .modern-read-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 24px;
            background-color: var(--efor-primary);
            color: #ffffff !important;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 10px;
            text-decoration: none !important;
            box-shadow: 0 6px 16px -4px rgba(217, 35, 46, 0.45);
            transition: background-color 0.25s ease, transform 0.2s ease;
        }

        .modern-read-more:hover {
            background-color: var(--efor-primary-hover);
            transform: translateY(-2px);
        }

        /* Sidebar (Çok Okunanlar) */
        .modern-sidebar-card {
            background: #ffffff;
            border: 1px solid var(--efor-border);
            border-radius: 18px;
            padding: 28px 24px;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
            position: sticky;
            top: 110px;
            text-align: <?php echo e(App::getLocale() === 'ar' ? 'right' : 'left'); ?>;
        }

        @media (max-width: 767px) {
            .modern-sidebar-card {
                margin-top: 40px;
                position: static;
            }
        }

        .modern-sidebar-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--efor-dark);
            margin: 0 0 22px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
            position: relative;
        }

        .modern-sidebar-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            <?php echo e(App::getLocale() === 'ar' ? 'right' : 'left'); ?>: 0;
            width: 48px;
            height: 2px;
            background: var(--efor-primary);
        }

        .modern-recent-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .modern-recent-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .modern-recent-thumb {
            width: 74px;
            height: 74px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            background: #f1f5f9;
            border: 1px solid var(--efor-border);
        }

        .modern-recent-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .modern-recent-item:hover .modern-recent-thumb img {
            transform: scale(1.08);
        }

        .modern-recent-info {
            flex: 1;
            min-width: 0;
        }

        .modern-recent-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--efor-dark);
            line-height: 1.4;
            text-decoration: none !important;
            margin-bottom: 6px;
            transition: color 0.2s ease;
        }

        .modern-recent-item:hover .modern-recent-title {
            color: var(--efor-primary);
        }

        .modern-recent-date {
            font-size: 0.78rem;
            color: var(--efor-muted);
            display: block;
        }

        /* Pagination */
        .modern-pagination-wrap {
            margin-top: 45px;
            display: flex;
            justify-content: center;
        }

        .modern-pagination-wrap .pagination {
            display: inline-flex;
            gap: 6px;
        }

        .modern-pagination-wrap .page-item .page-link {
            border-radius: 10px;
            border: 1px solid var(--efor-border);
            color: var(--efor-dark);
            font-weight: 600;
            padding: 8px 14px;
        }

        .modern-pagination-wrap .page-item.active .page-link {
            background-color: var(--efor-primary);
            border-color: var(--efor-primary);
            color: #ffffff;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<?php
    $locale = App::getLocale();

    // web.php içindeki slugPages tanımlarına uygun rota eşleştirmesi
    $detailRoutes = [
        'tr' => 'blog.detay',
        'en' => 'blog.detail',
        'ru' => 'blog.detail-ru',
        'ar' => 'blog.detail-ar',
    ];
    $detailRouteName = $detailRoutes[$locale] ?? 'blog.detail';

    $slugField    = "slug_{$locale}";
    $titleField   = "title_{$locale}";
    $summaryField = "summary_{$locale}";

    $popularTitles = [
        'tr' => 'Çok Okunanlar',
        'en' => 'Popular Posts',
        'ru' => 'Популярные статьи',
        'ar' => 'الأكثر قراءة',
    ];
    $popularHeading = $popularTitles[$locale] ?? 'Popular Posts';
?>

<div class="modern-blog-page">

    
    <section class="modern-blog-hero" style="background-image: url('<?php echo e(asset('frontend/images/blog/blog.webp')); ?>');">
        <div class="modern-blog-hero-content">
            <h1><?php echo app('translator')->get('anasayfa.blog'); ?></h1>
            <div class="modern-hero-divider"></div>
        </div>
    </section>

    
    <nav class="modern-breadcrumb" aria-label="Breadcrumb">
        <div class="container">
            <a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a>
            <span class="sep">/</span>
            <span class="current"><?php echo app('translator')->get('anasayfa.blog'); ?></span>
        </div>
    </nav>

    <!--=========== İÇERİK BAŞLANGIÇ ==========-->
    <div class="container">
        <div class="row">

            
            <div class="col-md-8 col-lg-9">
                <div class="modern-blog-list">
                    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $postSlug    = $post->$slugField ?? $post->slug_tr;
                            $postTitle   = $post->$titleField ?? $post->title_tr;
                            $postSummary = $post->$summaryField ?? $post->summary_tr;
                            $postUrl     = route($detailRouteName, $postSlug);
                            $tags        = !empty($post->tags) ? array_filter(array_map('trim', explode(',', $post->tags))) : [];
                        ?>

                        <article class="modern-blog-card">
                            <a href="<?php echo e($postUrl); ?>" class="modern-blog-thumb" title="<?php echo e($postTitle); ?>">
                                <img src="<?php echo e($post->photo2 ?: $post->photo); ?>" alt="<?php echo e($postTitle); ?>" loading="lazy">
                                <?php if($post->created_at): ?>
                                    <div class="modern-blog-date">
                                        <span class="day"><?php echo e($post->created_at->format('d')); ?></span>
                                        <span class="month-year"><?php echo e($post->created_at->format('m/Y')); ?></span>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="modern-blog-body">
                                <div class="modern-blog-meta">
                                    <span class="modern-meta-item">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <?php echo e($post->author_info->name ?? 'Efor Makina'); ?>

                                    </span>

                                    <?php if($post->created_at): ?>
                                        <span class="modern-meta-dot">•</span>
                                        <span class="modern-meta-item">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            <?php echo e($post->created_at->format('d.m.Y')); ?>

                                        </span>
                                    <?php endif; ?>

                                    <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="modern-tag-pill"><?php echo e($tag); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <h2 class="modern-blog-title">
                                    <a href="<?php echo e($postUrl); ?>"><?php echo e($postTitle); ?></a>
                                </h2>

                                <div class="modern-blog-excerpt">
                                    <?php echo html_entity_decode($postSummary); ?>

                                </div>

                                <a href="<?php echo e($postUrl); ?>" class="modern-read-more">
                                    <span><?php echo app('translator')->get('blog.devamini-oku'); ?></span>
                                    <?php if($locale === 'ar'): ?>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                                    <?php else: ?>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <?php if(method_exists($posts, 'links')): ?>
                    <div class="modern-pagination-wrap">
                        <?php echo e($posts->links()); ?>

                    </div>
                <?php endif; ?>
            </div>

            
            <aside class="col-md-4 col-lg-3">
                <div class="modern-sidebar-card">
                    <h3 class="modern-sidebar-title"><?php echo e($popularHeading); ?></h3>

                    <ul class="modern-recent-list">
                        <?php $__currentLoopData = $recent_posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $recentSlug  = $recent->$slugField ?? $recent->slug_tr;
                                $recentTitle = $recent->$titleField ?? $recent->title_tr;
                                $recentUrl   = route($detailRouteName, $recentSlug);
                            ?>

                            <li class="modern-recent-item">
                                <a href="<?php echo e($recentUrl); ?>" class="modern-recent-thumb" title="<?php echo e($recentTitle); ?>">
                                    <img src="<?php echo e($recent->photo ?: $recent->photo2); ?>" alt="<?php echo e($recentTitle); ?>" loading="lazy">
                                </a>

                                <div class="modern-recent-info">
                                    <a href="<?php echo e($recentUrl); ?>" class="modern-recent-title" title="<?php echo e($recentTitle); ?>">
                                        <?php echo e($recentTitle); ?>

                                    </a>
                                    <?php if($recent->created_at): ?>
                                        <span class="modern-recent-date">
                                            <?php echo e($recent->created_at->format('d.m.Y')); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </aside>

        </div>
    </div>
    <!--========== İçerik Alanı Son ==========-->
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/blog.blade.php ENDPATH**/ ?>