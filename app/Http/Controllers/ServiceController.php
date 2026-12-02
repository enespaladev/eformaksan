<?php

namespace App\Http\Controllers;
use App;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function service($locale)
    {
        App::setLocale($locale);
        return view("lang");
    }
}
