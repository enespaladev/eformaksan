<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bayilik extends Model
{
    use HasFactory;
    protected $table = 'bayiliks';
    public $fillable=['ad_soyad','e_posta','telefon','message','ulke','sehir','ilce'];
}