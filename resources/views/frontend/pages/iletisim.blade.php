@extends('frontend.layouts.master')

@section('meta')
@if(App::getLocale() == "tr")
    @foreach ($seo as $data)
    <title>{{$data->iletisim_title}}</title>
        <meta name="title" content="{{$data->iletisim_title}}">
        <meta name="description" content="{{$data->iletisim_description}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{route('iletisim')}}">
        <meta property="og:title" content="{{$data->iletisim_title}}">
        <meta property="og:description" content="{{$data->iletisim_description}}">
    @endforeach
@elseif(App::getLocale() == "en")
    @foreach ($seo_en as $data_en)
    <title>{{$data_en->iletisim_title_en}}</title>
		<meta name="title" content="{{$data_en->iletisim_title_en}}">
		<meta name="description" content="{{$data_en->iletisim_description_en}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('contact')}}">
		<meta property="og:title" content="{{$data_en->iletisim_title_en}}">
		<meta property="og:description" content="{{$data_en->iletisim_description_en}}">
    @endforeach	
@elseif(App::getLocale() == "ru")
    @foreach ($seo_ru as $data_ru)
    <title>{{$data_ru->insan_kaynaklari_title_ru}}</title>
        <meta name="title" content="{{$data_ru->iletisim_title_ru}}">
		<meta name="description" content="{{$data_ru->iletisim_description_ru}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('contact-ru')}}">
		<meta property="og:title" content="{{$data_ru->iletisim_title_ru}}">
		<meta property="og:description" content="{{$data_ru->iletisim_description_ru}}">
    @endforeach	
@elseif(App::getLocale() == "ar")
    @foreach ($seo_ar as $data_ar)
    <title>{{$data_ar->insan_kaynaklari_title_ar}}</title>
        <meta name="title" content="{{$data_ar->iletisim_title_ar}}">
		<meta name="description" content="{{$data_ar->iletisim_description_ar}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('contact-ar')}}">
		<meta property="og:title" content="{{$data_ar->iletisim_title_ar}}">
		<meta property="og:description" content="{{$data_ar->iletisim_description_ar}}">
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
        <link rel="canonical" href="{{route('contact')}}" />
        <link rel="alternate" hreflang="x-default" href="{{route('contact')}}" />
        <link rel="alternate" hreflang="tr" href="{{route('iletisim')}}" />
        <link rel="alternate" hreflang="ru" href="{{route('contact-ru')}}" />
        <link rel="alternate" hreflang="ar" href="{{route('contact-ar')}}" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
@endsection

@section('css')
	<link rel="stylesheet" href="{{asset('frontend/css/destek.css')}}">
	<link rel="stylesheet" href="{{asset('frontend/build/css/intlTelInput.css?newcache01')}}">
	<style>
    	@media (max-width: 576px){
            .iti input, .iti input[type=text], .iti input[type=tel] {
                width: 100%;
            }
        }

        .iti{
            width: 100%;
        }
	    .iletisim-box{
	        height: 100%;
	    }
	    .iletisim-box-icerik{
	        display: flex;
	        flex-direction: column;
	    }
	    .contact-phone{
	        display: flex;
	        flex-direction: row;
	        justify-content: center;
	        align-items: center;
	        text-align: center;
	    }
	</style>
@endsection

@section('main-content')

@include('sweetalert::alert')


