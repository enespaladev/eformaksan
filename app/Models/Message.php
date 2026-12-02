<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    public $fillable=['ad_soyad','message','e_posta','telefon','read_at',];
}
