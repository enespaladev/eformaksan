<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo_en extends Model
{
    protected $table = 'seo_en';
    protected $fillable=[
        // ?İngilizce //
        'anasayfa_title_en', 'kurumsal_title_en', 'urunler_title_en', 'urun_detay_title_en', 'bayilik_title_en', 'blog_title_en' , 
        'blog_detay_title_en', 'insan_kaynaklari_title_en', 'iletisim_title_en',
        
        'anasayfa_description_en', 'kurumsal_description_en', 'urunler_description_en', 'urun_detay_description_en', 'bayilik_description_en', 'blog_description_en' , 
        'blog_detay_description_en', 'insan_kaynaklari_description_en', 'iletisim_description_en',
        
        'anasayfa_keywords_en', 'kurumsal_keywords_en', 'urunler_keywords_en', 'urun_detay_keywords_en', 'bayilik_keywords_en', 'blog_keywords_en' , 
        'blog_detay_keywords_en', 'insan_kaynaklari_keywords_en', 'iletisim_keywords_en',
        // ?İngilizce Son //
    ];
}
