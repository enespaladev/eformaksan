<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo_ar extends Model
{
    protected $table = 'seo_ar';
    protected $fillable = [
         // *! Arapça //
         'anasayfa_title_ar', 'kurumsal_title_ar', 'urunler_title_ar', 'urun_detay_title_ar', 'bayilik_title_ar', 'blog_title_ar' , 
         'blog_detay_title_ar', 'insan_kaynaklari_title_ar', 'iletisim_title_ar',
         
         'anasayfa_description_ar', 'kurumsal_description_ar', 'urunler_description_ar', 'urun_detay_description_ar', 'bayilik_description_ar', 'blog_description_ar' , 
         'blog_detay_description_ar', 'insan_kaynaklari_description_ar', 'iletisim_description_ar',
         
         'anasayfa_keywords_ar', 'kurumsal_keywords_ar', 'urunler_keywords_ar', 'urun_detay_keywords_ar', 'bayilik_keywords_ar', 'blog_keywords_ar' , 
         'blog_detay_keywords_ar', 'insan_kaynaklari_keywords_ar', 'iletisim_keywords_ar'
         // ! Arapça Son //
    ];
}
