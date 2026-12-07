@extends('frontend.layouts.master')

@php
    $locale = app()->getLocale();

    // Dile göre dinamik route isimleri
    $routes = [
        'tr' => [
            'products' => 'urunler',
            'category' => 'urun-kategori',
            'blog'     => 'blog.detay',
        ],
        'en' => [
            'products' => 'product-lists',
            'category' => 'product-cat',
            'blog'     => 'blog.detail',
        ],
        'ru' => [
            'products' => 'product-lists-ru',
            'category' => 'product-cat-ru',
            'blog'     => 'blog.detail-ru',
        ],
        'ar' => [
            'products' => 'product-lists-ar',
            'category' => 'product-cat-ar',
            'blog'     => 'blog.detail-ar',
        ],
    ];

    $currentRoutes = $routes[$locale] ?? $routes['tr'];
@endphp

@section('meta')
    @if($seo)
        <title>{{ $seo->title }}</title>
        <meta name="title" content="{{ $seo->title }}">
        <meta name="description" content="{{ $seo->description }}">
        <meta name="keywords" content="{{ $seo->keywords }}">

        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $seo->title }}">
        <meta property="og:description" content="{{ $seo->description }}">
    @endif

    <meta name="content-language" content="{{ $locale }}">
    <meta name="robots" content="all, index, follow">
    <meta name="author" content="Efor Makina">
    <meta name="copyright" content="©{{ date('Y') }} @lang('anasayfa.copyright')">

    <link rel="canonical" href="https://eformaksan.com/{{ $locale }}">
    @foreach(\App\Models\Seo::LOCALES as $lang)
        <link rel="alternate" hreflang="{{ $lang }}" href="https://eformaksan.com/{{ $lang }}">
    @endforeach
