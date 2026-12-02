<?php

namespace App\Http\Controllers;
use Auth;
use App;
use Validator;
use Response;
use Redirect;
use App\Models\MailSetting;
use App\Models\Seo;
use App\Models\Seo_en;
use App\Models\Seo_ru;
use App\Models\Seo_ar;
use App\Mail\BayilikMail;
use App\Models\Bayilik;
use App\Models\{Country, State, City};
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;

use Stevebauman\Location\Facades\Location;

use Mail;

class BayilikController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){

        $bayilik = Bayilik::all();
        return view ('backend.bayilik.index')->with('bayilik',$bayilik);
    }

       /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $seo=Seo::orderBy('id', 'DESC')->get();
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        $data['countries'] = Country::get(["name", "id"]);
        return view('frontend.pages.bayilik', $data)
        ->with('seo', $seo)
        ->with('seo_en', $seo_en)
        ->with('seo_ru', $seo_ru)
        ->with('seo_ar', $seo_ar);
    }

    public function fetchState(Request $request)
    {
        $data['states'] = State::where("country_id",$request->country_id)->get(["name", "id"]);
        return response()->json($data);
    }
    public function fetchCity(Request $request)
    {
        $data['cities'] = City::where("state_id",$request->state_id)->get(["name", "id"]);
        return response()->json($data);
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
        
        $mail_settings = MailSetting::first();
        
        $telefon = $requestData['telefon2'];

        $telefon = str_replace("/s+/","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace("/s/g","",$telefon);
        $telefon = str_replace("/s+/g","",$telefon);		
        $telefon = trim($telefon); 

        $ip = $request->ip();
        $data = \Location::get($ip);
        
        $details = [
            'name' => $request->ad_soyad,
            'email'=> $request->e_posta,
            'phone'=> $request->telefon,
            'ulke' => $request->ulke,
            'sehir' => $request->sehir,
            'ilce' => $request->ilce,
            'msg' => $request->message,
        ];
        
        if($details['name']==null){
            if(App::getLocale()=="tr"){
                return response()->json(['code' => 400,'title' => 'Hata', 'msg' => 'Lütfen Ad Soyad Alanını Doldurunuz']);
            }
            elseif(App::getLocale()=="en"){
                return response()->json(['code' => 400,'title' => 'Error', 'msg' => 'Please Fill in the Name and Surname Field']);
            }
            elseif(App::getLocale()=="ru"){
                return response()->json(['code' => 400,'title' => 'ошибка', 'msg' => 'Пожалуйста, заполните поле Имя и фамилия']);
            }
            elseif(App::getLocale()=="ar"){
                return response()->json(['code' => 400,'title' => 'شكرا', 'msg' => 'يرجى ملء حقل الاسم واللقب']);
            }
        }
        elseif($details['email']==null){
            if(App::getLocale()=="tr"){
                return response()->json(['code' => 400, 'title' => 'Hata', 'msg' => 'Lütfen E-Posta Alanını Doldurunuz']);
            }
            elseif(App::getLocale()=="en"){
                return response()->json(['code' => 400, 'title' => 'Error', 'msg' => 'Please Fill In the E-Mail Field']);
            }
            elseif(App::getLocale()=="ru"){
                return response()->json(['code' => 400, 'title' => 'ошибка', 'msg' => 'Пожалуйста, заполните поле электронной почты']);
            }
            elseif(App::getLocale()=="ar"){
                return response()->json(['code' => 400, 'title' => 'شكرا', 'msg' => 'يرجى ملء حقل البريد الإلكتروني']);
            }
        }
        elseif($details['phone']==null){
            if(App::getLocale()=="tr"){
                return response()->json(['code' => 400, 'title' => 'Hata', 'msg' => 'Lütfen Telefon Alanını Doldurunuz']);
            }
            elseif(App::getLocale()=="en"){
                return response()->json(['code' => 400,'title' => 'Error', 'msg' => 'Please Fill in the Phone Field']);
            }
            elseif(App::getLocale()=="ru"){
                return response()->json(['code' => 400, 'title' => 'ошибка', 'msg' => 'Пожалуйста, заполните поле телефона']);
            }
            elseif(App::getLocale()=="ar"){
                return response()->json(['code' => 400, 'title' => 'شكرا', 'msg' => 'يرجى ملء حقل الهاتف']);
            }
        }
        elseif(strstr($telefon, "X")){
            if(App::getLocale()=="tr"){
                return response()->json(['code' => 400, 'title' => 'Hata', 'msg' => 'Lütfen Telefon Formatını Doğru Giriniz']);
            }
            elseif(App::getLocale()=="en"){
                return response()->json(['code' => 400, 'title' => 'Error', 'msg' => 'Please Enter the Phone Format Correctly']);
            }
            elseif(App::getLocale()=="ru"){
                return response()->json(['code' => 400, 'title' => 'ошибка', 'msg' => 'Пожалуйста, правильно введите формат телефона']);
            }
            elseif(App::getLocale()=="ar"){
                return response()->json(['code' => 400, 'title' => 'شكرا', 'msg' => 'الرجاء إدخال تنسيق الهاتف بشكل صحيح']);
            }
        }
        elseif($details['msg']==null){
            if(App::getLocale()=="tr"){
                return response()->json(['code' => 400, 'title' => 'Hata', 'msg' => 'Lütfen Mesajınızı Ekleyiniz']);
            }
            elseif(App::getLocale()=="en"){
                return response()->json(['code' => 400, 'title' => 'Error', 'msg' => 'Please Add Your Message']);
            }
            elseif(App::getLocale()=="ru"){
                return response()->json(['code' => 400, 'title' => 'ошибка','msg' => 'Пожалуйста, добавьте свое сообщение']);
            }
            elseif(App::getLocale()=="ar"){
                return response()->json(['code' => 400, 'title' => 'شكرا', 'msg' => 'الرجاء إضافة رسالتك']);
            }
        }
        else{
            if($mail_settings->status == "active"){
                Mail::to('it@eformaksan.com')->send(new BayilikMail($details,$data));
                Bayilik::create($requestData);
                
                if(App::getLocale()=="tr"){
                    return response()->json(['code' => 200, 'title' => 'Teşekkürler','msg' => 'Mesajınız ulaştı teşekkür ederiz.']);
                }
                elseif(App::getLocale()=="en"){
                    return response()->json(['code' => 200, 'title' => 'Thank You','msg' => 'Your message has been received Thank you.']);
                }
                elseif(App::getLocale()=="ru"){
                    return response()->json(['code' => 200, 'title' => 'Спасибо', 'msg' => 'Ваше сообщение было получено Спасибо.']);
                }
                elseif(App::getLocale()=="ar"){
                    return response()->json(['code' => 200, 'title' => 'شكرا','msg' => 'تم استلام رسالتك.']);
                }
            }
            
            else{
                if(App::getLocale()=="tr"){
                    return response()->json(['code' => 400, 'title' => 'Hata', 'msg' => 'Lütfen Daha Sonra Tekrar Deneyiniz']);
                }
                elseif(App::getLocale()=="en"){
                    return response()->json(['code' => 400, 'title' => 'Error', 'msg' => 'Please try again']);
                }
                elseif(App::getLocale()=="ru"){
                    return response()->json(['code' => 400, 'title' => 'ошибка','msg' => 'Пожалуйста, добавьте свое сообщение']);
                }
                elseif(App::getLocale()=="ar"){
                    return response()->json(['code' => 400, 'title' => 'شكرا', 'msg' => 'جاء إضافة رسالتك' ]);
                }
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        $bayilik=Bayilik::find($id);
        if($bayilik){
            $bayilik->save();
            return view('backend.bayilik.show')->with('bayilik',$bayilik);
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
        $bayilik=Bayilik::find($id);
        $status=$bayilik->delete();
        if($status){
            request()->session()->flash('success','Başarıyla Silindi');
        }
        else{
            request()->session()->flash('error','Silinemedi! Lütfen tekrar deneyin');
        }
        return back();
    }
       
}