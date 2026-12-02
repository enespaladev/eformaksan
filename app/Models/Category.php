<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'title_tr', 'title_en', 'title_ru', 'title_ar',
        'slug_tr', 'slug_en', 'slug_ru', 'slug_ar',
        'summary_tr', 'summary_en', 'summary_ru', 'summary_ar',
        'seo_title_tr', 'seo_title_en', 'seo_title_ru', 'seo_title_ar',
        'seo_desc_tr', 'seo_desc_en', 'seo_desc_ru', 'seo_desc_ar',
        'seo_keywords_tr', 'seo_keywords_en', 'seo_keywords_ru', 'seo_keywords_ar',
        'photo', 'photo_en', 'photo_ru', 'photo_ar',
        'status', 'is_parent', 'parent_id', 'added_by',
    ];

    protected $casts = [
        'is_parent' => 'boolean',
    ];

    /* -----------------------------------------------------------------
     * İlişkiler (Relationships)
     * ----------------------------------------------------------------- */

    public function parent_info()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    public function child_cat()
    {
        return $this->hasMany(self::class, 'parent_id', 'id')->where('status', 'active');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'cat_id', 'id')->where('status', 'active');
    }

    public function sub_products()
    {
        return $this->hasMany(Product::class, 'child_cat_id', 'id')->where('status', 'active');
    }

    /* -----------------------------------------------------------------
     * Admin / Controller Yardımcı Metodları
     * ----------------------------------------------------------------- */

    public static function getAllCategory()
    {
        return self::with('parent_info')->orderBy('id', 'DESC')->paginate(10);
    }

    /**
     * Üst kategori silindiğinde alt kategorileri bağımsız ana kategori yapar.
     */
    public static function shiftChild($catIds)
    {
        return self::whereIn('id', $catIds)->update([
            'is_parent' => 1,
            'parent_id' => null,
        ]);
    }

    /**
     * Seçilen üst kategoriye ait alt kategorileri aktif dile göre döndürür.
     */
    public static function getChildByParentID($id, ?string $locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $column = in_array($locale, ['tr', 'en', 'ru', 'ar']) ? "title_{$locale}" : 'title_tr';

        return self::where('parent_id', $id)
            ->orderBy('id', 'ASC')
            ->pluck($column, 'id');
    }

    /* -----------------------------------------------------------------
     * Frontend Sorgu Metodları
     * ----------------------------------------------------------------- */

    public static function getAllParentWithChild()
    {
        return self::with('child_cat')
            ->where('is_parent', 1)
            ->where('status', 'active')
            ->orderBy('created_at', 'ASC')
            ->get();
    }

    /**
     * Tüm diller için tek merkezden kategori ve ürünlerini getirir.
     */
    public static function getProductByCategorySlug(string $slug, ?string $locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $column = in_array($locale, ['tr', 'en', 'ru', 'ar']) ? "slug_{$locale}" : 'slug_tr';

        return self::with('products')->where($column, $slug)->first();
    }

    public static function getProductByCat($slug_tr)
    {
        return self::getProductByCategorySlug($slug_tr, 'tr');
    }

    public static function getProductByCatEn($slug_en)
    {
        return self::getProductByCategorySlug($slug_en, 'en');
    }

    public static function getProductByCatRu($slug_ru)
    {
        return self::getProductByCategorySlug($slug_ru, 'ru');
    }

    public static function getProductByCatAr($slug_ar)
    {
        return self::getProductByCategorySlug($slug_ar, 'ar');
    }

    public static function getProductBySubCat($slug, ?string $locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $column = in_array($locale, ['tr', 'en', 'ru', 'ar']) ? "slug_{$locale}" : 'slug_tr';

        return self::with('sub_products')->where($column, $slug)->first();
    }

    public static function countActiveCategory(): int
    {
        return self::where('status', 'active')->count();
    }
}
