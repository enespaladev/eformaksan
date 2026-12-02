@extends('frontend.layouts.master')

@section('meta')
    @if(App::getLocale() == "tr")
        <title>{{$product->seo_title_tr}}</title>			
        <meta name="title" content="{{$product->seo_title_tr}}">
        <meta name="description" content="{{$product->seo_desc_tr}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{url('tr/urun-kategori', $product->slug_tr)}}">
        <meta property="og:title" content="{{$product->seo_title_tr}}">
        <meta property="og:description" content="{{$product->seo_desc_tr}}">
    @elseif(App::getLocale() == "en")
        <title>{{$product->seo_title_en}}</title>			
        <meta name="title" content="{{$product->seo_title_en}}">
        <meta name="description" content="{{$product->seo_desc_en}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{url('en/product-cat', $product->slug_en)}}">
        <meta property="og:title" content="{{$product->seo_title_en}}">
        <meta property="og:description" content="{{$product->seo_desc_en}}">
    @elseif(App::getLocale() == "ru")
        <title>{{$product->seo_title_ru}}</title>			
        <meta name="title" content="{{$product->seo_title_ru}}">
        <meta name="description" content="{{$product->seo_desc_ru}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{url('ru/product-cat-ru', $product->slug_ru)}}">
        <meta property="og:title" content="{{$product->seo_title_ru}}">
        <meta property="og:description" content="{{$product->seo_desc_ru}}">
    @elseif(App::getLocale() == "ar")
        <title>{{$product->seo_title_ar}}</title>			
        <meta name="title" content="{{$product->seo_title_ar}}">
        <meta name="description" content="{{$product->seo_desc_ar}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{url('ar/product-cat-ar', $product->slug_ar)}}">
        <meta property="og:title" content="{{$product->seo_title_ar}}">
        <meta property="og:description" content="{{$product->seo_desc_ar}}">
    @endif	
        <meta name="content-language" content="{{App::getLocale()}}"/>
		<meta name="robots" content="all,index,follow" />
        <meta name="googlebot" content="all,index,follow" />
        <meta name="msnbot" content="all,index,follow" />
        <meta name="Slurp" content="all,index,follow" />
		<meta name="google-site-verification" content="">
		<meta name="author" content="Efor Makina">
		<meta name='copyright' content='©2022 @lang('anasayfa.copyright')' />
        @if(App::getLocale()=="en")
		<link rel="canonical" href="{{route('product-cat', $url_slug)}}"/>
		<link rel="hreflang" hreflang="tr" href="{{url('tr/urun-kategori', $product->slug_tr)}}"/>
		<link rel="hreflang" hreflang="ru" href="{{url('ru/product-cat-ru', $product->slug_ru)}}"/>
		<link rel="hreflang" hreflang="ar" href="{{url('ar/product-cat-ar', $product->slug_ar)}}"/>
        @elseif(App::getLocale()=="tr")
		<link rel="canonical" href="{{route('urun-kategori', $url_slug)}}"/>
        <link rel="hreflang" hreflang="en" href="{{url('en/product-cat', $product->slug_en)}}"/>
		<link rel="hreflang" hreflang="ru" href="{{url('ru/product-cat-ru', $product->slug_ru)}}"/>
		<link rel="hreflang" hreflang="ar" href="{{url('ar/product-cat-ar', $product->slug_ar)}}"/>
        @elseif(App::getLocale()=="ru")
		<link rel="canonical" href="{{route('product-cat-ru', $url_slug)}}"/>
        <link rel="hreflang" hreflang="en" href="{{url('en/product-cat', $product->slug_en)}}"/>
		<link rel="hreflang" hreflang="tr" href="{{url('tr/urun-kategori', $product->slug_tr)}}"/>
		<link rel="hreflang" hreflang="ar" href="{{url('ar/product-cat-ar', $product->slug_ar)}}"/>
        @elseif(App::getLocale()=="ar")
		<link rel="canonical" href="{{route('product-cat-ar', $url_slug)}}"/>
        <link rel="hreflang" hreflang="en" href="{{url('en/product-cat', $product->slug_en)}}"/>
		<link rel="hreflang" hreflang="ru" href="{{url('ru/product-cat-ru', $product->slug_ru)}}"/>
		<link rel="hreflang" hreflang="ar" href="{{url('tr/urun-kategori', $product->slug_tr)}}"/>
        @endif
@endsection

@section('css')
<link rel="stylesheet" href="{{asset('frontend/css/destek.css')}}">
@endsection 

@section('main-content')
  
    <div class="row">
        <div class="section-gallery p-t-118 p-b-100">
            <div class="wrap-gallery isotope-grid flex-w p-l-25 p-r-25">
                @if (count($products) > 0)
                    @foreach ($products as $product)
                        @if (App::getLocale() == 'tr')
                            <a href="{{ route('urundetay', $product->slug) }}">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom {{ $product->cat_info->slug_tr }} ">
                                @php
                                    $photo = explode(',', $product->photo);
                                @endphp
                                    <img src="{{ $photo[0] }}" alt="{{ $photo[0] }}">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            {!! html_entity_decode($product->summary) !!}
                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($product->title) !!}
                                        </h1>
                                    </div>
                                </div>
                            </a>
                        @elseif(App::getLocale() == 'en')
                            <a href="{{ route('product-detail', $product->slug_en) }}">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom {{ $product->cat_info->slug_en }} ">
                                @php
                                    $photo = explode(',', $product->photo_en);
                                @endphp
                                    <img src="{{ $photo[0] }}" alt="{{ $photo[0] }}">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            {!! html_entity_decode($product->summary_en) !!}
                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($product->title_en) !!}
                                        </h1>
                                    </div>
                                </div>
                            </a>
                        @elseif(App::getLocale() == 'ru')
                            <a href="{{ route('product-detail-ru', $product->slug_ru) }}">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom {{ $product->cat_info->slug_ru }} ">
                                @php
                                    $photo = explode(',', $product->photo_ru);
                                @endphp
                                    <img src="{{ $photo[0] }}" alt="{{ $photo[0] }}">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            {!! html_entity_decode($product->summary_ru) !!}
                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($product->title_ru) !!}
                                        </h1>
                                    </div>
                                </div>
                            </a>
                        @elseif(App::getLocale() == 'ar')
                            <a href="{{ route('product-detail-ar', $product->slug_ar) }}">
                                <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom {{ $product->cat_info->slug_ar }} ">
                                @php
                                    $photo = explode(',', $product->photo_ar);
                                @endphp
                                    <img src="{{ $photo[0] }}" alt="{{ $photo[0] }}">
                                    <div class="t-center p-t-15 p-b-15 ">
                                        <span class="product-cat-title">
                                            {!! html_entity_decode($product->summary_ar) !!}
                                        </span>
                                        <h1 class="product-cat-description p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($product->title_ar) !!}
                                        </h1>
                                    </div>
                                </div>
                            </a>
                        @endif
                    @endforeach
                @else
                    <h4 class="text-warning" style="margin:100px auto;">Bu kategoride ürün bulunamadı.</h4>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{asset('frontend/vendor/isotope/isotope.pkgd.min.js')}}"></script>
@endpush
