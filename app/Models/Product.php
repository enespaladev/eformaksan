<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
class Product extends Model
{
    protected $fillable=[
        'id',
        'title','title_en','title_ru','title_ar',
        'seo_title_tr','seo_title_en','seo_title_ru','seo_title_ar',
        'seo_desc_tr','seo_desc_en','seo_desc_ru','seo_desc_ar',
        'seo_keywords_tr', 'seo_keywords_en', 'seo_keywords_ru', 'seo_keywords_ar',
        'slug','slug_en','slug_ru','slug_ar',
        'summary','summary_en','summary_ru','summary_ar',
        'description','description_en','description_ru','description_ar',
        'short_description','short_description_en','short_description_ru','short_description_ar',
        'model_link','video_link','photo','photo_en','photo_ru','photo_ar','cat_id','child_cat_id','status',
        'enerji','length','width','height','weight', 
        'dogal_gaz_min','dogal_gaz_max','dogal_gaz_ort',
        'elektrik_min','elektrik_max','elektrik_ort', 'elektrik_bilesenleri',
        'lpg_min','lpg_max','lpg_ort',
        'motorin_min','motorin_max','motorin_ort',
        'product_type', 'slug_code', 
        'kakao_kg','kahve_kg','cips_kg','misir_kg','kaju_kg','findik_kg','kabuklu_findik_kg','badem_sekeri_kg','kabuklu_badem_kg',
        'badem_kg','ay_cekirdegi_kg','kabak_cekirdegi_kg','tuzlu_leblebi_kg','leblebi_sekeri_kg','ham_leblebi_kg','soslu_leblebi_kg',
        'tofy_leblebi_kg','kaplamali_leblebi_kg','citir_leblebi_kg','sari_leblebi_kg','beyaz_leblebi_kg','leblebi_kg','amigo_fistik_kg',
        'tofy_fistik_kg','kaplamali_fistik_kg','soslu_fistik_kg','antep_fistigi_kg','kabuklu_fistik_kg','tuzlu_fistik_kg','fistik_kg',
    ];

    public function cat_info(){
        return $this->hasOne('App\Models\Category','id','cat_id');
    }
    public function sub_cat_info(){
        return $this->hasOne('App\Models\Category','id','child_cat_id');
    }
    public static function getAllProduct(){
        return Product::with(['cat_info','sub_cat_info'])->orderBy('id','desc')->paginate(10);
    }
    public function rel_prods(){
        return $this->hasMany('App\Models\Product','cat_id','cat_id')->where('status','active')->orderBy('id','DESC')->limit(8);
    }
    public function getReview(){
        return $this->hasMany('App\Models\ProductReview','product_id','id')->with('user_info')->where('status','active')->orderBy('id','DESC');
    }
    public static function getProductBySlug($slug){
        return Product::with(['cat_info','rel_prods'])->where('slug',$slug)->first();
    }

    public static function getProductBySlugEn($slug_en){
        return Product::with(['cat_info','rel_prods','getReview'])->where('slug_en',$slug_en)->first();
    }

    public static function getProductBySlugRu($slug_ru){
        return Product::with(['cat_info','rel_prods','getReview'])->where('slug_ru',$slug_ru)->first();
    }

    public static function getProductBySlugAr($slug_ar){
        return Product::with(['cat_info','rel_prods','getReview'])->where('slug_ar',$slug_ar)->first();
    }
    
    public static function countActiveProduct(){
        $data=Product::where('status','active')->count();
        if($data){
            return $data;
        }
        return 0;
    }

    public function carts(){
        return $this->hasMany(Cart::class)->whereNotNull('order_id');
    }

    public function wishlists(){
        return $this->hasMany(Wishlist::class)->whereNotNull('cart_id');
    }

    public function brand(){
        return $this->hasOne(Brand::class,'id','brand_id');
    }

}
