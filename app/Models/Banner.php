<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable=[
        'title','title_en','title_ru','title_ar',
        'slug',
        'description','description_en','description_ru','description_ar',
        'photo','photo_en','photo_ru','photo_ar',
        'status'
        ];
}
