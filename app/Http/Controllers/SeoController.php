<?php

namespace App\Http\Controllers;

use App\Models\Seo;
use App\Models\Seo_en;
use App\Models\Seo_ru;
use App\Models\Seo_ar;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $seo = Seo::orderBy('id','DESC')->paginate(10);
        return view('backend.seo.index')->with('seo', $seo);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.seo.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'anasayfa_title'=>'string|nullable',
            'kurumsal_title'=>'string|nullable',
            'urunler_title'=>'string|nullable',
            'urun_detay_title'=>'string|nullable',
            'bayilik_title'=>'string|nullable',
            'blog_title'=>'string|nullable',
            'blog_detay_title'=>'string|nullable',
            'insan_kaynaklari_title'=>'string|nullable',
            'iletisim_title'=>'string|nullable',

            'anasayfa_description'=>'string|nullable',
            'kurumsal_description'=>'string|nullable',
            'urunler_description'=>'string|nullable',
            'urun_detay_description'=>'string|nullable',
            'bayilik_description'=>'string|nullable',
            'blog_description'=>'string|nullable',
            'blog_detay_description'=>'string|nullable',
            'insan_kaynaklari_description'=>'string|nullable',
            'iletisim_description'=>'string|nullable',

            'anasayfa_keywords'=>'string|nullable',
            'kurumsal_keywords'=>'string|nullable',
            'urunler_keywords'=>'string|nullable',
            'urun_detay_keywords'=>'string|nullable',
            'bayilik_keywords'=>'string|nullable',
            'blog_keywords'=>'string|nullable',
            'blog_detay_keywords'=>'string|nullable',
            'insan_kaynaklari_keywords'=>'string|nullable',
            'iletisim_keywords'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=Seo::create($data);

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index');
    }
    
    
    public function store_en(Request $request)
    {
        $this->validate($request,[
            'anasayfa_title_en'=>'string|nullable',
            'kurumsal_title_en'=>'string|nullable',
            'urunler_title_en'=>'string|nullable',
            'urun_detay_title_en'=>'string|nullable',
            'bayilik_title_en'=>'string|nullable',
            'blog_title_en'=>'string|nullable',
            'blog_detay_title_en'=>'string|nullable',
            'insan_kaynaklari_title_en'=>'string|nullable',
            'iletisim_title_en'=>'string|nullable',

            'anasayfa_description_en'=>'string|nullable',
            'kurumsal_description_en'=>'string|nullable',
            'urunler_description_en'=>'string|nullable',
            'urun_detay_description_en'=>'string|nullable',
            'bayilik_description_en'=>'string|nullable',
            'blog_description_en'=>'string|nullable',
            'blog_detay_description_en'=>'string|nullable',
            'insan_kaynaklari_description_en'=>'string|nullable',
            'iletisim_description_en'=>'string|nullable',

            'anasayfa_keywords_en'=>'string|nullable',
            'kurumsal_keywords_en'=>'string|nullable',
            'urunler_keywords_en'=>'string|nullable',
            'urun_detay_keywords_en'=>'string|nullable',
            'bayilik_keywords_en'=>'string|nullable',
            'blog_keywords_en'=>'string|nullable',
            'blog_detay_keywords_en'=>'string|nullable',
            'insan_kaynaklari_keywords_en'=>'string|nullable',
            'iletisim_keywords_en'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=Seo_en::create($data);

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index');
    }

    public function store_ru(Request $request)
    {
        $this->validate($request,[
            'anasayfa_title_ru'=>'string|nullable',
            'kurumsal_title_ru'=>'string|nullable',
            'urunler_title_ru'=>'string|nullable',
            'urun_detay_title_ru'=>'string|nullable',
            'bayilik_title_ru'=>'string|nullable',
            'blog_title_ru'=>'string|nullable',
            'blog_detay_title_ru'=>'string|nullable',
            'insan_kaynaklari_title_ru'=>'string|nullable',
            'iletisim_title_ru'=>'string|nullable',

            'anasayfa_description_ru'=>'string|nullable',
            'kurumsal_description_ru'=>'string|nullable',
            'urunler_description_ru'=>'string|nullable',
            'urun_detay_description_ru'=>'string|nullable',
            'bayilik_description_ru'=>'string|nullable',
            'blog_description_ru'=>'string|nullable',
            'blog_detay_description_ru'=>'string|nullable',
            'insan_kaynaklari_description_ru'=>'string|nullable',
            'iletisim_description_ru'=>'string|nullable',

            'anasayfa_keywords_ru'=>'string|nullable',
            'kurumsal_keywords_ru'=>'string|nullable',
            'urunler_keywords_ru'=>'string|nullable',
            'urun_detay_keywords_ru'=>'string|nullable',
            'bayilik_keywords_ru'=>'string|nullable',
            'blog_keywords_ru'=>'string|nullable',
            'blog_detay_keywords_ru'=>'string|nullable',
            'insan_kaynaklari_keywords_ru'=>'string|nullable',
            'iletisim_keywords_ru'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=Seo_ru::create($data);

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index');
    }

    public function store_ar(Request $request)
    {
        $this->validate($request,[
            'anasayfa_title_ar'=>'string|nullable',
            'kurumsal_title_ar'=>'string|nullable',
            'urunler_title_ar'=>'string|nullable',
            'urun_detay_title_ar'=>'string|nullable',
            'bayilik_title_ar'=>'string|nullable',
            'blog_title_ar'=>'string|nullable',
            'blog_detay_title_ar'=>'string|nullable',
            'insan_kaynaklari_title_ar'=>'string|nullable',
            'iletisim_title_ar'=>'string|nullable',

            'anasayfa_description_ar'=>'string|nullable',
            'kurumsal_description_ar'=>'string|nullable',
            'urunler_description_ar'=>'string|nullable',
            'urun_detay_description_ar'=>'string|nullable',
            'bayilik_description_ar'=>'string|nullable',
            'blog_description_ar'=>'string|nullable',
            'blog_detay_description_ar'=>'string|nullable',
            'insan_kaynaklari_description_ar'=>'string|nullable',
            'iletisim_description_ar'=>'string|nullable',

            'anasayfa_keywords_ar'=>'string|nullable',
            'kurumsal_keywords_ar'=>'string|nullable',
            'urunler_keywords_ar'=>'string|nullable',
            'urun_detay_keywords_ar'=>'string|nullable',
            'bayilik_keywords_ar'=>'string|nullable',
            'blog_keywords_ar'=>'string|nullable',
            'blog_detay_keywords_ar'=>'string|nullable',
            'insan_kaynaklari_keywords_ar'=>'string|nullable',
            'iletisim_keywords_ar'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=Seo_ar::create($data);

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index');
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(string $locale, $id)
    {
        $seo=Seo::findOrFail($id);
        return view('backend.seo.edit')
        ->with('seo',$seo)
        ->with('locale',$locale);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,string $locale, $id)
    {
        $seo=Seo::findOrFail($id);

        $this->validate($request,[
            'anasayfa_title'=>'string|nullable',
            'kurumsal_title'=>'string|nullable',
            'urunler_title'=>'string|nullable',
            'urun_detay_title'=>'string|nullable',
            'bayilik_title'=>'string|nullable',
            'blog_title'=>'string|nullable',
            'blog_detay_title'=>'string|nullable',
            'insan_kaynaklari_title'=>'string|nullable',
            'iletisim_title'=>'string|nullable',

            'anasayfa_description'=>'string|nullable',
            'kurumsal_description'=>'string|nullable',
            'urunler_description'=>'string|nullable',
            'urun_detay_description'=>'string|nullable',
            'bayilik_description'=>'string|nullable',
            'blog_description'=>'string|nullable',
            'blog_detay_description'=>'string|nullable',
            'insan_kaynaklari_description'=>'string|nullable',
            'iletisim_description'=>'string|nullable',

            'anasayfa_keywords'=>'string|nullable',
            'kurumsal_keywords'=>'string|nullable',
            'urunler_keywords'=>'string|nullable',
            'urun_detay_keywords'=>'string|nullable',
            'bayilik_keywords'=>'string|nullable',
            'blog_keywords'=>'string|nullable',
            'blog_detay_keywords'=>'string|nullable',
            'insan_kaynaklari_keywords'=>'string|nullable',
            'iletisim_keywords'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=$seo->fill($data)->save();

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index')->with('locale', $locale);
    }

    public function update_en(Request $request,string $locale, $id)
    {
        $seo_en=Seo_en::findOrFail($id);

        $this->validate($request,[
            'anasayfa_title_en'=>'string|nullable',
            'kurumsal_title_en'=>'string|nullable',
            'urunler_title_en'=>'string|nullable',
            'urun_detay_title_en'=>'string|nullable',
            'bayilik_title_en'=>'string|nullable',
            'blog_title_en'=>'string|nullable',
            'blog_detay_title_en'=>'string|nullable',
            'insan_kaynaklari_title_en'=>'string|nullable',
            'iletisim_title_en'=>'string|nullable',

            'anasayfa_description_en'=>'string|nullable',
            'kurumsal_description_en'=>'string|nullable',
            'urunler_description_en'=>'string|nullable',
            'urun_detay_description_en'=>'string|nullable',
            'bayilik_description_en'=>'string|nullable',
            'blog_description_en'=>'string|nullable',
            'blog_detay_description_en'=>'string|nullable',
            'insan_kaynaklari_description_en'=>'string|nullable',
            'iletisim_description_en'=>'string|nullable',

            'anasayfa_keywords_en'=>'string|nullable',
            'kurumsal_keywords_en'=>'string|nullable',
            'urunler_keywords_en'=>'string|nullable',
            'urun_detay_keywords_en'=>'string|nullable',
            'bayilik_keywords_en'=>'string|nullable',
            'blog_keywords_en'=>'string|nullable',
            'blog_detay_keywords_en'=>'string|nullable',
            'insan_kaynaklari_keywords_en'=>'string|nullable',
            'iletisim_keywords_en'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=$seo_en->fill($data)->save();

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index')->with('locale', $locale);
    }

    public function update_ru(Request $request,string $locale, $id)
    {
        $seo_ru=Seo_ru::findOrFail($id);

        $this->validate($request,[
            'anasayfa_title_ru'=>'string|nullable',
            'kurumsal_title_ru'=>'string|nullable',
            'urunler_title_ru'=>'string|nullable',
            'urun_detay_title_ru'=>'string|nullable',
            'bayilik_title_ru'=>'string|nullable',
            'blog_title_ru'=>'string|nullable',
            'blog_detay_title_ru'=>'string|nullable',
            'insan_kaynaklari_title_ru'=>'string|nullable',
            'iletisim_title_ru'=>'string|nullable',

            'anasayfa_description_ru'=>'string|nullable',
            'kurumsal_description_ru'=>'string|nullable',
            'urunler_description_ru'=>'string|nullable',
            'urun_detay_description_ru'=>'string|nullable',
            'bayilik_description_ru'=>'string|nullable',
            'blog_description_ru'=>'string|nullable',
            'blog_detay_description_ru'=>'string|nullable',
            'insan_kaynaklari_description_ru'=>'string|nullable',
            'iletisim_description_ru'=>'string|nullable',

            'anasayfa_keywords_ru'=>'string|nullable',
            'kurumsal_keywords_ru'=>'string|nullable',
            'urunler_keywords_ru'=>'string|nullable',
            'urun_detay_keywords_ru'=>'string|nullable',
            'bayilik_keywords_ru'=>'string|nullable',
            'blog_keywords_ru'=>'string|nullable',
            'blog_detay_keywords_ru'=>'string|nullable',
            'insan_kaynaklari_keywords_ru'=>'string|nullable',
            'iletisim_keywords_ru'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=$seo_ru->fill($data)->save();

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index')->with('locale', $locale);
    }

    public function update_ar(Request $request,string $locale, $id)
    {
        $seo_ar=Seo_ar::findOrFail($id);

        $this->validate($request,[
            'anasayfa_title_ar'=>'string|nullable',
            'kurumsal_title_ar'=>'string|nullable',
            'urunler_title_ar'=>'string|nullable',
            'urun_detay_title_ar'=>'string|nullable',
            'bayilik_title_ar'=>'string|nullable',
            'blog_title_ar'=>'string|nullable',
            'blog_detay_title_ar'=>'string|nullable',
            'insan_kaynaklari_title_ar'=>'string|nullable',
            'iletisim_title_ar'=>'string|nullable',

            'anasayfa_description_ar'=>'string|nullable',
            'kurumsal_description_ar'=>'string|nullable',
            'urunler_description_ar'=>'string|nullable',
            'urun_detay_description_ar'=>'string|nullable',
            'bayilik_description_ar'=>'string|nullable',
            'blog_description_ar'=>'string|nullable',
            'blog_detay_description_ar'=>'string|nullable',
            'insan_kaynaklari_description_ar'=>'string|nullable',
            'iletisim_description_ar'=>'string|nullable',

            'anasayfa_keywords_ar'=>'string|nullable',
            'kurumsal_keywords_ar'=>'string|nullable',
            'urunler_keywords_ar'=>'string|nullable',
            'urun_detay_keywords_ar'=>'string|nullable',
            'bayilik_keywords_ar'=>'string|nullable',
            'blog_keywords_ar'=>'string|nullable',
            'blog_detay_keywords_ar'=>'string|nullable',
            'insan_kaynaklari_keywords_ar'=>'string|nullable',
            'iletisim_keywords_ar'=>'string|nullable',
        ]);
        $data=$request->all();
        
        $status=$seo_ar->fill($data)->save();

        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Kaydedildi.');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('seo.index')->with('locale', $locale);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $locale, $id)
    {
        $seo=Seo::findOrFail($id);
       
        $status=$seo->delete();
        
        if($status){
            request()->session()->flash('success','Seo Ayarları Başarıyla Silindi');
        }
        else{
            request()->session()->flash('error','Hata! Seo Ayarları Silinemedi');
        }
        return redirect()->route('seo.index')->with('locale', $locale);
    }
}
