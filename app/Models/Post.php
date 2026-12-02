<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable=[
        'title_tr','title_en','title_ru','title_ar',
        'tags',
        'summary_tr','summary_en','summary_ru','summary_ar',
        'slug_tr','slug_en','slug_ru','slug_ar',
        'description_tr','description_en','description_ru','description_ar',
        'photo','photo2',
        'quote_tr','quote_en','quote_ru','quote_ar',
        'post_cat_id','post_tag_id','added_by','status'];


    public function cat_info(){
        return $this->hasOne('App\Models\PostCategory','id','post_cat_id');
    }
    public function tag_info(){
        return $this->hasOne('App\Models\PostTag','id','post_tag_id');
    }

    public function author_info(){
        return $this->hasOne('App\User','id','added_by');
    }
    public static function getAllPost(){
        return Post::with(['cat_info','author_info'])->orderBy('id','DESC')->paginate(10);
    }
    // public function get_comments(){
    //     return $this->hasMany('App\Models\PostComment','post_id','id');
    // }
    public static function getPostBySlugTr($slug_tr){
        return Post::with(['tag_info','author_info'])->where('slug_tr',$slug_tr)->where('status','active')->first();
    }

    public static function getPostBySlugEn($slug_en){
        return Post::with(['tag_info','author_info'])->where('slug_en',$slug_en)->where('status','active')->first();
    }

    public static function getPostBySlugRu($slug_ru){
        return Post::with(['tag_info','author_info'])->where('slug_ru',$slug_ru)->where('status','active')->first();
    }

    public static function getPostBySlugAr($slug_ar){
        return Post::with(['tag_info','author_info'])->where('slug_ar',$slug_ar)->where('status','active')->first();
    }

    public function comments(){
        return $this->hasMany(PostComment::class)->whereNull('parent_id')->where('status','active')->with('user_info')->orderBy('id','DESC');
    }
    public function allComments(){
        return $this->hasMany(PostComment::class)->where('status','active');
    }

    public static function getBlogByTagTr($slug_tr){
        return Post::where('tags',$slug_tr)->paginate(8);
    }
    public static function getBlogByTagEn($slug_en){
        return Post::where('tags',$slug_en)->paginate(8);
    }
    public static function getBlogByTagRu($slug_ru){
        return Post::where('tags',$slug_ru)->paginate(8);
    }
    public static function getBlogByTagAr($slug_ar){
        return Post::where('tags',$slug_ar)->paginate(8);
    }

    public static function countActivePost(){
        $data=Post::where('status','active')->count();
        if($data){
            return $data;
        }
        return 0;
    }
}
