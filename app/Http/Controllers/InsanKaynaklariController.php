<?php

namespace App\Http\Controllers;
use Auth;
use File;
use Mail;
use App;
use Illuminate\Http\Request;
use App\Mail\InsanKaynaklariMail;
use App\Models\InsanKaynaklari;
use App\Models\MailSetting;
use App\Models\Seo;
use App\Models\Seo_en;
use App\Models\Seo_ru;
use App\Models\Seo_ar;
use RealRashid\SweetAlert\Facades\Alert;

class InsanKaynaklariController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){

        $ik = InsanKaynaklari::all();
        return view ('backend.ik.index')->with('ik',$ik);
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

       return view('frontend.pages.ik')
       ->with('seo', $seo)
        ->with('seo_en', $seo_en)
        ->with('seo_ru', $seo_ru)
        ->with('seo_ar', $seo_ar);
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
        
        unset($requestData['telefon2']);
        
        $s = "X";
        $telefon = $requestData['telefon'];

        $telefon = str_replace("/s+/","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace("/s/g","",$telefon);
        $telefon = str_replace("/s+/g","",$telefon);		
        $telefon = trim($telefon);

        $arama_sonucu = strstr($telefon, $s);
        
        $ip = $request->getClientIp();
        $data = \Location::get($ip);

        $details = [
            'name' => $request->ad_soyad,
            'email'=> $request->e_posta,
            'phone'=> $request->telefon,
            'position'=> $request->pozisyon,
            'education'=> $request->ogrenim,
            'military'=> $request->askerlik,
            'birthday'=> $request->dogum_tarihi,
            'livecity'=> $request->yasadigi_yer,
            'photo'=> $request->photo,
            'msg' => $request->message,
        ];

        $path = public_path('uploads');
        $attachment = $request->file('attachment');

        $name = time().'.'.$attachment->getClientOriginalExtension();;

        // create folder
        if(!File::exists($path)) {
            File::makeDirectory($path, $mode = 0777, true, true);
        }
        $attachment->move($path, $name);

        $filename = $path.'/'.$name;
        
        if($details['name'] == null)
        {
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen Ad Soyad Alanını Doldurunuz');
                return back();
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill in the Name and Surname Field');
                return back();
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле Имя и фамилия');
                return back();
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل الاسم واللقب');
                return back();
            }
        }
        elseif($details['email'] == null ){
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen E-Posta Alanını Doldurunuz');
                return back();
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill In the E-Mail Field');
                return back();
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле электронной почты');
                return back();
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل البريد الإلكتروني');
                return back();
            }
        }
        elseif($details['phone'] == null ){
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen Telefon Alanını Doldurunuz');
                return back();
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill in the Phone Field');
                return back();
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле телефона');
                return back();
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل الهاتف');
                return back();
            }
        }
        elseif(strlen($details['phone'] < 6 )){
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen Telefon Alanını Doldurunuz');
                return back();
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill in the Phone Field');
                return back();
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле телефона');
                return back();
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل الهاتف');
                return back();
            }
        }
        elseif($arama_sonucu == "X") {
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen Telefon Formatını Doğru Giriniz');
                return back();
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Enter the Phone Format Correctly');
                return back();
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, правильно введите формат телефона');
                return back();
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'الرجاء إدخال تنسيق الهاتف بشكل صحيح');
                return back();
            }
        }
        else{
            if($mail_settings->status == "active"){
                Mail::to('it@eformaksan.com')->send(new InsanKaynaklariMail($details,$filename));
                InsanKaynaklari::create($requestData);
                
                if(App::getLocale()=="tr"){
                    Alert::success('Teşekkürler','Mesajınız ulaştı teşekkür ederiz.');
                }
                elseif(App::getLocale()=="en"){
                    Alert::success('Thank You','Your message has been received Thank you.');
                }
                elseif(App::getLocale()=="ru"){
                    Alert::success('Спасибо','Ваше сообщение было получено Спасибо.');
                }
                elseif(App::getLocale()=="ar"){
                    Alert::success('شكرا','تم استلام رسالتك.');
                }
                return back();   
            }
            else{
                if(App::getLocale()=="tr"){
                    Alert::error('Hata', 'Lütfen Daha Sonra Tekrar Deneyiniz');
                    return back();
                }
                elseif(App::getLocale()=="en"){
                    Alert::error('Error', 'Please try again');
                    return back();
                }
                elseif(App::getLocale()=="ru"){
                    Alert::error('ошибка', 'Пожалуйста, добавьте свое сообщение');
                    return back();
                }
                elseif(App::getLocale()=="ar"){
                    Alert::error('خطأ', 'الرجاء إضافة رسالتك');
                    return back();
                }
            }
        }
    }
    
     public function message(Request $request)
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
        
        $ip = $request->getClientIp();
        $data = \Location::get($ip);
        
        $photo = $request->attachment;

        $details = [
            'name' => $request->ad_soyad,
            'email'=> $request->e_posta,
            'phone'=> $request->telefon,
            'position'=> $request->pozisyon,
            'education'=> $request->ogrenim,
            'military'=> $request->askerlik,
            'birthday'=> $request->dogum_tarihi,
            'livecity'=> $request->yasadigi_yer,
            'photo'=> $photo,
            'msg' => $request->message,
        ];

        
        if($photo == null){
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen CV ekleyiniz');
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please add a cv');
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, добавьте резюме');
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'الرجاء إضافة السيرة الذاتية');
            }
            return back();
        }
        
         elseif($details['name'] == null)
        {
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen Ad Soyad Alanını Doldurunuz');
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill in the Name and Surname Field');
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле Имя и фамилия');
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل الاسم واللقب');
            }
            return back();
        }

        elseif($details['email'] == null)
        {
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen E-Posta Alanını Doldurunuz');
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill In the E-Mail Field');
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле электронной почты');
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل البريد الإلكتروني');
            }
            return back();
        }

        elseif($details['phone'] == null)
        {
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen Telefon Alanını Doldurunuz');
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill in the Phone Field');
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле телефона');
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل الهاتف');
            }
            return back();
        }

        elseif(strstr($telefon, "X")) {
            if(App::getLocale()=="tr"){
                Alert::warning('Hata', 'Lütfen Telefon Alanını Doldurunuz');
            }
            elseif(App::getLocale()=="en"){
                Alert::warning('Error', 'Please Fill in the Phone Field');
            }
            elseif(App::getLocale()=="ru"){
                Alert::warning('ошибка', 'Пожалуйста, заполните поле телефона');
            }
            elseif(App::getLocale()=="ar"){
                Alert::warning('خطأ', 'يرجى ملء حقل الهاتف');
            }
            return back();
        }
        else{
            if($mail_settings->status == "active"){
                $path = public_path('uploads');
                $attachment = $request->file('attachment');
                $name = time().'.'.$attachment->getClientOriginalExtension();;
                if(!File::exists($path)) {
                    File::makeDirectory($path, $mode = 0777, true, true);
                }
                $attachment->move($path, $name);
                $filename = $path.'/'.$name;
                
                Mail::to('it@eformaksan.com')->send(new InsanKaynaklariMail($details,$filename));
                InsanKaynaklari::create($requestData);
                
                if(App::getLocale()=="tr"){
                    Alert::success('Teşekkürler','Mesajınız ulaştı teşekkür ederiz.');
                }
                elseif(App::getLocale()=="en"){
                    Alert::success('Thank You','Your message has been received Thank you.');
                }
                elseif(App::getLocale()=="ru"){
                    Alert::success('Спасибо','Ваше сообщение было получено Спасибо.');
                }
                elseif(App::getLocale()=="ar"){
                    Alert::success('شكرا','تم استلام رسالتك.');
                }
                return back();   
            }
            else{
                if(App::getLocale()=="tr"){
                    Alert::warning('Hata', 'Lütfen Daha Sonra Tekrar Deneyiniz');
                }
                elseif(App::getLocale()=="en"){
                    Alert::warning('Error', 'Please try again');
                }
                elseif(App::getLocale()=="ru"){
                    Alert::warning('ошибка', 'Пожалуйста, добавьте свое сообщение');
                }
                elseif(App::getLocale()=="ar"){
                    Alert::warning('خطأ', 'ير إضافة رسالتك');
                }
                return back();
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
        $insankaynaklari=InsanKaynaklari::find($id);
        if($insankaynaklari){
            $insankaynaklari->save();
            return view('backend.ik.index')->with('insankaynaklari',$insankaynaklari);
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
        $insankaynaklari=InsanKaynaklari::find($id);
        $status=$insankaynaklari->delete();
        if($status){
            request()->session()->flash('success','Başarıyla Silindi');
        }
        else{
            request()->session()->flash('error','Silinemedi! Lütfen tekrar deneyin');
        }
        return back();
    }

}