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

            <form method="post" action="{{route('settings.update')}}">
                @csrf
                {{-- @method('PATCH') --}}

                <!---------------------- TÜRKÇE ---------------------->
                <div class='accordion-tab tab1 isActive'></div>
                <article id='tab1-content' class='tab-content'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ayarlar</h5>
                        <div class="card-body">

                            <div class="form-group">
                                <label for="header_ust" class="col-form-label">Ana Sayfa Slider Üst Başlık<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust" name="header_ust">{{ $data->header_ust }}</textarea>
                                @error('header_ust')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt" class="col-form-label">Ana Sayfa Slider Alt Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt" name="header_alt">{{ $data->header_alt }}</textarea>
                                @error('header_alt')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="urunler_aciklama" class="col-form-label">Ana Sayfa Ürünler Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama" name="urunler_aciklama">{{ $data->urunler_aciklama }}</textarea>
                                @error('urunler_aciklama')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="footer_tr" class="col-form-label">Ana Sayfa Footer<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_tr" name="footer_tr">{{ $data->footer_tr }}</textarea>
                                @error('footer_tr')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama" name="bayilik_aciklama">{{ $data->bayilik_aciklama}}</textarea>
                                @error('bayilik_aciklama')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama" name="ik_aciklama">{{ $data->ik_aciklama }}</textarea>
                                @error('ik_aciklama')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama" name="iletisim_aciklama">{{ $data->iletisim_aciklama}}</textarea>
                                @error('iletisim_aciklama')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="inputPhoto" class="col-form-label">Logo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-btn">
                                        <a id="lfm1" data-input="thumbnail1" data-preview="holder1"
                                            class="btn btn-primary">
                                            <i class="fa fa-picture-o"></i> Seç
                                        </a>
                                    </span>
                                    <input id="thumbnail1" class="form-control" type="text" name="logo" value="{{ $data->logo }}">
                                </div>

                                <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
                                @error('logo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="adres" class="col-form-label">Adres <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="adres" required
                                    value="{{ $data->adres }}">
                                @error('adres')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="col-form-label">E-Posta <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" required
                                    value="{{ $data->email }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="telefon" class="col-form-label">Telefon Numarası <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="telefon" required
                                    value="{{ $data->telefon }}">
                                @error('telefon')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <button class="btn btn-success" type="submit">Güncelle</button>
                            </div>
                        </div>
                    </article>
                </article>     

                <!---------------------- İNGİLİZCE ---------------------->
                <div class='accordion-tab tab2'></div>      
                <article id='tab2-content' class='tab-content hidden'>
                    <article class='tab-text'>      
                        <h5 class="card-header">Ayarlar(EN)</h5>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="header_ust_en" class="col-form-label">Ana Sayfa Slider Üst Başlık(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust_en" name="header_ust_en">{{ $data->header_ust_en }}</textarea>
                                @error('header_ust_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt_en" class="col-form-label">Ana Sayfa Slider Alt Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt_en" name="header_alt_en">{{ $data->header_alt_en }}</textarea>
                                @error('header_alt_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="urunler_aciklama_en" class="col-form-label">Ana Sayfa Ürünler Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama_en" name="urunler_aciklama_en">{{ $data->urunler_aciklama_en }}</textarea>
                                @error('urunler_aciklama_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                              <div class="form-group">
                                <label for="footer_en" class="col-form-label">Ana Sayfa Footer(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_en" name="footer_en">{{ $data->footer_en }}</textarea>
                                @error('footer_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama_en" name="bayilik_aciklama_en">{{ $data->bayilik_aciklama_en}}</textarea>
                                @error('bayilik_aciklama_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama_en" name="ik_aciklama_en">{{ $data->ik_aciklama_en }}</textarea>
                                @error('ik_aciklama_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama_en" name="iletisim_aciklama_en">{{ $data->iletisim_aciklama_en}}</textarea>
                                @error('iletisim_aciklama_en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </article>
                </article>
                
                <!---------------------- RUSÇA ---------------------->
                <div class='accordion-tab tab3'></div>      
                <article id='tab3-content' class='tab-content hidden'>
                    <article class='tab-text'>      
                        <h5 class="card-header">Ayarlar(RU)</h5>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="header_ust_ru" class="col-form-label">Ana Sayfa Slider Üst Başlık(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust_ru" name="header_ust_ru">{{ $data->header_ust_ru }}</textarea>
                                @error('header_ust_ru')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt_ru" class="col-form-label">Ana Sayfa Slider Alt Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt_ru" name="header_alt_ru">{{ $data->header_alt_ru }}</textarea>
                                @error('header_alt_ru')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="urunler_aciklama_ru" class="col-form-label">Ana Sayfa Ürünler Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama_ru" name="urunler_aciklama_ru">{{ $data->urunler_aciklama_ru }}</textarea>
                                @error('urunler_aciklama_ru')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="footer_ru" class="col-form-label">Ana Sayfa Footer(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_ru" name="footer_ru">{{ $data->footer_ru }}</textarea>
                                @error('footer_ru')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama_ru" name="bayilik_aciklama_ru">{{ $data->bayilik_aciklama_ru}}</textarea>
                                @error('bayilik_aciklama_ru')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama_ru" name="ik_aciklama_ru">{{ $data->ik_aciklama_ru }}</textarea>
                                @error('ik_aciklama_ru')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama_ru" name="iletisim_aciklama_ru">{{ $data->iletisim_aciklama_ru}}</textarea>
                                @error('iletisim_aciklama_ru')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </article>
                </article>
                
                <!---------------------- ARAPÇA ---------------------->
                <div class='accordion-tab tab4'></div>      
                <article id='tab4-content' class='tab-content hidden'>
                    <article class='tab-text'>      
                        <h5 class="card-header">Ayarlar(AR)</h5>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="header_ust_ar" class="col-form-label">Ana Sayfa Slider Üst Başlık(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust_ar" name="header_ust_ar">{{ $data->header_ust_ar }}</textarea>
                                @error('header_ust_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt_ar" class="col-form-label">Ana Sayfa Slider Alt Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt_ar" name="header_alt_ar">{{ $data->header_alt_ar }}</textarea>
                                @error('header_alt_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="urunler_aciklama_ar" class="col-form-label">Ana Sayfa Ürünler Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama_ar" name="urunler_aciklama_ar">{{ $data->urunler_aciklama_ar }}</textarea>
                                @error('urunler_aciklama_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="footer_ar" class="col-form-label">Ana Sayfa Footer(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_ar" name="footer_ar">{{ $data->footer_ar }}</textarea>
                                @error('footer_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama_ar" name="bayilik_aciklama_ar">{{ $data->bayilik_aciklama_ar}}</textarea>
                                @error('bayilik_aciklama_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama_ar" name="ik_aciklama_ar">{{ $data->ik_aciklama_ar }}</textarea>
                                @error('ik_aciklama_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama_ar" name="iletisim_aciklama_ar">{{ $data->iletisim_aciklama_ar}}</textarea>
                                @error('iletisim_aciklama_ar')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </article>
                </article>

            </form>
        </article>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{asset('backend/css/tab.css')}}">
    <link rel="stylesheet" href="{{ asset('backend/summernote/summernote.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
@endpush
@push('scripts')
    <script src="{{asset('backend/js/tab.js')}}"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="{{ asset('backend/summernote/summernote.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

    <script>
        $('#lfm').filemanager('image');
        $('#lfm1').filemanager('image');

        // $(document).ready(function() {
        //   $('#summary').summernote({
        //   placeholder: "Write short description.....",
        //     tabsize: 2,
        //     height: 150
        //   });
        // });

        // $(document).ready(function() {
        //   $('#quote').summernote({
        //     placeholder: "Write short Quote.....",
        //       tabsize: 2,
        //       height: 100
        //   });
        // });

        // $(document).ready(function() {
        //   $('#description').summernote({
        //     placeholder: "Write detail description.....",
        //       tabsize: 2,
        //       height: 150
        //   });
        // });
    </script>
@endpush
