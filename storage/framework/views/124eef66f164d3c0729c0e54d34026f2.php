

<?php $__env->startSection('meta'); ?>
<?php if(App::getLocale() == "tr"): ?>
    <?php $__currentLoopData = $seo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <title><?php echo e($data->insan_kaynaklari_title); ?></title>
    <meta name="title" content="<?php echo e($data->insan_kaynaklari_title); ?>">
        <meta name="description" content="<?php echo e($data->insan_kaynaklari_description); ?>">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="<?php echo e(route('insan-kaynaklari')); ?>">
        <meta property="og:title" content="<?php echo e($data->insan_kaynaklari_title_tr); ?>">
        <meta property="og:description" content="<?php echo e($data->insan_kaynaklari_description); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php elseif(App::getLocale() == "en"): ?>
    <?php $__currentLoopData = $seo_en; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_en): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <title><?php echo e($data_en->insan_kaynaklari_title_en); ?></title>
		<meta name="title" content="<?php echo e($data_en->insan_kaynaklari_title_en); ?>">
		<meta name="description" content="<?php echo e($data_en->insan_kaynaklari_description_en); ?>">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="<?php echo e(route('human-resource')); ?>">
		<meta property="og:title" content="<?php echo e($data_en->insan_kaynaklari_title_en); ?>">
		<meta property="og:description" content="<?php echo e($data_en->insan_kaynaklari_description_en); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>	
<?php elseif(App::getLocale() == "ru"): ?>
    <?php $__currentLoopData = $seo_ru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <title><?php echo e($data_ru->insan_kaynaklari_title_ru); ?></title>
        <meta name="title" content="<?php echo e($data_ru->insan_kaynaklari_title_ru); ?>">
		<meta name="description" content="<?php echo e($data_ru->insan_kaynaklari_description_ru); ?>">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="<?php echo e(route('human-resource-ru')); ?>">
		<meta property="og:title" content="<?php echo e($data_ru->insan_kaynaklari_title_ru); ?>">
		<meta property="og:description" content="<?php echo e($data_ru->insan_kaynaklari_description_ru); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>	
