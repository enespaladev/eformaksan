<?php $__env->startSection('meta'); ?>
    <?php if(App::getLocale() == "tr"): ?>
        <title><?php echo e($product->seo_title_tr); ?></title>			
        <meta name="title" content="<?php echo e($product->seo_title_tr); ?>">
        <meta name="description" content="<?php echo e($product->seo_desc_tr); ?>">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="<?php echo e(url('tr/urun-kategori', $product->slug_tr)); ?>">
        <meta property="og:title" content="<?php echo e($product->seo_title_tr); ?>">
        <meta property="og:description" content="<?php echo e($product->seo_desc_tr); ?>">
    <?php elseif(App::getLocale() == "en"): ?>
        <title><?php echo e($product->seo_title_en); ?></title>			
        <meta name="title" content="<?php echo e($product->seo_title_en); ?>">
        <meta name="description" content="<?php echo e($product->seo_desc_en); ?>">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="<?php echo e(url('en/product-cat', $product->slug_en)); ?>">
        <meta property="og:title" content="<?php echo e($product->seo_title_en); ?>">
        <meta property="og:description" content="<?php echo e($product->seo_desc_en); ?>">
    <?php elseif(App::getLocale() == "ru"): ?>
        <title><?php echo e($product->seo_title_ru); ?></title>			
        <meta name="title" content="<?php echo e($product->seo_title_ru); ?>">
        <meta name="description" content="<?php echo e($product->seo_desc_ru); ?>">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="<?php echo e(url('ru/product-cat-ru', $product->slug_ru)); ?>">
        <meta property="og:title" content="<?php echo e($product->seo_title_ru); ?>">
        <meta property="og:description" content="<?php echo e($product->seo_desc_ru); ?>">
    <?php elseif(App::getLocale() == "ar"): ?>
        <title><?php echo e($product->seo_title_ar); ?></title>			
        <meta name="title" content="<?php echo e($product->seo_title_ar); ?>">
        <meta name="description" content="<?php echo e($product->seo_desc_ar); ?>">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="<?php echo e(url('ar/product-cat-ar', $product->slug_ar)); ?>">
        <meta property="og:title" content="<?php echo e($product->seo_title_ar); ?>">
        <meta property="og:description" content="<?php echo e($product->seo_desc_ar); ?>">
    <?php endif; ?>	
        <meta name="content-language" content="<?php echo e(App::getLocale()); ?>"/>
		<meta name="robots" content="all,index,follow" />
        <meta name="googlebot" content="all,index,follow" />
        <meta name="msnbot" content="all,index,follow" />
        <meta name="Slurp" content="all,index,follow" />
		<meta name="google-site-verification" content="">
		<meta name="author" content="Efor Makina">
		<meta name='copyright' content='©2022 <?php echo app('translator')->get('anasayfa.copyright'); ?>' />
        <?php if(App::getLocale()=="en"): ?>
		<link rel="canonical" href="<?php echo e(route('product-cat', $url_slug)); ?>"/>
		<link rel="hreflang" hreflang="tr" href="<?php echo e(url('tr/urun-kategori', $product->slug_tr)); ?>"/>
		<link rel="hreflang" hreflang="ru" href="<?php echo e(url('ru/product-cat-ru', $product->slug_ru)); ?>"/>
		<link rel="hreflang" hreflang="ar" href="<?php echo e(url('ar/product-cat-ar', $product->slug_ar)); ?>"/>
        <?php elseif(App::getLocale()=="tr"): ?>
		<link rel="canonical" href="<?php echo e(route('urun-kategori', $url_slug)); ?>"/>
        <link rel="hreflang" hreflang="en" href="<?php echo e(url('en/product-cat', $product->slug_en)); ?>"/>
		<link rel="hreflang" hreflang="ru" href="<?php echo e(url('ru/product-cat-ru', $product->slug_ru)); ?>"/>
		<link rel="hreflang" hreflang="ar" href="<?php echo e(url('ar/product-cat-ar', $product->slug_ar)); ?>"/>
        <?php elseif(App::getLocale()=="ru"): ?>
		<link rel="canonical" href="<?php echo e(route('product-cat-ru', $url_slug)); ?>"/>
        <link rel="hreflang" hreflang="en" href="<?php echo e(url('en/product-cat', $product->slug_en)); ?>"/>
		<link rel="hreflang" hreflang="tr" href="<?php echo e(url('tr/urun-kategori', $product->slug_tr)); ?>"/>
		<link rel="hreflang" hreflang="ar" href="<?php echo e(url('ar/product-cat-ar', $product->slug_ar)); ?>"/>
        <?php elseif(App::getLocale()=="ar"): ?>
		<link rel="canonical" href="<?php echo e(route('product-cat-ar', $url_slug)); ?>"/>
        <link rel="hreflang" hreflang="en" href="<?php echo e(url('en/product-cat', $product->slug_en)); ?>"/>
		<link rel="hreflang" hreflang="ru" href="<?php echo e(url('ru/product-cat-ru', $product->slug_ru)); ?>"/>
		<link rel="hreflang" hreflang="ar" href="<?php echo e(url('tr/urun-kategori', $product->slug_tr)); ?>"/>
        <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('main-content'); ?>
  
    <div class="row">
        <div class="section-gallery p-t-118 p-b-100">
            <div class="wrap-gallery isotope-grid flex-w p-l-25 p-r-25">
                <?php if(count($products) > 0): ?>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(App::getLocale() == 'tr'): ?>
                            <a href="<?php echo e(route('urundetay', $product->slug)); ?>">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom <?php echo e($product->cat_info->slug_tr); ?> ">
                                <?php
                                    $photo = explode(',', $product->photo);
                                ?>
                                    <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($photo[0]); ?>">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            <?php echo html_entity_decode($product->summary); ?>

                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($product->title); ?>

                                        </h1>
                                    </div>
                                </div>
                            </a>
                        <?php elseif(App::getLocale() == 'en'): ?>
                            <a href="<?php echo e(route('product-detail', $product->slug_en)); ?>">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom <?php echo e($product->cat_info->slug_en); ?> ">
                                <?php
                                    $photo = explode(',', $product->photo_en);
                                ?>
                                    <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($photo[0]); ?>">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            <?php echo html_entity_decode($product->summary_en); ?>

                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($product->title_en); ?>

                                        </h1>
                                    </div>
                                </div>
                            </a>
                        <?php elseif(App::getLocale() == 'ru'): ?>
                            <a href="<?php echo e(route('product-detail-ru', $product->slug_ru)); ?>">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom <?php echo e($product->cat_info->slug_ru); ?> ">
                                <?php
                                    $photo = explode(',', $product->photo_ru);
                                ?>
                                    <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($photo[0]); ?>">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            <?php echo html_entity_decode($product->summary_ru); ?>

                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($product->title_ru); ?>

                                        </h1>
                                    </div>
                                </div>
                            </a>
                        <?php elseif(App::getLocale() == 'ar'): ?>
                            <a href="<?php echo e(route('product-detail-ar', $product->slug_ar)); ?>">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom <?php echo e($product->cat_info->slug_ar); ?> ">
                                <?php
                                    $photo = explode(',', $product->photo_ar);
                                ?>
                                    <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($photo[0]); ?>">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            <?php echo html_entity_decode($product->summary_ar); ?>

                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($product->title_ar); ?>

                                        </h1>
                                    </div>
                                </div>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <h4 class="text-warning" style="margin:100px auto;">Bu kategoride ürün bulunamadı.</h4>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script type="text/javascript" src="<?php echo e(asset('frontend/vendor/isotope/isotope.pkgd.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/product-lists.blade.php ENDPATH**/ ?>