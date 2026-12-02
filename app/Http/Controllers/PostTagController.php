<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostTag;
use Illuminate\Support\Str;
class PostTagController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $postTag=PostTag::orderBy('id','DESC')->paginate(10);
        return view('backend.posttag.index')->with('postTags',$postTag);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.posttag.create');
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
        
        $status=PostTag::create($data);
        if($status){
            request()->session()->flash('success','Etiket Başarıyla Eklendi');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('post-tag.index');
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
    public function edit(string $locale,$id)
    {
        $postTag=PostTag::findOrFail($id);
        return view('backend.posttag.edit')
        ->with('postTag',$postTag)
        ->with('locale',$locale);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,string $locale,$id)
    {
        $postTag=PostTag::findOrFail($id);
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

        $status=$postTag->fill($data)->save();
        if($status){
            request()->session()->flash('success','Etiket Başarıyla Güncellendi');
        }
        else{
            request()->session()->flash('error','Lütfen Tekrar Deneyin!!');
        }
        return redirect()->route('post-tag.index')->with('locale', $locale);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $locale, $id)
    {
        $postTag=PostTag::findOrFail($id);
       
        $status=$postTag->delete();
        
        if($status){
            request()->session()->flash('success','Etiket Başarıyla Silindi');
        }
        else{
            request()->session()->flash('error','Hata! Etiket Silinemedi');
        }
        return redirect()->route('post-tag.index')->with('locale', $locale);
    }
}
