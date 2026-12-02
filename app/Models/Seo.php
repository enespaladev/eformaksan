<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    protected $fillable = [
        'page_key',
        'locale',
        'title',
        'description',
        'keywords',
    ];

    public const PAGES = [
        'anasayfa' => 'Anasayfa',
        'kurumsal' => 'Kurumsal',
        'urunler' => 'Ürünler',
        'urun_detay' => 'Ürün Detay',
        'bayilik' => 'Bayilik',
        'blog' => 'Blog',
        'blog_detay' => 'Blog Detay',
        'insan_kaynaklari' => 'İnsan Kaynakları',
        'iletisim' => 'İletişim',
    ];

    public const LOCALES = ['tr', 'en', 'ru', 'ar'];
}
