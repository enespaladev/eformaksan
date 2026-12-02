<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable=[
        'title_tr','title_en','title_ru','title_ar',
        'slug_tr','slug_en','slug_ru','slug_ar',
        'summary_tr','summary_en','summary_ru','summary_ar',
        'seo_title_tr','seo_title_en','seo_title_ru','seo_title_ar',
        'seo_desc_tr','seo_desc_en','seo_desc_ru','seo_desc_ar',
        'seo_keywords_tr','seo_keywords_en','seo_keywords_ru','seo_keywords_ar',
        'photo','photo_en','photo_ru','photo_ar',
        'status','is_parent','parent_id','added_by'
    ];

    public function parent_info(){
        return $this->hasOne('App\Models\Category','id','parent_id');
    }
    public static function getAllCategory(){
        return  Category::orderBy('id','DESC')->with('parent_info')->paginate(10);
    }

    public static function shiftChild($cat_id){
        return Category::whereIn('id',$cat_id)->update(['is_parent'=>0]);
    }
    public static function getChildByParentID($id){
        return Category::where('parent_id',$id)->orderBy('id','ASC')->pluck('title','id');
    }

    public function child_cat(){
        return $this->hasMany('App\Models\Category','parent_id','id')->where('status','active');
    }
    public static function getAllParentWithChild(){
        return Category::with('child_cat')->where('is_parent',1)->where('status','active')->orderBy('created_at','ASC')->get();
    }
    public function products(){
        return $this->hasMany('App\Models\Product','cat_id','id')->where('status','active');
    }
    public function sub_products(){
        return $this->hasMany('App\Models\Product','child_cat_id','id')->where('status','active');
    }
   public static function getProductByCat($slug_tr){
        return Category::with('products')->where('slug_tr',$slug_tr)->first();
    }
    public static function getProductByCatEn($slug_en){
        return Category::with('products')->where('slug_en',$slug_en)->first();
    }
    public static function getProductByCatRu($slug_ru){
        return Category::with('products')->where('slug_ru',$slug_ru)->first();
    }
    public static function getProductByCatAr($slug_ar){
        return Category::with('products')->where('slug_ar',$slug_ar)->first();
    }
    public static function getProductBySubCat($slug){
        // return $slug;
        return Category::with('sub_products')->where('slug',$slug)->first();
    }
    public static function countActiveCategory(){
        $data=Category::where('status','active')->count();
        if($data){
            return $data;
        }
        return 0;
    }
}
