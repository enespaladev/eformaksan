<?php

/*
|--------------------------------------------------------------------------
| Sayfa slug / route haritasi
|--------------------------------------------------------------------------
|
| Dosya yolu: config/page_slugs.php
|
| Her satir bir "mantiksal sayfa"yi temsil eder. Icindeki dizi, o sayfanin
| her dildeki ROUTE ADINI tutar (route path'ini degil).
|
| Bu harita uc yerde kullanilir:
|   1. CanonicalLocale middleware  -> yanlis locale/slug ciftini 301 ile duzeltir
|   2. Dil degistirici partial     -> dogru karsilik URL'ini uretir
|   3. hreflang partial            -> alternate linklerini uretir
|
| Yeni bir sayfa eklerken sadece buraya bir satir eklemen yeterli.
|
*/

return [

    'pages' => [

        'home' => [
            'tr' => 'home',
            'en' => 'home',
            'ru' => 'home',
            'ar' => 'home',
        ],

        'kurumsal' => [
            'tr' => 'kurumsal',
            'en' => 'corporate',
            'ru' => 'corporate-ru',
            'ar' => 'corporate-ar',
        ],

        'urunler' => [
            'tr' => 'urunler',
            'en' => 'product-lists',
            'ru' => 'product-lists-ru',
            'ar' => 'product-lists-ar',
        ],

        'bayilik' => [
            'tr' => 'bayilik',
            'en' => 'dealership',
            'ru' => 'dealership-ru',
            'ar' => 'dealership-ar',
        ],

        'blog' => [
            // DIKKAT: routes/web.php icinde TR ve EN blog ayni route adini
            // ('blog') ve ayni path'i ('/blog') paylasiyor. Bu bir sorun degil,
            // /tr/blog ve /en/blog ayri URL'ler olarak calisiyor.
            'tr' => 'blog',
            'en' => 'blog',
            'ru' => 'blog-ru',
            'ar' => 'blog-ar',
        ],

        'insan-kaynaklari' => [
            'tr' => 'insan.kaynaklari',
            'en' => 'human.resource',
            'ru' => 'human.resource-ru',
            'ar' => 'human.resource-ar',
        ],

        'iletisim' => [
            'tr' => 'iletisim',
            'en' => 'contact',
            'ru' => 'contact-ru',
            'ar' => 'contact-ar',
        ],

    ],

    /*
    |----------------------------------------------------------------------
    | Detay sayfalari (slug parametreli)
    |----------------------------------------------------------------------
    |
    | Bunlarda slug veritabanindan gelir, bu yuzden route adi haritasinin
    | yaninda hangi model ve hangi kolonun kullanilacagi da gerekir.
    | Model adlarini ve kolon adlarini kendi projene gore duzelt.
    |
    */

    'details' => [

        'urun-detay' => [
            'model'  => \App\Models\Product::class,   // Laravel 7'de modeller app/ altinda olabilir
            'routes' => [
                'tr' => ['name' => 'urundetay',         'param' => 'slug', 'column' => 'slug_tr'],
                'en' => ['name' => 'product-detail',    'param' => 'slug_en', 'column' => 'slug_en'],
                'ru' => ['name' => 'product-detail-ru', 'param' => 'slug_ru', 'column' => 'slug_ru'],
                'ar' => ['name' => 'product-detail-ar', 'param' => 'slug_ar', 'column' => 'slug_ar'],
            ],
        ],

        'urun-kategori' => [
            'model'  => \App\Models\Category::class,
            'routes' => [
                'tr' => ['name' => 'urun-kategori',  'param' => 'slug_tr', 'column' => 'slug_tr'],
                'en' => ['name' => 'product-cat',    'param' => 'slug_en', 'column' => 'slug_en'],
                'ru' => ['name' => 'product-cat-ru', 'param' => 'slug_ru', 'column' => 'slug_ru'],
                'ar' => ['name' => 'product-cat-ar', 'param' => 'slug_ar', 'column' => 'slug_ar'],
            ],
        ],

        'blog-detay' => [
            'model'  => \App\Models\Post::class,
            'routes' => [
                'tr' => ['name' => 'blog.detay',     'param' => 'slug_tr', 'column' => 'slug_tr'],
                'en' => ['name' => 'blog.detail',    'param' => 'slug_en', 'column' => 'slug_en'],
                'ru' => ['name' => 'blog.detail-ru', 'param' => 'slug_ru', 'column' => 'slug_ru'],
                'ar' => ['name' => 'blog.detail-ar', 'param' => 'slug_ar', 'column' => 'slug_ar'],
            ],
        ],

    ],

];