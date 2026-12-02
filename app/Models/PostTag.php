<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostTag extends Model
{
    protected $fillable=
    [
        'title_tr','title_en','title_ru','title_ar',
        'slug_tr','slug_en','slug_ru','slug_ar',
        'status'
    ];
}
