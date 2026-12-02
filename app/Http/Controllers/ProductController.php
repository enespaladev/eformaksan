<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products=Product::getAllProduct();
        return view('backend.product.index')->with('products',$products);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $category=Category::where('is_parent',1)->get();
        $parent_cats=Category::where('is_parent',0)->orderBy('title_tr','ASC')->get();
        
        return view('backend.product.create')
        ->with('categories',$category)
        ->with('parent_cats', $parent_cats);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data=$request->all();
        $cat_id = $request->cat_id;

        if($cat_id == "1"){
            $id = $request->id1;
            $data['id']=$id;
        }
        elseif($cat_id == "2"){
            $id = $request->id2;
            $data['id']=$id;
        }
        elseif($cat_id == "3"){
            $id = $request->id3;
            $data['id']=$id;
        }
        elseif($cat_id == "4"){
            $id = $request->id4;
            $data['id']=$id;
        }
        elseif($cat_id == "5"){
            $id = $request->id5;
            $data['id']=$id;
        }
        elseif($cat_id == "6"){
            $id = $request->id6;
            $data['id']=$id;
        }
        elseif($cat_id == "7"){
            $id = $request->id7;
            $data['id']=$id;
        }
        elseif($cat_id == "8"){
            $id = $request->id8;
            $data['id']=$id;
        }

        $slug=Str::slug($request->title);
        $slug_code = $request->slug_code;
        
        $count=Product::where('slug',$slug)->count();
        if($count>0){
            $slug=$slug.'-'.$slug_code;
        }
        $data['slug']=$slug;
        
        $slug_en=Str::slug($request->title_en);
        $count=Product::where('slug_en',$slug_en)->count();
        if($count>0){
            $slug_en=$slug_en.'-'.$slug_code;
        }
        $data['slug_en']=$slug_en;
        
        $slug_ru=Str::slug($request->title_ru);
        $count=Product::where('slug_ru',$slug_ru)->count();
        if($count>0){
            $slug_ru=$slug_ru.'-'.$slug_code;
        }
        $data['slug_ru']=$slug_ru;
        
        $slug_ar=Str::slug($request->title_ar);
        $count=Product::where('slug_ar',$slug_ar)->count();
        if($count>0){
            $slug_ar=$slug_ar.'-'.$slug_code;
        }
        $data['slug_ar']=$slug_ar;

        $enerji=$request->input('enerji');
        if($enerji){
            $data['enerji']=implode(',',$enerji);
        }
        else{
            $data['enerji']='';
        }
        
        $product_type=$request->input('product_type');
        if($product_type){
            $data['product_type']=implode(',',$product_type);
        }
        else{
            $data['product_type']='';
        }
        
        $status=Product::create($data);
        if($status){
            return response()->json(['code' => 200, 'title' => 'Başarılı', 'msg' => 'Ürün kaydetme başarılı']);
        }
        else{
            return response()->json(['code' => 400, 'title' => 'Hata', 'msg' => 'Bir hata oluştu']);
        }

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
        $brand=Brand::get();
        $product=Product::findOrFail($id);
        $category=Category::where('is_parent',1)->get();
        $parent_cats=Category::where('is_parent',0)->orderBy('title_tr','ASC')->get();
        $items=Product::where('id',$id)->get();
        // return $items;
        return view('backend.product.edit')->with('product',$product)
                    ->with('brands',$brand)
                    ->with('categories',$category)
                    ->with('items',$items)
                    ->with('parent_cats',$parent_cats)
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
        $product=Product::findOrFail($id);
        $s_code = $product->slug_code;
        
        $data=$request->all();
        $cat_id = $request->cat_id;

        if($cat_id == "1"){
            $id = $request->id1;
            $data['id']=$id;
        }
        elseif($cat_id == "2"){
            $id = $request->id2;
            $data['id']=$id;
        }
        elseif($cat_id == "3"){
            $id = $request->id3;
            $data['id']=$id;
        }
        elseif($cat_id == "4"){
            $id = $request->id4;
            $data['id']=$id;
        }
        elseif($cat_id == "5"){
            $id = $request->id5;
            $data['id']=$id;
        }
        elseif($cat_id == "6"){
            $id = $request->id6;
            $data['id']=$id;
        }
        elseif($cat_id == "7"){
            $id = $request->id7;
            $data['id']=$id;
        }
        elseif($cat_id == "8"){
            $id = $request->id8;
            $data['id']=$id;
        }

        $slug=Str::slug($request->title);
        $slug_code=$request->slug_code;
        
        if($slug_code!=null){
            $slug=$slug.'-'.$slug_code;
        }
        else{
            $slug=$slug;
        }
        $data['slug']=$slug;
        
        $slug_en=Str::slug($request->title_en);
        if($slug_code!=null){
            $slug_en=$slug_en.'-'.$slug_code;
        }
        else{
            $slug_en=$slug_en;
        }
        $data['slug_en']=$slug_en;
        
        $slug_ru=Str::slug($request->title_ru);
        if($slug_code!=null){
            $slug_ru=$slug_ru.'-'.$slug_code;
        }
        else{
            $slug_ru=$slug_ru;
        }
        $data['slug_ru']=$slug_ru;
        
        $slug_ar=Str::slug($request->title_ar);
        if($slug_code!=null){
            $slug_ar=$slug_ar.'-'.$slug_code;
        }
        else{
            $slug_ar=$slug_ar;
        }
        $data['slug_ar']=$slug_ar;

        $enerji=$request->input('enerji');
        if($enerji){
            $data['enerji']=implode(',',$enerji);
        }
        else{
            $data['enerji']='';
        }
        $product_type=$request->input('product_type');
        if($product_type){
            $data['product_type']=implode(',',$product_type);
        }
        else{
            $data['product_type']='';
        }
        // return $data;
        $status=$product->fill($data)->save();
        if($status){
            return response()->json(['code' => 200, 'title' => 'Başarılı', 'msg' => 'Ürün güncelleme başarılı']);
        }
        else{
            return response()->json(['code' => 400, 'title' => 'Hata', 'msg' => 'Bir hata oluştu']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $locale, $id)
    {
        $product=Product::findOrFail($id);
        $status=$product->delete();
        
        if($status){
            request()->session()->flash('success','Ürün Başarıyla Silindi');
        }
        else{
            request()->session()->flash('error','Hata! Ürün Silinemedi');
        }
        return redirect()->route('product.index')->with('locale', $locale);
    }
}
