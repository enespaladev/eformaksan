@extends('frontend.layouts.master')

@section('meta')
    @if(App::getLocale() == "tr")
        @foreach ($seo as $data)
        <title>{{$data->urunler_title}}</title>			
            <meta name="title" content="{{$data->urunler_title}}">
            <meta name="description" content="{{$data->urunler_description}}">
            {{-- Sosyal Medya --}}
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="{{route('urunler')}}">
            <meta property="og:title" content="{{$data->urunler_title}}">
            <meta property="og:description" content="{{$data->urunler_description}}">
            <meta property="og:site_name" content="{{$data->urunler_title}}">
            <link rel="canonical" href="{{route('urunler')}}"/>
        @endforeach
    @elseif(App::getLocale() == "en")
        @foreach ($seo_en as $data_en)
        <title>{{$data_en->urunler_title_en}}</title>
            <meta name="title" content="{{$data_en->urunler_title_en}}">
            <meta name="description" content="{{$data_en->urunler_description_en}}">
            {{-- Sosyal Medya --}}
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="{{route('product-lists')}}">
            <meta property="og:title" content="{{$data_en->urunler_title_en}}">
            <meta property="og:description" content="{{$data_en->urunler_description_en}}">
            <link rel="canonical" href="{{route('product-lists')}}"/>
        @endforeach	
    @elseif(App::getLocale() == "ru")
        @foreach ($seo_ru as $data_ru)
        <title>{{$data_ru->urunler_title_ru}}</title>
            <meta name="title" content="{{$data_ru->urunler_title_ru}}">
            <meta name="description" content="{{$data_ru->urunler_description_ru}}">
            {{-- Sosyal Medya --}}
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="{{route('product-lists-ru')}}">
            <meta property="og:title" content="{{$data_ru->urunler_title_ru}}">
            <meta property="og:description" content="{{$data_ru->urunler_description_ru}}">
            <link rel="canonical" href="{{route('product-lists-ru')}}"/>
        @endforeach	
    @elseif(App::getLocale() == "ar")
        @foreach ($seo_ar as $data_ar)
        <title>{{$data_ar->urunler_title_ar}}</title>
            <meta name="title" content="{{$data_ar->urunler_title_ar}}">
            <meta name="description" content="{{$data_ar->urunler_description_ar}}">
            {{-- Sosyal Medya --}}
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="{{route('product-lists-ar')}}">
            <meta property="og:title" content="{{$data_ar->urunler_title_ar}}">
            <meta property="og:description" content="{{$data_ar->urunler_description_ar}}">
            <link rel="canonical" href="{{route('product-lists-ar')}}"/>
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
		<link rel="alternate" hreflang="x-default" href="{{route('product-lists')}}" />
			<link rel="alternate" hreflang="tr" href="{{route('urunler')}}" />
			<link rel="alternate" hreflang="ru" href="{{route('product-lists-ru')}}" />
			<link rel="alternate" hreflang="ar" href="{{route('product-lists-ar')}}" />
@endsection

@section('css')
<link rel="stylesheet" href="{{asset('frontend/css/destek.css')}}">
@endsection 

@section('main-content')

    <!--=========== İÇERİK ALANI BAŞLANGIÇ ==========-->

    <div class="container">
        <div class="row">
            <div class="section-gallery p-t-118 p-b-100">
                <div class="wrap-gallery isotope-grid flex-w p-l-25 p-r-25"> 
                    @php
                        $menu=App\Models\Category::getAllParentWithChild();
                    @endphp

                    @if($menu)
                        @foreach($menu as $cat_info)
                            @if(App::getLocale()=="tr")
                                <a href="{{route('urun-kategori',$cat_info->slug_tr)}}">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    @php
                                        $photo=explode(',',$cat_info->photo);
                                    @endphp
                                        <img src="{{$photo[0]}}" alt="{{$cat_info->title_tr}}" title="{{$cat_info->title_tr}}">     
                                        <div class="size35 t-center p-t-15 ">
                                            <h1 class="txt34">
                                                {{$cat_info->title_tr}}
                                            </h1>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($cat_info->summary_tr) !!}
                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            @elseif(App::getLocale()=="en")
                                <a href="{{route('product-cat',$cat_info->slug_en)}}">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    @php
                                        $photo=explode(',',$cat_info->photo_en);
                                    @endphp
                                        <img src="{{$photo[0]}}" alt="{{$cat_info->title_en}}" title="{{$cat_info->title_en}}">     
                                        <div class="size35 t-center p-t-15 ">
                                            <h1 class="txt34">
                                                {{$cat_info->title_en}}
                                            </h1>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($cat_info->summary_en) !!}
                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            @elseif(App::getLocale()=="ru")
                                <a href="{{route('product-cat-ru',$cat_info->slug_ru)}}">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    @php
                                        $photo=explode(',',$cat_info->photo_ru);
                                    @endphp
                                        <img src="{{$photo[0]}}" alt="{{$cat_info->title_ru}}" title="{{$cat_info->title_ru}}">     
                                        <div class="size35 t-center p-t-15 ">
                                            <span class="txt34">
                                                {{$cat_info->title_ru}}
                                            </span>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($cat_info->summary_ru) !!}
                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            @elseif(App::getLocale()=="ar")
                            {{-- {{dd($cat_info)}} --}}
                                <a href="{{route('product-cat-ar',$cat_info->slug_ar)}}">
                                    <div class="item-gallery isotope-item bo-rad-10 hov-img-zoom">
                                    @php
                                        $photo=explode(',',$cat_info->photo_ar);
                                    @endphp
                                        <img src="{{$photo[0]}}" alt="{{$cat_info->title_ar}}" title="{{$cat_info->title_ar}}">     
                                        <div class="size35 t-center p-t-15 ">
                                            <span class="txt34">
                                                {{$cat_info->title_ar}}
                                            </span>           
                                            <p class="txt16 p-t-12 p-b-12 p-r-12 p-l-12">
                                            {!! html_entity_decode($cat_info->summary_ar) !!}
                                            </p>                    
                                        </div>
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    @endif                          
                </div>
            </div>
            
        </div>
    </div>
    <!--=========== İÇERİK ALANI SON ==================-->
@endsection

@push('scripts')
    <script type="text/javascript" src="{{asset('public/frontend/vendor/isotope/isotope.pkgd.min.js')}}"></script>
@endpush