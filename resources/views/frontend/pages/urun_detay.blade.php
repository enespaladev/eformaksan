@extends('frontend.layouts.master')

@section('meta')
    @if(App::getLocale() == "tr")
        <title>{{$urun_detay->title}}</title>			
        <meta name="title" content="{{$urun_detay->title}}">
        <meta name="description" content="{{$urun_detay->short_description}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{route('urundetay',$urun_detay->slug)}}">
        <meta property="og:title" content="{{$urun_detay->title}}">
        <meta property="og:description" content="{{$urun_detay->short_description}}">
    @elseif(App::getLocale() == "en")
        <title>{{$urun_detay->title_en}}</title>
            <meta name="title" content="{{$urun_detay->title_en}}">
            <meta name="description" content="{{$urun_detay->short_description_en}}">
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="{{route('product-detail',$urun_detay->slug_en)}}">
            <meta property="og:title" content="{{$urun_detay->title_en}}">
            <meta property="og:description" content="{{$urun_detay->short_description_en}}">
    @elseif(App::getLocale() == "ru")
        <title>{{$urun_detay->title_ru}}</title>
            <meta name="title" content="{{$urun_detay->title_ru}}">
            <meta name="description" content="{{$urun_detay->short_description_ru}}">
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="{{route('product-detail-ru',$urun_detay->slug_ru)}}">
            <meta property="og:title" content="{{$urun_detay->title_ru}}">
            <meta property="og:description" content="{{$urun_detay->short_description_ru}}">
    @elseif(App::getLocale() == "ar")
        <title>{{$urun_detay->title_ar}}</title>
            <meta name="title" content="{{$urun_detay->title_ar}}">
            <meta name="description" content="{{$urun_detay->short_description_ar}}">
            <meta property="fb:app_id" content="381881550781665">
            <meta property="og:url" content="{{route('product-detail-ar',$urun_detay->slug_ar)}}">
            <meta property="og:title" content="{{$urun_detay->title_ar}}">
            <meta property="og:description" content="{{$urun_detay->short_description_ar}}">
    @endif	
    
    <meta name="content-language" content="{{App::getLocale()}}"/>
    <meta name="robots" content="all,index,follow" />
    <meta name="googlebot" content="all,index,follow" />
    <meta name="msnbot" content="all,index,follow" />
    <meta name="slurp" content="all,index,follow" />
    <meta name="google-site-verification" content="">
    <meta name="author" content="Efor Makina">
    <meta name='copyright' content='©2022 @lang('anasayfa.copyright')' />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    
    @if(App::getLocale()=="en")
    <link rel="canonical" href="{{route('product-detail',$urun_detay->slug_en)}}"/>
    @elseif(App::getLocale()=="tr")
    <link rel="canonical" href="{{route('urundetay',$urun_detay->slug)}}"/>
    @elseif(App::getLocale()=="ru")
    <link rel="canonical" href="{{route('product-detail-ru',$urun_detay->slug_ru)}}"/>
    @elseif(App::getLocale()=="ar")
    <link rel="canonical" href="{{route('product-detail-ar',$urun_detay->slug_ar)}}"/>
    @endif
    <link rel="alternate" hreflang="en" href="{{route('product-detail',$urun_detay->slug_en)}}" />
    <link rel="alternate" hreflang="tr" href="{{route('urundetay',$urun_detay->slug)}}" />
    <link rel="alternate" hreflang="ru" href="{{route('product-detail-ru',$urun_detay->slug_ru)}}" />
    <link rel="alternate" hreflang="ar" href="{{route('product-detail-ar',$urun_detay->slug_ar)}}" />
@endsection

@section('css')
    <style>
        .popup{
            width: 400px !important;
        }
        
        .popup.active{
            z-index: 1000 !important;
        }
        
        .popup .close-btn{
            right: 15px;
            width: 25px;
            height: 25px;
            line-height: 25px;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            background: #222;
            color: #f5f5f5;
        }
        
        .overlay-sidebar{
            z-index: 999 !important;
        }
        
        .show-overlay-sidebar{
            background-color: rgba(0,0,0,.32);
        }
        
        .iti{
            width: 100%;
            height: 100%;
        }
        
        #lazy-load-poster {
            position: relative;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        #lazy-load-poster img {
            height: 100%;
            width: 400px;
        }
        
        #button-load {
            background-color: #000;
            color: white;
            cursor: pointer;
            border-radius: 6px;
            display: inline-block;
            padding: 8px 12px 8px 12px;
            font-weight: 500;
            box-shadow: 0 0 8px rgba(0,0,0,.2), 0 0 4px rgba(0,0,0,.25);
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate3d(-50%, -50%, 0);
            z-index: 100;
        }
        
        #whatsapp-btn{
            z-index: 999;
        }
    </style>

    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/vendor/owlcarousel/assets/owl.carousel.min.css') }}">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.0/css/intlTelInput.css'>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
@endsection


