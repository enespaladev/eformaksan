@extends('frontend.layouts.master')


@section('meta')
	@if(App::getLocale() == "tr")
	@foreach ($seo as $data)<title>{{$data->anasayfa_title}}</title>			
    	<meta name="title" content="{{$data->anasayfa_title}}">
    	<meta name="description" content="{{$data->anasayfa_description}}">
    	<meta name="keywords" content="{{$data->anasayfa_keywords}}">
    	
    	<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('home')}}">
		<meta property="og:title" content="{{$data->anasayfa_title}}">
		<meta property="og:description" content="{{$data->anasayfa_description}}">
	@endforeach
	@elseif(App::getLocale() == "en")
	@foreach ($seo_en as $data_en)<title>{{$data_en->anasayfa_title_en}}</title>
    	<meta name="title" content="{{$data_en->anasayfa_title_en}}">
    	<meta name="description" content="{{$data_en->anasayfa_description_en}}">
    	<meta name="keywords" content="{{$data_en->anasayfa_keywords_en}}">
    	
    	<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('home')}}">
		<meta property="og:title" content="{{$data_en->anasayfa_title_en}}">
		<meta property="og:description" content="{{$data_en->anasayfa_description_en}}">
	@endforeach	
	@elseif(App::getLocale() == "ru")
	@foreach ($seo_ru as $data_ru)<title>{{$data_ru->anasayfa_title_ru}}</title>
    	<meta name="title" content="{{$data_ru->anasayfa_title_ru}}">
    	<meta name="description" content="{{$data_ru->anasayfa_description_ru}}">
    	<meta name="keywords" content="{{$data_ru->anasayfa_keywords_ru}}">
	@endforeach	
	@elseif(App::getLocale() == "ar")
	@foreach ($seo_ar as $data_ar)<title>{{$data_ar->anasayfa_title_ar}}</title>
    	<meta name="title" content="{{$data_ar->anasayfa_title_ar}}">
    	<meta name="description" content="{{$data_ar->anasayfa_description_ar}}">
    	<meta name="keywords" content="{{$data_ar->anasayfa_keywords_ar}}">
    	
    	<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('home')}}">
		<meta property="og:title" content="{{$data_ar->anasayfa_title_ar}}">
		<meta property="og:description" content="{{$data_ar->anasayfa_description_ar}}">
	@endforeach	
	@endif	
		<meta name="content-language" content="{{App::getLocale()}}"/>
		<meta name="robots" content="all,index,follow" />
        <meta name="googlebot" content="all,index,follow" />
        <meta name="msnbot" content="all,index,follow" />
        <meta name="Slurp" content="all,index,follow" />
		<meta name="author" content="Efor Makina">
		<meta name='copyright' content='©2022 @lang('anasayfa.copyright')' />
		<link rel="canonical" href="https://eformaksan.com/{{App::getLocale()}}"/>
		<link rel="alternate" hreflang="tr" href="https://eformaksan.com/tr" />
		<link rel="alternate" hreflang="en" href="https://eformaksan.com/en" />
		<link rel="alternate" hreflang="ru" href="https://eformaksan.com/ru" />
		<link rel="alternate" hreflang="ar" href="https://eformaksan.com/ar" />
@endsection

