

<?php $__env->startSection('meta'); ?>
	<?php if(App::getLocale() == "tr"): ?>
		<?php $__currentLoopData = $seo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<title><?php echo e($data->kurumsal_title); ?></title>
		<meta name="title" content="<?php echo e($data->kurumsal_title); ?>">
		<meta name="description" content="<?php echo e($data->kurumsal_description); ?>">
		
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="<?php echo e(route('kurumsal')); ?>">
		<meta property="og:title" content="<?php echo e($data->kurumsal_title); ?>">
		<meta property="og:description" content="<?php echo e($data->kurumsal_description); ?>">
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	<?php elseif(App::getLocale() == "en"): ?>
		<?php $__currentLoopData = $seo_en; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_en): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><title><?php echo e($data_en->kurumsal_title_en); ?></title>
		<meta name="title" content="<?php echo e($data_en->kurumsal_title_en); ?>">
		<meta name="description" content="<?php echo e($data_en->kurumsal_description_en); ?>">
		
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="<?php echo e(route('corporate')); ?>">
		<meta property="og:title" content="<?php echo e($data_en->kurumsal_title_en); ?>">
		<meta property="og:description" content="<?php echo e($data_en->kurumsal_description_en); ?>">
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	<?php elseif(App::getLocale() == "ru"): ?>
		<?php $__currentLoopData = $seo_ru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><title><?php echo e($data_ru->kurumsal_title_ru); ?></title>
		<meta name="title" content="<?php echo e($data_ru->kurumsal_title_ru); ?>">
		<meta name="description" content="<?php echo e($data_ru->kurumsal_description_ru); ?>">
		
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="<?php echo e(route('corporate-ru')); ?>">
		<meta property="og:title" content="<?php echo e($data_ru->kurumsal_title_ru); ?>">
		<meta property="og:description" content="<?php echo e($data_ru->kurumsal_description_ru); ?>">
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>	
	<?php elseif(App::getLocale() == "ar"): ?>
		<?php $__currentLoopData = $seo_ar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><title><?php echo e($data_ar->kurumsal_title_ar); ?></title>
		<meta name="title" content="<?php echo e($data_ar->kurumsal_title_ar); ?>">
		<meta name="description" content="<?php echo e($data_ar->kurumsal_description_ar); ?>">
		
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="<?php echo e(route('corporate-ar')); ?>">
		<meta property="og:title" content="<?php echo e($data_ar->kurumsal_title_ar); ?>">
		<meta property="og:description" content="<?php echo e($data_ar->kurumsal_description_ar); ?>">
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
		<?php
            $canonicalRoutes = ['tr' => 'kurumsal', 'en' => 'corporate', 'ru' => 'corporate-ru', 'ar' => 'corporate-ar'];
        ?>
        <link rel="canonical" href="<?php echo e(route($canonicalRoutes[App::getLocale()])); ?>"/>
		<link rel="alternate" hreflang="tr" href="<?php echo e(route('kurumsal', ['locale' => 'tr'])); ?>" />
        <link rel="alternate" hreflang="x-default" href="<?php echo e(route('kurumsal', ['locale' => 'tr'])); ?>" />
        <link rel="alternate" hreflang="en" href="<?php echo e(route('corporate', ['locale' => 'en'])); ?>" />
        <link rel="alternate" hreflang="ru" href="<?php echo e(route('corporate-ru', ['locale' => 'ru'])); ?>" />
        <link rel="alternate" hreflang="ar" href="<?php echo e(route('corporate-ar', ['locale' => 'ar'])); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
	<link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
		<!-- Sayfa Başlığı -->
		<section class="bg-title-page flex-c-m p-t-160 p-b-80 p-l-15 p-r-15" style="background-image: url(<?php echo e(asset('frontend/images/kurumsal/kurumsal-bg-2.webp')); ?>);">
			<h2 class="tit6 t-center">
			<?php echo app('translator')->get('anasayfa.kurumsal'); ?>
			</h2>
		</section>

		<section class="bg2-pattern">
			<div class="bread-crumb bo5-b p-t-17 p-b-17">
				<div class="container">
					<a href="<?php echo e(Route('home')); ?>" class="txt27">
					<?php echo app('translator')->get('anasayfa.anasayfa'); ?>
					</a>

					<span class="txt29 m-l-10 m-r-10">/</span>

					<span class="txt29">
					<?php echo app('translator')->get('anasayfa.kurumsal'); ?>
					</span>
				</div>
			</div>
		</section>

         <!--=========== İÇERİK ALANI BAŞLANGIÇ ==========-->
		 <section class="bg2-pattern p-t-116 p-b-110 t-center p-l-15 p-r-15">
			<span class="tit2 t-center">
				<?php echo app('translator')->get('kurumsal.baslik-üst'); ?>
			</span>

			<h3 class="tit3 t-center m-b-35 m-t-5">
				<?php echo app('translator')->get('kurumsal.baslik-alt'); ?>
			</h3>

			<p class="t-center size32 m-l-r-auto">
				<?php echo app('translator')->get('kurumsal.aciklama'); ?>
			</p>
		</section>

		<!-- Video -->
		<section class="section-video parallax100" style="background-image: url(<?php echo e(asset('frontend/images/kurumsal/video.webp')); ?>);">
			<div class="content-video t-center p-t-225 p-b-250">
				<span class="tit2 p-l-15 p-r-15">
					<?php echo app('translator')->get('kurumsal.videobaslik-üst'); ?>
				</span>

				<h3 class="tit4 t-center p-l-15 p-r-15 p-t-3">
					<?php echo app('translator')->get('kurumsal.videobaslik-alt'); ?>
				</h3>

				<div class="btn-play ab-center size16 hov-pointer m-l-r-auto m-t-43 m-b-33" data-toggle="modal" data-target="#modal-video-01">
					<div class="flex-c-m sizefull bo-cir bgwhite color1 hov1 trans-0-4">
						<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="-1 0 24 24" fill="none">
                            <rect width="24" height="24" fill="white"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3 5.49686C3 3.17662 5.52116 1.73465 7.52106 2.91106L18.5764 9.41423C20.5484 10.5742 20.5484 13.4259 18.5764 14.5858L7.52106 21.089C5.52116 22.2654 3 20.8234 3 18.5032V5.49686Z" fill="#323232"/>
                        </svg>
					</div>
				</div>
			</div>
		</section>
         <!--=========== İÇERİK ALANI SON ================-->


    	<!-- Modal Video 01-->
    	<div class="modal fade" id="modal-video-01" tabindex="-1" role="dialog" aria-hidden="true">
    
    		<div class="modal-dialog" role="document" data-dismiss="modal">
    			<div class="close-mo-video-01 trans-0-4" data-dismiss="modal" aria-label="Close">&times;</div>
    
    			<div class="wrap-video-mo-01">
    				<div class="video-mo-01">
    					<iframe src="https://www.youtube.com/embed/a3v2DX-4buQ?si=8h7ma9ZhPym5irh3" allowfullscreen></iframe>
    				</div>
    			</div>
    		</div>
    	</div>
		<!-- /Video Modalı Son-->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/kurumsal.blade.php ENDPATH**/ ?>