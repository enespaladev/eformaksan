<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo extends Model

{
    protected $fillable=[

        // ! Türkçe //
        'anasayfa_title', 'kurumsal_title', 'urunler_title', 'urun_detay_title', 'bayilik_title', 'blog_title' , 
        'blog_detay_title', 'insan_kaynaklari_title', 'iletisim_title',
        
        'anasayfa_description', 'kurumsal_description', 'urunler_description', 'urun_detay_description', 'bayilik_description', 'blog_description' , 
        'blog_detay_description', 'insan_kaynaklari_description', 'iletisim_description',
        
        'anasayfa_keywords', 'kurumsal_keywords', 'urunler_keywords', 'urun_detay_keywords', 'bayilik_keywords', 'blog_keywords' , 
        'blog_detay_keywords', 'insan_kaynaklari_keywords', 'iletisim_keywords',
        // ! Türkçe Son //

    ];
}
