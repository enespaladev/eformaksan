@extends('frontend.layouts.master')

@section('meta')
	<meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

	@if(App::getLocale() == "tr")
		@foreach ($seo as $data)
		<title>{{$data->bayilik_title}}</title>			
			<meta name="title" content="{{$data->bayilik_title}}">
			<meta name="description" content="{{$data->bayilik_description}}">
			<meta name="keywords" content="{{$data->bayilik_keywords}}">
			{{-- Sosyal Medya --}}
			<meta property="fb:app_id" content="381881550781665">
			{{-- <meta property="og:url" content="{{route('bayilik')}}"> --}}
			<meta property="og:title" content="{{$data->bayilik_title}}">
			<meta property="og:description" content="{{$data->bayilik_description}}">
			<meta property="og:site_name" content="{{$data->bayilik_title}}">
		@endforeach
	@elseif(App::getLocale() == "en")
		@foreach ($seo_en as $data_en)
		<title>{{$data_en->bayilik_title_en}}</title>
			<meta name="title" content="{{$data_en->bayilik_title_en}}">
			<meta name="description" content="{{$data_en->bayilik_description_en}}">
			<meta name="keywords" content="{{$data_en->bayilik_keywords_en}}">
			{{-- Sosyal Medya --}}
			<meta property="fb:app_id" content="381881550781665">
			<meta property="og:url" content="{{route('dealership')}}">
			<meta property="og:title" content="{{$data_en->bayilik_title_en}}">
			<meta property="og:description" content="{{$data_en->bayilik_description_en}}">
			<meta property="og:site_name" content="{{$data_en->bayilik_title_en}}">
		@endforeach	
	@elseif(App::getLocale() == "ru")
		@foreach ($seo_ru as $data_ru)
		<title>{{$data_ru->bayilik_title_ru}}</title>
			<meta name="title" content="{{$data_ru->bayilik_title_ru}}">
			<meta name="description" content="{{$data_ru->bayilik_description_ru}}">
			<meta name="keywords" content="{{$data_ru->bayilik_keywords_ru}}">
			{{-- Sosyal Medya --}}
			<meta property="fb:app_id" content="381881550781665">
			<meta property="og:url" content="{{route('dealership-ru')}}">
			<meta property="og:title" content="{{$data_ru->bayilik_title_ru}}">
			<meta property="og:description" content="{{$data_ru->bayilik_description_ru}}">
			<meta property="og:site_name" content="{{$data_ru->bayilik_title_ru}}">
		@endforeach	
	@elseif(App::getLocale() == "ar")
		@foreach ($seo_ar as $data_ar)
		<title>{{$data_ar->bayilik_title_ar}}</title>
			<meta name="title" content="{{$data_ar->bayilik_title_ar}}">
			<meta name="description" content="{{$data_ar->bayilik_description_ar}}">
			<meta name="keywords" content="{{$data_ar->bayilik_keywords_ar}}">
			{{-- Sosyal Medya --}}
			<meta property="fb:app_id" content="381881550781665">
			<meta property="og:url" content="{{route('dealership-ar')}}">
			<meta property="og:title" content="{{$data_ar->bayilik_title_ar}}">
			<meta property="og:description" content="{{$data_ar->bayilik_description_ar}}">
			<meta property="og:site_name" content="{{$data_ar->bayilik_title_ar}}">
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
		<link rel="canonical" href="{{route('dealership')}}"/>
		<link rel="alternate" hreflang="x-default" href="{{route('dealership')}}" />
			<link rel="alternate" hreflang="tr" href="{{route('bayilik')}}" />
			<link rel="alternate" hreflang="ru" href="{{route('dealership-ru')}}" />
			<link rel="alternate" hreflang="ar" href="{{route('dealership-ar')}}" />
@endsection


@section('css')
    <link rel="stylesheet" href="{{asset('frontend/css/destek.css')}}">	
    <link rel="stylesheet" href="{{asset('frontend/build/css/intlTelInput.css?newcache01')}}">
@endsection

@section('main-content')

