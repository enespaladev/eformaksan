<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Kendi modelinize göre güncelleyin
use App\Models\Blog;    // Kendi modelinize göre güncelleyin

class SitemapController extends Controller
{
    public function index()
    {
        $dynamicUrls = [];
        
        // Config dosyanızdaki dinamik grupları dönüyoruz
        foreach (config('page_slugs.details') as $group) {
            $modelClass = $group['model']; // Örn: App\Models\Product
            
            // Veritabanındaki aktif kayıtları çekiyoruz
            // Not: Eğer modelinizde 'is_active' gibi bir sütun varsa buraya ekleyin
            $records = $modelClass::all(); 
            
            foreach ($records as $record) {
                foreach ($group['routes'] as $locale => $routeDef) {
                    $slugColumn = $routeDef['column']; // Hangi dildeki slug sütunu?
                    
                    // Eğer o dilde slug doluysa sitemap'e ekle
                    if (!empty($record->$slugColumn)) {
                        $dynamicUrls[] = [
                            'loc' => route($routeDef['name'], [
                                'locale' => $locale,
                                $routeDef['param'] => $record->$slugColumn
                            ]),
                            'lastmod' => $record->updated_at->tz('UTC')->toAtomString()
                        ];
                    }
                }
            }
        }
    
        return response()->view('sitemap', [
            'dynamicUrls' => $dynamicUrls
        ])->header('Content-Type', 'text/xml');
    }
}