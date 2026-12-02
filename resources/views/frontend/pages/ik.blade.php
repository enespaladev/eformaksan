@extends('frontend.layouts.master')

@section('meta')
@if(App::getLocale() == "tr")
    @foreach ($seo as $data)
    <title>{{$data->insan_kaynaklari_title}}</title>
    <meta name="title" content="{{$data->insan_kaynaklari_title}}">
        <meta name="description" content="{{$data->insan_kaynaklari_description}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{route('insan-kaynaklari')}}">
        <meta property="og:title" content="{{$data->insan_kaynaklari_title_tr}}">
        <meta property="og:description" content="{{$data->insan_kaynaklari_description}}">
    @endforeach
@elseif(App::getLocale() == "en")
    @foreach ($seo_en as $data_en)
    <title>{{$data_en->insan_kaynaklari_title_en}}</title>
		<meta name="title" content="{{$data_en->insan_kaynaklari_title_en}}">
		<meta name="description" content="{{$data_en->insan_kaynaklari_description_en}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('human-resource')}}">
		<meta property="og:title" content="{{$data_en->insan_kaynaklari_title_en}}">
		<meta property="og:description" content="{{$data_en->insan_kaynaklari_description_en}}">
    @endforeach	
@elseif(App::getLocale() == "ru")
    @foreach ($seo_ru as $data_ru)
    <title>{{$data_ru->insan_kaynaklari_title_ru}}</title>
        <meta name="title" content="{{$data_ru->insan_kaynaklari_title_ru}}">
		<meta name="description" content="{{$data_ru->insan_kaynaklari_description_ru}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('human-resource-ru')}}">
		<meta property="og:title" content="{{$data_ru->insan_kaynaklari_title_ru}}">
		<meta property="og:description" content="{{$data_ru->insan_kaynaklari_description_ru}}">
    @endforeach	
@elseif(App::getLocale() == "ar")
    @foreach ($seo_ar as $data_ar)
    <title>{{$data_ar->insan_kaynaklari_title_ar}}</title>
        <meta name="title" content="{{$data_ar->insan_kaynaklari_title_ar}}">
		<meta name="description" content="{{$data_ar->insan_kaynaklari_description_ar}}">
		{{-- Sosyal Medya --}}
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('human-resource-ar')}}">
		<meta property="og:title" content="{{$data_ar->insan_kaynaklari_title_ar}}">
		<meta property="og:description" content="{{$data_ar->insan_kaynaklari_description_ar}}">
    @endforeach
@endif	
    <meta name="content-language" content="{{App::getLocale()}}"/>
    <meta name="robots" content="all,index,follow" />
    <meta name="googlebot" content="all,index,follow" />
    <meta name="msnbot" content="all,index,follow" />
    <meta name="Slurp" content="all,index,follow" />
    <meta name="google-site-verification" content="">
    <meta name="author" content="Efor Makina">
    <meta name='copyright' content='©2022 @lang('anasayfa.copyright')' />
    <link rel="canonical" href="{{route('human-resource')}}" />
    <link rel="alternate" hreflang="x-default" href="{{route('human-resource')}}" />
        <link rel="alternate" hreflang="tr" href="{{route('insan-kaynaklari')}}" />
        <link rel="alternate" hreflang="ru" href="{{route('human-resource-ru')}}" />
        <link rel="alternate" hreflang="ar" href="{{route('human-resource-ar')}}" /> 
@endsection

@section('css')
	<link rel="stylesheet" href="{{asset('frontend/css/destek.css')}}">
	<link rel="stylesheet" href="{{asset('frontend/build/css/intlTelInput.css')}}">
@endsection

@section('main-content')

@include('sweetalert::alert')

