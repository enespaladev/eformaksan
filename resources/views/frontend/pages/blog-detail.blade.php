@extends('frontend.layouts.master')

@section('meta')
	@if(App::getLocale() == "tr")
		<title>{{$post->title_tr}}</title>
		<meta name="title" content="{{$post->title_tr}}">
		<meta name="description" content="{{$post->quote_tr}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('blog.detay', $post->slug_tr)}}">
		<meta property="og:title" content="{{$post->title_tr}}">
		<meta property="og:description" content="{{$post->quote_tr}}">
		<link rel="canonical" href="{{route('blog.detail', $post->slug_tr)}}"/>
	@elseif(App::getLocale() == "en")
		<title>{{$post->title_en}}</title>
		<meta name="title" content="{{$post->title_en}}">
		<meta name="description" content="{{$post->quote_en}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('blog.detail', $post->slug_en)}}">
		<meta property="og:title" content="{{$post->title_en}}">
		<meta property="og:description" content="{{$post->quote_en}}">
		<link rel="canonical" href="{{route('blog.detail', $post->slug_en)}}"/>
	@elseif(App::getLocale() == "ru")
		<title>{{$post->title_ru}}</title>
		<meta name="title" content="{{$post->title_ru}}">
		<meta name="description" content="{{$post->quote_ru}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('blog.detail-ru', $post->slug_ru)}}">
		<meta property="og:title" content="{{$post->title_ru}}">
		<meta property="og:description" content="{{$post->quote_ru}}">
		<link rel="canonical" href="{{route('blog.detail', $post->slug_ru)}}"/>
	@elseif(App::getLocale() == "ar")
		<title>{{$post->title_ar}}</title>
		<meta name="title" content="{{$post->title_ar}}">
		<meta name="description" content="{{$post->quote_ar}}">
		<meta property="fb:app_id" content="381881550781665">
		<meta property="og:url" content="{{route('blog.detail-ar', $post->slug_ar)}}">
		<meta property="og:title" content="{{$post->title_ar}}">
		<meta property="og:description" content="{{$post->quote_ar}}">
		<link rel="canonical" href="{{route('blog.detail', $post->slug_ar)}}"/>
	@endif	
    <meta name="content-language" content="{{App::getLocale()}}"/>
    <meta name="robots" content="all,index,follow" />
    <meta name="googlebot" content="all,index,follow" />
    <meta name="msnbot" content="all,index,follow" />
    <meta name="Slurp" content="all,index,follow" />
    <meta name="google-site-verification" content="">
    <meta name="author" content="Efor Makina">
    <meta name='copyright' content='©2022 @lang('anasayfa.copyright')' />
@endsection


@section('css')
	<link rel="stylesheet" href="{{asset('frontend/css/destek.css')}}">
@endsection	

