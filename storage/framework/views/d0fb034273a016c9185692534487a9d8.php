<?php
    $locale = app()->getLocale();

    // Dile göre dinamik route isimleri
    $routes = [
        'tr' => [
            'products' => 'urunler',
            'category' => 'urun-kategori',
            'blog'     => 'blog.detay',
        ],
        'en' => [
            'products' => 'product-lists',
            'category' => 'product-cat',
            'blog'     => 'blog.detail',
        ],
        'ru' => [
            'products' => 'product-lists-ru',
            'category' => 'product-cat-ru',
            'blog'     => 'blog.detail-ru',
        ],
        'ar' => [
            'products' => 'product-lists-ar',
            'category' => 'product-cat-ar',
            'blog'     => 'blog.detail-ar',
        ],
    ];

    $currentRoutes = $routes[$locale] ?? $routes['tr'];
?>

<?php $__env->startSection('meta'); ?>
    <?php if($seo): ?>
        <title><?php echo e($seo->title); ?></title>
        <meta name="title" content="<?php echo e($seo->title); ?>">
        <meta name="description" content="<?php echo e($seo->description); ?>">
        <meta name="keywords" content="<?php echo e($seo->keywords); ?>">

        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?php echo e(url()->current()); ?>">
        <meta property="og:title" content="<?php echo e($seo->title); ?>">
        <meta property="og:description" content="<?php echo e($seo->description); ?>">
    <?php endif; ?>

    <meta name="content-language" content="<?php echo e($locale); ?>">
    <meta name="robots" content="all, index, follow">
    <meta name="author" content="Efor Makina">
    <meta name="copyright" content="©<?php echo e(date('Y')); ?> <?php echo app('translator')->get('anasayfa.copyright'); ?>">

    <link rel="canonical" href="https://eformaksan.com/<?php echo e($locale); ?>">
    <?php $__currentLoopData = \App\Models\Seo::LOCALES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <link rel="alternate" hreflang="<?php echo e($lang); ?>" href="https://eformaksan.com/<?php echo e($lang); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/css/urunler.css?v=0.0.4')); ?>">
    <style>
        .btn-incele {
            background: linear-gradient(-45deg, #833ab4, #fd1d1d, #fcb045);
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            cursor: pointer;
            border-radius: 6px;
            background-size: 400% 400%;
            color: #FFF;
            text-transform: uppercase;
            border: 0;
            padding: 13px 30px;
            font-size: 15px;
            animation: Gradient 10s ease infinite;
        }
        .btn-incele:hover { background-size: 150% 150%; }

        @keyframes Gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .txt-e-katalog {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 35px;
            color: #333;
        }

        .anasayfa-text-urunler {
            font-size: 17px;
            font-weight: 500;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.625;
            color: rgb(75, 85, 99);
        }

        img.lazy { background-color: #f3f4f6; }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script>
        gtag('event', 'conversion', {'send_to': 'AW-11014005499/cjuaCKCC1oAYEPvF8YMp'});
    </script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

    
    <?php if($banners->isNotEmpty()): ?>
        <section class="section-slide">
            <div class="wrap-slick1">
                <div class="slick1">
                    <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $bannerPhoto = $locale === 'tr' ? $banner->photo : ($banner->{'photo_' . $locale} ?? $banner->photo);
                            $bannerTitle = $locale === 'tr' ? $banner->title : ($banner->{'title_' . $locale} ?? $banner->title);
                            $bannerDesc  = $locale === 'tr' ? $banner->description : ($banner->{'description_' . $locale} ?? $banner->description);
                        ?>

                        <div class="item-slick1 item1-slick1" style="background-image: url('<?php echo e($bannerPhoto); ?>');">
                            <div class="wrap-content-slide1 sizefull flex-col-c-m p-l-15 p-r-15 p-t-150 p-b-170">
                                <h2 class="caption2-slide1 tit1 t-left animated visible-false m-b-37" data-appear="fadeInUp">
                                    <?php echo e($bannerTitle); ?>

                                </h2>
                                <span class="caption1-slide1 txt1 t-left animated visible-false m-b-15" data-appear="fadeInDown">
                                    <?php echo e($bannerDesc); ?>

                                </span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="wrap-slick1-dots"></div>
            </div>
        </section>
    <?php endif; ?>

    
    <section id="products">
        <div class="row align-items-center justify-content-center">
            <?php
                $productsDesc = $locale === 'tr'
                    ? ($setting->urunler_aciklama ?? '')
                    : ($setting->{'urunler_aciklama_' . $locale} ?? '');
            ?>

            <div class="col-lg-6 text-center">
                <a href="<?php echo e(route($currentRoutes['products'])); ?>">
                    <div class="leftHeadContent">
                        <h2 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize"><?php echo app('translator')->get('anasayfa.urunler'); ?></h2>
                        <h1 class="anasayfa-text-urunler"><?php echo e($productsDesc); ?></h1>
                    </div>
                </a>
            </div>

            <div class="col-12 relative carouselWrapper">
                <div class="container px-0 position-static">
                    <div class="owl-carousel px-2">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $slug       = $category->{'slug_' . $locale} ?? $category->slug_tr;
                                $title      = $category->{'title_' . $locale} ?? $category->title_tr;
                                $rawPhoto   = $locale === 'tr' ? $category->photo : ($category->{'photo_' . $locale} ?? $category->photo);
                                $photoArray = explode(',', $rawPhoto);
                            ?>

                            <div class="col-12 items px-0 fadeInUp wow list3">
                                <a href="<?php echo e(route($currentRoutes['category'], $slug)); ?>" class="item">
                                    <span class="img">
                                        <img data-src="<?php echo e($photoArray[0]); ?>" class="img1 owl-lazy" alt="<?php echo e($title); ?>">
                                        <div class="overlay"></div>
                                    </span>
                                    <h3 class="title">
                                        <i class="fa fa-angle-right"></i>
                                        <?php echo e($title); ?>

                                    </h3>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="pt-5 mb-9" id="service">
        <div class="container">
            <div class="position-absolute z-index--1 end-0 d-none d-lg-block">
                <img src="<?php echo e(asset('frontend/images/teknik/shape.svg')); ?>" style="max-width: 200px" alt="service">
            </div>
            <div class="mb-7 text-center">
                <h2 class="text-urun"><?php echo app('translator')->get('anasayfa.satis-sonrasi'); ?></h2>
                <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize"><?php echo app('translator')->get('anasayfa.teknik-servis'); ?></h3>
            </div>
            <div class="row">
                <?php
                    $services = [
                        ['icon' => 'icon1.webp', 'alt' => 'almond roasting machine',  'title' => 'anasayfa.uretim',        'desc' => 'anasayfa.uretim-aciklama'],
                        ['icon' => 'icon2.webp', 'alt' => 'cashew roasting machine',  'title' => 'anasayfa.teslimat',      'desc' => 'anasayfa.teslimat-aciklama'],
                        ['icon' => 'icon3.webp', 'alt' => 'nuts roasting machine',    'title' => 'anasayfa.teknik-destek', 'desc' => 'anasayfa.td-aciklama'],
                        ['icon' => 'icon4.webp', 'alt' => 'peanut roasting machine',  'title' => 'anasayfa.ihtiyac',       'desc' => 'anasayfa.ihtiyac-aciklama'],
                    ];
                ?>

                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-3 col-sm-6 mb-6">
                        <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                            <div class="card-body p-xxl-5 p-4">
                                <img src="<?php echo e(asset('frontend/images/teknik/' . $service['icon'])); ?>" width="75" height="75" alt="<?php echo e($service['alt']); ?>">
                                <h4 class="mb-3"><?php echo app('translator')->get($service['title']); ?></h4>
                                <p class="mb-0 fw-medium"><?php echo app('translator')->get($service['desc']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section class="section-certificate bg-white p-t-115 p-b-123">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-section-ourmenu t-center m-b-22">
                        <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize text-certificate">
                            <?php echo app('translator')->get('anasayfa.sertifikalar'); ?>
                        </h3>
                    </div>
                </div>

                <?php
                    $isoCerts = ['iso-9001', 'iso-10002', 'iso-14001', 'iso-45001'];
                    $otherCerts = ['ce-logo', 'etl', 'eac', 'saso'];
                ?>

                <div class="col-md-12">
                    <div class="our-clients">
                        <ul>
                            <?php $__currentLoopData = $isoCerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $iso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $upperIso = strtoupper(str_replace('-', ' ', $iso)); ?>
                                <li>
                                    <a href="<?php echo e(asset("frontend/images/sertifikalar/belge-büyük/{$upperIso}-1.webp")); ?>" data-lightbox="gallery-footer" aria-label="<?php echo e($iso); ?>">
                                        <img class="lazy" data-original="<?php echo e(asset("frontend/images/sertifikalar/logo/{$iso}-logo.webp")); ?>" alt="<?php echo e($upperIso); ?> Logo">
                                        <img class="lazy" data-original="<?php echo e(asset("frontend/images/sertifikalar/belge/{$iso}-belge.webp")); ?>" alt="<?php echo e($upperIso); ?> Belge">
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="our-clients">
                        <ul>
                            <?php $__currentLoopData = $otherCerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(asset("frontend/images/sertifikalar/logo/{$cert}.webp")); ?>" data-lightbox="gallery-footer" aria-label="<?php echo e($cert); ?>">
                                        <img class="lazy" data-original="<?php echo e(asset("frontend/images/sertifikalar/logo/{$cert}.webp")); ?>" alt="<?php echo e(strtoupper($cert)); ?>">
                                        <img class="lazy" data-original="<?php echo e(asset("frontend/images/sertifikalar/logo/{$cert}.webp")); ?>" alt="<?php echo e(strtoupper($cert)); ?>">
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <?php if($posts->isNotEmpty()): ?>
        <section class="section-blog bg-white p-t-115 p-b-123">
            <div class="container">
                <div class="title-section-ourmenu t-center m-b-22">
                    <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">
                        <?php echo app('translator')->get('anasayfa.blog-baslik'); ?>
                    </h3>
                    <span class="tit2 t-center">
                        <?php echo app('translator')->get('anasayfa.blog-aciklama'); ?>
                    </span>
                </div>

                <div class="row">
                    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $postSlug  = $post->{'slug_' . $locale} ?? $post->slug_tr;
                            $postTitle = $post->{'title_' . $locale} ?? $post->title_tr;
                            $postQuote = $post->{'quote_' . $locale} ?? $post->quote_tr;
                            $postUrl   = route($currentRoutes['blog'], $postSlug);
                        ?>

                        <div class="col-md-4 p-t-30">
                            <div class="blo1">
                                <div class="wrap-pic-blo1 bo-rad-10 hov-img-zoom pos-relative">
                                    <a href="<?php echo e($postUrl); ?>">
                                        <img class="lazy" data-original="<?php echo e($post->photo); ?>" alt="<?php echo e($postTitle); ?>" width="500" height="250">
                                    </a>
                                    <div class="time-blog">
                                        <?php echo e($post->created_at->format('d/m/Y')); ?>

                                    </div>
                                </div>

                                <div class="wrap-text-blo1 p-t-35">
                                    <a href="<?php echo e($postUrl); ?>" aria-label="<?php echo app('translator')->get('anasayfa.devamini-oku'); ?>">
                                        <h4 class="txt5 color0-hov trans-0-4 m-b-13"><?php echo e($postTitle); ?></h4>
                                    </a>

                                    <p class="m-b-20"><?php echo html_entity_decode($postQuote); ?></p>

                                    <a href="<?php echo e($postUrl); ?>" class="txt4" aria-label="<?php echo app('translator')->get('anasayfa.devamini-oku'); ?>">
                                        <button class="btn3 flex-c-m size13 txt11 trans-0-4" aria-label="<?php echo app('translator')->get('anasayfa.devamini-oku'); ?>">
                                            <?php echo app('translator')->get('anasayfa.devamini-oku'); ?>
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js" integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/vendor/slick/slick.min.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/js/slick-custom.js?v=0.0.3')); ?>" defer></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/js/owl.carousel.min.js?v=0.0.1')); ?>" defer></script>
    <script type="text/javascript" src="<?php echo e(asset('frontend/vendor/lightbox2/js/lightbox.min.js?v=0.0.1')); ?>" defer></script>

    <script>
        $(document).ready(function () {
            $('img.lazy').lazyload();

            setTimeout(() => {
                $(".ms-sl-selected").addClass("started");
            }, 1500);

            $('.owl-carousel').owlCarousel({
                nav: true,
                navText: ['<i class="fa fa-chevron-left"></i>', '<i class="fa fa-chevron-right"></i>'],
                navContainer: ".carouselWrapper",
                dots: false,
                loop: true,
                autoplay: true,
                autoplayTimeout: 3500,
                lazyLoad: true,
                margin: 15,
                center: true,
                responsiveClass: true,
                responsive: {
                    0: { items: 1 },
                    767: { items: 2 },
                    992: { items: 3 }
                }
            });
        });

        function changeLanguage(lang) {
            window.location = '<?php echo e(url("change-language")); ?>/' + lang;
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/index.blade.php ENDPATH**/ ?>