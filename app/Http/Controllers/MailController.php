<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Mail;

class MailController extends Controller
{
    public function send() {

        $email="info@eformaksan.com";
        $array = [
            'name'=>'Enes',
            'surname'=>'Pala',
            'date' =>("Y-m-d"),
        ];

        mail::send('mail.hosgeldin',$array,function ($message) use ($email){
            $message->subject('Hoşgeldin');
            $message->to($email);
        });
    }
}
