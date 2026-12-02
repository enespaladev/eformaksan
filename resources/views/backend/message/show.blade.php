@extends('backend.layouts.master')
@section('main-content')
<div class="card">
  <h5 class="card-header">Mesaj</h5>
  <div class="card-body">
    @if($message)
        <div class="py-4">
           Ad Soyad :{{$message->ad_soyad}}<br>
           E-Posta :{{$message->e_posta}}<br>
           Telefon :{{$message->telefon}}
        </div>
        <hr/>
        <p class="py-5">{{$message->message}}</p>

    @endif

  </div>
</div>
@endsection