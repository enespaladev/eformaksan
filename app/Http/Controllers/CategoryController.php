<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $category=Category::getAllCategory();
        // return $category;
        return view('backend.category.index')->with('categories',$category);
    }

    public function test() {
        return view('backend.category.test');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parent_cats=Category::where('is_parent',1)->orderBy('title_tr','ASC')->get();
        return view('backend.category.create')->with('parent_cats',$parent_cats);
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
            'summary_tr'=>'string|nullable',
            'summary_en'=>'string|nullable',
            'summary_ru'=>'string|nullable',
            'summary_ar'=>'string|nullable',
            'photo'=>'string|nullable',
            'status'=>'nullable|in:active,inactive',
            'is_parent'=>'sometimes|in:0',
            'parent_id'=>'nullable|exists:categories,id',
        ]);
        $data= $request->all();

        $slug_tr=Str::slug($request->title_tr);
        $count=Category::where('slug_tr',$slug_tr)->count();
        if($count>0){
            $slug_tr=$slug_tr.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug_tr']=$slug_tr;

        $slug_en=Str::slug($request->title_en);
        $count=Category::where('slug_en',$slug_en)->count();
        if($count>0){
            $slug_en=$slug_en.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug_en']=$slug_en;

        $slug_ru=Str::slug($request->title_ru);
        $count=Category::where('slug_ru',$slug_ru)->count();
        if($count>0){
            $slug_ru=$slug_ru.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug_ru']=$slug_ru;

        $slug_ar=Str::slug($request->title_ar);
        $count=Category::where('slug_ar',$slug_ar)->count();
        if($count>0){
            $slug_ar=$slug_ar.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug_ar']=$slug_ar;

        $data['is_parent']=$request->input('is_parent',1);
        // return $data;   
        $status=Category::create($data);
        if($status){
            request()->session()->flash('success','Kategori Başarıyla Eklendi');
        }
        else{
            request()->session()->flash('error','Hata, Lütfen Tekrar Deneyin!');
        }
        return redirect()->route('category.index');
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
    public function edit(string $locale ,$id)
    {
        $parent_cats=Category::where('is_parent',1)->get();
        $category=Category::findOrFail($id);
        return view('backend.category.edit')
        ->with('category',$category)->with('parent_cats',$parent_cats)
        ->with('locale',$locale);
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
        // return $request->all();
        $category=Category::findOrFail($id);
        $this->validate($request,[
            'title_tr'=>'string|nullable',
            'title_en'=>'string|nullable',
            'title_ru'=>'string|nullable',
            'title_ar'=>'string|nullable',
            'summary_tr'=>'string|nullable',
            'summary_en'=>'string|nullable',
            'summary_ru'=>'string|nullable',
            'summary_ar'=>'string|nullable',
            'photo'=>'string|nullable',
            'status'=>'required|in:active,inactive',
            'is_parent'=>'sometimes|in:0',
            'parent_id'=>'nullable|exists:categories,id',
        ]);
        $data= $request->all();
        $slug_tr=Str::slug($request->title_tr);
        $count=Category::where('slug_tr',$slug_tr)->count();
        $data['slug_tr']=$slug_tr;

        $slug_en=Str::slug($request->title_en);
        $count=Category::where('slug_en',$slug_en)->count();
        $data['slug_en']=$slug_en;

        $slug_ru=Str::slug($request->title_ru);
        $count=Category::where('slug_ru',$slug_ru)->count();
        $data['slug_ru']=$slug_ru;

        $slug_ar=Str::slug($request->title_ar);
        $count=Category::where('slug_ar',$slug_ar)->count();
        $data['slug_ar']=$slug_ar;
        
        $data['is_parent']=$request->input('is_parent',1);
        // return $data;
        $status=$category->fill($data)->save();
        if($status){
            request()->session()->flash('success','Kategori Başarıyla Güncellendi');
        }
        else{
            request()->session()->flash('error','Hata, Lütfen Tekrar Deneyin!');
        }
        return redirect()->route('category.index')->with('locale', $locale);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $locale ,$id)
    {
        $category=Category::findOrFail($id);
        $child_cat_id=Category::where('parent_id',$id)->pluck('id');
        // return $child_cat_id;
        $status=$category->delete();
        
        if($status){
            if(count($child_cat_id)>0){
                Category::shiftChild($child_cat_id);
            }
            request()->session()->flash('success','Kategori Başarıyla Silindi');
        }
        else{
            request()->session()->flash('error','Kategori Silinemedi');
        }
        return redirect()->route('category.index')
        ->with('locale', $locale);
    }

    public function getChildByParent(Request $request, string $locale){
        // return $request->all();
        $category=Category::findOrFail($request->id);
        $child_cat=Category::getChildByParentID($request->id);
        // return $child_cat;
        if(count($child_cat)<=0){
            return response()->json(['status'=>false,'msg'=>'','data'=>null])->with('locale', $locale);
        }
        else{
            return response()->json(['status'=>true,'msg'=>'','data'=>$child_cat])->with('locale', $locale);
        }
    }
}
