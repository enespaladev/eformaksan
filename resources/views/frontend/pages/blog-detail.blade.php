@extends('frontend.layouts.master')

@section('meta')
    @php
        $locale = App::getLocale();

        $detailRoutes = [
            'tr' => 'blog.detay',
            'en' => 'blog.detail',
            'ru' => 'blog.detail-ru',
            'ar' => 'blog.detail-ar',
        ];
        $currentDetailRoute = $detailRoutes[$locale] ?? 'blog.detail';

        $slugField  = "slug_{$locale}";
        $titleField = "title_{$locale}";
        $quoteField = "quote_{$locale}";

        $postSlug  = $post->$slugField ?? $post->slug_tr;
        $postTitle = $post->$titleField ?? $post->title_tr;
        $postDesc  = $post->$quoteField ?? ($post->quote_tr ?? '');
        $postImage = !empty($post->photo2) ? asset($post->photo2) : (!empty($post->photo) ? asset($post->photo) : '');

        $currentUrl = route($currentDetailRoute, ['locale' => $locale, $slugField => $postSlug]);
    @endphp

    <title>{{ $postTitle }}</title>
    <meta name="title" content="{{ $postTitle }}">
    <meta name="description" content="{{ $postDesc }}">
    <link rel="canonical" href="{{ $currentUrl }}" />

    {{-- Sosyal Medya (Open Graph) --}}
    <meta property="fb:app_id" content="381881550781665">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta property="og:title" content="{{ $postTitle }}">
    <meta property="og:description" content="{{ $postDesc }}">
    @if(!empty($postImage))
        <meta property="og:image" content="{{ $postImage }}">
    @endif
    <meta property="og:site_name" content="Efor Makina">

    {{-- Arama Motoru ve Dil Yönergeleri --}}
    <meta name="content-language" content="{{ $locale }}" />
    <meta name="robots" content="index, follow, all" />
    <meta name="googlebot" content="index, follow, all" />
    <meta name="author" content="Efor Makina">
    <meta name="copyright" content="©{{ date('Y') }} @lang('anasayfa.copyright')" />

    {{-- Çoklu Dil (Hreflang) Etiketleri --}}
    @if(!empty($post->slug_en))
        <link rel="alternate" hreflang="x-default" href="{{ route('blog.detail', ['locale' => 'en', 'slug_en' => $post->slug_en]) }}" />
        <link rel="alternate" hreflang="en" href="{{ route('blog.detail', ['locale' => 'en', 'slug_en' => $post->slug_en]) }}" />
    @endif
    @if(!empty($post->slug_tr))
        <link rel="alternate" hreflang="tr" href="{{ route('blog.detay', ['locale' => 'tr', 'slug_tr' => $post->slug_tr]) }}" />
    @endif
    @if(!empty($post->slug_ru))
        <link rel="alternate" hreflang="ru" href="{{ route('blog.detail-ru', ['locale' => 'ru', 'slug_ru' => $post->slug_ru]) }}" />
    @endif
    @if(!empty($post->slug_ar))
        <link rel="alternate" hreflang="ar" href="{{ route('blog.detail-ar', ['locale' => 'ar', 'slug_ar' => $post->slug_ar]) }}" />
    @endif
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/destek.css') }}">
    <style>
        :root {
            --efor-primary: #d9232e;
            --efor-primary-hover: #b91c26;
            --efor-dark: #1e293b;
            --efor-muted: #64748b;
            --efor-bg: #f8fafc;
            --efor-border: #e2e8f0;
        }

        .modern-article-page {
            background-color: var(--efor-bg);
            padding-bottom: 95px;
        }

        /* Hero / Başlık Alanı */
        .modern-article-hero {
            position: relative;
            background-size: cover;
            background-position: center;
            padding: 155px 15px 85px;
            text-align: center;
            color: #ffffff;
            overflow: hidden;
        }

        .modern-article-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(30, 41, 59, 0.76) 100%);
        }

        .modern-article-hero-content {
            position: relative;
            z-index: 1;
            max-width: 860px;
            margin: 0 auto;
        }

        .modern-article-hero h1 {
            font-size: clamp(1.75rem, 3.2vw, 2.55rem);
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
            line-height: 1.3;
            margin-bottom: 16px;
        }

        .modern-hero-divider {
            width: 64px;
            height: 4px;
            background: var(--efor-primary);
            margin: 0 auto;
            border-radius: 99px;
        }

        /* Breadcrumb */
        .modern-breadcrumb {
            background: #ffffff;
            border-bottom: 1px solid var(--efor-border);
            padding: 14px 0;
            margin-bottom: 45px;
            font-size: 0.9rem;
        }

        .modern-breadcrumb a {
            color: var(--efor-muted);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .modern-breadcrumb a:hover {
            color: var(--efor-primary);
        }

        .modern-breadcrumb .sep {
            margin: 0 10px;
            color: #cbd5e1;
        }

        .modern-breadcrumb .current {
            color: var(--efor-dark);
            font-weight: 600;
        }

        /* Makale Ana Kartı */
        .modern-article-card {
            background: #ffffff;
            border: 1px solid var(--efor-border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.06);
        }

        .modern-article-cover {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            max-height: 460px;
            overflow: hidden;
            background-color: #f1f5f9;
        }

        .modern-article-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .modern-article-date {
            position: absolute;
            top: 22px;
            {{ App::getLocale() === 'ar' ? 'right' : 'left' }}: 22px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(6px);
            padding: 10px 16px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16);
            border-bottom: 3px solid var(--efor-primary);
            line-height: 1.15;
        }

        .modern-article-date .day {
            display: block;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--efor-dark);
        }

        .modern-article-date .month-year {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--efor-muted);
            margin-top: 2px;
        }

        .modern-article-body {
            padding: 36px 42px 44px;
            text-align: {{ App::getLocale() === 'ar' ? 'right' : 'left' }};
        }

        @media (max-width: 575px) {
            .modern-article-body {
                padding: 24px 20px 30px;
            }
        }

        /* Meta Bilgiler */
        .modern-article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.88rem;
            color: var(--efor-muted);
        }

        .modern-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .modern-meta-dot {
            color: #cbd5e1;
        }

        .modern-article-heading {
            font-size: clamp(1.4rem, 2.4vw, 1.85rem);
            font-weight: 700;
            color: var(--efor-dark);
            line-height: 1.35;
            margin: 0 0 22px;
        }

        /* Zengin İçerik Tipografisi */
        .modern-article-content {
            color: #334155;
            font-size: 1.04rem;
            line-height: 1.85;
        }

        .modern-article-content p {
            margin-bottom: 1.25rem;
            color: #334155;
            font-size: 1.04rem;
            line-height: 1.85;
        }

        .modern-article-content h2,
        .modern-article-content h3,
        .modern-article-content h4 {
            color: var(--efor-dark);
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 0.9rem;
            line-height: 1.35;
        }

        .modern-article-content ul,
        .modern-article-content ol {
            padding-{{ App::getLocale() === 'ar' ? 'right' : 'left' }}: 1.4rem;
            margin-bottom: 1.25rem;
        }

        .modern-article-content li {
            margin-bottom: 0.5rem;
        }

        .modern-article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 1.5rem 0;
        }

        .modern-article-content blockquote {
            border-{{ App::getLocale() === 'ar' ? 'right' : 'left' }}: 4px solid var(--efor-primary);
            background: #f8fafc;
            padding: 16px 22px;
            border-radius: 10px;
            margin: 1.5rem 0;
            font-style: italic;
            color: var(--efor-dark);
        }

        /* Paylaşım ve Geri Dön Alt Şeridi */
        .modern-article-footer {
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .modern-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            background: #f1f5f9;
            color: var(--efor-dark) !important;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none !important;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .modern-back-btn:hover {
            background: var(--efor-primary);
            color: #ffffff !important;
        }

        /* Sidebar (Çok Okunanlar) */
        .modern-sidebar-card {
            background: #ffffff;
            border: 1px solid var(--efor-border);
            border-radius: 18px;
            padding: 28px 24px;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
            position: sticky;
            top: 110px;
            text-align: {{ App::getLocale() === 'ar' ? 'right' : 'left' }};
        }

        @media (max-width: 767px) {
            .modern-sidebar-card {
                margin-top: 40px;
                position: static;
            }
        }

        .modern-sidebar-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--efor-dark);
            margin: 0 0 22px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
            position: relative;
        }

        .modern-sidebar-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            {{ App::getLocale() === 'ar' ? 'right' : 'left' }}: 0;
            width: 48px;
            height: 2px;
            background: var(--efor-primary);
        }

        .modern-recent-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .modern-recent-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .modern-recent-thumb {
            width: 74px;
            height: 74px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            background: #f1f5f9;
            border: 1px solid var(--efor-border);
        }

        .modern-recent-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .modern-recent-item:hover .modern-recent-thumb img {
            transform: scale(1.08);
        }

        .modern-recent-info {
            flex: 1;
            min-width: 0;
        }

        .modern-recent-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--efor-dark);
            line-height: 1.4;
            text-decoration: none !important;
            margin-bottom: 6px;
            transition: color 0.2s ease;
        }

        .modern-recent-item:hover .modern-recent-title {
            color: var(--efor-primary);
        }

        .modern-recent-date {
            font-size: 0.78rem;
            color: var(--efor-muted);
            display: block;
        }
    </style>
