

<?php $__env->startSection('meta'); ?>
	<meta charset="utf-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

	<?php if(App::getLocale() == "tr"): ?>
		<?php $__currentLoopData = $seo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<title><?php echo e($data->bayilik_title); ?></title>			
			<meta name="title" content="<?php echo e($data->bayilik_title); ?>">
			<meta name="description" content="<?php echo e($data->bayilik_description); ?>">
			<meta name="keywords" content="<?php echo e($data->bayilik_keywords); ?>">
			
			<meta property="fb:app_id" content="381881550781665">
			
			<meta property="og:title" content="<?php echo e($data->bayilik_title); ?>">
			<meta property="og:description" content="<?php echo e($data->bayilik_description); ?>">
			<meta property="og:site_name" content="<?php echo e($data->bayilik_title); ?>">
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	<?php elseif(App::getLocale() == "en"): ?>
		<?php $__currentLoopData = $seo_en; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_en): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<title><?php echo e($data_en->bayilik_title_en); ?></title>
			<meta name="title" content="<?php echo e($data_en->bayilik_title_en); ?>">
			<meta name="description" content="<?php echo e($data_en->bayilik_description_en); ?>">
			<meta name="keywords" content="<?php echo e($data_en->bayilik_keywords_en); ?>">
			
			<meta property="fb:app_id" content="381881550781665">
			<meta property="og:url" content="<?php echo e(route('dealership')); ?>">
			<meta property="og:title" content="<?php echo e($data_en->bayilik_title_en); ?>">
			<meta property="og:description" content="<?php echo e($data_en->bayilik_description_en); ?>">
			<meta property="og:site_name" content="<?php echo e($data_en->bayilik_title_en); ?>">
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>	
	<?php elseif(App::getLocale() == "ru"): ?>
		<?php $__currentLoopData = $seo_ru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<title><?php echo e($data_ru->bayilik_title_ru); ?></title>
			<meta name="title" content="<?php echo e($data_ru->bayilik_title_ru); ?>">
			<meta name="description" content="<?php echo e($data_ru->bayilik_description_ru); ?>">
			<meta name="keywords" content="<?php echo e($data_ru->bayilik_keywords_ru); ?>">
			
			<meta property="fb:app_id" content="381881550781665">
			<meta property="og:url" content="<?php echo e(route('dealership-ru')); ?>">
			<meta property="og:title" content="<?php echo e($data_ru->bayilik_title_ru); ?>">
			<meta property="og:description" content="<?php echo e($data_ru->bayilik_description_ru); ?>">
			<meta property="og:site_name" content="<?php echo e($data_ru->bayilik_title_ru); ?>">
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>	
	<?php elseif(App::getLocale() == "ar"): ?>
		<?php $__currentLoopData = $seo_ar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data_ar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<title><?php echo e($data_ar->bayilik_title_ar); ?></title>
			<meta name="title" content="<?php echo e($data_ar->bayilik_title_ar); ?>">
			<meta name="description" content="<?php echo e($data_ar->bayilik_description_ar); ?>">
			<meta name="keywords" content="<?php echo e($data_ar->bayilik_keywords_ar); ?>">
			
			<meta property="fb:app_id" content="381881550781665">
			<meta property="og:url" content="<?php echo e(route('dealership-ar')); ?>">
			<meta property="og:title" content="<?php echo e($data_ar->bayilik_title_ar); ?>">
			<meta property="og:description" content="<?php echo e($data_ar->bayilik_description_ar); ?>">
			<meta property="og:site_name" content="<?php echo e($data_ar->bayilik_title_ar); ?>">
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
		<link rel="canonical" href="<?php echo e(route('dealership')); ?>"/>
		<link rel="alternate" hreflang="x-default" href="<?php echo e(route('dealership')); ?>" />
			<link rel="alternate" hreflang="tr" href="<?php echo e(route('bayilik')); ?>" />
			<link rel="alternate" hreflang="ru" href="<?php echo e(route('dealership-ru')); ?>" />
			<link rel="alternate" hreflang="ar" href="<?php echo e(route('dealership-ar')); ?>" />
<?php $__env->stopSection(); ?>


<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/destek.css')); ?>">	
    <link rel="stylesheet" href="<?php echo e(asset('frontend/build/css/intlTelInput.css?newcache01')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<?php echo $__env->make('sweetalert::alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<!--=========== İÇERİK BAŞLANGIÇ ==========-->
