<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Teklif;
use RealRashid\SweetAlert\Facades\Alert;

class TeklifController extends Controller 
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){

        $teklif = Teklif::all()->sortDesc();
        return view ('backend.teklif.index')->with('teklif',$teklif);
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $requestData = $request->all();
        Teklif::create($requestData);
        Alert::success('Teşekkürler','Mesajınız ulaştı teşekkür ederiz.');
        return back();
        // return $message;
    }
    

       /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        $teklif=Teklif::find($id);
        if($teklif){
            $teklif->save();
            return view('backend.teklif.show')->with('teklif',$teklif);
        }
        else{
            return back();
        }
    }

    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

     /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

      /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $teklif=Teklif::find($id);
        $status=$teklif->delete();
        if($status){
            request()->session()->flash('success','Başarıyla Silindi');
        }
        else{
            request()->session()->flash('error','Silinemedi! Lütfen tekrar deneyin');
        }
        return back();
    }

}