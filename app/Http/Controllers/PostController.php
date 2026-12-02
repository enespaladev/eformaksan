<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\User;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts=Post::getAllPost();
        // return $posts;
        return view('backend.post.index')->with('posts',$posts);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories=PostCategory::get();
        $tags=PostTag::get();
        $users=User::get();
        return view('backend.post.create')->with('users',$users)->with('categories',$categories)->with('tags',$tags);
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
            'quote_tr'=>'string|nullable',
            'quote_en'=>'string|nullable',
            'quote_ru'=>'string|nullable',
            'quote_ar'=>'string|nullable',
            'summary_tr'=>'string|nullable',
            'summary_en'=>'string|nullable',
            'summary_ru'=>'string|nullable',
            'summary_ar'=>'string|nullable',
            'description_tr'=>'string|nullable',
            'description_en'=>'string|nullable',
            'description_ru'=>'string|nullable',
            'description_ar'=>'string|nullable',
            'photo'=>'string|nullable',
            'photo2'=>'string|nullable',
            'tags'=>'nullable',
            'added_by'=>'nullable',
            'post_cat_id'=>'required',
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

        $tags=$request->input('tags');
        if($tags){
            $data['tags']=implode(',',$tags);
        }
        else{
            $data['tags']='';
        }
        // return $data;

        $status=Post::create($data);
        if($status){
            request()->session()->flash('success','Blog gönderisi başarıyla eklendi');
        }
        else{
            request()->session()->flash('error','LÜtfen tekrar deneyin!!');
        }
        return redirect()->route('post.index');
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
        $post=Post::findOrFail($id);
        $categories=PostCategory::get();
        $tags=PostTag::get();
        $users=User::get();
        return view('backend.post.edit')
        ->with('categories',$categories)
        ->with('users',$users)
        ->with('tags',$tags)
        ->with('post',$post)
        ->with('locale', $locale);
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
        $post=Post::findOrFail($id);
         // return $request->all();
         $this->validate($request,[
            'title_tr'=>'string|nullable',
            'title_en'=>'string|nullable',
            'title_ru'=>'string|nullable',
            'title_ar'=>'string|nullable',
            'quote_tr'=>'string|nullable',
            'quote_en'=>'string|nullable',
            'quote_ru'=>'string|nullable',
            'quote_ar'=>'string|nullable',
            'summary_tr'=>'string|nullable',
            'summary_en'=>'string|nullable',
            'summary_ru'=>'string|nullable',
            'summary_ar'=>'string|nullable',
            'description_tr'=>'string|nullable',
            'description_en'=>'string|nullable',
            'description_ru'=>'string|nullable',
            'description_ar'=>'string|nullable',
            'photo'=>'string|nullable',
            'photo2'=>'string|nullable',
            'tags'=>'nullable',
            'added_by'=>'nullable',
            'post_cat_id'=>'required',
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
        
        $tags=$request->input('tags');

        if($tags){
            $data['tags']=implode(',',$tags);
        }
        else{
            $data['tags']='';
        }
        
        $status=$post->fill($data)->save();
        if($status){
            request()->session()->flash('success','Blog gönderisi başarıyla güncellendi.');
        }
        else{
            request()->session()->flash('error','Lütfen tekrar deneyin!!');
        }
        return redirect()->route('post.index')->with('locale', $locale);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $locale,$id)
    {
        $post=Post::findOrFail($id);
       
        $status=$post->delete();
        
        if($status){
            request()->session()->flash('success','Blog gönderisi başarıyla silindi.');
        }
        else{
            request()->session()->flash('error','Blog gönderisi silinemedi.');
        }
        return redirect()->route('post.index')->with('locale', $locale);
    }
}
