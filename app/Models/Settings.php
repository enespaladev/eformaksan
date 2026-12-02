<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $fillable=[
        'header_ust','header_ust_en','header_ust_ru','header_ust_ar',
        'header_alt','header_alt_en','header_alt_ru','header_alt_ar',
        'urunler_aciklama','urunler_aciklama_en','urunler_aciklama_ru','urunler_aciklama_ar',
        'bayilik_aciklama','bayilik_aciklama_en','bayilik_aciklama_ru','bayilik_aciklama_ar',
        'ik_aciklama','ik_aciklama_en','ik_aciklama_ru','ik_aciklama_ar',
        'iletisim_aciklama','iletisim_aciklama_en','iletisim_aciklama_ru','iletisim_aciklama_ar',
        'footer_tr', 'footer_en', 'footer_ru', 'footer_ar',
        'logo','adres','telefon','email',
    ];
}
