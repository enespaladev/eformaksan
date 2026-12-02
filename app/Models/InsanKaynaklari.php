<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InsanKaynaklari extends Model
{
    use HasFactory;
    protected $table = 'insan_kaynaklaris';
    public $fillable=['ad_soyad','e_posta','telefon','ogrenim','askerlik','dogum_tarihi','yasadigi_yer','cv','pozisyon','message','photo'];
}