<section class="section-contact bg1-pattern m-t-100 p-b-113">
        
		<div class="bread-crumb bo5-b p-t-17 p-b-17">
            <div class="container">
                <a href="{{Route('home')}}" class="txt27">
                    @lang('anasayfa.anasayfa')
                </a>

                <span class="txt29 m-l-10 m-r-10">/</span>

                <span class="txt29">
                    @lang('anasayfa.iletisim')
                </span>
            </div>
        </div>

        <div class="container p-t-18 p-b-18">
            <div class="row justify-content-center">
                
			<div class="col-md-6 text-center mb-5">
                    <h2>@lang('anasayfa.iletisim')</h2>
                    
                    @php 
                        $settings = DB::table('settings')->get();
                    @endphp

                    <p class="c-black fs-20">
                        @foreach($settings as $data)
                            @if(App::getLocale()=="tr")
                                {{$data->iletisim_aciklama}}
                            @elseif(App::getLocale()=="en")
                                {{$data->iletisim_aciklama_en}}
                            @elseif(App::getLocale()=="ru")
                                {{$data->iletisim_aciklama_ru}}
                            @elseif(App::getLocale()=="ar")
                                {{$data->iletisim_aciklama_ar}}
                            @endif
                        @endforeach
                    </p>
                </div>

                <div class="row no-gutters">
                    <div class="col-lg-8 col-md-7 order-md-last d-flex align-items-stretch">
                        <div class="contact-wrap w-100 p-md-5 p-4">
                            <h3 class="mb-4">@lang('iletisim.iletisim-formu')</h3>
                            <div id="form-message-warning" class="mb-4"></div>
                            <form method="POST" action="{{ route('iletisim.store') }}" id="contactForm" name="contactForm" class="contactForm">
                                {{ csrf_field() }}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span class="txt9" for="name">@lang('iletisim.ad-soyad')</span>
                                            <div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                                <input type="text" class="bo-rad-10 sizefull txt10 p-l-20" name="ad_soyad"
                                                    id="ad_soyad" placeholder="@lang('iletisim.ad-soyad')" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span class="txt9" for="email">@lang('iletisim.e-posta')</span>
                                            <div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                                <input type="email" class="bo-rad-10 sizefull txt10 p-l-20" name="e_posta" id="e_posta"
                                                    placeholder="@lang('iletisim.e-posta')" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <span class="txt9" for="subject">@lang('iletisim.telefon')</span>
                                            <div class="wrap-inputname size12 bo2 bo-rad-10 m-t-3 m-b-23">
                                                <input type="hidden" name="telefon" id="telefon">
                                                <input type="tel" class="bo-rad-10 txt10 p-l-20" id="telefon2" inputmode="tel" name="telefon2" placeholder="@lang('iletisim.telefon')" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <span class="txt9" for="#">@lang('iletisim.mesaj')</span>
                                            <textarea name="message" id="message" class="bo-rad-10 size35 bo2 txt10 p-l-20 p-t-15 m-b-10 m-t-3" cols="30" rows="4"
                                                placeholder="@lang('iletisim.mesaj-yaz')"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="form-group">
                                               <button id="btn-submit" type="submit" class="btn bg-primary c-white">@lang('iletisim.gonder')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-5 d-flex align-items-stretch">
                        <div class="info-wrap bg-primary w-100 p-md-5 p-4">
                            <h3>@lang('iletisim.baslik')</h3>
                            {{-- <p class="mb-4">We're open for any suggestion or just to have a chat</p> --}}
                            <br>
                            <div class="dbox w-100 d-flex align-items-start">
                                <div class="icon d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16">
                                        <path fill="#ffffff" fill-rule="evenodd" clip-rule="evenodd" d="M3.37892 10.2236L8 16L12.6211 10.2236C13.5137 9.10788 14 7.72154 14 6.29266V6C14 2.68629 11.3137 0 8 0C4.68629 0 2 2.68629 2 6V6.29266C2 7.72154 2.4863 9.10788 3.37892 10.2236ZM8 8C9.10457 8 10 7.10457 10 6C10 4.89543 9.10457 4 8 4C6.89543 4 6 4.89543 6 6C6 7.10457 6.89543 8 8 8Z" fill="#000000"/>
                                    </svg>
                                </div>
                                <div class="text pl-3">
                                    <p><span>@lang('iletisim.adres'):</span>Eskihisar mah. 8016 sok No:8 Merkezefendi
                                        Denizli</p>
                                </div>
                            </div>
                            
                            <div class="dbox w-100 d-flex align-items-center">
                                <div class="icon d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40px" height="40px" viewBox="0 0 24 24">
                                        <path fill="#ffffff" d="M16.5562 12.9062L16.1007 13.359C16.1007 13.359 15.0181 14.4355 12.0631 11.4972C9.10812 8.55901 10.1907 7.48257 10.1907 7.48257L10.4775 7.19738C11.1841 6.49484 11.2507 5.36691 10.6342 4.54348L9.37326 2.85908C8.61028 1.83992 7.13596 1.70529 6.26145 2.57483L4.69185 4.13552C4.25823 4.56668 3.96765 5.12559 4.00289 5.74561C4.09304 7.33182 4.81071 10.7447 8.81536 14.7266C13.0621 18.9492 17.0468 19.117 18.6763 18.9651C19.1917 18.9171 19.6399 18.6546 20.0011 18.2954L21.4217 16.883C22.3806 15.9295 22.1102 14.2949 20.8833 13.628L18.9728 12.5894C18.1672 12.1515 17.1858 12.2801 16.5562 12.9062Z" fill="#1C274C"/>
                                    </svg>
                                </div>
                                <div class="text pl-3">
                                    <p>
                                        <span>@lang('iletisim.telefon'):</span>
                                        <a href="tel://5325671060">
                                            +90(258) 241 10 60 <br>
                                            &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                                            +90(532) 567 10 60
                                        </a>
                                    </p>
                                </div>
                            </div>

                            <div class="dbox w-100 d-flex align-items-center">
                                <div class="icon d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40px" height="40px" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <div class="text pl-3">
                                    <p><span>@lang('iletisim.e-posta'):</span> <a
                                            href="mailto:info@eformaksan.com">info@eformaksan.com</a></p>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <section class="p-t-20">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row m-b-4">
                            @if(App::getLocale() == "ru")
							<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 m-b-15">
                                <div class="iletisim-box">
                                    <div class="iletisim-box-icon ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16" fill="none">
                                            <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#000000"/>
                                            <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#000000"/>
                                        </svg>
                                    </div>
                                    <div class="iletisim-box-icerik">
                                        <h6 class="d-block text-center p-2 ">@lang('iletisim.muhasebe')</h6>
                                        <span>@lang('iletisim.muhasebe-sorumlusu') </span> <br>
                                        <a class="contact-phone" href="tel: +90 531 557 39 40 ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none"> <path d="M10.0376 5.31617L10.6866 6.4791C11.2723 7.52858 11.0372 8.90532 10.1147 9.8278C10.1147 9.8278 10.1147 9.8278 10.1147 9.8278C10.1146 9.82792 8.99588 10.9468 11.0245 12.9755C13.0525 15.0035 14.1714 13.8861 14.1722 13.8853C14.1722 13.8853 14.1722 13.8853 14.1722 13.8853C15.0947 12.9628 16.4714 12.7277 17.5209 13.3134L18.6838 13.9624C20.2686 14.8468 20.4557 17.0692 19.0628 18.4622C18.2258 19.2992 17.2004 19.9505 16.0669 19.9934C14.1588 20.0658 10.9183 19.5829 7.6677 16.3323C4.41713 13.0817 3.93421 9.84122 4.00655 7.93309C4.04952 6.7996 4.7008 5.77423 5.53781 4.93723C6.93076 3.54428 9.15317 3.73144 10.0376 5.31617Z" fill="#222222"/> </svg>
                                            <span>+90 531 557 39 40 </span>
                                        </a> <br>
                                        <a class="contact-phone" href="mailto:muhasebe@eformaksan.com ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#000000" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span>muhasabe@eformaksan.com</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

							<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 m-b-15">
                                <div class="iletisim-box">
                                    <div class="iletisim-box-icon ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16" fill="none"> <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#000000"/> <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#000000"/> </svg>
                                    </div>
                                    <div class="iletisim-box-icerik">
                                        <h6 class="d-block text-center p-2 ">@lang('iletisim.yonetici')</h6>
                                        <span>@lang('iletisim.yonetici')</span> <br>
                                        <a href="tel: +90 532 567 10 60">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none"> <path d="M10.0376 5.31617L10.6866 6.4791C11.2723 7.52858 11.0372 8.90532 10.1147 9.8278C10.1147 9.8278 10.1147 9.8278 10.1147 9.8278C10.1146 9.82792 8.99588 10.9468 11.0245 12.9755C13.0525 15.0035 14.1714 13.8861 14.1722 13.8853C14.1722 13.8853 14.1722 13.8853 14.1722 13.8853C15.0947 12.9628 16.4714 12.7277 17.5209 13.3134L18.6838 13.9624C20.2686 14.8468 20.4557 17.0692 19.0628 18.4622C18.2258 19.2992 17.2004 19.9505 16.0669 19.9934C14.1588 20.0658 10.9183 19.5829 7.6677 16.3323C4.41713 13.0817 3.93421 9.84122 4.00655 7.93309C4.04952 6.7996 4.7008 5.77423 5.53781 4.93723C6.93076 3.54428 9.15317 3.73144 10.0376 5.31617Z" fill="#222222"/> </svg>
                                            <span>+90 532 567 10 60</span>
                                        </a> <br>
                                        <a class="contact-phone" href="mailto:info@eformaksan.com ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#000000" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span>sales.management@eformaksan.com</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 m-b-15">
                                <div class="iletisim-box">
                                    <div class="iletisim-box-icon ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16" fill="none"> <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#000000"/> <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#000000"/> </svg>
                                    </div>
                                    <div class="iletisim-box-icerik">
                                        <h6 class="d-block text-center p-2 ">@lang('iletisim.bilgi')</h6>
                                        <span>@lang('iletisim.bilgi-aciklama')</span> <br>
                                        <a class="contact-phone" href="tel: +90 533 033 81 39 ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none"> <path d="M10.0376 5.31617L10.6866 6.4791C11.2723 7.52858 11.0372 8.90532 10.1147 9.8278C10.1147 9.8278 10.1147 9.8278 10.1147 9.8278C10.1146 9.82792 8.99588 10.9468 11.0245 12.9755C13.0525 15.0035 14.1714 13.8861 14.1722 13.8853C14.1722 13.8853 14.1722 13.8853 14.1722 13.8853C15.0947 12.9628 16.4714 12.7277 17.5209 13.3134L18.6838 13.9624C20.2686 14.8468 20.4557 17.0692 19.0628 18.4622C18.2258 19.2992 17.2004 19.9505 16.0669 19.9934C14.1588 20.0658 10.9183 19.5829 7.6677 16.3323C4.41713 13.0817 3.93421 9.84122 4.00655 7.93309C4.04952 6.7996 4.7008 5.77423 5.53781 4.93723C6.93076 3.54428 9.15317 3.73144 10.0376 5.31617Z" fill="#222222"/> </svg>
                                            <span>+90 533 033 81 39</span>
                                        </a> <br>
                                        <a class="contact-phone" href="mailto:info@eformaksan.com ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#000000" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span>info@eformaksan.com</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 m-b-15">
                                <div class="iletisim-box">
                                    <div class="iletisim-box-icon ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16" fill="none"> <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#000000"/> <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#000000"/> </svg>
                                    </div>
                                    <div class="iletisim-box-icerik">
                                        <h6 class="d-block text-center p-2 ">Официальное представительство и сервисный центр в России</h6>
                                        <span>ООО "ПСК" инн 5029256572</span>
                                        <br>
                                        <span>
                                            Адрес: Московская область, город Мытищи, Волковское шоссе 8.
                                        </span>
                                        <br>
                                        <a class="contact-phone" href="tel: +7 901 597-77-29 ">
											<svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 24 24" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.50002 12C3.50002 7.30558 7.3056 3.5 12 3.5C16.6944 3.5 20.5 7.30558 20.5 12C20.5 16.6944 16.6944 20.5 12 20.5C10.3278 20.5 8.77127 20.0182 7.45798 19.1861C7.21357 19.0313 6.91408 18.9899 6.63684 19.0726L3.75769 19.9319L4.84173 17.3953C4.96986 17.0955 4.94379 16.7521 4.77187 16.4751C3.9657 15.176 3.50002 13.6439 3.50002 12ZM12 1.5C6.20103 1.5 1.50002 6.20101 1.50002 12C1.50002 13.8381 1.97316 15.5683 2.80465 17.0727L1.08047 21.107C0.928048 21.4637 0.99561 21.8763 1.25382 22.1657C1.51203 22.4552 1.91432 22.5692 2.28599 22.4582L6.78541 21.1155C8.32245 21.9965 10.1037 22.5 12 22.5C17.799 22.5 22.5 17.799 22.5 12C22.5 6.20101 17.799 1.5 12 1.5ZM14.2925 14.1824L12.9783 15.1081C12.3628 14.7575 11.6823 14.2681 10.9997 13.5855C10.2901 12.8759 9.76402 12.1433 9.37612 11.4713L10.2113 10.7624C10.5697 10.4582 10.6678 9.94533 10.447 9.53028L9.38284 7.53028C9.23954 7.26097 8.98116 7.0718 8.68115 7.01654C8.38113 6.96129 8.07231 7.046 7.84247 7.24659L7.52696 7.52195C6.76823 8.18414 6.3195 9.2723 6.69141 10.3741C7.07698 11.5163 7.89983 13.314 9.58552 14.9997C11.3991 16.8133 13.2413 17.5275 14.3186 17.8049C15.1866 18.0283 16.008 17.7288 16.5868 17.2572L17.1783 16.7752C17.4313 16.5691 17.5678 16.2524 17.544 15.9269C17.5201 15.6014 17.3389 15.308 17.0585 15.1409L15.3802 14.1409C15.0412 13.939 14.6152 13.9552 14.2925 14.1824Z" fill="#000000"/>
                                            </svg>
                                            <span>+7 901 597-77-29</span>
                                        </a>
                                        
                                        <a class="contact-phone" href="tel: 8 800 350-89-43">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none"> <path d="M10.0376 5.31617L10.6866 6.4791C11.2723 7.52858 11.0372 8.90532 10.1147 9.8278C10.1147 9.8278 10.1147 9.8278 10.1147 9.8278C10.1146 9.82792 8.99588 10.9468 11.0245 12.9755C13.0525 15.0035 14.1714 13.8861 14.1722 13.8853C14.1722 13.8853 14.1722 13.8853 14.1722 13.8853C15.0947 12.9628 16.4714 12.7277 17.5209 13.3134L18.6838 13.9624C20.2686 14.8468 20.4557 17.0692 19.0628 18.4622C18.2258 19.2992 17.2004 19.9505 16.0669 19.9934C14.1588 20.0658 10.9183 19.5829 7.6677 16.3323C4.41713 13.0817 3.93421 9.84122 4.00655 7.93309C4.04952 6.7996 4.7008 5.77423 5.53781 4.93723C6.93076 3.54428 9.15317 3.73144 10.0376 5.31617Z" fill="#222222"/> </svg>
                                            <span>8 800 350-89-43</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="col-lg-4 col-sm-6">
                                <div class="iletisim-box">
                                    <div class="iletisim-box-icon ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16" fill="none"> <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#000000"/> <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#000000"/> </svg>
                                    </div>
                                    <div class="iletisim-box-icerik">
                                        <h6 class="d-block text-center p-2 ">@lang('iletisim.muhasebe')</h6>
                                        <span>@lang('iletisim.muhasebe-sorumlusu') </span> <br>
                                        <a class="contact-phone" href="tel: +90 531 557 39 40 ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none"> <path d="M10.0376 5.31617L10.6866 6.4791C11.2723 7.52858 11.0372 8.90532 10.1147 9.8278C10.1147 9.8278 10.1147 9.8278 10.1147 9.8278C10.1146 9.82792 8.99588 10.9468 11.0245 12.9755C13.0525 15.0035 14.1714 13.8861 14.1722 13.8853C14.1722 13.8853 14.1722 13.8853 14.1722 13.8853C15.0947 12.9628 16.4714 12.7277 17.5209 13.3134L18.6838 13.9624C20.2686 14.8468 20.4557 17.0692 19.0628 18.4622C18.2258 19.2992 17.2004 19.9505 16.0669 19.9934C14.1588 20.0658 10.9183 19.5829 7.6677 16.3323C4.41713 13.0817 3.93421 9.84122 4.00655 7.93309C4.04952 6.7996 4.7008 5.77423 5.53781 4.93723C6.93076 3.54428 9.15317 3.73144 10.0376 5.31617Z" fill="#222222"/> </svg>
                                            <span>+90 531 557 39 40 </span>
                                        </a> <br>
                                        <a class="contact-phone" href="mailto:muhasebe@eformaksan.com ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#000000" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span>muhasabe@eformaksan.com</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

							<div class="col-lg-4 col-sm-6">
                                <div class="iletisim-box">
                                    <div class="iletisim-box-icon ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16" fill="none"> <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#000000"/> <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#000000"/> </svg>
                                    </div>
                                    <div class="iletisim-box-icerik">
                                        <h6 class="d-block text-center p-2 ">@lang('iletisim.yonetici')</h6>
                                        <span>@lang('iletisim.yonetici')</span> <br>
                                        <a class="contact-phone" href="tel: +90 532 567 10 60">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none"> <path d="M10.0376 5.31617L10.6866 6.4791C11.2723 7.52858 11.0372 8.90532 10.1147 9.8278C10.1147 9.8278 10.1147 9.8278 10.1147 9.8278C10.1146 9.82792 8.99588 10.9468 11.0245 12.9755C13.0525 15.0035 14.1714 13.8861 14.1722 13.8853C14.1722 13.8853 14.1722 13.8853 14.1722 13.8853C15.0947 12.9628 16.4714 12.7277 17.5209 13.3134L18.6838 13.9624C20.2686 14.8468 20.4557 17.0692 19.0628 18.4622C18.2258 19.2992 17.2004 19.9505 16.0669 19.9934C14.1588 20.0658 10.9183 19.5829 7.6677 16.3323C4.41713 13.0817 3.93421 9.84122 4.00655 7.93309C4.04952 6.7996 4.7008 5.77423 5.53781 4.93723C6.93076 3.54428 9.15317 3.73144 10.0376 5.31617Z" fill="#222222"/> </svg>
                                            <span>+90 532 567 10 60</span>
                                        </a> <br>
                                        <a class="contact-phone" href="mailto:info@eformaksan.com ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#000000" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span>sales.management@eformaksan.com</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6 m-b-15">
                                <div class="iletisim-box">
                                    <div class="iletisim-box-icon ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 16 16" fill="none"> <path d="M8 7C9.65685 7 11 5.65685 11 4C11 2.34315 9.65685 1 8 1C6.34315 1 5 2.34315 5 4C5 5.65685 6.34315 7 8 7Z" fill="#000000"/> <path d="M14 12C14 10.3431 12.6569 9 11 9H5C3.34315 9 2 10.3431 2 12V15H14V12Z" fill="#000000"/> </svg>
                                    </div>
                                    <div class="iletisim-box-icerik">
                                        <h6 class="d-block text-center p-2 ">@lang('iletisim.bilgi')</h6>
                                        <span>@lang('iletisim.bilgi-aciklama')</span> <br>
                                        <a class="contact-phone" href="tel: +90 533 033 81 39 ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none"> <path d="M10.0376 5.31617L10.6866 6.4791C11.2723 7.52858 11.0372 8.90532 10.1147 9.8278C10.1147 9.8278 10.1147 9.8278 10.1147 9.8278C10.1146 9.82792 8.99588 10.9468 11.0245 12.9755C13.0525 15.0035 14.1714 13.8861 14.1722 13.8853C14.1722 13.8853 14.1722 13.8853 14.1722 13.8853C15.0947 12.9628 16.4714 12.7277 17.5209 13.3134L18.6838 13.9624C20.2686 14.8468 20.4557 17.0692 19.0628 18.4622C18.2258 19.2992 17.2004 19.9505 16.0669 19.9934C14.1588 20.0658 10.9183 19.5829 7.6677 16.3323C4.41713 13.0817 3.93421 9.84122 4.00655 7.93309C4.04952 6.7996 4.7008 5.77423 5.53781 4.93723C6.93076 3.54428 9.15317 3.73144 10.0376 5.31617Z" fill="#222222"/> </svg>
                                            <span>+90 533 033 81 39</span>
                                        </a> <br>
                                        <a class="contact-phone" href="mailto:info@eformaksan.com ">
											<svg xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="#000000" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span>info@eformaksan.com</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

		<section class="p-t-20">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<div class="row">
							<div class="col-md-12">
								<div class="bo8 bo-rad-10 of-hidden">
									<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12608.230450696554!2d29.0946986!3d37.8121195!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x5964a66857e1e011!2sEfor%20Kuruyemi%C5%9F%20Makina%20%C4%B0malat!5e0!3m2!1str!2str!4v1609526283832!5m2!1str!2str"
										width="1300" height="400" frameborder="0" style="border:0;" allowfullscreen=""
										aria-hidden="false" tabindex="0">
									</iframe>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		
    </section>



@endsection

@push('styles')

@endpush
@push('scripts')

<script src="{{ asset('frontend/build/js/intlTelInput.min.js') }}"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js'></script>
<script src="{{ asset('frontend/js/telscript.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.querySelector('#contactForm'); // Formunuzun ID'sini buraya girin
    
      if (form) {
        form.addEventListener('submit', function() {
          gtag('event', 'form_gonderimi', {
            'event_category': 'iletisim_formu',
            'event_label': 'Eformaksan İletişim Formu',
            'value': 1
          });
        });
      }
    });
</script>

<script>
    $('#contactForm').submit(function(e){
	e.preventDefault();

	$("#btn-submit").prepend('<i class="fa fa-spinner fa-spin"></i>');
	$("#btn-submit").attr("disabled", 'disabled');

	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});

	let url = $(this).attr('action');
	
	$.ajax({
		url: url,
		type: 'POST',
		data: {
			'_token': $("#token").val(),
			ad_soyad: $("#ad_soyad").val(),
			e_posta: $("#e_posta").val(),
			telefon: $("#telefon").val(),
			telefon2: $("#telefon2").val(),
			message: $("#message").val()
		},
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
			swal.fire(response.title, response.msg, 'error');                  
		}
	});
});
</script>
@endpush