@section('main-content')
    <!-- Sayfa Başlığı -->
    <section class="bg-title-page-urunler flex-c-m  p-b-80 p-l-15 p-r-15">
        
    </section>

    <!--=========== İÇERİK ALANI BAŞLANGIÇ ==========-->
    <div class="container-fluid py-5">
        <div class="row">
            <div class="urun-detay-sayfasi-sol">

                <!-- Resim Slider'ı -->
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner model-box">
                        @php
                            $photo = explode(',', $urun_detay->photo);
                            $photo_en = explode(',', $urun_detay->photo_en);
                            $photo_ru = explode(',', $urun_detay->photo_ru);
                            $photo_ar = explode(',', $urun_detay->photo_ar);
                        @endphp
                        <div class="carousel-item active">
                            @if(App::getLocale()=="tr")
                                <img class="w-100 h-100" src="{{ $photo[0] }}" alt="{{ $photo[0] }}">
                            @elseif(App::getLocale()=="en")
                                <img class="w-100 h-100" src="{{ $photo_en[0] }}" alt="{{ $photo_en[0] }}">
                            @elseif(App::getLocale()=="ru")
                                <img class="w-100 h-100" src="{{ $photo_ru[0] }}" alt="{{ $photo_ru[0] }}">
                            @elseif(App::getLocale()=="ar")
                                <img class="w-100 h-100" src="{{ $photo_ar[0] }}" alt="{{ $photo_ar[0] }}">
                            @endif
                        </div>
                        @if(App::getLocale()=="tr")
                            @foreach ($photo as $data)
                                <div class="carousel-item">
                                    <img class="w-100 h-100" src="{{ $data }}" alt="{{ $data }}">
                                </div>
                            @endforeach
                        @elseif(App::getLocale()=="en")
                            @foreach ($photo_en as $data)
                                <div class="carousel-item">
                                    <img class="w-100 h-100" src="{{ $data }}" alt="{{ $data }}">
                                </div>
                            @endforeach
                        @elseif(App::getLocale()=="ru")
                            @foreach ($photo_ru as $data)
                                <div class="carousel-item">
                                    <img class="w-100 h-100" src="{{ $data }}" alt="{{ $data }}">
                                </div>
                            @endforeach
                        @elseif(App::getLocale()=="ar")
                            @foreach ($photo_ar as $data)
                                <div class="carousel-item">
                                    <img class="w-100 h-100" src="{{ $data }}" alt="{{ $data }}">
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                        <i class="fa fa-2x fa-angle-left text-dark"></i>
                    </a>
                    <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                        <i class="fa fa-2x fa-angle-right text-dark"></i>
                    </a>
                </div>
                <!-- /Resim Slider'ı Son -->

                <br>

                
                
                <div class="urun_detay_model_container" >
                    <model-viewer id="lazy-load" src="{{ $urun_detay->model_link}}" touch-action="pan-y" reveal="manual" alt="{{$urun_detay->title_en}}" camera-controls auto-rotate shadow-intensity="1" width="250px" height="250px">
                        <div id="lazy-load-poster" slot="poster">
                            <img class="lazy" src="{{ $photo[0] }}" alt="{{$urun_detay->title_en}}">
                        </div>
                        <div id="button-load" slot="poster">
                            <i class="fa fa-eye"></i>
                            View 3D Model
                        </div>
                    </model-viewer>
                </div>

                <br>

                <!-- Video Alanı -->
                <div class="video-alani">
                    <iframe src="{{ $urun_detay->video_link }}"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>  
                </div>
                <!-- /Video Alanı Son -->
            </div>

            <div class="col-lg-7 pb-5">
                <div class="carousel slide">
                    <div class="urun-aciklama-box">
                        @if (App::getLocale() == 'tr')
                            <h1 class="tit-urun-baslik t-center">{{ $urun_detay->title }}</h1>
                            <p class="txt-urun-kodu t-center">{!! html_entity_decode($urun_detay->summary) !!}</p>
                            <br>
                            <div class="urun-aciklama">
                                <p class="txt25 m-l-14 m-r-15">
                                    {{ $urun_detay->description }}
                                </p>
                            </div>
                        @elseif (App::getLocale() == 'en')
                            <h1 class="tit-urun-baslik t-center">{{ $urun_detay->title_en }}</h1>
                            <p class="txt-urun-kodu t-center">{!! html_entity_decode($urun_detay->summary_en) !!}</p>
                            <br>
                            <div class="urun-aciklama">
                                <p class="txt25 m-l-15 m-r-15">
                                    {{ $urun_detay->description_en }}
                                </p>
                            </div>
                        @elseif (App::getLocale() == 'ru')
                            <h1 class="tit-urun-baslik t-center">{{ $urun_detay->title_ru }}</h1>
                            <p class="txt-urun-kodu t-center">{!! html_entity_decode($urun_detay->summary_ru) !!}</p>
                            <br>
                            <div class="urun-aciklama">
                                <p class="txt25 m-l-15 m-r-15">
                                   {{ $urun_detay->description_ru }}
                                </p>
                            </div>
                        @elseif (App::getLocale() == 'ar')
                            <h1 class="tit-urun-baslik t-center">{{ $urun_detay->title_ar }}</h1>
                            <p class="txt-urun-kodu t-center">{!! html_entity_decode($urun_detay->summary_ar) !!}</p>
                            <br>
                            <div class="urun-aciklama">
                                <p class="txt25 m-l-15 m-r-15">
                                   {!! html_entity_decode($urun_detay->description_ar) !!}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="urun-detay-content">
                    <div class="urun-detay-content-ozellik-kutu">
                        <h6 class="txt34">{{ __('urun.boyutlar') }}</h6>
                        <div class="row">
                            <div class="urun-detay-ozellik">
                                <div class="urun-detay-ozellik-kutu">
                                    <div class="urun-detay-ozellik-kutu-sol">
                                        <div class="urun-detay-ozellik-kutu-ikon">
                                            <svg class="urun-ozellik-uzunluk" width="50px" height="50px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 3V21M12 3L16 7M12 3L8 7M12 21L8 17M12 21L16 17" stroke="#ef8912" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="urun-detay-ozellik-kutu-sag">
                                        <div class="urun-detay-ozellik-kutu_baslik">
                                            <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.uzunluk') }}</h6>
                                        </div>
                                        <div class="urun-detay-ozellik-kutu-yazi">
                                            <h6 class="urun-detay-ozellik-kutu-yazi">
                                                @if(($urun_detay->length) == 'Opsiyonel')
                                                    @if(App::getLocale()=="tr")
                                                        Opsiyonel
                                                    @elseif(App::getLocale()=="en")
                                                        Optional
                                                    @elseif(App::getLocale()=="ru")
                                                        опционально
                                                    @elseif(App::getLocale()=="ar")
                                                        اختياري
                                                    @endif
                                                @else
                                                    {{ $urun_detay->length }} - {{ __('urun.mm') }}
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="urun-detay-ozellik">
                                <div class="urun-detay-ozellik-kutu">
                                    <div class="urun-detay-ozellik-kutu-sol">
                                        <div class="urun-detay-ozellik-kutu-ikon">
                                            <svg width="50px" height="50px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 12H21M3 12L7 8M3 12L7 16M21 12L17 16M21 12L17 8" stroke="#ef8912" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="urun-detay-ozellik-kutu-sag">
                                        <div class="urun-detay-ozellik-kutu-baslik">
                                            <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.genislik') }}</h6>
                                        </div>
                                        <div class="urun-detay-ozellik-kutu_yazi">
                                            <h6 class="urun-detay-ozellik-kutu-yazi">
                                                @if(($urun_detay->width) == 'Opsiyonel')
                                                    @if(App::getLocale()=="tr")
                                                        Opsiyonel
                                                    @elseif(App::getLocale()=="en")
                                                        Optional
                                                    @elseif(App::getLocale()=="ru")
                                                        опционально
                                                    @elseif(App::getLocale()=="ar")
                                                        اختياري
                                                    @endif
                                                @else
                                                    {{ $urun_detay->width }} - {{ __('urun.mm') }}
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="urun-detay-ozellik">
                                <div class="urun-detay-ozellik-kutu">
                                    <div class="urun-detay-ozellik-kutu-sol">
                                        <div class="urun-detay-ozellik-kutu-ikon">
                                            <svg width="50px" height="50px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 3V21M12 3L16 7M12 3L8 7M12 21L8 17M12 21L16 17" stroke="#ef8912" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="urun-detay-ozellik-kutu-sag">
                                        <div class="urun-detay-ozellik-kutu_baslik">
                                            <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.yukseklik') }}</h6>
                                        </div>
                                        <div class="urun-detay-ozellik-kutu_yazi">
                                            <h6 class="urun-detay-ozellik-kutu-yazi">
                                                @if(($urun_detay->height) == 'Opsiyonel')
                                                    @if(App::getLocale()=="tr")
                                                        Opsiyonel
                                                    @elseif(App::getLocale()=="en")
                                                        Optional
                                                    @elseif(App::getLocale()=="ru")
                                                        опционально
                                                    @elseif(App::getLocale()=="ar")
                                                        اختياري
                                                    @endif
                                                @else
                                                    {{ $urun_detay->height }} - {{ __('urun.mm') }}
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="urun-detay-ozellik">
                                <div class="urun-detay-ozellik-kutu">
                                    <div class="urun-detay-ozellik-kutu-sol">
                                        <div class="urun-detay-ozellik-kutu-ikon">
                                           <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" height="50px" width="50px" version="1.1" id="_x32_" viewBox="0 0 512 512" xml:space="preserve">
                                            <style type="text/css">
                                            	.st0{fill:#ef8912;}
                                            </style>
                                            <g>
                                            	<path class="st0" d="M483.338,435.827l-31.204-236.43c-5.141-31.826-32.612-55.217-64.855-55.217h-57.173   c-29.617,0-33.833-14.237-33.833-30.883c0-17.046,4.86-23.169,16.658-24.804c20.899-2.569,37.101-20.361,37.101-41.958v-4.23   C350.033,18.939,331.093,0,307.729,0H204.272c-23.365,0-42.304,18.939-42.304,42.304v4.23c0,21.597,16.201,39.388,37.1,41.958   c11.789,1.635,16.66,7.758,16.66,24.804c0,16.646-4.217,30.883-33.834,30.883h-57.172c-32.244,0-59.714,23.391-64.856,55.217   l-31.203,236.43c-3.071,19.01,2.355,38.411,14.833,53.066C55.973,503.557,74.267,512,93.513,512h324.974   c19.245,0,37.531-8.443,50.018-23.108C480.984,474.238,486.408,454.837,483.338,435.827z"/>
                                            </g>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="urun-detay-ozellik-kutu-sag">
                                        <div class="urun-detay-ozellik-kutu_baslik">
                                            <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.agirlik') }}</h6>
                                        </div>
                                        <div class="urun-detay-ozellik-kutu_yazi">
                                            <h6 class="urun-detay-ozellik-kutu-yazi">
                                                @if(($urun_detay->weight) == 'Opsiyonel')
                                                    @if(App::getLocale()=="tr")
                                                        Opsiyonel
                                                    @elseif(App::getLocale()=="en")
                                                        Optional
                                                    @elseif(App::getLocale()=="ru")
                                                        опционально
                                                    @elseif(App::getLocale()=="ar")
                                                        اختياري
                                                    @endif
                                                @else
                                                    {{ $urun_detay->weight }} - {{ __('urun.kg') }}
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="urun-detay-content-ozellik-kutu">
                            <h6 class="txt34 mb-2">{{ __('urun.elektrik-bilesenleri')}}</h6>
                            <div class="stats-grid">
                                <div class="stat-card voltage">
                                    <div class="stat-value">{{ $urun_detay->elektrik_bilesenleri }} Kw</div>
                                </div>                            
                            </div>
                        </div>

                        <div class="urun-detay-content-ozellik-kutu">
                            <h6 class="txt34">{{ __('urun.enerji-ozellikleri') }}</h6>
                            @if ($urun_detay->enerji)
                                @php
                                    $enerjiTipleri = [
                                        'motorin' => [
                                            'min' => $urun_detay->motorin_min,
                                            'max' => $urun_detay->motorin_max,
                                            'ort' => $urun_detay->motorin_ort,
                                            'birim' => __('urun.lt-h'),
                                            'etiket' => __('urun.motorin'),
                                            'tekDeger' => false
                                        ],
                                        'elektrik' => [
                                            'deger' => $urun_detay->elektrik_max, // Elektrik için tek bir değer kullanıyoruz
                                            'birim' => __('urun.kw'),
                                            'etiket' => __('urun.elektrik'),
                                            'tekDeger' => true
                                        ],
                                        'lpg' => [
                                            'min' => $urun_detay->lpg_min,
                                            'max' => $urun_detay->lpg_max,
                                            'ort' => $urun_detay->lpg_ort,
                                            'birim' => __('urun.nm3-h'),
                                            'etiket' => __('urun.lpg'),
                                            'tekDeger' => false
                                        ],
                                        'dogal-gaz' => [
                                            'min' => $urun_detay->dogal_gaz_min,
                                            'max' => $urun_detay->dogal_gaz_max,
                                            'ort' => $urun_detay->dogal_gaz_ort,
                                            'birim' => __('urun.nm3-h'),
                                            'etiket' => __('urun.dogal-gaz'),
                                            'tekDeger' => false
                                        ]
                                    ];
                                @endphp

                                @foreach(explode(',', $urun_detay->enerji) as $enerji)
                                    @php $tip = trim($enerji); @endphp
                                    @if(isset($enerjiTipleri[$tip]))
                                        <div class="row mt-2">
                                            <!-- Yakıt Tipi -->
                                            <div class="urun-detay-enerji-sol">
                                                <div class="urun-detay-ozellik-kutu">
                                                    <div class="urun-detay-ozellik-kutu-sag">
                                                        <div class="urun-detay-ozellik-kutu_baslik">
                                                            <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.yakit-tipi') }}</h6>
                                                        </div>
                                                        <div class="urun-detay-ozellik-kutu_yazi">
                                                            <h6 class="urun-detay-ozellik-kutu-yazi">{{ $enerjiTipleri[$tip]['etiket'] }}</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @if($enerjiTipleri[$tip]['tekDeger'])
                                                <!-- Elektrik için tek değer -->
                                                <div class="urun-detay-enerji-sag" style="flex: 0 0 50%; max-width: 50%;">
                                                    <div class="urun-detay-ozellik-kutu">
                                                        <div class="urun-detay-ozellik-kutu-sag">
                                                            <div class="urun-detay-ozellik-kutu_baslik">
                                                                <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.rezistans') }}</h6>
                                                            </div>
                                                            <div class="urun-detay-ozellik-kutu_yazi">  
                                                                <h6 class="urun-detay-ozellik-kutu-yazi">{{ $enerjiTipleri[$tip]['deger'] }} {{ $enerjiTipleri[$tip]['birim'] }}</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <!-- Diğer enerji tipleri için min/max/ort -->
                                                <!-- Minimum -->
                                                <div class="urun-detay-enerji-sag">
                                                    <div class="urun-detay-ozellik-kutu">
                                                        <div class="urun-detay-ozellik-kutu-sag">
                                                            <div class="urun-detay-ozellik-kutu_baslik">
                                                                <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.minimum') }}</h6>
                                                            </div>
                                                            <div class="urun-detay-ozellik-kutu_yazi">
                                                                <h6 class="urun-detay-ozellik-kutu-yazi">{{ $enerjiTipleri[$tip]['min'] }} {{ $enerjiTipleri[$tip]['birim'] }}</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Maksimum -->
                                                <div class="urun-detay-enerji-sag">
                                                    <div class="urun-detay-ozellik-kutu">
                                                        <div class="urun-detay-ozellik-kutu-sag">
                                                            <div class="urun-detay-ozellik-kutu_baslik">
                                                                <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.maximum') }}</h6>
                                                            </div>
                                                            <div class="urun-detay-ozellik-kutu_yazi">
                                                                <h6 class="urun-detay-ozellik-kutu-yazi">{{ $enerjiTipleri[$tip]['max'] }} {{ $enerjiTipleri[$tip]['birim'] }}</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Ortalama -->
                                                <div class="urun-detay-enerji-sag">
                                                    <div class="urun-detay-ozellik-kutu">
                                                        <div class="urun-detay-ozellik-kutu-sag">
                                                            <div class="urun-detay-ozellik-kutu_baslik">
                                                                <h6 class="urun-detay-ozellik-kutu-baslik">{{ __('urun.ortalama') }}</h6>
                                                            </div>
                                                            <div class="urun-detay-ozellik-kutu_yazi">
                                                                <h6 class="urun-detay-ozellik-kutu-yazi">{{ $enerjiTipleri[$tip]['ort'] }} {{ $enerjiTipleri[$tip]['birim'] }}</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="urun-detay-content-ozellik-kutu">
                            <h6 class="txt34">{{ __('urun.urun-kapasitesi') }}</h6>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table align="center" class="urun-detay-content__table" border="1"
                                            cellpadding="1" cellspacing="1">
                                            <thead>
                                                <tr>
                                                    <td><strong>{{ __('urun.kapasite') }}</strong></td>
                                                    <td><strong>{{ __('urun.kg-saat') }}</strong></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($urun_detay->product_type)
                                                    @php
                                                        $urun_tipi = explode(',', $urun_detay->product_type);
                                                    @endphp

                                                    @foreach ($urun_tipi as $uruntype)
                                                        <tr>
                                                            <!-- Fıstık -->
                                                            @if ($uruntype == 'fistik')
                                                                <td>{{ __('urun.fistik') }}</td>
                                                            @elseif($uruntype == 'tuzlu_fistik')
                                                                <td>{{ __('urun.tuzlu-fistik') }}</td>
                                                            @elseif($uruntype == 'kabuklu_fistik')
                                                                <td>{{ __('urun.kabuklu-fistik') }}</td>
                                                            @elseif($uruntype == 'antep_fistigi')
                                                                <td>{{ __('urun.antep-fistigi') }}</td>
                                                            @elseif($uruntype == 'soslu_fistik')
                                                                <td>{{ __('urun.soslu-fistik') }}</td>
                                                            @elseif($uruntype == 'kaplamali_fistik')
                                                                <td>{{ __('urun.kaplamali-fistik') }}</td>
                                                            @elseif($uruntype == 'tofy_fistik')
                                                                <td>{{ __('urun.tofy-fistik') }}</td>
                                                            @elseif($uruntype == 'amigo_fistik')
                                                                <td>{{ __('urun.amigo-fistik') }}</td>

                                                                <!-- Leblebi -->
                                                            @elseif($uruntype == 'leblebi')
                                                                <td>{{ __('urun.leblebi') }}</td>
                                                            @elseif($uruntype == 'tuzlu_leblebi')
                                                                <td>{{ __('urun.tuzlu-leblebi') }}</td>
                                                            @elseif($uruntype == 'beyaz_leblebi')
                                                                <td>{{ __('urun.beyaz-leblebi') }}</td>
                                                            @elseif($uruntype == 'sari_leblebi')
                                                                <td>{{ __('urun.sari-leblebi') }}</td>
                                                            @elseif($uruntype == 'citir_leblebi')
                                                                <td>{{ __('urun.citir-leblebi') }}</td>
                                                            @elseif($uruntype == 'kaplamali_leblebi')
                                                                <td>{{ __('urun.kaplamali-leblebi') }}</td>
                                                            @elseif($uruntype == 'tofy_leblebi')
                                                                <td>{{ __('urun.tofy-leblebi') }}</td>
                                                            @elseif($uruntype == 'soslu_leblebi')
                                                                <td>{{ __('urun.soslu-leblebi') }}</td>
                                                            @elseif($uruntype == 'ham_leblebi')
                                                                <td>{{ __('urun.ham-leblebi') }}</td>
                                                            @elseif($uruntype == 'leblebi_sekeri')
                                                                <td>{{ __('urun.leblebi-sekeri') }}</td>

                                                                <!-- Çekirdek -->
                                                            @elseif($uruntype == 'ay_cekirdegi')
                                                                <td>{{ __('urun.ay-cekirdegi') }}</td>
                                                            @elseif($uruntype == 'kabak_cekirdegi')
                                                                <td>{{ __('urun.kabak-cekirdegi') }}</td>

                                                                <!-- Badem -->
                                                            @elseif($uruntype == 'badem')
                                                                <td>{{ __('urun.badem') }}</td>
                                                            @elseif($uruntype == 'kabuklu_badem')
                                                                <td>{{ __('urun.kabuklu-badem') }}</td>
                                                            @elseif($uruntype == 'badem_sekeri')
                                                                <td>{{ __('urun.badem-sekeri') }}</td>

                                                                <!-- Fındık -->
                                                            @elseif($uruntype == 'findik')
                                                                <td>{{ __('urun.findik') }}</td>
                                                            @elseif($uruntype == 'kabuklu_findik')
                                                                <td>{{ __('urun.kabuklu-findik') }}</td>

                                                                <!-- Diğer Ürünler -->
                                                            @elseif($uruntype == 'kahve')
                                                                <td>{{ __('urun.kahve') }}</td>
                                                            @elseif($uruntype == 'cips')
                                                                <td>{{ __('urun.cips') }}</td>
                                                            @elseif($uruntype == 'misir')
                                                                <td>{{ __('urun.misir') }}</td>
                                                            @elseif($uruntype == 'kaju')
                                                                <td>{{ __('urun.kaju') }}</td>
                                                            @else
                                                                <td></td>
                                                            @endif

                                                            <!-- Fıstık -->
                                                            @if ($uruntype == 'fistik')
                                                                <td>{{ $urun_detay->fistik_kg }}</td>
                                                            @elseif($uruntype == 'tuzlu_fistik')
                                                                <td>{{ $urun_detay->tuzlu_fistik_kg }}</td>
                                                            @elseif($uruntype == 'kabuklu_fistik')
                                                                <td>{{ $urun_detay->kabuklu_fistik_kg }}</td>
                                                            @elseif($uruntype == 'antep_fistigi')
                                                                <td>{{ $urun_detay->antep_fistigi_kg }}</td>
                                                            @elseif($uruntype == 'soslu_fistik')
                                                                <td>{{ $urun_detay->soslu_fistik_kg }}</td>
                                                            @elseif($uruntype == 'kaplamali_fistik')
                                                                <td>{{ $urun_detay->kaplamali_fistik_kg }}</td>
                                                            @elseif($uruntype == 'tofy_fistik')
                                                                <td>{{ $urun_detay->tofy_fistik_kg }}</td>
                                                            @elseif($uruntype == 'amigo_fistik')
                                                                <td>{{ $urun_detay->amigo_fistik_kg }}</td>

                                                                <!-- Leblebi -->
                                                            @elseif($uruntype == 'leblebi')
                                                                <td>{{ $urun_detay->leblebi_kg }}</td>
                                                            @elseif($uruntype == 'tuzlu_leblebi')
                                                                <td>{{ $urun_detay->tuzlu_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'beyaz_leblebi')
                                                                <td>{{ $urun_detay->beyaz_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'sari_leblebi')
                                                                <td>{{ $urun_detay->sari_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'citir_leblebi')
                                                                <td>{{ $urun_detay->citir_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'kaplamali_leblebi')
                                                                <td>{{ $urun_detay->kaplamali_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'tofy_leblebi')
                                                                <td>{{ $urun_detay->tofy_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'soslu_leblebi')
                                                                <td>{{ $urun_detay->soslu_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'ham_leblebi')
                                                                <td>{{ $urun_detay->ham_leblebi_kg }}</td>
                                                            @elseif($uruntype == 'leblebi_sekeri')
                                                                <td>{{ $urun_detay->leblebi_sekeri_kg }}</td>

                                                                <!-- Çekirdek -->
                                                            @elseif($uruntype == 'ay_cekirdegi')
                                                                <td>{{ $urun_detay->ay_cekirdegi_kg }}</td>
                                                            @elseif($uruntype == 'kabak_cekirdegi')
                                                                <td>{{ $urun_detay->kabak_cekirdegi_kg }}</td>

                                                                <!-- Badem -->
                                                            @elseif($uruntype == 'badem')
                                                                <td>{{ $urun_detay->badem_kg }}</td>
                                                            @elseif($uruntype == 'kabuklu_badem')
                                                                <td>{{ $urun_detay->kabuklu_badem_kg }}</td>
                                                            @elseif($uruntype == 'badem_sekeri')
                                                                <td>{{ $urun_detay->badem_sekeri_kg }}</td>

                                                                <!-- Fındık -->
                                                            @elseif($uruntype == 'findik')
                                                                <td>{{ $urun_detay->findik_kg }}</td>
                                                            @elseif($uruntype == 'kabuklu_findik')
                                                                <td>{{ $urun_detay->kabuklu_findik_kg }}</td>

                                                                <!-- Diğer Ürünler -->
                                                            @elseif($uruntype == 'kahve')
                                                                <td>{{ $urun_detay->kahve_kg }}</td>
                                                            @elseif($uruntype == 'cips')
                                                                <td>{{ $urun_detay->cips_kg }}</td>
                                                            @elseif($uruntype == 'misir')
                                                                <td>{{ $urun_detay->misir_kg }}</td>
                                                            @elseif($uruntype == 'kaju')
                                                                <td>{{ $urun_detay->kaju_kg }}</td>
                                                            @else
                                                                <td></td>
                                                            @endif
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Benzer Ürünler -->
    <div class="container-fluid py-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5">
                <span class="px-2">{{__('urun.benzer-urunler')}}</span>
            </h2>
        </div>
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel related-carousel">
                    @foreach ($urun_detay->rel_prods as $data)
                        @if ($data->id !== $urun_detay->id)
                            @if(App::getLocale()=="tr")
                                <a href="{{route('urundetay', $data->slug) }}">
                                    <div class="card product-item border-0">
                                        <div
                                            class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                            @php
                                                $photo = explode(',', $data->photo);
                                            @endphp
                                            <img class="img-fluid w-100" src="{{ $photo[0] }}"
                                                alt="{{ $photo[0] }}">
                                        </div>
    
                                        <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                            <h6 class="text-truncate mb-3">{{ $data->summary }}</h6>
                                        </div>
    
                                        <div class="d-flex justify-content-between bg-transparent border"></div>
                                    </div>
                                </a>
                            @elseif(App::getLocale()=="en")
                                <a href="{{route('product-detail', $data->slug_en) }}">
                                    <div class="card product-item border-0">
                                        <div
                                            class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                            @php
                                                $photo = explode(',', $data->photo);
                                            @endphp
                                            <img class="img-fluid w-100" src="{{ $photo[0] }}"
                                                alt="{{ $photo[0] }}">
                                        </div>
    
                                        <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                            <h6 class="text-truncate mb-3">{{ $data->summary_en}}</h6>
                                        </div>
    
                                        <div class="d-flex justify-content-between bg-transparent border"></div>
                                    </div>
                                </a>
                            @elseif(App::getLocale()=="ru")
                                <a href="{{route('product-detail-ru', $data->slug_ru) }}">
                                    <div class="card product-item border-0">
                                        <div
                                            class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                            @php
                                                $photo = explode(',', $data->photo);
                                            @endphp
                                            <img class="img-fluid w-100" src="{{ $photo[0] }}"
                                                alt="{{ $photo[0] }}">
                                        </div>
    
                                        <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                            <h6 class="text-truncate mb-3">{{ $data->summary_ru}}</h6>
                                        </div>
    
                                        <div class="d-flex justify-content-between bg-transparent border"></div>
                                    </div>
                                </a>
                            @elseif(App::getLocale()=="ar")
                                <a href="{{route('product-detail-ar', $data->slug_ar) }}">
                                    <div class="card product-item border-0">
                                        <div
                                            class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                            @php
                                                $photo = explode(',', $data->photo);
                                            @endphp
                                            <img class="img-fluid w-100" src="{{ $photo[0] }}"
                                                alt="{{ $photo[0] }}">
                                        </div>
    
                                        <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                            <h6 class="text-truncate mb-3">{{ $data->summary_ar}}</h6>
                                        </div>
    
                                        <div class="d-flex justify-content-between bg-transparent border"></div>
                                    </div>
                                </a>
                            @endif
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- Benzer Ürünler Son -->

    <!-- Teklif Al Butonu Başlangıç -->
    <div class="teklif-butonu-box" id="teklifBtn">
        <button class="teklif-al-butonu flex-c-m size4 txt11 trans-0-4">
            <i class="fas fa-file-text mr-1"></i>
            <p class="teklif-al-text">{{ __('urun.teklif-al') }}</p>
        </button>
    </div>
    <!-- Teklif Al Butonu Son -->

    <div class="popup">
        <div class="close-btn"> 
            <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="#ffffff">
                <path d="M6.99486 7.00636C6.60433 7.39689 6.60433 8.03005 6.99486 8.42058L10.58 12.0057L6.99486 15.5909C6.60433 15.9814 6.60433 16.6146 6.99486 17.0051C7.38538 17.3956 8.01855 17.3956 8.40907 17.0051L11.9942 13.4199L15.5794 17.0051C15.9699 17.3956 16.6031 17.3956 16.9936 17.0051C17.3841 16.6146 17.3841 15.9814 16.9936 15.5909L13.4084 12.0057L16.9936 8.42059C17.3841 8.03007 17.3841 7.3969 16.9936 7.00638C16.603 6.61585 15.9699 6.61585 15.5794 7.00638L11.9942 10.5915L8.40907 7.00636C8.01855 6.61584 7.38538 6.61584 6.99486 7.00636Z" fill="#ffffff"/>
            </svg>
        </div>
        <div class="form">
            <form method="post" id="teklif-form" action="{{ route('urundetay/teklif') }}">
                {!! csrf_field() !!}
                <h2>{{ __('urun.teklif-al') }}</h2>
                <div class="form-element">
                    <input type="text" id="ad_soyad" name="ad_soyad" placeholder="@lang('iletisim.ad-soyad')">
                </div>
                <div class="form-element">
                    <input type="text" id="e_posta" name="e_posta" placeholder="@lang('iletisim.e-posta')">
                </div>
                <div class="form-element">
                    <input type="hidden" id="telefon" name="telefon">
                    <input type="text" id="telefon2" name="telefon2" placeholder="@lang('iletisim.telefon')" required>
                </div>
                <div class="form-element">
                    <input type="text" id="urun_adi" name="urun_adi" value="{{ $urun_detay->summary }}" placeholder="{{ $urun_detay->summary }}">
                </div>
                <div class="form-element">
                    <textarea class="bo-rad-10 bo2 size29" name="message" id="message" placeholder="Mesajınızı buraya yazınız."> </textarea>
                </div>

                <div class="form-element">
                    <button type="submit" id="btn-submit">@lang('iletisim.gonder')</button>
                </div>
            </form>
        </div>
    </div>
    
    <a target="_blank" id="whatsapp-btn" class="whatsapp-button" aria-label="whatsapp-button">
        <svg fill="#ffffff" height="40px" width="40px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 308 308" xml:space="preserve">
            <g id="XMLID_468_">
                <path id="XMLID_469_" d="M227.904,176.981c-0.6-0.288-23.054-11.345-27.044-12.781c-1.629-0.585-3.374-1.156-5.23-1.156
            		c-3.032,0-5.579,1.511-7.563,4.479c-2.243,3.334-9.033,11.271-11.131,13.642c-0.274,0.313-0.648,0.687-0.872,0.687
            		c-0.201,0-3.676-1.431-4.728-1.888c-24.087-10.463-42.37-35.624-44.877-39.867c-0.358-0.61-0.373-0.887-0.376-0.887
            		c0.088-0.323,0.898-1.135,1.316-1.554c1.223-1.21,2.548-2.805,3.83-4.348c0.607-0.731,1.215-1.463,1.812-2.153
            		c1.86-2.164,2.688-3.844,3.648-5.79l0.503-1.011c2.344-4.657,0.342-8.587-0.305-9.856c-0.531-1.062-10.012-23.944-11.02-26.348
            		c-2.424-5.801-5.627-8.502-10.078-8.502c-0.413,0,0,0-1.732,0.073c-2.109,0.089-13.594,1.601-18.672,4.802
            		c-5.385,3.395-14.495,14.217-14.495,33.249c0,17.129,10.87,33.302,15.537,39.453c0.116,0.155,0.329,0.47,0.638,0.922
            		c17.873,26.102,40.154,45.446,62.741,54.469c21.745,8.686,32.042,9.69,37.896,9.69c0.001,0,0.001,0,0.001,0
            		c2.46,0,4.429-0.193,6.166-0.364l1.102-0.105c7.512-0.666,24.02-9.22,27.775-19.655c2.958-8.219,3.738-17.199,1.77-20.458
            		C233.168,179.508,230.845,178.393,227.904,176.981z"/>
            	<path id="XMLID_470_" d="M156.734,0C73.318,0,5.454,67.354,5.454,150.143c0,26.777,7.166,52.988,20.741,75.928L0.212,302.716
            		c-0.484,1.429-0.124,3.009,0.933,4.085C1.908,307.58,2.943,308,4,308c0.405,0,0.813-0.061,1.211-0.188l79.92-25.396
            		c21.87,11.685,46.588,17.853,71.604,17.853C240.143,300.27,308,232.923,308,150.143C308,67.354,240.143,0,156.734,0z
            		 M156.734,268.994c-23.539,0-46.338-6.797-65.936-19.657c-0.659-0.433-1.424-0.655-2.194-0.655c-0.407,0-0.815,0.062-1.212,0.188
            		l-40.035,12.726l12.924-38.129c0.418-1.234,0.209-2.595-0.561-3.647c-14.924-20.392-22.813-44.485-22.813-69.677
            		c0-65.543,53.754-118.867,119.826-118.867c66.064,0,119.812,53.324,119.812,118.867
            		C276.546,215.678,222.799,268.994,156.734,268.994z"/>
            </g>
        </svg>
    </a>
@endsection

@push('scripts')
    <script type="text/javascript" src="{{asset('frontend/js/popup-form.js?v=0.0.1')}}" defer=""></script>
    <script type="text/javascript" src="{{asset('frontend/vendor/owlcarousel/owl.carousel.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/js/telscript.js')}}"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.0/js/intlTelInput.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/inputmask/4.0.8/jquery.inputmask.bundle.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        (function ($) {
            "use strict";
                
            $('body').append('<div class="overlay-sidebar trans-0-4"></div>');
            var ovlSideBar = $('.overlay-sidebar');
            
            var btnShowSidebar = $('.teklif-al-butonu');
            var btnHideSidebar = $('.close-btn');
                
            $(btnShowSidebar).on('click', function(){
                $(ovlSideBar).addClass('show-overlay-sidebar');
            })
        
            $(btnHideSidebar).on('click', function(){
                $(ovlSideBar).removeClass('show-overlay-sidebar');
            })
        
        })(jQuery);
    </script>

    <script>
        function loadbutton(){
            const modelviewer = document.querySelector(".urun_detay_model_container");
            const loadbutton = document.querySelector("#button-load");
            
            loadbutton.classList.remove("d-none");
        } 
    </script>

    <script>
        document.querySelector('#button-load').addEventListener('click',
        () => document.querySelector('#lazy-load').dismissPoster());
    </script>
    
    <script type="583f8385aa9af343a9ab81f8-text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('#teklif-frm'); // Formunuzun ID'sini buraya girin
    
            if (form) {
                form.addEventListener('submit', function() {
                  gtag('event', 'teklif_form_gonderimi', {
                    'event_category': 'teklif_formu',
                    'event_label': 'Eformaksan Teklif Formu',
                    'value': 1
                  });
                });
            }
        });
    </script>
    
    <script>
        $('#teklif-form').submit(function(e){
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
                    urun_adi: $("#urun_adi").val(),
                    message: $("#message").val()
                },
                success: function (response) {
                    if(response.code == 200){
                        Swal.fire(response.title, response.msg, 'success');
                    }
                    else if(response.code == 400){
                        Swal.fire(response.title, response.msg, 'error');
                    }
                    $("#btn-submit").find(".fa-spinner").remove();
                    $("#btn-submit").removeAttr("disabled");  
        
                    document.querySelector(".popup").classList.remove("active");
                    document.querySelector(".overlay-sidebar").classList.remove("show-overlay-sidebar");
                },
                error: function(response) {
                    Swal.fire('Hata', 'Bir Hata Oluştu', 'error'); 
            
                    $("#btn-submit").find(".fa-spinner").remove();
                    $("#btn-submit").removeAttr("disabled");  
        
                    document.querySelector(".popup").classList.remove("active");
                    document.querySelector(".overlay-sidebar").classList.remove("show-overlay-sidebar");                  
                }
            });
        });
    </script>
    
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const whatsappBtn = document.getElementById("whatsapp-btn");
        const currentUrl = window.location.href;
        const phone = "905325671060";
        
        const locale = "{{ $locale }}";
        
        const messages = {
          tr: "Merhaba, Ürün Hakkında Bilgi Alabilir miyim ?",
          en: "Hello, Can I get more information about this product?",
          ru: "Здравствуйте, могу я получить информацию о продукте?",
          ar: "مرحبًا، هل يمكنني الحصول على معلومات حول هذا المنتج؟",
        };
        
        const selectedMessage = messages[locale] || messages["tr"];
        const fullMessage = `${selectedMessage} ${currentUrl}`;
        const encodedMessage = encodeURIComponent(fullMessage);
    
        const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
    
        const whatsappUrl = isMobile
          ? `https://api.whatsapp.com/send?phone=${phone}&text=${encodedMessage}`
          : `https://web.whatsapp.com/send?phone=${phone}&text=${encodedMessage}`;
    
        whatsappBtn.setAttribute("href", whatsappUrl);
      });
    </script>
@endpush
