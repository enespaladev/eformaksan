<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostCategory;
use Illuminate\Support\Str;
class PostCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $postCategory=PostCategory::orderBy('id','DESC')->paginate(10);
        return view('backend.postcategory.index')->with('postCategories',$postCategory);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.postcategory.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request,[
            'title_tr'=>'string|nullable',
            'title_en'=>'string|nullable',
            'title_ru'=>'string|nullable',
            'title_ar'=>'string|nullable',
            'status'=>'required|in:active,inactive'
        ]);
        $data=$request->all();
        
        $slug_tr=Str::slug($request->title_tr);       
        $data['slug_tr']=$slug_tr;
        
        $slug_en=Str::slug($request->title_en);       
        $data['slug_en']=$slug_en;
        
        $slug_ru=Str::slug($request->title_ru);       
        $data['slug_ru']=$slug_ru;
        
        $slug_ar=Str::slug($request->title_ar);       
        $data['slug_ar']=$slug_ar;
        
        $status=PostCategory::create($data);
        if($status){
            request()->session()->flash('success','Blog kategorisi başarıyla eklendi.');
        }
        else{
            request()->session()->flash('error','Lütfen tekrar deneyin!!');
        }
        return redirect()->route('post-category.index');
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
        $postCategory=PostCategory::findOrFail($id);
        return view('backend.postcategory.edit')
        ->with('postCategory',$postCategory)
        ->with('locale', $locale);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $locale, $id)
    {
        $postCategory=PostCategory::findOrFail($id);
         // return $request->all();
         $this->validate($request,[
            'title_tr'=>'string|nullable',
            'title_en'=>'string|nullable',
            'title_ru'=>'string|nullable',
            'title_ar'=>'string|nullable',
            'status'=>'required|in:active,inactive'
        ]);
        $data=$request->all();

        $slug_tr=Str::slug($request->title_tr);       
        $data['slug_tr']=$slug_tr;
        
        $slug_en=Str::slug($request->title_en);       
        $data['slug_en']=$slug_en;
        
        $slug_ru=Str::slug($request->title_ru);       
        $data['slug_ru']=$slug_ru;
        
        $slug_ar=Str::slug($request->title_ar);       
        $data['slug_ar']=$slug_ar;

        $status=$postCategory->fill($data)->save();
        if($status){
            request()->session()->flash('success','Blog kategorisi başarıyla güncellendi.');
        }
        else{
            request()->session()->flash('error','Lütfen tekrar deneyin!!');
        }
        return redirect()->route('post-category.index')->with('locale', $locale);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $locale, $id)
    {
        $postCategory=PostCategory::findOrFail($id);
       
        $status=$postCategory->delete();
        
        if($status){
            request()->session()->flash('success','Blog kategorisi başarıyla silindi.');
        }
        else{
            request()->session()->flash('error','Hata! blog kategorisi silinemedi.');
        }
        return redirect()->route('post-category.index')->with('locale', $locale);
    }
}
