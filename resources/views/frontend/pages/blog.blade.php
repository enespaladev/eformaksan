@extends('frontend.layouts.master')

@section('meta')
@if(App::getLocale() == "tr")
    @foreach ($seo as $data)
    <title>{{$data->blog_title}}</title>			
        <meta name="title" content="{{$data->blog_title}}">
        <meta name="description" content="{{$data->blog_description}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{route('blog')}}">
        <meta property="og:title" content="{{$data->blog_title}}">
        <meta property="og:description" content="{{$data->blog_description}}">
    @endforeach
@elseif(App::getLocale() == "en")
    @foreach ($seo_en as $data_en)
    <title>{{$data_en->blog_title_en}}</title>
        <meta name="title" content="{{$data_en->blog_title_en}}">
        <meta name="description" content="{{$data_en->blog_description_en}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{route('blog')}}">
        <meta property="og:title" content="{{$data_en->blog_title_en}}">
        <meta property="og:description" content="{{$data_en->blog_description_en}}">
    @endforeach	
@elseif(App::getLocale() == "ru")
    @foreach ($seo_ru as $data_ru)
    <title>{{$data_ru->blog_title_ru}}</title>
        <meta name="title" content="{{$data_ru->blog_title_ru}}">
        <meta name="description" content="{{$data_ru->blog_description_ru}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{route('blog-ru')}}">
        <meta property="og:title" content="{{$data_ru->blog_title_ru}}">
        <meta property="og:description" content="{{$data_ru->blog_description_ru}}">
    @endforeach	
@elseif(App::getLocale() == "ar")
    @foreach ($seo_ar as $data_ar)
    <title>{{$data_ar->blog_title_ar}}</title>
        <meta name="title" content="{{$data_ar->blog_title_ar}}">
        <meta name="description" content="{{$data_ar->blog_description_ar}}">
        <meta property="fb:app_id" content="381881550781665">
        <meta property="og:url" content="{{route('blog-ar')}}">
        <meta property="og:title" content="{{$data_ar->blog_title_ar}}">
        <meta property="og:description" content="{{$data_ar->blog_description_ar}}">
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
    
    <link rel="canonical" href="{{route('blog')}}"/>
    <link rel="alternate" hreflang="x-default" href="{{route('blog')}}" />
        <link rel="alternate" hreflang="tr" href="{{route('blog')}}" />
        <link rel="alternate" hreflang="ru" href="{{route('blog-ru')}}" />
        <link rel="alternate" hreflang="ar" href="{{route('blog-ar')}}" />
@endsection

@section('css')
<link rel="stylesheet" href="{{asset('frontend/css/destek.css')}}">	
@endsection

@section('main-content')

   <!-- Sayfa Başlığı -->
   <section class="bg-title-page flex-c-m p-t-160 p-b-80 p-l-15 p-r-15" style="background-image: url({{asset('frontend/images/blog/blog.webp')}});">
        <h2 class="tit6 t-center">
            @lang('anasayfa.blog')
        </h2>
    </section>