@section('css')
	<link rel="stylesheet" type="text/css" href="{{asset('frontend/css/destek.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('frontend/css/urunler.css?newcache04')}}">
	<style>
    .btn-incele {
        background: linear-gradient(-45deg, #833ab4, #fd1d1d, #fcb045);
        font-family: 'Poppins';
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
    
    .btn-incele:hover {
        background-size: 150% 150%;
    }
    
    @keyframes Gradient {
    	0% {
    		background-position: 0% 50%
    	}
    	50% {
    		background-position: 100% 50%
    	}
    	100% {
    		background-position: 0% 50%
    	}
    }
    
    .txt-e-katalog{
        font-family: Poppins;
        font-weight: 700;
        font-size: 35px;
        color: #333;
    }
    .anasayfa-text-urunler {
    font-size: 17px;
    font-weight: 500;
    font-family: SF Pro Display,SF Pro Icons,AOS Icons,Helvetica Neue,Helvetica,Arial,sans-serif;
    line-height: 1.625;
    --tw-text-opacity: 1;
    color: rgba(75,85,99,var(--tw-text-opacity));
}

	</style>
@endsection

@section('scripts')
    <!-- Event snippet for Ödeme başlatma conversion page -->
    <script>
      gtag('event', 'conversion', {'send_to': 'AW-11014005499/cjuaCKCC1oAYEPvF8YMp'});
    </script>
@endsection

@section('main-content')

@if(count($banners)>0)
<section class="section-slide">
	<div class="wrap-slick1">
		<div class="slick1">
		@foreach ($banners as $key=>$banner)
			@if(App::getLocale()=="tr")
			<div class="item-slick1 item1-slick1" style="background-image: url({{$banner->photo}});">
			@elseif(App::getLocale()=="en")
			<div class="item-slick1 item1-slick1" style="background-image: url({{$banner->photo_en}});">
			@elseif(App::getLocale()=="ru")
			<div class="item-slick1 item1-slick1" style="background-image: url({{$banner->photo_ru}});">	
			@elseif(App::getLocale()=="ar")
			<div class="item-slick1 item1-slick1" style="background-image: url({{$banner->photo_ar}});">
			@endif	
				<div class="wrap-content-slide1 sizefull flex-col-c-m p-l-15 p-r-15 p-t-150 p-b-170">
					<h2 class="caption2-slide1 tit1 t-left animated visible-false m-b-37" data-appear="fadeInUp">
						@if(App::getLocale()=="tr")
						 	{{$banner->title}}
						@elseif(App::getLocale()=="en")
							{{$banner->title_en}} 
						@elseif(App::getLocale()=="ru")
							{{$banner->title_ru}}
						@elseif(App::getLocale()=="ar")
							{{$banner->title_ar}}
						@endif
					</h2>
					<span class="caption1-slide1 txt1 t-left animated visible-false m-b-15" data-appear="fadeInDown">
						@if(App::getLocale()=="tr")
							{{$banner->description}}
						@elseif(App::getLocale()=="en")
							{{$banner->description}}
						@elseif(App::getLocale()=="ru")
							{{$banner->description}}
						@elseif(App::getLocale()=="ar")
							{{$banner->description}}
						@endif
					</span>
				</div>
			</div>
		@endforeach
		</div>

		<div class="wrap-slick1-dots"></div>
	</div>
</section>
@endif


<!-- ============== Ürünler ==============-->
<section class="" id="products">
    <div class="row align-items-center justify-content-center">
        
        @php
			$settings=DB::table('settings')->get();
		@endphp
        
       @if(App::getLocale()=="tr")
		<div class="col-lg-6 text-center">
			<a href="{{route('urunler')}}">
				<div class="leftHeadContent">
					<h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">@lang('anasayfa.urunler')</h3>
					<h1 class="anasayfa-text-urunler">
						@foreach($settings as $data)
							{{$data->urunler_aciklama}}
						@endforeach	
					</h1>
				</div>
			</a>
		</div>
		@elseif(App::getLocale()=="en")
		<div class="col-lg-6 text-center">
			<a href="{{route('product-lists')}}">
				<div class="leftHeadContent">
					<h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">@lang('anasayfa.urunler')</h3>
					<h1 class="anasayfa-text-urunler">
						@foreach($settings as $data)
							{{$data->urunler_aciklama_en}}
						@endforeach		
					</h1>
				</div>
			</a>
		</div>
		@elseif(App::getLocale()=="ru")
		<div class="col-lg-6 text-center">
			<a href="{{route('product-lists-ru')}}">
				<div class="leftHeadContent">
					<h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">@lang('anasayfa.urunler')</h3>
					<h1 class="anasayfa-text-urunler">
						@foreach($settings as $data)
							{{$data->urunler_aciklama_ru}}
						@endforeach		
					</h1>
				</div>
			</a>
		</div>
		@elseif(App::getLocale()=="ar")
		<div class="col-lg-6 text-center">
			<a href="{{route('product-lists-ar')}}">
				<div class="leftHeadContent">
					<h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">@lang('anasayfa.urunler')</h3>
					<h1 class="anasayfa-text-urunler">
						@foreach($settings as $data)
							{{$data->urunler_aciklama_ar}}
						@endforeach	
					</h1>
				</div>
			</a>
		</div>
		@endif

        <div class="col-12 relative carouselWrapper">

			<div class="container px-0 position-static">
				<div class="owl-carousel px-2 owl-loaded owl-drag">
					<div class="owl-stage-outer">
						<div class="owl-stage" style="transition: all 0.25s ease 0s; width: 15292px; transform: translate3d(-10358px, 0px, 0px);">
                        @php
                            $product_lists=DB::table('categories')->get();
                        @endphp

                        @foreach($product_lists as $products)
                        <div class="owl-item" style="width: 478.267px; margin-right: 15px;">
                            <div class="col-12 items px-0 fadeInUp wow list3" style="visibility: visible; animation-name: fadeInUp;">
                                @if(App::getLocale()=="tr")
                                    <a href="{{route('urun-kategori',$products->slug_tr)}}" class="item">
                                        @php
                                            $photo=explode(',',$products->photo);
                                        @endphp
                                        <span class="img">
    										   <img data-src="{{$photo[0]}}" class="img1 owl-lazy" alt="{{$photo[0]}}">
    										<div class="overlay"></div>
    									</span>
    									<h1 class="title">
    										<i class="fa fa-angle-right"></i>
    										{{$products->title_tr}}
    									</h1>
    								</a>
    							@elseif(App::getLocale()=="en")
    							    <a href="{{route('product-cat',$products->slug_en)}}" class="item">
                                        @php
                                            $photo=explode(',',$products->photo_en);
                                        @endphp
                                        <span class="img">
    										<img data-src="{{$photo[0]}}" class="img1 owl-lazy" alt="{{$photo[0]}}">
    										<div class="overlay"></div>
    									</span>
    									<h1 class="title">
    										<i class="fa fa-angle-right"></i>
    										{{$products->title_en}}
    									</h1>
    								</a>
    							@elseif(App::getLocale()=="ru")
    							    <a href="{{route('product-cat-ru',$products->slug_ru)}}" class="item">
                                        @php
                                            $photo=explode(',',$products->photo_ru);
                                        @endphp
                                        <span class="img">
    										<img data-src="{{$photo[0]}}" class="img1 owl-lazy" alt="{{$photo[0]}}">
    										<div class="overlay"></div>
    									</span>
    									<h1 class="title">
    										<i class="fa fa-angle-right"></i>
    										{{$products->title_ru}}
    									</h1>
    								</a>
    							@elseif(App::getLocale()=="ar")
    							    <a href="{{route('product-cat-ar',$products->slug_ar)}}" class="item">
                                        @php
                                            $photo=explode(',',$products->photo_ar);
                                        @endphp
                                        <span class="img">
    										<img data-src="{{$photo[0]}}" class="img1 owl-lazy" alt="{{$photo[0]}}">
    										<div class="overlay"></div>
    									</span>
    									<h1 class="title">
    										<i class="fa fa-angle-right"></i>
    										{{$products->title_ar}}
    									</h1>
    								</a>
    							@endif
    								
							</div>
						</div>
                        @endforeach
                    </div>
                </div>
                <div class="owl-dots disabled"></div>
            </div>
        </div>
    </div>
    </div>
</section>
<!-- ============== Ürünler Son ==============-->

<!-- ============== Satış Sonrası ==============-->
<section class="pt-5 mb-9" id="service">
		<div class="container">
			<div class="position-absolute z-index--1 end-0 d-none d-lg-block">
				<img src="{{asset('frontend/images/teknik/shape.svg')}}" style="max-width: 200px" alt="service" /></div>
			<div class="mb-7 text-center">
				<h2 class="text-urun">@lang('anasayfa.satis-sonrasi') </h2>
				<h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">@lang('anasayfa.teknik-servis')</h3>
			</div>
			<div class="row">
				<div class="col-lg-3 col-sm-6 mb-6">
					<div class="card service-card shadow-hover rounded-3 text-center align-items-center">
						<div class="card-body p-xxl-5 p-4"> <img src="{{asset('frontend/images/teknik/icon1.webp')}}" width="75" height="75" alt="almond roasting machine" />
							<h4 class="mb-3">@lang('anasayfa.uretim')</h4>
							<p class="mb-0 fw-medium">@lang('anasayfa.uretim-aciklama')
							</p>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6 mb-6">
					<div class="card service-card shadow-hover rounded-3 text-center align-items-center">
						<div class="card-body p-xxl-5 p-4"> <img src="{{asset('frontend/images/teknik/icon2.webp')}}" width="75" height="75" alt="cashew roasting machine" />
							<h4 class="mb-3">@lang('anasayfa.teslimat')</h4>
							<p class="mb-0 fw-medium">@lang('anasayfa.teslimat-aciklama')</p>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6 mb-6">
					<div class="card service-card shadow-hover rounded-3 text-center align-items-center">
						<div class="card-body p-xxl-5 p-4"> <img src="{{asset('frontend/images/teknik/icon3.webp')}}" width="75" height="75" alt="nuts roasting machine" />
							<h4 class="mb-3">@lang('anasayfa.teknik-destek')</h4>
							<p class="mb-0 fw-medium">@lang('anasayfa.td-aciklama')</p>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-sm-6 mb-6">
					<div class="card service-card shadow-hover rounded-3 text-center align-items-center">
						<div class="card-body p-xxl-5 p-4"> <img src="{{asset('frontend/images/teknik/icon4.webp')}}" width="75" height="75" alt="peanut roasting machine" />
							<h4 class="mb-3">@lang('anasayfa.ihtiyac')</h4>
							<p class="mb-0 fw-medium">@lang('anasayfa.ihtiyac-aciklama')</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--============================ Satış Sonrası Alanı Son ============================-->

    <!-- Sertifikalar Başlangıç -->
	<section class="section-certificate bg-white p-t-115 p-b-123">
        <div class="container">
			<div class="row">
                <div class="col-md-12">
					<div class="title-section-ourmenu t-center m-b-22">
						<h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize text-certificate">
							@lang('anasayfa.sertifikalar')
						</h3>
					</div>
				</div>
            
                <div class="col-md-12">
                    <div class="our-clients">
                        <ul>
            			    <li>
                                <a href="{{asset('frontend/images/sertifikalar/belge-büyük/ISO 9001-1.webp')}}" data-lightbox="gallery-footer" aria-label="iso-9001">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/iso-9001-logo.webp')}}" alt="">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/belge/iso-9001-belge.webp')}}" alt="">
            				    </a>
            				</li>
                            <li>
                                <a href="{{asset('frontend/images/sertifikalar/belge-büyük/ISO 10002-1.webp')}}" data-lightbox="gallery-footer" aria-label="iso-10002">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/iso-10002-logo.webp')}}" alt="">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/belge/iso-10002-belge.webp')}}" alt="">
            				    </a>
            				</li>
            				<li>
            				    <a href="{{asset('frontend/images/sertifikalar/belge-büyük/ISO 14001-1.webp')}}" data-lightbox="gallery-footer" aria-label="iso-14001">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/iso-14001-logo.webp')}}" alt="">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/belge/iso-14001-belge.webp')}}" alt="">
            				    </a>
            				</li>
            				<li>
            				    <a href="{{asset('frontend/images/sertifikalar/belge-büyük/ISO 45001-1.webp')}}" data-lightbox="gallery-footer" aria-label="iso-45001">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/iso-45001-logo.webp')}}" alt="">
            						<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/belge/iso-45001-belge.webp')}}" alt="">
            				    </a>
            				</li>
            			</ul>
            		</div>
            	</div>
            	
            	<div class="col-md-12">
            	    <div class="our-clients">
						<ul>
							<li>
							    <a href="{{asset('frontend/images/sertifikalar/logo/ce-logo.webp')}}" data-lightbox="gallery-footer" aria-label="ce">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/ce-logo.webp')}}" alt="">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/ce-logo.webp')}}" alt="">
							    </a>
							</li>
							<li>
						    	<a href="{{asset('public/frontend/images/sertifikalar/logo/etl.webp')}}" data-lightbox="gallery-footer" aria-label="etl">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/etl.webp')}}" alt="">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/etl.webp')}}" alt="">
						    	</a>
							</li>
							<li>
						    	<a href="{{asset('frontend/images/sertifikalar/logo/eac.webp')}}" data-lightbox="gallery-footer" aria-label="eac">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/eac.webp')}}" alt="">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/eac.webp')}}" alt="">
							    </a>
							</li>
							<li>
							    <a href="{{asset('frontend/images/sertifikalar/logo/saso.webp')}}" data-lightbox="gallery-footer" aria-label="saso">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/saso.webp')}}" alt="">
									<img class="lazy" data-original="{{asset('frontend/images/sertifikalar/logo/saso.webp')}}" alt="">
							    </a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Sertifikalar Son -->

     <!-- Blog -->
	<section class="section-blog bg-white p-t-115 p-b-123">
		<div class="container">
			<div class="title-section-ourmenu t-center m-b-22">
				<h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">
					@lang('anasayfa.blog-baslik')
				</h3>
				<span class="tit2 t-center">
					@lang('anasayfa.blog-aciklama')
				</span>
			</div>

			<div class="row">
                @if($posts)
                @foreach($posts as $post)
				<div class="col-md-4 p-t-30">
					<!-- Block1 -->
					<div class="blo1">
						<div class="wrap-pic-blo1 bo-rad-10 hov-img-zoom pos-relative">
						@if(App::getLocale()=="tr")
							<a href="{{route('blog.detay',$post->slug_tr)}}"><img class="lazy" data-original="{{$post->photo}}" alt="{{$post->photo}}" width="500" height="250"></a>
						@elseif(App::getLocale() == "en")
							<a href="{{route('blog.detail',$post->slug_en)}}"><img class="lazy" data-original="{{$post->photo}}" alt="{{$post->photo}}" width="500" height="250"></a>
						@elseif(App::getLocale() == "ru")
							<a href="{{route('blog.detail-ru',$post->slug_ru)}}"><img class="lazy" data-original="{{$post->photo}}" alt="{{$post->photo}}" width="500" height="250"></a>
						@elseif(App::getLocale() == "ar")
							<a href="{{route('blog.detail-ar',$post->slug_ar)}}"><img class="lazy" data-original="{{$post->photo}}" alt="{{$post->photo}}" width="500" height="250"></a>
						@endif
							<div class="time-blog">
								{{$post->created_at->format('d/m/Y')}}
							</div>
						</div>
						
						<div class="wrap-text-blo1 p-t-35">
							@if(App::getLocale()=="en")
								<a href="{{route('blog.detail',$post->slug_en)}}" aria-label="@lang('anasayfa.devamini-oku')">
									<h4 class="txt5 color0-hov trans-0-4 m-b-13">{{$post->title_en}}</h4>
								</a>

								<p class="m-b-20">{!! html_entity_decode($post->quote_en) !!}</p>

								<a href="{{route('blog.detail', $post->slug_en)}}" class="txt4" aria-label="@lang('anasayfa.devamini-oku')">
									<button class="btn3 flex-c-m size6 txt11 trans-0-4" aria-label="@lang('anasayfa.devamini-oku')">Read More - {{$post->title_en}}</button>
								</a>
							@elseif(App::getLocale() == "tr")
								<a href="{{route('blog.detay',$post->slug_tr)}}" aria-label="Read More">
									<h4 class="txt5 color0-hov trans-0-4 m-b-13">{{$post->title_tr}}</h4>
								</a>

								<p class="m-b-20">{!! html_entity_decode($post->quote_tr) !!}</p>
								
								<a href="{{route('blog.detay', $post->slug_tr)}}" class="txt4" aria-label="Read More">
									<button class="btn3 flex-c-m size13 txt11 trans-0-4" aria-label="Read More">@lang('anasayfa.devamini-oku')</button>
								</a>
							@elseif(App::getLocale() == "ru")
								<a href="{{route('blog.detail-ru',$post->slug_ru)}}" aria-label="@lang('anasayfa.devamini-oku')">
									<h4 class="txt5 color0-hov trans-0-4 m-b-13">{{$post->title_ru}}</h4>
								</a>

								<p class="m-b-20">{!! html_entity_decode($post->quote_ru) !!}</p>
								<a href="{{route('blog.detail-ru', $post->slug_ru)}}" class="txt4" aria-label="@lang('anasayfa.devamini-oku')">
									<button class="btn3 flex-c-m size13 txt11 trans-0-4" aria-label="@lang('anasayfa.devamini-oku')">@lang('anasayfa.devamini-oku')</button>
								</a>
							@elseif(App::getLocale() == "ar")
								<a href="{{route('blog.detail-ar',$post->slug_ar)}}" aria-label="@lang('anasayfa.devamini-oku')">
									<h4 class="txt5 color0-hov trans-0-4 m-b-13">{{$post->title_ar}}</h4>
								</a>
								<p class="m-b-20">{!! html_entity_decode($post->quote_ar) !!}</p>
								<a href="{{route('blog.detail-ar', $post->slug_ar)}}" class="txt4" aria-label="@lang('anasayfa.devamini-oku')">
									<button class="btn3 flex-c-m size13 txt11 trans-0-4" aria-label="@lang('anasayfa.devamini-oku')">@lang('anasayfa.devamini-oku')</button>
								</a>
							@endif
						</div>
					</div>
				</div>
                @endforeach
                @endif

			</div>
		</div>
	</section>
    <!-- Blog Son -->
    
	{{-- E-Katalog Başlangıç --}}
	<!-- <div class="section-signup bg1-pattern p-t-85 p-b-85">
		<div class="flex-c-m flex-w flex-col-c-m-lg p-l-5 p-r-5">
			<span class="txt-e-katalog m-10">
				@if(App::getLocale()=="tr") 
					E-Katalog
				@elseif(App::getLocale()=="en")
					E-Catalog
				@elseif(App::getLocale()=="ru")
					электронный каталог
				@elseif(App::getLocale()=="ar")
				الكتالوج الإلكتروني	
				@endif	
			</span>

			<a href="https://e-katalog.nutsroastermachine.com">
				<button class="btn-incele size18 txt11 m-10">
					@if(App::getLocale()=="tr")
						İncele
					@elseif(App::getLocale()=="en")
						View
					@elseif(App::getLocale()=="ru")
						обзор
					@elseif(App::getLocale()=="ar")
					مراجعة		
					@endif
				</button>
			</a>
		</div>
	</div> -->
	{{-- E-Katalog Son --}}
	