@endsection

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/destek.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/urunler.css?v=0.0.4') }}">
    <style>
        .btn-incele {
            background: linear-gradient(-45deg, #833ab4, #fd1d1d, #fcb045);
            font-family: 'Poppins', sans-serif;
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
        .btn-incele:hover { background-size: 150% 150%; }

        @keyframes Gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .txt-e-katalog {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 35px;
            color: #333;
        }

        .anasayfa-text-urunler {
            font-size: 17px;
            font-weight: 500;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.625;
            color: rgb(75, 85, 99);
        }

        img.lazy { background-color: #f3f4f6; }
    </style>
@endsection

@section('scripts')
    <script>
        gtag('event', 'conversion', {'send_to': 'AW-11014005499/cjuaCKCC1oAYEPvF8YMp'});
    </script>
@endsection

@section('main-content')

    {{-- ================= SLIDER ================= --}}
    @if($banners->isNotEmpty())
        <section class="section-slide">
            <div class="wrap-slick1">
                <div class="slick1">
                    @foreach($banners as $banner)
                        @php
                            $bannerPhoto = $locale === 'tr' ? $banner->photo : ($banner->{'photo_' . $locale} ?? $banner->photo);
                            $bannerTitle = $locale === 'tr' ? $banner->title : ($banner->{'title_' . $locale} ?? $banner->title);
                            $bannerDesc  = $locale === 'tr' ? $banner->description : ($banner->{'description_' . $locale} ?? $banner->description);
                        @endphp

                        <div class="item-slick1 item1-slick1" style="background-image: url('{{ $bannerPhoto }}');">
                            <div class="wrap-content-slide1 sizefull flex-col-c-m p-l-15 p-r-15 p-t-150 p-b-170">
                                <h2 class="caption2-slide1 tit1 t-left animated visible-false m-b-37" data-appear="fadeInUp">
                                    {{ $bannerTitle }}
                                </h2>
                                <span class="caption1-slide1 txt1 t-left animated visible-false m-b-15" data-appear="fadeInDown">
                                    {{ $bannerDesc }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="wrap-slick1-dots"></div>
            </div>
        </section>
    @endif

    {{-- ================= ÜRÜNLER ================= --}}
    <section id="products">
        <div class="row align-items-center justify-content-center">
            @php
                $productsDesc = $locale === 'tr'
                    ? ($setting->urunler_aciklama ?? '')
                    : ($setting->{'urunler_aciklama_' . $locale} ?? '');
            @endphp

            <div class="col-lg-6 text-center">
                <a href="{{ route($currentRoutes['products']) }}">
                    <div class="leftHeadContent">
                        <h2 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">@lang('anasayfa.urunler')</h2>
                        <h1 class="anasayfa-text-urunler">{{ $productsDesc }}</h1>
                    </div>
                </a>
            </div>

            <div class="col-12 relative carouselWrapper">
                <div class="container px-0 position-static">
                    <div class="owl-carousel px-2">
                        @foreach($categories as $category)
                            @php
                                $slug       = $category->{'slug_' . $locale} ?? $category->slug_tr;
                                $title      = $category->{'title_' . $locale} ?? $category->title_tr;
                                $rawPhoto   = $locale === 'tr' ? $category->photo : ($category->{'photo_' . $locale} ?? $category->photo);
                                $photoArray = explode(',', $rawPhoto);
                            @endphp

                            <div class="col-12 items px-0 fadeInUp wow list3">
                                <a href="{{ route($currentRoutes['category'], $slug) }}" class="item">
                                    <span class="img">
                                        <img data-src="{{ $photoArray[0] }}" class="img1 owl-lazy" alt="{{ $title }}">
                                        <div class="overlay"></div>
                                    </span>
                                    <h3 class="title">
                                        <i class="fa fa-angle-right"></i>
                                        {{ $title }}
                                    </h3>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= SATIŞ SONRASI / TEKNİK SERVİS ================= --}}
    <section class="pt-5 mb-9" id="service">
        <div class="container">
            <div class="position-absolute z-index--1 end-0 d-none d-lg-block">
                <img src="{{ asset('frontend/images/teknik/shape.svg') }}" style="max-width: 200px" alt="service">
            </div>
            <div class="mb-7 text-center">
                <h2 class="text-urun">@lang('anasayfa.satis-sonrasi')</h2>
                <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">@lang('anasayfa.teknik-servis')</h3>
            </div>
            <div class="row">
                @php
                    $services = [
                        ['icon' => 'icon1.webp', 'alt' => 'almond roasting machine',  'title' => 'anasayfa.uretim',        'desc' => 'anasayfa.uretim-aciklama'],
                        ['icon' => 'icon2.webp', 'alt' => 'cashew roasting machine',  'title' => 'anasayfa.teslimat',      'desc' => 'anasayfa.teslimat-aciklama'],
                        ['icon' => 'icon3.webp', 'alt' => 'nuts roasting machine',    'title' => 'anasayfa.teknik-destek', 'desc' => 'anasayfa.td-aciklama'],
                        ['icon' => 'icon4.webp', 'alt' => 'peanut roasting machine',  'title' => 'anasayfa.ihtiyac',       'desc' => 'anasayfa.ihtiyac-aciklama'],
                    ];
                @endphp

                @foreach($services as $service)
                    <div class="col-lg-3 col-sm-6 mb-6">
                        <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                            <div class="card-body p-xxl-5 p-4">
                                <img src="{{ asset('frontend/images/teknik/' . $service['icon']) }}" width="75" height="75" alt="{{ $service['alt'] }}">
                                <h4 class="mb-3">@lang($service['title'])</h4>
                                <p class="mb-0 fw-medium">@lang($service['desc'])</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= SERTİFİKALAR ================= --}}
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

                @php
                    $isoCerts = ['iso-9001', 'iso-10002', 'iso-14001', 'iso-45001'];
                    $otherCerts = ['ce-logo', 'etl', 'eac', 'saso'];
                @endphp

                <div class="col-md-12">
                    <div class="our-clients">
                        <ul>
                            @foreach($isoCerts as $iso)
                                @php $upperIso = strtoupper(str_replace('-', ' ', $iso)); @endphp
                                <li>
                                    <a href="{{ asset("frontend/images/sertifikalar/belge-büyük/{$upperIso}-1.webp") }}" data-lightbox="gallery-footer" aria-label="{{ $iso }}">
                                        <img class="lazy" data-original="{{ asset("frontend/images/sertifikalar/logo/{$iso}-logo.webp") }}" alt="{{ $upperIso }} Logo">
                                        <img class="lazy" data-original="{{ asset("frontend/images/sertifikalar/belge/{$iso}-belge.webp") }}" alt="{{ $upperIso }} Belge">
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="our-clients">
                        <ul>
                            @foreach($otherCerts as $cert)
                                <li>
                                    <a href="{{ asset("frontend/images/sertifikalar/logo/{$cert}.webp") }}" data-lightbox="gallery-footer" aria-label="{{ $cert }}">
                                        <img class="lazy" data-original="{{ asset("frontend/images/sertifikalar/logo/{$cert}.webp") }}" alt="{{ strtoupper($cert) }}">
                                        <img class="lazy" data-original="{{ asset("frontend/images/sertifikalar/logo/{$cert}.webp") }}" alt="{{ strtoupper($cert) }}">
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= BLOG ================= --}}
    @if($posts->isNotEmpty())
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
                    @foreach($posts as $post)
                        @php
                            $postSlug  = $post->{'slug_' . $locale} ?? $post->slug_tr;
                            $postTitle = $post->{'title_' . $locale} ?? $post->title_tr;
                            $postQuote = $post->{'quote_' . $locale} ?? $post->quote_tr;
                            $postUrl   = route($currentRoutes['blog'], $postSlug);
                        @endphp

                        <div class="col-md-4 p-t-30">
                            <div class="blo1">
                                <div class="wrap-pic-blo1 bo-rad-10 hov-img-zoom pos-relative">
                                    <a href="{{ $postUrl }}">
                                        <img class="lazy" data-original="{{ $post->photo }}" alt="{{ $postTitle }}" width="500" height="250">
                                    </a>
                                    <div class="time-blog">
                                        {{ $post->created_at->format('d/m/Y') }}
                                    </div>
                                </div>

                                <div class="wrap-text-blo1 p-t-35">
                                    <a href="{{ $postUrl }}" aria-label="@lang('anasayfa.devamini-oku')">
                                        <h4 class="txt5 color0-hov trans-0-4 m-b-13">{{ $postTitle }}</h4>
                                    </a>

                                    <p class="m-b-20">{!! html_entity_decode($postQuote) !!}</p>

                                    <a href="{{ $postUrl }}" class="txt4" aria-label="@lang('anasayfa.devamini-oku')">
                                        <button class="btn3 flex-c-m size13 txt11 trans-0-4" aria-label="@lang('anasayfa.devamini-oku')">
                                            @lang('anasayfa.devamini-oku')
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js" integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="{{ asset('frontend/vendor/slick/slick.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('frontend/js/slick-custom.js?v=0.0.3') }}" defer></script>
    <script type="text/javascript" src="{{ asset('frontend/js/owl.carousel.min.js?v=0.0.1') }}" defer></script>
    <script type="text/javascript" src="{{ asset('frontend/vendor/lightbox2/js/lightbox.min.js?v=0.0.1') }}" defer></script>

    <script>
        $(document).ready(function () {
            $('img.lazy').lazyload();

            setTimeout(() => {
                $(".ms-sl-selected").addClass("started");
            }, 1500);

            $('.owl-carousel').owlCarousel({
                nav: true,
                navText: ['<i class="fa fa-chevron-left"></i>', '<i class="fa fa-chevron-right"></i>'],
                navContainer: ".carouselWrapper",
                dots: false,
                loop: true,
                autoplay: true,
                autoplayTimeout: 3500,
                lazyLoad: true,
                margin: 15,
                center: true,
                responsiveClass: true,
                responsive: {
                    0: { items: 1 },
                    767: { items: 2 },
                    992: { items: 3 }
                }
            });
        });

        function changeLanguage(lang) {
            window.location = '{{ url("change-language") }}/' + lang;
        }
    </script>
@endpush
