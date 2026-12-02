

<?php $__env->startSection('meta'); ?>
    <?php if(App::getLocale() == "tr"): ?>
        <?php $__currentLoopData = $seo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <title><?php echo e($data->urunler_title); ?></title>			
            <meta name="title" content="<?php echo e($data->urunler_title); ?>">
            <meta name="description" content="<?php echo e($data->urunler_description); ?>">
            
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="<?php echo e(route('urunler')); ?>">
            <meta property="og:title" content="<?php echo e($data->urunler_title); ?>">
            <meta property="og:description" content="<?php echo e($data->urunler_description); ?>">
            <meta property="og:site_name" content="<?php echo e($data->urunler_title); ?>">
            <link rel="canonical" href="<?php echo e(route('urunler')); ?>"/>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php elseif(App::getLocale() == "en"): ?>
        <?php $__currentLoopData = $seo_en; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_en): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <title><?php echo e($data_en->urunler_title_en); ?></title>
            <meta name="title" content="<?php echo e($data_en->urunler_title_en); ?>">
            <meta name="description" content="<?php echo e($data_en->urunler_description_en); ?>">
            
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="<?php echo e(route('product-lists')); ?>">
            <meta property="og:title" content="<?php echo e($data_en->urunler_title_en); ?>">
            <meta property="og:description" content="<?php echo e($data_en->urunler_description_en); ?>">
            <link rel="canonical" href="<?php echo e(route('product-lists')); ?>"/>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>	
    <?php elseif(App::getLocale() == "ru"): ?>
        <?php $__currentLoopData = $seo_ru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <title><?php echo e($data_ru->urunler_title_ru); ?></title>
            <meta name="title" content="<?php echo e($data_ru->urunler_title_ru); ?>">
            <meta name="description" content="<?php echo e($data_ru->urunler_description_ru); ?>">
            
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="<?php echo e(route('product-lists-ru')); ?>">
            <meta property="og:title" content="<?php echo e($data_ru->urunler_title_ru); ?>">
            <meta property="og:description" content="<?php echo e($data_ru->urunler_description_ru); ?>">
            <link rel="canonical" href="<?php echo e(route('product-lists-ru')); ?>"/>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>	
    <?php elseif(App::getLocale() == "ar"): ?>
        <?php $__currentLoopData = $seo_ar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <title><?php echo e($data_ar->urunler_title_ar); ?></title>
            <meta name="title" content="<?php echo e($data_ar->urunler_title_ar); ?>">
            <meta name="description" content="<?php echo e($data_ar->urunler_description_ar); ?>">
            
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="<?php echo e(route('product-lists-ar')); ?>">
            <meta property="og:title" content="<?php echo e($data_ar->urunler_title_ar); ?>">
            <meta property="og:description" content="<?php echo e($data_ar->urunler_description_ar); ?>">
            <link rel="canonical" href="<?php echo e(route('product-lists-ar')); ?>"/>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>	
        <meta name="content-language" content="<?php echo e(App::getLocale()); ?>"/>
		<meta name="robots" content="all,index,follow" />
        <meta name="googlebot" content="all,index,follow" />
        <meta name="msnbot" content="all,index,follow" />
        <meta name="Slurp" content="all,index,follow" />
		<meta name="google-site-verification" content="">
		<meta name="author" content="Efor Makina">
		<meta name='copyright' content='©2022 <?php echo app('translator')->get('anasayfa.copyright'); ?>' />
		<link rel="alternate" hreflang="x-default" href="<?php echo e(route('product-lists')); ?>" />
			<link rel="alternate" hreflang="tr" href="<?php echo e(route('urunler')); ?>" />
			<link rel="alternate" hreflang="ru" href="<?php echo e(route('product-lists-ru')); ?>" />
			<link rel="alternate" hreflang="ar" href="<?php echo e(route('product-lists-ar')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('main-content'); ?>

    <!--=========== İÇERİK ALANI BAŞLANGIÇ ==========-->

    <div class="container">
        <div class="row">
            <div class="section-gallery p-t-118 p-b-100">
                <div class="wrap-gallery isotope-grid flex-w p-l-25 p-r-25"> 
                    <?php
                        $menu=App\Models\Category::getAllParentWithChild();
                    ?>

                    <?php if($menu): ?>
                        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat_info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(App::getLocale()=="tr"): ?>
                                <a href="<?php echo e(route('urun-kategori',$cat_info->slug_tr)); ?>">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    <?php
                                        $photo=explode(',',$cat_info->photo);
                                    ?>
                                        <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($cat_info->title_tr); ?>" title="<?php echo e($cat_info->title_tr); ?>">     
                                        <div class="size35 t-center p-t-15 ">
                                            <h1 class="txt34">
                                                <?php echo e($cat_info->title_tr); ?>

                                            </h1>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($cat_info->summary_tr); ?>

                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            <?php elseif(App::getLocale()=="en"): ?>
                                <a href="<?php echo e(route('product-cat',$cat_info->slug_en)); ?>">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    <?php
                                        $photo=explode(',',$cat_info->photo_en);
                                    ?>
                                        <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($cat_info->title_en); ?>" title="<?php echo e($cat_info->title_en); ?>">     
                                        <div class="size35 t-center p-t-15 ">
                                            <h1 class="txt34">
                                                <?php echo e($cat_info->title_en); ?>

                                            </h1>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($cat_info->summary_en); ?>

                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            <?php elseif(App::getLocale()=="ru"): ?>
                                <a href="<?php echo e(route('product-cat-ru',$cat_info->slug_ru)); ?>">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    <?php
                                        $photo=explode(',',$cat_info->photo_ru);
                                    ?>
                                        <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($cat_info->title_ru); ?>" title="<?php echo e($cat_info->title_ru); ?>">     
                                        <div class="size35 t-center p-t-15 ">
                                            <span class="txt34">
                                                <?php echo e($cat_info->title_ru); ?>

                                            </span>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($cat_info->summary_ru); ?>

                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            <?php elseif(App::getLocale()=="ar"): ?>
                            
                                <a href="<?php echo e(route('product-cat-ar',$cat_info->slug_ar)); ?>">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    <?php
                                        $photo=explode(',',$cat_info->photo_ar);
                                    ?>
                                        <img src="<?php echo e($photo[0]); ?>" alt="<?php echo e($cat_info->title_ar); ?>" title="<?php echo e($cat_info->title_ar); ?>">     
                                        <div class="size35 t-center p-t-15 ">
                                            <span class="txt34">
                                                <?php echo e($cat_info->title_ar); ?>

                                            </span>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            <?php echo html_entity_decode($cat_info->summary_ar); ?>

                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>                          
                </div>
            </div>
            
        </div>
    </div>
    <!--=========== İÇERİK ALANI SON ==================-->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script type="text/javascript" src="<?php echo e(asset('public/frontend/vendor/isotope/isotope.pkgd.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/urun-listesi.blade.php ENDPATH**/ ?>