<?php elseif(App::getLocale() == "ar"): ?>
    <?php $__currentLoopData = $seo_ar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <title><?php echo e($data_ar->insan_kaynaklari_title_ar); ?></title>
        <meta name="title" content="<?php echo e($data_ar->insan_kaynaklari_title_ar); ?>">
		<meta name="description" content="<?php echo e($data_ar->insan_kaynaklari_description_ar); ?>">
		
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="<?php echo e(route('human-resource-ar')); ?>">
		<meta property="og:title" content="<?php echo e($data_ar->insan_kaynaklari_title_ar); ?>">
		<meta property="og:description" content="<?php echo e($data_ar->insan_kaynaklari_description_ar); ?>">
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
    <link rel="canonical" href="<?php echo e(route('human-resource')); ?>" />
    <link rel="alternate" hreflang="x-default" href="<?php echo e(route('human-resource')); ?>" />
        <link rel="alternate" hreflang="tr" href="<?php echo e(route('insan-kaynaklari')); ?>" />
        <link rel="alternate" hreflang="ru" href="<?php echo e(route('human-resource-ru')); ?>" />
        <link rel="alternate" hreflang="ar" href="<?php echo e(route('human-resource-ar')); ?>" /> 
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
	<link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset('frontend/build/css/intlTelInput.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<?php echo $__env->make('sweetalert::alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!--=========== İÇERİK BAŞLANGIÇ ==========-->
<section class="section-ik bg1-pattern m-t-100 p-b-113">
    
    <div class="bread-crumb bo5-b p-t-17 p-b-17">
		<div class="container">
			<a href="<?php echo e(route('home')); ?>" class="txt27"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a>
			<span class="txt29 m-l-10 m-r-10">/</span>
            <span class="txt29"><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></span>
        </div>
    </div>

	<div class="container p-t-18 p-b-18">
        <div class="row justify-content-center">
			<div class="col-md-12 text-center mb-5">
				<h2><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></h2>
				<?php
					$settings = DB::table('settings')->get();
				?>
				<p class="c-black">
					<?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<?php if(App::getLocale()=="tr"): ?>
							<?php echo e($data->ik_aciklama); ?>

						<?php elseif(App::getLocale()=="en"): ?>
							<?php echo e($data->ik_aciklama_en); ?>	
						<?php elseif(App::getLocale()=="ru"): ?>
							<?php echo e($data->ik_aciklama_ru); ?>

						<?php elseif(App::getLocale()=="ar"): ?>
							<?php echo e($data->ik_aciklama_ar); ?>

						<?php endif; ?>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</p>
			</div>
			<div class="row no-gutters">
				<div class="col-lg-8 col-md-7 order-md-last d-flex align-items-stretch">
					<div class="contact-wrap w-100 p-md-5 p-4">
						<h3 class="mb-4"><?php echo app('translator')->get('ik.basvuru-formu'); ?></h3>
                        <div id="form-message-warning" class="mb-4"></div>

						<form class="contactForm" id="ik-form" method="post" action="<?php echo e(route('insan-kaynaklari.message')); ?>" enctype="multipart/form-data">
							<?php echo csrf_field(); ?>

							<div class="row">
								<div class="col-md-6">
									<!-- AdSoyad -->
									<span class="txt9">
									<?php echo app('translator')->get('ik.ad-soyad'); ?>
									</span>

									<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="bo-rad-10 sizefull txt10 p-l-20" type="text" name="ad_soyad" id="ad_soyad" placeholder="<?php echo app('translator')->get('ik.ad-soyad'); ?>">
									</div>
								</div>

								<div class="col-md-6">
									<!-- Email -->
									<span class="txt9">
									<?php echo app('translator')->get('ik.e-posta'); ?>
									</span>

									<div class="wrap-inputemail size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="bo-rad-10 sizefull txt10 p-l-20" type="text" name="e_posta" id="e_posta" placeholder="<?php echo app('translator')->get('ik.e-posta'); ?>">
									</div>
								</div>

								<div class="col-md-4">
									<!-- Telefon -->
									<span class="txt9">
									<?php echo app('translator')->get('ik.telefon'); ?>
									</span>

									<div class="wrap-inputphone size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input type="hidden" name="telefon" id="telefon">
										<input class="bo-rad-10 sizefull txt10 p-l-20" id="telefon2" name="telefon2" inputmode="tel" placeholder="<?php echo app('translator')->get('ik.telefon'); ?>" required>
									</div>
								</div>

								<div class="col-md-4">
									<span class="txt9">
									<?php echo app('translator')->get('ik.pozisyon'); ?>
									</span>
									<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<select class="selection-1" name="pozisyon">
											<option class="" value=""><?php echo app('translator')->get('ik.pozisyon-sec'); ?></option>
											<?php if(App::getLocale()=="tr"): ?>
												<option value="pazarlama">Pazarlama</option>
												<option value="elektrik">Elektrik/Otomasyon</option>
												<option value="tasarim">Tasarım</option>
												<option value="uretim">Üretim</option>
											<?php elseif(App::getLocale()=="en"): ?>
												<option value="pazarlama">Marketing</option>
												<option value="elektrik">Electrical/Automation</option>
												<option value="tasarim">Design</option>
												<option value="uretim">Production</option>
											<?php elseif(App::getLocale()=="ru"): ?>
												<option value="pazarlama">Маркетинг</option>
												<option value="elektrik">Электротехника/Автоматизация</option>
												<option value="tasarim">Дизайн</option>
												<option value="uretim">Производство</option>
											<?php elseif(App::getLocale()=="ar"): ?>
												<option value="pazarlama">التسويق</option>
												<option value="elektrik">الكهربائية / الأتمتة</option>
												<option value="tasarim">التصميم</option>
												<option value="uretim">الإنتاج</option>
											<?php endif; ?>
										</select>
									</div>
								</div>

								<div class="col-md-4">
									<span class="txt9">
									<?php echo app('translator')->get('ik.ogrenim'); ?>
									</span>
									<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<select class="selection-1" name="ogrenim">
											<option class="" value=""><?php echo app('translator')->get('ik.ogrenim-sec'); ?></option>
											<?php if(App::getLocale()=="tr"): ?>
												<option value="ilkokul">İlkokul</option>
												<option value="ortaokul">Ortaokul</option>
												<option value="lise">Lise</option>
												<option value="onlisans">Ön Lisans</option>
												<option value="lisans">Lisans</option>
												<option value="yuksek_lisans">Yüksek Lisans</option>
											<?php elseif(App::getLocale()=="en"): ?>
												<option value="ilkokul">Primary Schooll</option>
												<option value="ortaokul">Middle Schooll</option>
												<option value="lise">High Scholl</option>
												<option value="onlisans">Collage/Academy</option>
												<option value="lisans">University</option>
												<option value="yuksek_lisans">Institution</option>
											<?php elseif(App::getLocale()=="ru"): ?>
												<option value="ilkokul">начальная школа</option>
												<option value="ortaokul">средняя школа</option>
												<option value="lise">Высокая Школа</option>
												<option value="onlisans">Коллаж/Академия</option>
												<option value="lisans">Университет</option>
												<option value="yuksek_lisans">Учреждение</option>
											<?php elseif(App::getLocale()=="ar"): ?>
												<option value="ilkokul">المدرسة الابتدائية</option>
												<option value="ortaokul">المدرسة الإعداديةل</option>
												<option value="lise">هاي شول</option>
												<option value="onlisans">كلية / أكاديمية</option>
												<option value="lisans">الجامعة</option>
												<option value="yuksek_lisans">المؤسسة</option>
											<?php endif; ?>
										</select>
									</div>
								</div>

								<div class="col-md-4">
									<span class="txt9">
									<?php echo app('translator')->get('ik.askerlik'); ?>
									</span>
									<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<select class="selection-1" name="askerlik">
											<option class="" value=""><?php echo app('translator')->get('ik.askerlik-sec'); ?></option>
											<?php if(App::getLocale()=="tr"): ?>											
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>
											<?php elseif(App::getLocale()=="en"): ?>
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>						
											<?php elseif(App::getLocale()=="ru"): ?>
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>						
											<?php elseif(App::getLocale()=="ar"): ?>
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>	
											<?php endif; ?>
										</select>
									</div>
								</div>
						
								<div class="col-md-4">
									<!-- Doğum Tarihi -->
									<span class="txt9">
									<?php echo app('translator')->get('ik.dogum'); ?>
									</span>

									<div class="wrap-inputemail size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input value="2022-07-21" type="date" id="dogum_tarihi" name="dogum_tarihi" class="bo-rad-10 sizefull txt10 p-l-20"/>
									</div>
								</div>

								<div class="col-md-4">
									<!-- Doğum Yeri -->
									<span class="txt9">
										<?php echo app('translator')->get('ik.yasadigi-yer'); ?>
									</span>
									<div class="wrap-inputphone size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="bo-rad-10 sizefull txt10 p-l-20" type="text" name="yasadigi_yer" placeholder="<?php echo app('translator')->get('ik.yasadigi-yer'); ?>">
									</div>
								</div>

								<div class="col-md-4">
									<!-- Doğum Yeri -->
									<span class="txt9">
									<?php echo app('translator')->get('ik.cv'); ?>
									</span>
									<div class=" bgwhite size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="upload-box" type="file" id="attachment" name="attachment">
									</div>
								</div>

								<div class="col-12">
									<!-- Mesaj -->
									<span class="txt9">
									<?php echo app('translator')->get('ik.mesaj'); ?>	
									</span>
									<textarea class="bo-rad-10 size35 bo2 txt10 p-l-20 p-t-15 m-b-10 m-t-3" name="message" id="message" placeholder="<?php echo app('translator')->get('ik.mesaj-yaz'); ?>"></textarea>
								</div>
							</div>

							<div class="wrap-btn-booking flex-c-m m-t-13">
								<button type="submit" id="btn-submit" class="btn bg-warning c-white trans-0-4"><?php echo app('translator')->get('ik.gonder'); ?></button>
							</div>
						</form>
					</div>
				</div>

				<div class="col-lg-4 col-md-5 d-flex align-items-stretch">
					<div class="info-wrap bg-warning w-100 p-md-5 p-4">
						<br><br>
						<div class="contact2-pic" data-tilt>
							<img src="<?php echo e(asset('frontend/images/insan-kaynaklari/human-resource.webp')); ?>" alt="IMG">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<div id="dropDownSelect1"></div>
<!--=========== İÇERİK SON ==========-->

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('frontend/js/jquery.form.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/jquery.validate.min.js')); ?>"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js'></script>
<script src="<?php echo e(asset('frontend/build/js/intlTelInput.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/telscript.js')); ?>"></script>

<script>
	$('#ik-form').submit(function(e){
		$("#btn-submit").prepend('<i class="fa fa-spinner fa-spin"></i>');
		$("#btn-submit").attr("disabled", 'disabled');
	});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/ik.blade.php ENDPATH**/ ?>