@endsection

@push('styles')
    img{
        background-color: grey;
    }
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js" integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    $(document).ready(function(){
        $('img').lazyload();
    });
</script>

<!--===============================================================================================-->
<script>
	var owl = $('.owl-carousel');
	// Go to the next item

	$(document).ready(function(){
		setTimeout(() => {
			$(".ms-sl-selected").addClass("started");
		}, 1500);

		owl.owlCarousel({
			nav: true,
			navText: ['<i class="fa fa-chevron-left"></i>','<i class="fa fa-chevron-right"></i>'],
			navContainer : ".carouselWrapper",
			dots: false,
			loop: true,
			autoplay: true,
			autoplayTimeout:3500,
			lazyLoad:true,
			margin:15,
			center:true,
			responsiveClass:true,
			responsive:{
				0:{items:1},
				767:{items:2},
				992:{items:3}
			}
		});
	});
</script>
<!--===============================================================================================-->

<script>
    function changeLanguage(lang){
        window.location='{{url("change-language")}}/'+lang;
    }
</script>
<!--===============================================================================================-->
<script type="text/javascript" src="{{asset('frontend/vendor/slick/slick.min.js')}}"></script>
<script type="text/javascript" src="{{asset('frontend/js/slick-custom.js?v=0.0.3')}}" defer></script>
<script type="text/javascript" src="{{asset('frontend/js/owl.carousel.min.js?v=0.0.1')}}" defer=""></script>
<script type="text/javascript" src="{{asset('frontend/vendor/lightbox2/js/lightbox.min.js?v=0.0.1')}}" defer=""></script>
<!--=======================================================================-->

@endpush
