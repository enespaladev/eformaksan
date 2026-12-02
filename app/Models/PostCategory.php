<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Post;
class PostCategory extends Model
{
    protected $fillable=[
        'title_tr','title_en','title_ru','title_ar',
        'slug_tr','slug_en','slug_ru','slug_ar',
        'status'
    ];
    
    public function post(){
        return $this->hasMany('App\Models\Post','post_cat_id','id')->where('status','active');
    }

        public static function getBlogByCategoryTR($slug_tr){
        return PostCategory::with('post')->where('slug_tr',$slug_tr)->first();
    }
    public static function getBlogByCategoryEN($slug_en){
        return PostCategory::with('post')->where('slug_en',$slug_en)->first();
    }
    public static function getBlogByCategoryRU($slug_ru){
        return PostCategory::with('post')->where('slug_ru',$slug_ru)->first();
    }
    public static function getBlogByCategoryAR($slug_ar){
        return PostCategory::with('post')->where('slug_ar',$slug_ar)->first();
    }
}