@include('sweetalert::alert')
<!--=========== İÇERİK BAŞLANGIÇ ==========-->
<section class="section-dealership bg1-pattern m-t-100 p-b-113">  
    <div class="bread-crumb bo5-b p-t-17 p-b-17">
		<div class="container">
			<a href="{{ route('home') }}" class="txt27">@lang('anasayfa.anasayfa')</a>
			<span class="txt29 m-l-10 m-r-10">/</span>
            <span class="txt29">@lang('bayilik.title')</span>
        </div>
    </div>
        
	<div class="container p-t-18 p-b-18">
        <div class="row justify-content-center">
			
			<div class="col-md-12 text-center mb-5">
				<h2>@lang('bayilik.title')</h2>
                @php 
                    $settings = DB::table('settings')->get();
                @endphp
                <p class="c-black">
                    @foreach($settings as $data)
                        @if(App::getLocale()=="tr")
                            {{$data->bayilik_aciklama}}
                        @elseif(App::getLocale()=="en")
                            {{$data->bayilik_aciklama_en}}
                        @elseif(App::getLocale()=="ru")
                            {{$data->bayilik_aciklama_ru}}
                        @elseif(App::getLocale()=="ar")
                            {{$data->bayilik_aciklama_ar}}
                        @endif
                    @endforeach
				</p>
			</div>

			<div class="row no-gutters">
				<div class="col-lg-8 col-md-7 order-md-last d-flex align-items-stretch">
					<div class="contact-wrap w-100 p-md-5 p-4">
						<h3 class="mb-4">@lang('bayilik.form-baslik')</h3>
                        <div id="form-message-warning" class="mb-4"></div>
						<form class="contactForm" id="bayilik-form" method="post" action="{{ route('bayilik.store') }}" enctype="multipart/form-data">
							{!! csrf_field() !!}
							
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label class="label" for="name">@lang('bayilik.ad-soyad')</label>
										<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                            <input type="text" class="bo-rad-10 sizefull txt10 p-l-20" name="ad_soyad" id="ad_soyad" placeholder="@lang('bayilik.ad-soyad')">
                                        </div>
									</div>
								</div>
										
								<div class="col-md-6">
									<div class="form-group">
										<label class="label" for="email">@lang('bayilik.e-posta')</label>
										<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                            <input type="email" class="bo-rad-10 sizefull txt10 p-l-20" name="e_posta" id="e_posta" placeholder="@lang('bayilik.e-posta')">
                                        </div>
									</div>
								</div>
									
								<div class="col-md-4">
									<div class="form-group">
										<label class="label" for="phone">@lang('bayilik.telefon')</label>
										<div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                            <input type="hidden" name="telefon" id="telefon">
                                            <input type="tel" class="bo-rad-10 sizefull txt10 p-l-20" name="telefon2" id="telefon2" placeholder="@lang('bayilik.telefon')" required>
                                        </div>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label class="label">@lang('bayilik.ülke')</label>
										<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
											<select class="selection-1" name="ulke" id="country-dd">
												<option value="">@lang('bayilik.ulkesec')</option>
												@foreach ($countries as $data)
													<option value="{{ $data->id }}">
														{{ $data->name }}
													</option>
												@endforeach
											</select>
										</div>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label class="label">@lang('bayilik.şehir')</label>
										<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
											<select class="selection-1" name="sehir" id="state-dd"></select>
										</div>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<label class="label">@lang('bayilik.ilçe')</label>
										<div class="wrap-inputpeople size12 bo2 bo-rad-10 m-t-3 m-b-23">
											<select class="selection-1" name="ilce" id="city-dd"></select>
										</div>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<label class="label" for="#">@lang('bayilik.mesaj')</label>
										<textarea name="message" class="bo-rad-10 size35 bo2 txt10 p-l-20 p-t-15 m-b-10 m-t-3" id="message" cols="30" rows="4" placeholder="@lang('bayilik.mesajyaz')"></textarea>
									</div>
								</div>

								<div class="col-md-12">
									<div class="form-group">
										<div class="form-group">
											<button type="submit" id="btn-submit" class="btn bg-danger c-white">@lang('iletisim.gonder')</button>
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
							<img src="{{ asset('frontend/images/bayilik/dealership.webp') }}" alt="IMG">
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

<script src='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.0/js/intlTelInput.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js'></script>
<script src="{{asset('frontend/js/telscript.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('#country-dd').on('change', function () {
            var idCountry = this.value;
            $("#state-dd").html('');
            $.ajax({
                url: "{{url('api/fetch-states')}}",
                type: "POST",
                data: {
                    country_id: idCountry,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result) {
                    $('#state-dd').html('<option value="">@lang('bayilik.şehirsec')</option>');
                    $.each(result.states, function (key, value) {
                        $("#state-dd").append('<option value="' + value
                            .id + '">' + value.name + '</option>');
                    });
                    $('#city-dd').html('<option value="">@lang('bayilik.ilçesec')</option>');
                }
            });
        });
        $('#state-dd').on('change', function () {
            var idState = this.value;
            $("#city-dd").html('');
            $.ajax({
                url: "{{url('api/fetch-cities')}}",
                type: "POST",
                data: {
                    state_id: idState,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (res) {
                    $('#city-dd').html('<option value="">@lang('bayilik.ilçesec')</option>');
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
@endpush