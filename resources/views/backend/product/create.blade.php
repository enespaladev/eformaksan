@extends('backend.layouts.master')

@section('main-content')
    <div class="card">
      <article class='tab-area'>

            <div class="row">
                <article class='tabs'>
                    <div class="col-md-3">
                        <button id='tab1' class='tab1 tablinks isActive'><i class="fi fi-tr"></i></button>
                    </div>
                    <div class="col-md-3">
                        <button id='tab2' class='tab2 tablinks'><i class="fi fi-gb"></i></button>
                    </div>
                    <div class="col-md-3">
                        <button id='tab3' class='tab3 tablinks'><i class="fi fi-ru"></i></button>
                    </div>
                    <div class="col-md-3">
                        <button id='tab4' class='tab4 tablinks'><i class="fi fi-sa"></i></button>
                    </div>
                </article>
            </div>

            <form method="post" action="{{ route('product.store') }}">
                {{ csrf_field() }}

                <!---------------------- TÜRKÇE ---------------------->
                <div class='accordion-tab tab1 isActive'></div>
                <article id='tab1-content' class='tab-content'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürün Ekle</h5>
                        <div class="card-body">
                            <div class="container-fluid">
                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Başlık <span
                                                    class="text-danger">*</span></label>
                                            <input id="inputTitle" type="text" name="title"
                                                placeholder="Başlık Giriniz" value="{{ old('title') }}"
                                                class="form-control">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="summary" class="col-form-label">Alt Başlık <span
                                                    class="text-danger">*</span></label>
                                            <input id="summary" type="text" name="summary"
                                                placeholder="Alt Başlık Giriniz" value="{{ old('summary') }}"
                                                class="form-control">
                                            @error('summary')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="slug_code" class="col-form-label">Uzantı Kodu <span
                                                    class="text-danger">*</span></label>
                                            <input id="slug_code" type="text" name="slug_code"
                                                placeholder="Uzantı Giriniz" value="{{ old('slug_code') }}"
                                                class="form-control">
                                            @error('slug_code')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        {{-- {{$categories}} --}}
                                        <div class="form-group">
                                            <label for="cat_id">Kategori <span class="text-danger">*</span></label>
                                            <select name="cat_id" id="cat_id" class="form-control">
                                                <option value="">--Kategori Seçiniz--</option>
                                                @foreach ($categories as $key => $cat_data)
                                                    <option value='{{ $cat_data->id }}'>{{ $cat_data->title_tr }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                          <label for="id">Sıra Numarası<span class="text-danger">*</span></label>
                                          
                                          <select name="id1" id="id1" class="form-control d-none ">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i = 1; $i < 30; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach     
                                                    <option value="{{$i}}">{{$i}}</option>
                                                @endfor
                                          </select>
                                          
                                          <select name="id2" id="id2" class="form-control d-none">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i=30; $i<39; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach     
                                                    <option value='{{$i}}'>{{$i}}</option>
                                                @endfor
                                          </select>
                                          
                                          <select name="id3" id="id3" class="form-control d-none">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i=40; $i<59; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach
                                                    <option value='{{$i}}'>{{$i}}</option>
                                                @endfor
                                          </select>
                                          
                                          <select name="id4" id="id4" class="form-control d-none">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i=60; $i<79; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach
                                                    <option value='{{$i}}'>{{$i}}</option>
                                                @endfor
                                          </select>
                                          
                                          <select name="id5" id="id5" class="form-control d-none">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i=80; $i<99; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach
                                                    <option value='{{$i}}'>{{$i}}</option>
                                                @endfor
                                          </select>
                                          
                                          <select name="id6" id="id6" class="form-control d-none">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i=100; $i<119; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach
                                                    <option value='{{$i}}'>{{$i}}</option>
                                                @endfor
                                          </select>
                                          
                                          <select name="id7" id="id7" class="form-control d-none">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i=120; $i<139; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach
                                                    <option value='{{$i}}'>{{$i}}</option>
                                                @endfor
                                          </select>
                                          
                                          <select name="id8" id="id8" class="form-control d-none">
                                              <option value="">--Sıra Numarası Seçiniz--</option>
                                                @for($i=140; $i<200; $i++)
                                                    @php
                                                        $urun_id = DB::table('products')->where('id',$i)->get();
                                                    @endphp
                                                    
                                                    @foreach ($urun_id as $urun)
                                                        @if($urun->id == $i)    
                                                            <option disabled value="{{$i}}">{{$i}} - {{$urun->summary}}</option>
                                                        @endif 
                                                    @endforeach
                                                    <option value='{{$i}}'>{{$i}}</option>
                                                @endfor
                                          </select>
                        
                        
                        
                                        </div>
                                      </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description" class="col-form-label">Açıklama</label>
                                            <textarea class="form-control" id="description" name="description">{{ old('description') }}</textarea>
                                            @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="short_description" class="col-form-label">Ürünler Sayfası Kısa
                                                Açıklama</label>
                                            <textarea class="form-control" id="short_description" name="short_description">{{ old('short_description') }}</textarea>
                                            @error('short_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="video_link" class="col-form-label">Youtube Video Linki</label>
                                            <textarea class="form-control" id="video_link" name="video_link">{{ old('video_link') }}</textarea>
                                            @error('video_link')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="enerji">Enerji Özellikleri</label>
                                            <select name="enerji[]" class="form-control selectpicker" id="enerji"
                                                multiple data-live-search="true">
                                                <option value="">--Enerji Özellikleri Seçiniz--</option>
                                                <option value="motorin">Motorin</option>
                                                <option value="elektrik">Elektrik</option>
                                                <option value="lpg">LPG</option>
                                                <option value="dogal-gaz">Doğal Gaz</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!--Motorin-->
                                    <div class="col-md-4 d-none" id="motorin-min">
                                        <div class="form-group">
                                            <label for="motorin-min">Motorin Minimum Tüketim </label>
                                            <input id="motorin_min" type="text" name="motorin_min" min="0"
                                                placeholder="Motorin Minimum Tüketim Değerini Giriniz"
                                                value="{{ old('motorin_min') }}" class="form-control">
                                            @error('motorin_min')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="motorin-max">
                                        <div class="form-group">
                                            <label for="motorin-max">Motorin Maximum Tüketim </label>
                                            <input id="motorin_max" type="text" name="motorin_max" min="0"
                                                placeholder="Motorin Maximum Tüketim Değerini Giriniz"
                                                value="{{ old('motorin_max') }}" class="form-control">
                                            @error('motorin_max')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="motorin-ort">
                                        <div class="form-group">
                                            <label for="motorin-ort">Motorin Ortalama Tüketim </label>
                                            <input id="motorin_ort" type="text" name="motorin_ort" min="0"
                                                placeholder="Motorin Ortalama Tüketim Değerini Giriniz"
                                                value="{{ old('motorin_ort') }}" class="form-control">
                                            @error('motorin_ort')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!--Elektrik-->
                                    <div class="col-md-4 d-none" id="elektrik-min">
                                        <div class="form-group">
                                            <label for="elektrik-min">Elektrik Minimum Tüketim </label>
                                            <input id="elektrik_min" type="text" name="elektrik_min" min="0"
                                                placeholder="Elektrik Minimum Tüketim Değerini Giriniz"
                                                value="{{ old('elektrik_min') }}" class="form-control">
                                            @error('elektrik_min')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="elektrik-max">
                                        <div class="form-group">
                                            <label for="elektrik-max">Elektrik Maximum Tüketim </label>
                                            <input id="elektrik_max" type="text" name="elektrik_max" min="0"
                                                placeholder="Elektrik Maximum Tüketim Değerini Giriniz"
                                                value="{{ old('elektrik_max') }}" class="form-control">
                                            @error('elektrik_max')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="elektrik-ort">
                                        <div class="form-group">
                                            <label for="elektrik-ort">Elektrik Ortalama Tüketim </label>
                                            <input id="elektrik_ort" type="text" name="elektrik_ort" min="0"
                                                placeholder="Elektrik Ortalama Tüketim Değerini Giriniz"
                                                value="{{ old('elektrik_ort') }}" class="form-control">
                                            @error('elektrik_ort')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!--LPG-->
                                    <div class="col-md-4 d-none" id="lpg-min">
                                        <div class="form-group">
                                            <label for="lpg-min">lpg Minimum Tüketim </label>
                                            <input id="lpg_min" type="text" name="lpg_min" min="0"
                                                placeholder="lpg Minimum Tüketim Değerini Giriniz"
                                                value="{{ old('lpg_min') }}" class="form-control">
                                            @error('lpg_min')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="lpg-max">
                                        <div class="form-group">
                                            <label for="lpg-max">lpg Maximum Tüketim </label>
                                            <input id="lpg_max" type="text" name="lpg_max" min="0"
                                                placeholder="lpg Maximum Tüketim Değerini Giriniz"
                                                value="{{ old('lpg_max') }}" class="form-control">
                                            @error('lpg-max')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="lpg-ort">
                                        <div class="form-group">
                                            <label for="lpg-ort">lpg Ortalama Tüketim </label>
                                            <input id="lpg_ort" type="text" name="lpg_ort" min="0"
                                                placeholder="lpg Ortalama Tüketim Değerini Giriniz"
                                                value="{{ old('lpg_ort') }}" class="form-control">
                                            @error('lpg_ort')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!--Doğal Gaz-->
                                    <div class="col-md-4 d-none" id="dogal-gaz-min">
                                        <div class="form-group">
                                            <label for="dogal-gaz-min">Doğal Gaz Minimum Tüketim </label>
                                            <input id="dogal_gaz_min" type="text" name="dogal_gaz_min" min="0"
                                                placeholder="Doğal Gaz Minimum Tüketim Değerini Giriniz"
                                                value="{{ old('dogal_gaz_min') }}" class="form-control">
                                            @error('dogal_gaz_min')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="dogal-gaz-max">
                                        <div class="form-group">
                                            <label for="dogal-gaz-max">Doğal Gaz Maximum Tüketim </label>
                                            <input id="dogal_gaz_max" type="text" name="dogal_gaz_max" min="0"
                                                placeholder="Doğal Gaz Maximum Tüketim Değerini Giriniz"
                                                value="{{ old('dogal_gaz_max') }}" class="form-control">
                                            @error('dogal_gaz_max')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-none" id="dogal-gaz-ort">
                                        <div class="form-group">
                                            <label for="dogal-gaz-ort">Doğal Gaz Ortalama Tüketim </label>
                                            <input id="dogal_gaz_ort" type="text" name="dogal_gaz_ort" min="0"
                                                placeholder="Doğal Gaz Ortalama Tüketim Değerini Giriniz"
                                                value="{{ old('dogal_gaz_ort') }}" class="form-control">
                                            @error('dogal_gaz_ort')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!--Boyutlar -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="uzunluk">Uzunluk <span class="text-danger">*</span></label>
                                            <input id="uzunluk" type="text" name="length" min="0"
                                                placeholder="Uzunluk Giriniz" value="{{ old('length') }}"
                                                class="form-control">
                                            @error('uzunluk')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="genislik">Genişlik <span class="text-danger">*</span></label>
                                            <input id="genislik" type="text" name="width" min="0"
                                                placeholder="Genişlik Giriniz" value="{{ old('width') }}"
                                                class="form-control">
                                            @error('genislik')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="yukseklik">Yükseklik <span class="text-danger">*</span></label>
                                            <input id="yukseklik" type="text" name="height" min="0"
                                                placeholder="Yükseklik Giriniz" value="{{ old('height') }}"
                                                class="form-control">
                                            @error('yukseklik')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="agirlik">Ağırlık <span class="text-danger">*</span></label>
                                            <input id="agirlik" type="text" name="weight" min="0"
                                                placeholder="Ağırlık Giriniz" value="{{ old('weight') }}"
                                                class="form-control">
                                            @error('yukseklik')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    @include('backend.product.urun_tipi')

                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="inputPhoto" class="col-form-label">Fotoğraflar<span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a id="lfm" data-input="thumbnail" data-preview="holder"
                                                        class="btn btn-primary">
                                                        <i class="fa fa-picture-o"></i>Seç
                                                    </a>
                                                </span>
                                                <input id="thumbnail" class="form-control" type="text" name="photo"
                                                    value="{{ old('photo') }}">
                                            </div>
                                            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                            @error('photo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="inputModel" class="col-form-label">3D Model Link<span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a id="lfm2" data-input="model_link" data-preview="holder"
                                                            class="btn btn-primary">
                                                            <i class="fa fa-picture-o"></i>Seç
                                                        </a>
                                                    </span>
                                                    <input id="model_link" class="form-control" type="text"
                                                        name="model_link" value="{{ old('model_link') }}">
                                                </div>
    
                                                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                                @error('model_link')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label for="status" class="col-form-label">Durum <span
                                                        class="text-danger">*</span></label>
                                                <select name="status" class="form-control">
                                                    <option value="active">Aktif</option>
                                                    <option value="inactive">Pasif</option>
                                                </select>
                                                @error('status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
    
                                            <div class="form-group mb-3">
                                                <button type="reset" class="btn btn-warning">Sıfırla</button>
                                                <button class="btn btn-success" type="submit">Gönder</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </article>


                <!---------------------- İNGİLİZCE ---------------------->
                <div class='accordion-tab tab2'></div>
                <article id='tab2-content' class='tab-content hidden'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürün Ekle (EN)</h5>
                        <div class="card-body">
                            <div class="container-fluid">
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">
                                              Başlık (EN) 
                                              <span class="text-danger">*</span>
                                            </label>
                                            <input id="inputTitle" type="text" name="title_en"
                                                placeholder="Başlık Giriniz (EN)" value="{{ old('title_en') }}"
                                                class="form-control">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="summary" class="col-form-label">Alt Başlık (EN) <span
                                                    class="text-danger">*</span></label>
                                            <input id="summary" type="text" name="summary_en"
                                                placeholder="Alt Başlık Giriniz (EN)" value="{{ old('summary_en') }}"
                                                class="form-control">
                                            <!--<textarea class="form-control" id="summary" name="summary">{{ old('summary_en') }}</textarea>-->
                                            @error('summary_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description" class="col-form-label">Açıklama (EN)</label>
                                            <textarea class="form-control" id="description" name="description_en">{{ old('description_en') }}</textarea>
                                            @error('description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="photo_en" class="col-form-label">Fotoğraflar(EN)<span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a id="lfm_en" data-input="thumbnail_en" data-preview="holder"
                                                        class="btn btn-primary">
                                                        <i class="fa fa-picture-o"></i>Seç
                                                    </a>
                                                </span>
                                                <input id="thumbnail_en" class="form-control" type="text" name="photo_en"
                                                    value="{{ old('photo_en') }}">
                                            </div>
                                            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                            @error('photo_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </article>
                </article>


                <!---------------------- RUSÇA ---------------------->
                <div class='accordion-tab tab3'></div>
                <article id='tab3-content' class='tab-content hidden'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürün Ekle (RU) </h5>
                        <div class="card-body">
                            <div class="container-fluid">
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Başlık (RU) <span
                                                    class="text-danger">*</span></label>
                                            <input id="inputTitle" type="text" name="title_ru"
                                                placeholder="Başlık Giriniz (RU)" value="{{ old('title_ru') }}"
                                                class="form-control">
                                            @error('title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="summary" class="col-form-label">Alt Başlık (RU) <span
                                                    class="text-danger">*</span></label>
                                            <input id="summary" type="text" name="summary_ru"
                                                placeholder="Alt Başlık Giriniz (RU)" value="{{ old('summary_ru') }}"
                                                class="form-control">
                                            <!--<textarea class="form-control" id="summary" name="summary">{{ old('summary_ru') }}</textarea>-->
                                            @error('summary_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description" class="col-form-label">Açıklama (RU)</label>
                                            <textarea class="form-control" id="description" name="description_ru">{{ old('description_ru') }}</textarea>
                                            @error('description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="photo_ru" class="col-form-label">Fotoğraflar(RU)<span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a id="lfm_ru" data-input="thumbnail_ru" data-preview="holder"
                                                        class="btn btn-primary">
                                                        <i class="fa fa-picture-o"></i>Seç
                                                    </a>
                                                </span>
                                                <input id="thumbnail_ru" class="form-control" type="text" name="photo_ru"
                                                    value="{{ old('photo_ru') }}">
                                            </div>
                                            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                            @error('photo_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </article>
                </article>


                <!---------------------- ARAPÇA ---------------------->
                <div class='accordion-tab tab4'></div>
                <article id='tab4-content' class='tab-content hidden'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürün Ekle (AR)</h5>
                        <div class="card-body">
                            <div class="container-fluid">
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Başlık (AR) <span
                                                    class="text-danger">*</span></label>
                                            <input id="inputTitle" type="text" name="title_ar"
                                                placeholder="Başlık Giriniz (AR)" value="{{ old('title_ar') }}"
                                                class="form-control">
                                            @error('title_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="summary" class="col-form-label">Alt Başlık (AR) <span
                                                    class="text-danger">*</span></label>
                                            <input id="summary" type="text" name="summary_ar"
                                                placeholder="Alt Başlık Giriniz (AR)" value="{{ old('summary_ar') }}"
                                                class="form-control">
                                            <!--<textarea class="form-control" id="summary" name="summary">{{ old('summary_ar') }}</textarea>-->
                                            @error('summary_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description" class="col-form-label">Açıklama (AR)</label>
                                            <textarea class="form-control" id="description" name="description_ar">{{ old('description_ar') }}</textarea>
                                            @error('description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="photo_ar" class="col-form-label">Fotoğraflar(AR)<span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a id="lfm_ar" data-input="thumbnail_ar" data-preview="holder"
                                                        class="btn btn-primary">
                                                        <i class="fa fa-picture-o"></i>Seç
                                                    </a>
                                                </span>
                                                <input id="thumbnail_ar" class="form-control" type="text" name="photo_ar"
                                                    value="{{ old('photo_ar') }}">
                                            </div>
                                            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                            @error('photo_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </article>
                </article>

            </form>
      </article>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend/css/tab.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/summernote/summernote.min.css') }}">
    <link
        rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
@endpush
@push('scripts')
    <script src="{{ asset('backend/js/tab.js') }}"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="{{ asset('backend/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('backend/js/product.js') }}"></script>
    <script src="{{ asset('backend/js/urun-kategori.js') }}"></script>
    <script src="{{asset('backend/js/id-selector.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

    <script>
        $('#lfm').filemanager('image');
        $('#lfm_en').filemanager('image');
        $('#lfm_ru').filemanager('image');
        $('#lfm_ar').filemanager('image');
        $('#lfm2').filemanager('files');

    //     $(document).ready(function() {
    //         $('#description').summernote({
    //             placeholder: "Açıklama Giriniz...",
    //             tabsize: 2,
    //             height: 150
    //         });
    //     });
    //     $(document).ready(function() {
    //         $('#short_description').summernote({
    //             placeholder: "Kısa Açıklama Giriniz...",
    //             tabsize: 2,
    //             height: 150
    //         });
    //     });
    //     // $('select').selectpicker();
    // </script>

    // <script>
    //     $(document).ready(function() {
    //         $('#3d_model_link').summernote({
    //             placeholder: "Lütfen Link Alanından 3D Modelin Linkini Ekleyiniz...",
    //             tabsize: 2,
    //             height: 75
    //         });
    //     });
    //     $(document).ready(function() {
    //         $('#video_link').summernote({
    //             placeholder: "Lütfen Link Alanından Videonun Linkini Ekleyiniz...",
    //             tabsize: 2,
    //             height: 75
    //         });
    //     });
    // </script>
@endpush
