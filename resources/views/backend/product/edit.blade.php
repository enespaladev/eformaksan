@extends('backend.layouts.master')

@section('main-content')

    <div class="card">
        <article class='tab-area'>

            <div class="row">
                <article class='tabs'>
                    <div class="col-md-3">
                        <a href="{{ url()->previous() }}">
                            <button class="back-button">
                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"
                                    class="h-4 w-4 stroke-zinc-500 transition group-hover:stroke-zinc-700 dark:stroke-zinc-500 dark:group-hover:stroke-zinc-400">
                                    <path d="M7.25 11.25 3.75 8m0 0 3.5-3.25M3.75 8h8.5" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </a>
                    </div>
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

            <form id="product-update" method="post" action="{{ route('product.update', $product->id) }}">
                @csrf
                @method('PATCH')

                <!---------------------- TÜRKÇE ---------------------->
                <article id='tab1-content' class='tab-content'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürünü Düzenle (TR)</h5>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Başlık <span
                                                class="text-danger">*</span></label>
                                        <input id="inputTitle" type="text" name="title" placeholder="Başlık Giriniz"
                                            value="{{ $product->title }}" class="form-control">
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="summary" class="col-form-label">Alt Başlık <span
                                                class="text-danger">*</span></label>
                                        <input id="summary" type="text" name="summary" placeholder="Alt Başlık Giriniz"
                                            value="{{ $product->summary }}" class="form-control">
                                        @error('summary')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="slug_code" class="col-form-label">Uzantı Kodu<span
                                                class="text-danger">*</span></label>
                                        <input id="slug_code" type="text" name="slug_code" placeholder="Uzantı Giriniz"
                                            value="{{ $product->slug_code }}" class="form-control">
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
                                                <option value='{{ $cat_data->id }}'
                                                    {{ $product->cat_id == $cat_data->id ? 'selected' : '' }}>
                                                    {{ $cat_data->title_tr }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="id">Sıra Numarası<span class="text-danger">*</span></label>

                                        <select name="id1" id="id1" class="form-control d-none ">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 1; $i < 30; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }} -
                                                            {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select name="id2" id="id2" class="form-control d-none">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 30; $i < 39; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }} -
                                                            {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select name="id3" id="id3" class="form-control d-none">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 40; $i < 59; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }}
                                                            - {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select name="id4" id="id4" class="form-control d-none">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 60; $i < 79; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }}
                                                            - {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select name="id5" id="id5" class="form-control d-none">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 80; $i < 99; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }}
                                                            - {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select name="id6" id="id6" class="form-control d-none">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 100; $i < 119; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }}
                                                            - {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select name="id7" id="id7" class="form-control d-none">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 120; $i < 139; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }}
                                                            - {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select name="id8" id="id8" class="form-control d-none">
                                            <option value="{{ $product->id }}">{{ $product->id }}</option>
                                            @for ($i = 140; $i < 200; $i++)
                                                @php
                                                    $urun_id = DB::table('products')->where('id', $i)->get();
                                                @endphp

                                                @foreach ($urun_id as $urun)
                                                    @if ($urun->id == $i)
                                                        <option disabled value="{{ $i }}">{{ $i }}
                                                            - {{ $urun->summary }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description" class="col-form-label">Açıklama</label>
                                        <textarea class="form-control" id="description" name="description">{{ $product->description }}</textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="video_link" class="col-form-label">Youtube Video Linki</label>
                                        <textarea class="form-control" id="video_link" name="video_link">{{ $product->video_link }}</textarea>
                                        @error('video_link')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-12">            
                                    <div class="form-group">
                                      <label for="elektrik_bilesenleri">Elektrik Bileşenleri</label>
                                      <input id="elektrik_bilesenleri" type="text" name="elektrik_bilesenleri" placeholder="Elektrik Bileşenleri Giriniz" value="{{$product->elektrik_bilesenleri}}" class="form-control"> 
                                    </div>
                                </div>

                                <div class="col-md-12">            
                                    <div class="form-group">
                                        <label for="enerji">Enerji Özellikleri</label>
                                        <select name="enerji[]" class="form-control selectpicker" id="enerji" multiple data-live-search="true">
                                            <option value="">--Enerji Özellikleri Seçiniz--</option>
                                            @php 
                                                $data = isset($item) ? explode(',', $item->enerji) : [];
                                            @endphp
                                            <option value="motorin" @if(in_array("motorin", $data)) selected @endif>Motorin</option>
                                            <option value="elektrik" @if(in_array("elektrik", $data)) selected @endif>Elektrik</option>
                                            <option value="lpg" @if(in_array("lpg", $data)) selected @endif>LPG</option>
                                            <option value="dogal-gaz" @if(in_array("dogal-gaz", $data)) selected @endif>Doğal Gaz</option>
                                        </select>
                                    </div>
                                </div>

                                <!--Motorin-->
                                <div class="col-md-4 d-none" id="motorin-min">
                                    <div class="form-group">
                                        <label for="motorin-min">Motorin Minimum Tüketim </label>
                                        <input id="motorin_min" type="text" name="motorin_min" min="0"
                                            placeholder="Motorin Minimum Tüketim Değerini Giriniz"
                                            value="{{ $product->motorin_min }}" class="form-control">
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
                                            value="{{ $product->motorin_max }}" class="form-control">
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
                                            value="{{ $product->motorin_ort }}" class="form-control">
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
                                            value="{{ $product->elektrik_min }}" class="form-control">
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
                                            value="{{ $product->elektrik_max }}" class="form-control">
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
                                            value="{{ $product->elektrik_ort }}" class="form-control">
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
                                            value="{{ $product->lpg_min }}" class="form-control">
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
                                            value="{{ $product->lpg_max }}" class="form-control">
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
                                            value="{{ $product->lpg_ort }}" class="form-control">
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
                                            value="{{ $product->dogal_gaz_min }}" class="form-control">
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
                                            value="{{ $product->dogal_gaz_max }}" class="form-control">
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
                                            value="{{ $product->dogal_gaz_ort }}" class="form-control">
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
                                            placeholder="Uzunluk Giriniz" value="{{ $product->length }}"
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
                                            placeholder="Genişlik Giriniz" value="{{ $product->width }}"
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
                                            placeholder="Yükseklik Giriniz" value="{{ $product->height }}"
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
                                            placeholder="Ağırlık Giriniz" value="{{ $product->weight }}"
                                            class="form-control">
                                        @error('yukseklik')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                @include('backend.product.urun_tipi')

                                <!------------------------------------------------------------------------------------------>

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
                                                value="{{ $product->photo }}">
                                        </div>
                                        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                    </div>
                                </div>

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
                                            <input id="model_link" class="form-control" type="text" name="model_link"
                                                value="{{ $product->model_link }}">
                                        </div>
                                        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="seo_title_tr" class="col-form-label">SEO Title(TR)</label>
                                    <input type="text" value="{{$product->seo_title_tr}}" name="seo_title_tr" id="seo_title_tr" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="seo_keywords_tr" class="col-form-label">SEO Anahtar Kelimeler(TR)</label>
                                        <textarea rows="4" cols="50" class="form-control" id="seo_keywords_tr" name="seo_keywords_tr">{{ $product->seo_keywords_tr }}</textarea>
                                        @error('seo_keywords_tr')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="short_description" class="col-form-label">SEO Description(TR)</label>
                                        <textarea rows="4" cols="50" class="form-control" id="short_description" name="short_description">{{ $product->short_description }}</textarea>
                                        @error('short_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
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
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <button type="reset" class="btn btn-warning">Sıfırla</button>
                                        <button id="btn-submit" class="btn btn-success" type="submit">Gönder</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </article>
                </article>

                <!---------------------- İNGİLİZCE ---------------------->
                <article id='tab2-content' class='tab-content hidden'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürünü Düzenle (EN)</h5>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Başlık (EN) <span
                                                class="text-danger">*</span></label>
                                        <input id="inputTitle" type="text" name="title_en"
                                            placeholder="Başlık Giriniz (EN)" value="{{ $product->title_en }}"
                                            class="form-control">
                                        @error('title_en')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="summary" class="col-form-label">Alt Başlık (EN) <span
                                                class="text-danger">*</span></label>
                                        <input id="summary" type="text" name="summary_en"
                                            placeholder="Alt Başlık Giriniz (EN)" value="{{ $product->summary_en }}"
                                            class="form-control">
                                        <!--<textarea class="form-control" id="summary" name="summary">{{ old('summary') }}</textarea>-->
                                        @error('summary_en')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description" class="col-form-label">Açıklama (EN)</label>
                                        <textarea class="form-control" id="description" name="description_en">{{ $product->description_en }}</textarea>
                                        @error('description_en')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="seo_title_en" class="col-form-label">SEO Title(EN)</label>
                                    <input type="text" value="{{$product->seo_title_en}}" name="seo_title_en" id="seo_title_en" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="seo_keywords_en" class="col-form-label">SEO Anahtar
                                            Kelimeler(EN)</label>
                                        <textarea class="form-control" rows="4" cols="50" id="seo_keywords_en" name="seo_keywords_en">{{ $product->seo_keywords_en }}</textarea>
                                        @error('seo_keywords_en')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="short_description_en" class="col-form-label">SEO
                                            Description(EN)</label>
                                        <textarea class="form-control" rows="4" cols="50" id="short_description_en" name="short_description_en">{{ $product->short_description_en }}</textarea>
                                        @error('short_description_en')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="photo_en" class="col-form-label">Fotoğraflar (EN)<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a id="lfm_en" data-input="thumbnail_en" data-preview="holder"
                                                    class="btn btn-primary">
                                                    <i class="fa fa-picture-o"></i>Seç
                                                </a>
                                            </span>
                                            <input id="thumbnail_en" class="form-control" type="text" name="photo_en"
                                                value="{{ $product->photo_en }}">
                                        </div>

                                        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                        @error('photo_en')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                        </div>
                    </article>
                </article>

                <!---------------------- Rusça ---------------------->
                <article id='tab3-content' class='tab-content hidden'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürünü Düzenle (RU)</h5>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Başlık (RU) <span
                                                class="text-danger">*</span></label>
                                        <input id="inputTitle" type="text" name="title_ru"
                                            placeholder="Başlık Giriniz (RU)" value="{{ $product->title_ru }}"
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
                                            placeholder="Alt Başlık Giriniz (RU)" value="{{ $product->summary_ru }}"
                                            class="form-control">
                                        <!--<textarea class="form-control" id="summary" name="summary">{{ old('summary') }}</textarea>-->
                                        @error('summary_ru')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description" class="col-form-label">Açıklama (RU)</label>
                                        <textarea class="form-control" id="description_ru" name="description_ru">{{ $product->description_ru }}</textarea>
                                        @error('description_ru')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="seo_title_ru" class="col-form-label">SEO Title(RU)</label>
                                    <input type="text" value="{{$product->seo_title_ru}}" name="seo_title_ru" id="seo_title_ru" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="seo_keywords_ru" class="col-form-label">SEO Anahtar
                                            Kelimeler(RU)</label>
                                        <textarea class="form-control" rows="4" cols="50" id="seo_keywords_ru" name="seo_keywords_ru">{{ $product->seo_keywords_ru }}</textarea>
                                        @error('seo_keywords_ru')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="short_description_ru" class="col-form-label">SEO
                                            Description(RU)</label>
                                        <textarea class="form-control" rows="4" cols="50" id="short_description_ru" name="short_description_ru">{{ $product->short_description_ru }}</textarea>
                                        @error('short_description_ru')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="photo_ru" class="col-form-label">Fotoğraflar (RU)<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a id="lfm_ru" data-input="thumbnail_ru" data-preview="holder"
                                                    class="btn btn-primary">
                                                    <i class="fa fa-picture-o"></i>Seç
                                                </a>
                                            </span>
                                            <input id="thumbnail_ru" class="form-control" type="text" name="photo_ru"
                                                value="{{ $product->photo_ru }}">
                                        </div>

                                        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                        @error('photo_ru')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                        </div>
                    </article>
                </article>

                <!---------------------- Arapça ---------------------->
                <article id='tab4-content' class='tab-content hidden'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ürünü Düzenle (AR)</h5>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Başlık (AR) <span
                                                class="text-danger">*</span></label>
                                        <input id="inputTitle" type="text" name="title_ar"
                                            placeholder="Başlık Giriniz (AR)" value="{{ $product->title_ar }}"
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
                                            placeholder="Alt Başlık Giriniz (AR)" value="{{ $product->summary_ar }}"
                                            class="form-control">
                                        <!--<textarea class="form-control" id="summary" name="summary">{{ old('summary') }}</textarea>-->
                                        @error('summary_ar')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description_ar" class="col-form-label">Açıklama (AR)</label>
                                        <textarea class="form-control" id="description_ar" name="description_ar">{{ $product->description_ar }}</textarea>
                                        @error('description_ar')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="seo_title_ar" class="col-form-label">SEO Title(AR)</label>
                                    <input type="text" value="seo_title_ar" name="seo_title_ar" id="seo_title_ar" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="seo_keywords_ar" class="col-form-label">SEO Anahtar
                                            Kelimeler(AR)</label>
                                        <textarea class="form-control" id="seo_keywords_ar" name="seo_keywords_ar">{{ $product->seo_keywords_ar }}</textarea>
                                        @error('seo_keywords_ar')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="short_description_ar" class="col-form-label">SEO
                                            Description(AR)</label>
                                        <textarea class="form-control" id="short_description_ar" name="short_description_ar">{{ $product->short_description_ar }}</textarea>
                                        @error('short_description_ar')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="photo_ar" class="col-form-label">Fotoğraflar (AR)<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a id="lfm_ar" data-input="thumbnail_ar" data-preview="holder"
                                                    class="btn btn-primary">
                                                    <i class="fa fa-picture-o"></i>Seç
                                                </a>
                                            </span>
                                            <input id="thumbnail_ar" class="form-control" type="text" name="photo_ar"
                                                value="{{ $product->photo_ar }}">
                                        </div>

                                        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                        @error('photo_ar')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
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
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@push('scripts')
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="{{ asset('backend/js/tab.js') }}"></script>
    <script src="{{ asset('backend/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('backend/summernote/summernote-ext-rtl.js') }}"></script>
    <script src="{{ asset('backend/js/product.js') }}"></script>
    <script src="{{ asset('backend/js/urun-kategori.js') }}"></script>
    <script src="{{ asset('backend/js/id-selector.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function(e) {
            $('#product-update').submit(function(e) {
                e.preventDefault();

                $("#btn-submit").prepend('<i class="fa fa-spinner fa-spin"></i>');
                $("#btn-submit").attr("disabled", 'disabled');

                let url = $(this).attr('action');
                var formData = new FormData(this);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: '{{ route('product.update', $product->id) }}',
                    data: formData,
                    cache: false,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        // alert(response);
                        if (response.code == 200) {
                            // swal.fire(response.title, response.msg, 'success');
                            toastr.success(response.msg);
                        } else if (response.code == 400) {
                            // swal.fire(response.title, response.msg, 'error');
                            toastr.success(response.msg);
                        }
                        $("#btn-submit").find(".fa-spinner").remove();
                        $("#btn-submit").removeAttr("disabled");

                        document.querySelector(".popup").classList.remove("active");
                        document.querySelector(".overlay-sidebar").classList.remove(
                            "show-overlay-sidebar");
                    },
                    error: function(response) {
                        alert(response);
                        swal.fire('Hata', 'Bir Hata Oluştu', 'error');

                        $("#btn-submit").find(".fa-spinner").remove();
                        $("#btn-submit").removeAttr("disabled");

                        document.querySelector(".popup").classList.remove("active");
                        document.querySelector(".overlay-sidebar").classList.remove(
                            "show-overlay-sidebar");
                    }
                });
            });
        });
    </script>

    <script>
        var options = {
            height: 300,
            placeholder: 'Start typing your text...',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['ltr', 'rtl']],
                ['insert', ['link', 'picture', 'video', 'hr']],
                ['view', ['fullscreen', 'codeview']]
            ]
        };
        summernote.summernote(options);
    </script>

    <script>
        $('#lfm').filemanager('image');
        $('#lfm_en').filemanager('image');
        $('#lfm_ru').filemanager('image');
        $('#lfm_ar').filemanager('image');
        $('#lfm2').filemanager('files');

        //$(document).ready(function() {
        //  $('#description').summernote({
        //    placeholder: "Açıklama Yazınız...",
        //    tabsize: 2,
        //    height: 150,
        //    toolbar: [
        //      // [groupName, [list of button]]
        //        ['style', ['bold', 'italic', 'underline', 'clear']],
        //        ['font', ['strikethrough', 'superscript', 'subscript']],
        //        ['fontsize', ['fontsize']],
        //        ['color', ['color']],
        //        ['para', ['ul', 'ol', 'paragraph']],
        //        ['height', ['height']]
        //    ]
        //  });
        //});


        //$(document).ready(function() {
        //  $('#description_ru').summernote({
        //    placeholder: "Açıklama Yazınız(RU)...",
        //    tabsize: 2,
        //    height: 150,
        //    toolbar: [
        //      // [groupName, [list of button]]
        //        ['style', ['bold', 'italic', 'underline', 'clear']],
        //        ['font', ['strikethrough', 'superscript', 'subscript']],
        //        ['fontsize', ['fontsize']],
        //        ['color', ['color']],
        //        ['para', ['ul', 'ol', 'paragraph']],
        //        ['height', ['height']]
        //    ]
        //  });
        //});

        $(document).ready(function() {
            $('#description_ar').summernote({
                placeholder: "Açıklama Yazınız...",
                tabsize: 2,
                height: 150,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['ltr', 'rtl']],
                    ['insert', ['link', 'picture', 'video', 'hr']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        });

        // $(document).ready(function() {
        //   $('#short_description').summernote({
        //     placeholder: "Kısa Açıklama Giriniz...",
        //       tabsize: 2,
        //       height: 150
        //   });
        // });
        // $(document).ready(function() {
        //   $('#video_link').summernote({
        //     placeholder: "Lütfen Link Alanından Videonun Linkini Ekleyiniz...",
        //       tabsize: 2,
        //       height: 75
        //   });
        // });
    </script>
@endpush