<!--=========== İÇERİK BAŞLANGIÇ ==========-->
<section class="section-ik bg1-pattern m-t-100 p-b-113">
    
    <div class="bread-crumb bo5-b p-t-17 p-b-17">
		<div class="container">
			<a href="{{route('home')}}" class="txt27">@lang('anasayfa.anasayfa')</a>
			<span class="txt29 m-l-10 m-r-10">/</span>
            <span class="txt29">@lang('anasayfa.insankaynaklari')</span>
        </div>
    </div>

	<div class="container p-t-18 p-b-18">
        <div class="row justify-content-center">
			<div class="col-md-12 text-center mb-5">
				<h2>@lang('anasayfa.insankaynaklari')</h2>
				@php
					$settings = DB::table('settings')->get();
				@endphp
				<p class="c-black">
					@foreach($settings as $data)
						@if(App::getLocale()=="tr")
							{{$data->ik_aciklama}}
						@elseif(App::getLocale()=="en")
							{{$data->ik_aciklama_en}}	
						@elseif(App::getLocale()=="ru")
							{{$data->ik_aciklama_ru}}
						@elseif(App::getLocale()=="ar")
							{{$data->ik_aciklama_ar}}
						@endif
					@endforeach
				</p>
			</div>
			<div class="row no-gutters">
				<div class="col-lg-8 col-md-7 order-md-last d-flex align-items-stretch">
					<div class="contact-wrap w-100 p-md-5 p-4">
						<h3 class="mb-4">@lang('ik.basvuru-formu')</h3>
                        <div id="form-message-warning" class="mb-4"></div>

						<form class="contactForm" id="ik-form" method="post" action="{{route('insan-kaynaklari.message')}}" enctype="multipart/form-data">
							{!! csrf_field() !!}
							<div class="row">
								<div class="col-md-6">
									<!-- AdSoyad -->
									<span class="txt9">
									@lang('ik.ad-soyad')
									</span>

									<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="bo-rad-10 sizefull txt10 p-l-20" type="text" name="ad_soyad" id="ad_soyad" placeholder="@lang('ik.ad-soyad')">
									</div>
								</div>

								<div class="col-md-6">
									<!-- Email -->
									<span class="txt9">
									@lang('ik.e-posta')
									</span>

									<div class="wrap-inputemail size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="bo-rad-10 sizefull txt10 p-l-20" type="text" name="e_posta" id="e_posta" placeholder="@lang('ik.e-posta')">
									</div>
								</div>

								<div class="col-md-4">
									<!-- Telefon -->
									<span class="txt9">
									@lang('ik.telefon')
									</span>

									<div class="wrap-inputphone size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input type="hidden" name="telefon" id="telefon">
										<input class="bo-rad-10 sizefull txt10 p-l-20" id="telefon2" name="telefon2" inputmode="tel" placeholder="@lang('ik.telefon')" required>
									</div>
								</div>

								<div class="col-md-4">
									<span class="txt9">
									@lang('ik.pozisyon')
									</span>
									<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<select class="selection-1" name="pozisyon">
											<option class="" value="">@lang('ik.pozisyon-sec')</option>
											@if(App::getLocale()=="tr")
												<option value="pazarlama">Pazarlama</option>
												<option value="elektrik">Elektrik/Otomasyon</option>
												<option value="tasarim">Tasarım</option>
												<option value="uretim">Üretim</option>
											@elseif(App::getLocale()=="en")
												<option value="pazarlama">Marketing</option>
												<option value="elektrik">Electrical/Automation</option>
												<option value="tasarim">Design</option>
												<option value="uretim">Production</option>
											@elseif(App::getLocale()=="ru")
												<option value="pazarlama">Маркетинг</option>
												<option value="elektrik">Электротехника/Автоматизация</option>
												<option value="tasarim">Дизайн</option>
												<option value="uretim">Производство</option>
											@elseif(App::getLocale()=="ar")
												<option value="pazarlama">التسويق</option>
												<option value="elektrik">الكهربائية / الأتمتة</option>
												<option value="tasarim">التصميم</option>
												<option value="uretim">الإنتاج</option>
											@endif
										</select>
									</div>
								</div>

								<div class="col-md-4">
									<span class="txt9">
									@lang('ik.ogrenim')
									</span>
									<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<select class="selection-1" name="ogrenim">
											<option class="" value="">@lang('ik.ogrenim-sec')</option>
											@if(App::getLocale()=="tr")
												<option value="ilkokul">İlkokul</option>
												<option value="ortaokul">Ortaokul</option>
												<option value="lise">Lise</option>
												<option value="onlisans">Ön Lisans</option>
												<option value="lisans">Lisans</option>
												<option value="yuksek_lisans">Yüksek Lisans</option>
											@elseif(App::getLocale()=="en")
												<option value="ilkokul">Primary Schooll</option>
												<option value="ortaokul">Middle Schooll</option>
												<option value="lise">High Scholl</option>
												<option value="onlisans">Collage/Academy</option>
												<option value="lisans">University</option>
												<option value="yuksek_lisans">Institution</option>
											@elseif(App::getLocale()=="ru")
												<option value="ilkokul">начальная школа</option>
												<option value="ortaokul">средняя школа</option>
												<option value="lise">Высокая Школа</option>
												<option value="onlisans">Коллаж/Академия</option>
												<option value="lisans">Университет</option>
												<option value="yuksek_lisans">Учреждение</option>
											@elseif(App::getLocale()=="ar")
												<option value="ilkokul">المدرسة الابتدائية</option>
												<option value="ortaokul">المدرسة الإعداديةل</option>
												<option value="lise">هاي شول</option>
												<option value="onlisans">كلية / أكاديمية</option>
												<option value="lisans">الجامعة</option>
												<option value="yuksek_lisans">المؤسسة</option>
											@endif
										</select>
									</div>
								</div>

								<div class="col-md-4">
									<span class="txt9">
									@lang('ik.askerlik')
									</span>
									<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<select class="selection-1" name="askerlik">
											<option class="" value="">@lang('ik.askerlik-sec')</option>
											@if(App::getLocale()=="tr")											
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>
											@elseif(App::getLocale()=="en")
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>						
											@elseif(App::getLocale()=="ru")
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>						
											@elseif(App::getLocale()=="ar")
												<option value="yapti">Yaptı</option>
												<option value="yapmadi">Yapmadı</option>
												<option value="tecilli">Tecilli</option>
												<option value="muaf">Muaf</option>	
											@endif
										</select>
									</div>
								</div>
						
								<div class="col-md-4">
									<!-- Doğum Tarihi -->
									<span class="txt9">
									@lang('ik.dogum')
									</span>

									<div class="wrap-inputemail size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input value="2022-07-21" type="date" id="dogum_tarihi" name="dogum_tarihi" class="bo-rad-10 sizefull txt10 p-l-20"/>
									</div>
								</div>

								<div class="col-md-4">
									<!-- Doğum Yeri -->
									<span class="txt9">
										@lang('ik.yasadigi-yer')
									</span>
									<div class="wrap-inputphone size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="bo-rad-10 sizefull txt10 p-l-20" type="text" name="yasadigi_yer" placeholder="@lang('ik.yasadigi-yer')">
									</div>
								</div>

								<div class="col-md-4">
									<!-- Doğum Yeri -->
									<span class="txt9">
									@lang('ik.cv')
									</span>
									<div class=" bgwhite size12 bo2 bo-rad-10 m-t-3 m-b-23">
										<input class="upload-box" type="file" id="attachment" name="attachment">
									</div>
								</div>

								<div class="col-12">
									<!-- Mesaj -->
									<span class="txt9">
									@lang('ik.mesaj')	
									</span>
									<textarea class="bo-rad-10 size35 bo2 txt10 p-l-20 p-t-15 m-b-10 m-t-3" name="message" id="message" placeholder="@lang('ik.mesaj-yaz')"></textarea>
								</div>
							</div>

							<div class="wrap-btn-booking flex-c-m m-t-13">
								<button type="submit" id="btn-submit" class="btn bg-warning c-white trans-0-4">@lang('ik.gonder')</button>
							</div>
						</form>
					</div>
				</div>

				<div class="col-lg-4 col-md-5 d-flex align-items-stretch">
					<div class="info-wrap bg-warning w-100 p-md-5 p-4">
						<br><br>
						<div class="contact2-pic" data-tilt>
							<img src="{{ asset('frontend/images/insan-kaynaklari/human-resource.webp') }}" alt="IMG">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<div id="dropDownSelect1"></div>
<!--=========== İÇERİK SON ==========-->

@endsection

@push('scripts')
<script src="{{ asset('frontend/js/jquery.form.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.validate.min.js') }}"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js'></script>
<script src="{{ asset('frontend/build/js/intlTelInput.js') }}"></script>
<script src="{{ asset('frontend/js/telscript.js')}}"></script>

<script>
	$('#ik-form').submit(function(e){
		$("#btn-submit").prepend('<i class="fa fa-spinner fa-spin"></i>');
		$("#btn-submit").attr("disabled", 'disabled');
	});
</script>
@endpush
