<?php

namespace App\Http\Controllers;

use App\Models\Mailsetting;
use Illuminate\Http\Request;


class MailSettingsController extends Controller
{
    public function index() {
        $mail = MailSetting::find(1);

        return view('backend.mailsettings', compact('mail'));
    }

    public function update(Request $request, String $locale) {
        $mailsetting = Mailsetting::find(1);
        $data = $request->all();
        unset($data["MAILGUN_DOMAIN"]);
        unset($data["MAILGUN_SECRET"]);

        $status = $mailsetting->update($data);
        if($status){
            request()->session()->flash('success','Mail Ayarları Başarıyla Güncellendi');
        }
        else{
            request()->session()->flash('error','Bir hatayla karşılaşıldı');
        }
        return redirect()->route('mailsettings')->with('locale', $locale);
    }
}
