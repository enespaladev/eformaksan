<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teklif extends Model
{
    use HasFactory;
    protected $table = 'teklifs';
    public $fillable=['ad_soyad','e_posta','telefon','message','urun_adi'];
}