<section class="section-dealership bg1-pattern m-t-100 p-b-113">  
    <div class="bread-crumb bo5-b p-t-17 p-b-17">
		<div class="container">
			<a href="<?php echo e(route('home')); ?>" class="txt27"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a>
			<span class="txt29 m-l-10 m-r-10">/</span>
            <span class="txt29"><?php echo app('translator')->get('bayilik.title'); ?></span>
        </div>
    </div>
        
	<div class="container p-t-18 p-b-18">
        <div class="row justify-content-center">
			
			<div class="col-md-12 text-center mb-5">
				<h2><?php echo app('translator')->get('bayilik.title'); ?></h2>
                <?php 
                    $settings = DB::table('settings')->get();
                ?>
                <p class="c-black">
                    <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(App::getLocale()=="tr"): ?>
                            <?php echo e($data->bayilik_aciklama); ?>

                        <?php elseif(App::getLocale()=="en"): ?>
                            <?php echo e($data->bayilik_aciklama_en); ?>

                        <?php elseif(App::getLocale()=="ru"): ?>
                            <?php echo e($data->bayilik_aciklama_ru); ?>

                        <?php elseif(App::getLocale()=="ar"): ?>
                            <?php echo e($data->bayilik_aciklama_ar); ?>

                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</p>
			</div>

			<div class="row no-gutters">
				<div class="col-lg-8 col-md-7 order-md-last d-flex align-items-stretch">
					<div class="contact-wrap w-100 p-md-5 p-4">
						<h3 class="mb-4"><?php echo app('translator')->get('bayilik.form-baslik'); ?></h3>
                        <div id="form-message-warning" class="mb-4"></div>
						<form class="contactForm" id="bayilik-form" method="post" action="<?php echo e(route('bayilik.store')); ?>" enctype="multipart/form-data">
							<?php echo csrf_field(); ?>

							
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label class="label" for="name"><?php echo app('translator')->get('bayilik.ad-soyad'); ?></label>
										<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                            <input type="text" class="bo-rad-10 sizefull txt10 p-l-20" name="ad_soyad" id="ad_soyad" placeholder="<?php echo app('translator')->get('bayilik.ad-soyad'); ?>">
                                        </div>
									</div>
								</div>
										
								<div class="col-md-6">
									<div class="form-group">
										<label class="label" for="email"><?php echo app('translator')->get('bayilik.e-posta'); ?></label>
										<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                            <input type="email" class="bo-rad-10 sizefull txt10 p-l-20" name="e_posta" id="e_posta" placeholder="<?php echo app('translator')->get('bayilik.e-posta'); ?>">
                                        </div>
									</div>
								</div>
									
								<div class="col-md-4">
									<div class="form-group">
										<label class="label" for="phone"><?php echo app('translator')->get('bayilik.telefon'); ?></label>
										<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                            <input type="hidden" name="telefon" id="telefon">
                                            <input type="tel" class="bo-rad-10 sizefull txt10 p-l-20" name="telefon2" id="telefon2" placeholder="<?php echo app('translator')->get('bayilik.telefon'); ?>" required>
                                        </div>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label class="label"><?php echo app('translator')->get('bayilik.ülke'); ?></label>
										<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
											<select class="selection-1" name="ulke" id="country-dd">
												<option value=""><?php echo app('translator')->get('bayilik.ulkesec'); ?></option>
												<?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<option value="<?php echo e($data->id); ?>">
														<?php echo e($data->name); ?>

													</option>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</select>
										</div>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label class="label"><?php echo app('translator')->get('bayilik.şehir'); ?></label>
										<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
											<select class="selection-1" name="sehir" id="state-dd"></select>
										</div>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label class="label"><?php echo app('translator')->get('bayilik.ilçe'); ?></label>
										<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
											<select class="selection-1" name="ilce" id="city-dd"></select>
										</div>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<label class="label" for="#"><?php echo app('translator')->get('bayilik.mesaj'); ?></label>
										<textarea name="message" class="bo-rad-10 size35 bo2 txt10 p-l-20 p-t-15 m-b-10 m-t-3" id="message" cols="30" rows="4" placeholder="<?php echo app('translator')->get('bayilik.mesajyaz'); ?>"></textarea>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<div class="form-group">
											<button type="submit" id="btn-submit" class="btn bg-danger c-white"><?php echo app('translator')->get('iletisim.gonder'); ?></button>
										</div>
									</div>
								</div>
							</div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4 col-md-5 d-flex align-items-stretch">
                    <div class="info-wrap bg-danger w-100 p-md-5 p-4">
						<div class="contact1-pic" data-tilt>
							<img src="<?php echo e(asset('frontend/images/bayilik/dealership.webp')); ?>" alt="IMG">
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

<script src='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.0/js/intlTelInput.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js'></script>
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
                        $("#state-dd").append('<option value="' + value
                            .id + '">' + value.name + '</option>');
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
                        $("#city-dd").append('<option value="' + value
                            .id + '">' + value.name + '</option>');
                    });
                }
            });
        });
    });
</script>

<script>
	$('#bayilik-form').submit(function(e){
		e.preventDefault();

		$("#btn-submit").prepend('<i class="fa fa-spinner fa-spin"></i>');
		$("#btn-submit").attr("disabled", 'disabled');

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
				if(response.code == 200){
					swal.fire(response.title, response.msg, 'success');
				}
				else if(response.code == 400){
					swal.fire(response.title, response.msg, 'error');
				}
				
				$("#btn-submit").find(".fa-spinner").remove();
				$("#btn-submit").removeAttr("disabled");  
			},
			error: function(response) {
				swal.fire('Hata', 'Bir Hatayla Karşılaşıldı', 'error');      
				
				$("#btn-submit").find(".fa-spinner").remove();
				$("#btn-submit").removeAttr("disabled");  
			}
		});
	});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/pages/bayilik.blade.php ENDPATH**/ ?>