@endsection

@section('main-content')

@php
    $locale = App::getLocale();

    $blogListRoutes = [
        'tr' => 'blog',
        'en' => 'blog',
        'ru' => 'blog-ru',
        'ar' => 'blog-ar',
    ];
    $blogListRoute = $blogListRoutes[$locale] ?? 'blog';

    $detailRoutes = [
        'tr' => 'blog.detay',
        'en' => 'blog.detail',
        'ru' => 'blog.detail-ru',
        'ar' => 'blog.detail-ar',
    ];
    $detailRouteName = $detailRoutes[$locale] ?? 'blog.detail';

    $slugField  = "slug_{$locale}";
    $titleField = "title_{$locale}";
    $descField  = "description_{$locale}";

    $postTitle = $post->$titleField ?? $post->title_tr;
    $postBody  = $post->$descField ?? $post->description_tr;
@endphp

<div class="modern-article-page">

    {{-- Sayfa Başlığı (Hero) --}}
    <section class="modern-article-hero" style="background-image: url('{{ asset('frontend/images/blog/blog.webp') }}');">
        <div class="modern-article-hero-content">
            <h1>{{ $postTitle }}</h1>
            <div class="modern-hero-divider"></div>
        </div>
    </section>

    {{-- Breadcrumb --}}
    <nav class="modern-breadcrumb" aria-label="Breadcrumb">
        <div class="container">
            <a href="{{ route('home') }}">@lang('anasayfa.anasayfa')</a>
            <span class="sep">/</span>
            <a href="{{ route($blogListRoute) }}">@lang('anasayfa.blog')</a>
            <span class="sep">/</span>
            <span class="current">{{ $postTitle }}</span>
        </div>
    </nav>

    <!--=========== İÇERİK ALANI BAŞLANGIÇ ==========-->
    <div class="container">
        <div class="row">

            {{-- Sol Kolon: Makale Detayı --}}
            <div class="col-md-8 col-lg-9">
                <article class="modern-article-card">
                    @if(!empty($post->photo2) || !empty($post->photo))
                        <div class="modern-article-cover">
                            <img src="{{ $post->photo2 ?: $post->photo }}" alt="{{ $postTitle }}">
                            @if($post->created_at)
                                <div class="modern-article-date">
                                    <span class="day">{{ $post->created_at->format('d') }}</span>
                                    <span class="month-year">{{ $post->created_at->format('m/Y') }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="modern-article-body">
                        <div class="modern-article-meta">
                            <span class="modern-meta-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                {{ $post->author_info->name ?? 'Efor Makina' }}
                            </span>

                            @if($post->created_at)
                                <span class="modern-meta-dot">•</span>
                                <span class="modern-meta-item">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    {{ $post->created_at->format('d.m.Y') }}
                                </span>
                            @endif
                        </div>

                        <h2 class="modern-article-heading">{{ $postTitle }}</h2>

                        <div class="modern-article-content">
                            {!! html_entity_decode($postBody) !!}
                        </div>

                        <div class="modern-article-footer">
                            <a href="{{ route($blogListRoute) }}" class="modern-back-btn">
                                @if($locale === 'ar')
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                @else
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                                @endif
                                <span>@lang('anasayfa.blog')</span>
                            </a>

                            <div class="sharethis-inline-share-buttons"></div>
                        </div>
                    </div>
                </article>
            </div>

            {{-- Sağ Kolon: Çok Okunanlar Sidebar --}}
            <aside class="col-md-4 col-lg-3">
                <div class="modern-sidebar-card">
                    <h3 class="modern-sidebar-title">@lang('blog.cok-okunanlar')</h3>

                    <ul class="modern-recent-list">
                        @foreach($recent_posts as $recent)
                            @php
                                $recentSlug  = $recent->$slugField ?? $recent->slug_tr;
                                $recentTitle = $recent->$titleField ?? $recent->title_tr;
                                $recentUrl   = route($detailRouteName, $recentSlug);
                            @endphp

                            <li class="modern-recent-item">
                                <a href="{{ $recentUrl }}" class="modern-recent-thumb" title="{{ $recentTitle }}">
                                    <img src="{{ $recent->photo ?: $recent->photo2 }}" alt="{{ $recentTitle }}" loading="lazy">
                                </a>

                                <div class="modern-recent-info">
                                    <a href="{{ $recentUrl }}" class="modern-recent-title" title="{{ $recentTitle }}">
                                        {{ $recentTitle }}
                                    </a>
                                    @if($recent->created_at)
                                        <span class="modern-recent-date">{{ $recent->created_at->format('d.m.Y') }}</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

        </div>
    </div>
    <!--========== İçerik Alanı Son ==========-->
</div>
@endsection

@push('styles')
    <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=5f2e5abf393162001291e431&product=inline-share-buttons" async="async"></script>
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
            $(html).find('#parent_id').val(parent_id);
            $('#commentFormContainer').hide();
            $(this).parents('.comment-list').append(html).fadeIn('slow').addClass('appended');
        });

        $('.comment-list').on('click', '.btn-reply.cancel', function(e){
            e.preventDefault();
            $(this).hide();
            $('.btn-reply.reply').show();

            $('.comment_btn.reply').hide();
            $('.comment_btn.comment').show();

            $('#commentFormContainer').show();
            var html = $('#commentForm');
            $(html).find('#parent_id').val('');

            $('#commentFormContainer').append(html);
        });
    })(jQuery);
});
</script>
@endpush