@section('main-content')

	<!-- Sayfa Başlığı -->
	<section class="bg-title-page flex-c-m p-t-160 p-b-80 p-l-15 p-r-15" style="background-image: url({{asset('frontend/images/blog/blog.webp')}});">
		<h2 class="tit6 t-center">
			@if(App::getLocale()=="tr")
				{{$post->title_tr}}
			@elseif(App::getLocale()=="en")
				{{$post->title_en}}
			@elseif(App::getLocale()=="ru")
				{{$post->title_ru}}
			@elseif(App::getLocale()=="ar")
				{{$post->title_ar}}
			@endif
		</h2>
	</section>


    <!--=========== İÇERİK ALANI BAŞLANGIÇ ==========-->
	<section>
		<div class="bread-crumb bo5-b p-t-17 p-b-17">
			<div class="container">
				<a href="{{route('home')}}" class="txt27">
					@lang('anasayfa.anasayfa')
				</a>

				<span class="txt29 m-l-10 m-r-10">/</span>

				<a href="{{route('blog')}}" class="txt27">
				@lang('anasayfa.blog')
				</a>

				<span class="txt29 m-l-10 m-r-10">/</span>

				<span class="txt29">
					@if(App::getLocale()=="tr")
						{{$post->title_tr}}
					@elseif(App::getLocale()=="en")
						{{$post->title_en}}
					@elseif(App::getLocale()=="ru")
						{{$post->title_ru}}
					@else 
						{{$post->title_ar}}
					@endif
				</span>
			</div>
		</div>

		<div class="container">
			<div class="row ">
				<div class="col-md-8 col-lg-9">
					<div class="p-t-80 p-b-124 bo5-r p-r-50 h-full p-r-0-md bo-none-md">
						<div class="blo4 p-b-63">
							<div class="pic-blo4 hov-img-zoom bo-rad-10 pos-relative">
								@if(App::getLocale()=="tr")
									<a href=""><img src="{{$post->photo2}}" alt="IMG-BLOG"></a>
									<div class="date-blo4 flex-col-c-m">
										<span class="txt30 m-b-4">{{$post->created_at->format('d')}}</span>
										<span class="txt6">{{$post->created_at->format('m/Y')}}</span>
									</div>
								@elseif(App::getLocale()=="en")
									<a href=""><img src="{{$post->photo2}}" alt="IMG-BLOG"></a>
									<div class="date-blo4 flex-col-c-m">
										<span class="txt30 m-b-4">{{$post->created_at->format('d')}}</span>
										<span class="txt6">{{$post->created_at->format('m/Y')}}</span>
									</div>
								@elseif(App::getLocale()=="ru")
									<a href=""><img src="{{$post->photo2}}" alt="IMG-BLOG"></a>
									<div class="date-blo4 flex-col-c-m">
										<span class="txt30 m-b-4">{{$post->created_at->format('d')}}</span>
										<span class="txt6">{{$post->created_at->format('m/Y')}}</span>
									</div>
								@else
									<a href=""><img src="{{$post->photo2}}" alt="IMG-BLOG"></a>
									<div class="date-blo4 flex-col-c-m">
										<span class="txt30 m-b-4">{{$post->created_at->format('d')}}</span>
										<span class="txt6">{{$post->created_at->format('m/Y')}}</span>
									</div>
								@endif
							</div>

							<div class="text-blo4 p-t-33">
							@if(App::getLocale()=="tr")
								<h4 class="p-b-16"><a href="" class="tit9">{{$post->title_tr}}</a></h4>
								<div class="txt32 flex-w p-b-24">
									<span>
                                    {{$post->author_info->name ?? 'Anonymous'}}
										<span class="m-r-6 m-l-4">|</span>
									</span>

									<span>
                                    {{$post->created_at->format('d/m/Y')}}
										<span class="m-r-6 m-l-4">|</span>
									</span>

                                    <!--
                                    @php
                                        $tags=explode(',',$post->tags);
                                    @endphp

                                    @foreach($tags as $tag)
									<span>
									    {{$tag}}
										<span class="m-r-6 m-l-4">|</span>
									</span>
                                    @endforeach
                                    -->
                                    
								</div>
								<p>{!! html_entity_decode($post->description_tr) !!}</p>

							@elseif(App::getLocale() == "en")
								<h4 class="p-b-16"><a href="" class="tit9">{{$post->title_en}}</a></h4>
								<div class="txt32 flex-w p-b-24">
									<span>
                                    {{$post->author_info->name ?? 'Anonymous'}}
										<span class="m-r-6 m-l-4">|</span>
									</span>

									<span>
                                    {{$post->created_at->format('d/m/Y')}}
										<span class="m-r-6 m-l-4">|</span>
									</span>
                                    
                                    <!--
                                    @php
                                        $tags=explode(',',$post->tags);
                                    @endphp
                                
                                    @foreach($tags as $tag)
									<span>
									    {{$tag}}
										<span class="m-r-6 m-l-4">|</span>
									</span>
                                    @endforeach
                                    -->
                                    
								</div>
								<p>{!! html_entity_decode($post->description_en) !!}</p>

							@elseif(App::getLocale()=="ru")
								<h4 class="p-b-16"><a href="" class="tit9">{{$post->title_ru}}</a></h4>
								<div class="txt32 flex-w p-b-24">
									<span>
                                    {{$post->author_info->name ?? 'Anonymous'}}
										<span class="m-r-6 m-l-4">|</span>
									</span>

									<span>
                                    {{$post->created_at->format('d/m/Y')}}
										<span class="m-r-6 m-l-4">|</span>
									</span>
                                    <!--
                                    @php
                                        $tags=explode(',',$post->tags);
                                    @endphp

                                    @foreach($tags as $tag)
									<span>
									    {{$tag}}
										<span class="m-r-6 m-l-4">|</span>
									</span>
                                    @endforeach
                                    -->
								</div>
								<p>{!! html_entity_decode($post->description_ru) !!}</p>
							@else
								<h4 class="p-b-16"><a href="" class="tit9">{{$post->title_ar}}</a></h4>
								<div class="txt32 flex-w p-b-24">
									<span>
                                    {{$post->author_info->name ?? 'Anonymous'}}
										<span class="m-r-6 m-l-4">|</span>
									</span>

									<span>
                                    {{$post->created_at->format('d/m/Y')}}
										<span class="m-r-6 m-l-4">|</span>
									</span>
                                    <!--
                                    @php
                                        $tags=explode(',',$post->tags);
                                    @endphp

                                    @foreach($tags as $tag)
									<span>
									    {{$tag}}
										<span class="m-r-6 m-l-4">|</span>
									</span>
                                    @endforeach
                                    -->
								</div>
								<p>{!! html_entity_decode($post->description_ar) !!}</p>
							@endif
							</div>
						</div>
                    </div>
				</div>

                <div class="col-md-4 col-lg-3">
					<div class="sidebar2 p-t-80 p-b-80 p-l-20 p-l-0-md p-t-0-md">
						<!-- Çok Okunanlar -->
						<div class="popular">
							<h4 class="txt33 p-b-35 p-t-58">@lang('blog.cok-okunanlar')</h4>
							<ul>
								@foreach($recent_posts as $post)
								<li class="flex-w m-b-25">
									<div class="size16 bo-rad-10 wrap-pic-w of-hidden m-r-18">
										<a href="{{route('blog.detail',$post->slug_en)}}">
											<img src="{{$post->photo}}" alt="{{$post->photo}}">
										</a>
									</div>

									<div class="size28">
										<a href="{{route('blog.detail',$post->slug_en)}}" class="dis-block txt28 m-b-8">
											{{$post->title_en}}
										</a>
										<span class="txt14">{{$post->created_at->format('d/m/y')}}</span>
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
<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5f2e5abf393162001291e431&product=inline-share-buttons' async='async'></script>
@endpush
@push('scripts')
<script>
$(document).ready(function(){

    (function($) {
        "use strict";

        $('.btn-reply.reply').click(function(e){
            e.preventDefault();
            $('.btn-reply.reply').show();

            $('.comment_btn.comment').hide();
            $('.comment_btn.reply').show();

            $(this).hide();
            $('.btn-reply.cancel').hide();
            $(this).siblings('.btn-reply.cancel').show();

            var parent_id = $(this).data('id');
            var html = $('#commentForm');
            $( html).find('#parent_id').val(parent_id);
            $('#commentFormContainer').hide();
            $(this).parents('.comment-list').append(html).fadeIn('slow').addClass('appended');
          });

        $('.comment-list').on('click','.btn-reply.cancel',function(e){
            e.preventDefault();
            $(this).hide();
            $('.btn-reply.reply').show();

            $('.comment_btn.reply').hide();
            $('.comment_btn.comment').show();

            $('#commentFormContainer').show();
            var html = $('#commentForm');
            $( html).find('#parent_id').val('');

            $('#commentFormContainer').append(html);
        });

 })(jQuery)
})
</script>
@endpush