<!--=========== İÇERİK BAŞLANGIÇ ==========-->
<section>
    <div class="bread-crumb bo5-b p-t-17 p-b-17">
        <div class="container">
            <a href="{{Route('home')}}" class="txt27">
            @lang('anasayfa.anasayfa')
            </a>
            <span class="txt29 m-l-10 m-r-10">/</span>
            <span class="txt29">@lang('anasayfa.blog')</span>
		</div>
	</div>

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-lg-9">
                <div class="p-t-80 p-b-124 bo5-r h-full p-r-50 p-r-0-md bo-none-md">
                    <!-- Blog1 -->
                    @foreach($posts as $post)
                    <div class="blo4 p-b-63">
                        <div class="pic-blo4 hov-img-zoom bo-rad-10 pos-relative">
                            @if(App::getLocale()=="tr")
                                <a href="{{route('blog.detay',$post->slug_tr)}}"><img src="{{$post->photo2}}" alt="{{$post->photo2}}"></a>
                            @elseif(App::getLocale()=="en")
                                <a href="{{route('blog.detail',$post->slug_en)}}"><img src="{{$post->photo2}}" alt="{{$post->photo2}}"></a>
                            @elseif(App::getLocale()=="ru")
                                <a href="{{route('blog.detail-ru',$post->slug_ru)}}"><img src="{{$post->photo2}}" alt="{{$post->photo2}}"></a>
                            @elseif(App::getLocale()=="ar")
                                <a href="{{route('blog.detail-ar',$post->slug_ar)}}"><img src="{{$post->photo2}}" alt="{{$post->photo2}}"></a>
                            @endif
                            <div class="date-blo4 flex-col-c-m">
                                <span class="txt30 m-b-4">{{$post->created_at->format('d')}}</span>
                                <span class="txt6">{{$post->created_at->format('m/Y')}}</span>
                            </div>
                        </div>

                        <div class="text-blo4 p-t-33">
                            <h4 class="p-b-16">
                            @if(App::getLocale()=="tr")
                                <a href="{{route('blog.detay',$post->slug_tr)}}" class="tit9">{{$post->title_tr}}</a>
                            @elseif(App::getLocale()=="en")
                                <a href="{{route('blog.detail',$post->slug_en)}}" class="tit9">{{$post->title_en}}</a>
                            @elseif(App::getLocale()=="ru")
                                <a href="{{route('blog.detail-ru',$post->slug_ru)}}" class="tit9">{{$post->title_ru}}</a>
                            @elseif(App::getLocale()=="ar")
                                <a href="{{route('blog.detail-ar',$post->slug_ar)}}" class="tit9">{{$post->title_ar}}</a>
                            @endif
                            </h4>

                            <div class="txt32 flex-w p-b-24">
                                <span>
                                {{$post->author_info->name ?? 'Anonymous'}}
                                    <span class="m-r-6 m-l-4">|</span>
                                </span>

                                <span>
                                {{$post->created_at->format('d/m/Y')}}
                                    <span class="m-r-6 m-l-4"></span>
                                </span>

                                @php
                                    $tags=explode(',',$post->tags);
                                @endphp
                                @foreach($tags as $tag)
                                <span>
                                    {{$tag}}
                                    <span class="m-r-6 m-l-4">|</span>
                                </span>
                                @endforeach
                            </div>

                            @if(App::getLocale()=="tr")
                                <p>{!! html_entity_decode($post->summary_tr) !!}</p>
                            @elseif(App::getLocale()=="en")
                                <p>{!! html_entity_decode($post->summary_en) !!}</p>
                            @elseif(App::getLocale()=="en")
                                <p>{!! html_entity_decode($post->summary_ru) !!}</p>
                            @elseif(App::getLocale()=="en")
                                <p>{!! html_entity_decode($post->summary_ar) !!}</p>
                            @endif


                            @if(App::getLocale()=="tr")
                                <a href="{{route('blog.detay',$post->slug_tr)}}" class="dis-block txt4 m-t-30">
                                    <button class="btn3 flex-c-m size13 txt11 trans-0-4">@lang('blog.devamini-oku')</button>
                                </a>
                            @elseif(App::getLocale()=="en")
                                <a href="{{route('blog.detail',$post->slug_en)}}" class="dis-block txt4 m-t-30">
                                    <button class="btn3 flex-c-m size13 txt11 trans-0-4">@lang('blog.devamini-oku')</button>
                                </a>
                            @elseif(App::getLocale()=="ru")
                                <a href="{{route('blog.detail-ru',$post->slug_ru)}}" class="dis-block txt4 m-t-30">
                                    <button class="btn3 flex-c-m size13 txt11 trans-0-4">@lang('blog.devamini-oku')</button>
                                </a>
                            @elseif(App::getLocale()=="ar")
                                <a href="{{route('blog.detail-ar',$post->slug_ar)}}" class="dis-block txt4 m-t-30">
                                    <button class="btn3 flex-c-m size13 txt11 trans-0-4">@lang('blog.devamini-oku')</button>
                                </a>
                            @endif
                            
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

					<div class="col-md-4 col-lg-3">
						<div class="sidebar2 p-t-80 p-b-80 p-l-20 p-l-0-md p-t-0-md">
							

							<!-- Çok Okunanlar -->
							<div class="popular">
								<h4 class="txt33 p-b-35 p-t-58">
									Çok Okunanlar
								</h4>

								<ul>
                                @foreach($recent_posts as $post)
									<li class="flex-w m-b-25">
										<div class="size16 bo-rad-10 wrap-pic-w of-hidden m-r-18">
                                            @if(App::getLocale()=="tr")
											    <a href="{{route('blog.detail',$post->slug_tr)}}"><img src="{{$post->photo}}" alt="{{$post->photo}}"></a>
                                            @elseif(App::getLocale()=="en")
                                                <a href="{{route('blog.detail',$post->slug_en)}}"><img src="{{$post->photo}}" alt="{{$post->photo}}"></a>
                                            @elseif(App::getLocale()=="ru")
                                                <a href="{{route('blog.detail',$post->slug_ru)}}"><img src="{{$post->photo}}" alt="{{$post->photo}}"></a>
                                            @elseif(App::getLocale()=="ar")
                                                <a href="{{route('blog.detail',$post->slug_ar)}}"><img src="{{$post->photo}}" alt="{{$post->photo}}"></a>
                                            @endif        
										</div>

										<div class="size28">
                                            @if(App::getLocale()=="tr")
											    <a href="{{route('blog.detail',$post->slug_tr)}}" class="dis-block txt28 m-b-8">{{$post->title_tr}}</a>
                                            @elseif(App::getLocale()=="en")
                                                <a href="{{route('blog.detail',$post->slug_en)}}" class="dis-block txt28 m-b-8">{{$post->title_en}}</a>
                                            @elseif(App::getLocale()=="ru")
                                                <a href="{{route('blog.detail',$post->slug_ru)}}" class="dis-block txt28 m-b-8">{{$post->title_ru}}</a>
                                            @elseif(App::getLocale()=="ar")
                                                <a href="{{route('blog.detail',$post->slug_ar)}}" class="dis-block txt28 m-b-8">{{$post->title_ar}}</a>
                                            @endif
											<span class="txt14">
                                            {{$post->created_at->format('d/m/y')}}
											</span>
										</div>
									</li>
                                @endforeach
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--========== İçerik Alanı Son ==========-->
@endsection
@push('styles')
    <style>
        .pagination{
            display:inline-flex;
        }
    </style>

@endpush
