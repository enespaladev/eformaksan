<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo_ru extends Model
{
    protected $table = 'seo_ru';
    protected $fillable=[
        
        // *todo Rusça //
        'anasayfa_title_ru', 'kurumsal_title_ru', 'urunler_title_ru', 'urun_detay_title_ru', 'bayilik_title_ru', 'blog_title_ru' , 
        'blog_detay_title_ru', 'insan_kaynaklari_title_ru', 'iletisim_title_ru',
        
        'anasayfa_description_ru', 'kurumsal_description_ru', 'urunler_description_ru', 'urun_detay_description_ru', 'bayilik_description_ru', 'blog_description_ru' , 
        'blog_detay_description_ru', 'insan_kaynaklari_description_ru', 'iletisim_description_ru',
        
        'anasayfa_keywords_ru', 'kurumsal_keywords_ru', 'urunler_keywords_ru', 'urun_detay_keywords_ru', 'bayilik_keywords_ru', 'blog_keywords_ru' , 
        'blog_detay_keywords_ru', 'insan_kaynaklari_keywords_ru', 'iletisim_keywords_ru',
        // *todo Rusça Son //
    ];
}
