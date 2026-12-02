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

            <!---------------------- TÜRKÇE ---------------------->
            <div class='accordion-tab tab1 isActive'></div>
            <article id='tab1-content' class='tab-content'>
                <article class='tab-text'>
                    {{-- {{dd($seo->id)}} --}}
                    <form method="post" action="{{ route('seo.update', $seo->id) }}">
                        @csrf
                        @method('PATCH')

                        {{-- ?Title Tag --}}
                        <h5 class="card-header bg-gradient-light text-dark">Title Tag Ekle (TR)</h5>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Ana Sayfa Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="anasayfa_title"
                                            placeholder="Ana Sayfa Title Tag Ekle (TR)" value="{{ $seo->anasayfa_title }}"
                                            class="form-control">
                                        @error('anasayfa_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Kurumsal Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="kurumsal_title"
                                            placeholder="Kurumsal Title Tag Ekle (TR)" value="{{ $seo->kurumsal_title }}"
                                            class="form-control">
                                        @error('kurumsal_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Ürünler Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="urunler_title"
                                            placeholder="Ürünler Title Tag Ekle (TR)" value="{{ $seo->urunler_title }}"
                                            class="form-control">
                                        @error('urunler_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Ürün Detay Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="urun_detay_title"
                                            placeholder="Ürün Detay Title Tag Ekle (TR)"
                                            value="{{ $seo->urun_detay_title }}" class="form-control">
                                        @error('urun_detay_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Bayilik Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="bayilik_title"
                                            placeholder="Bayilik Title Tag Ekle (TR)" value="{{ $seo->bayilik_title }}"
                                            class="form-control">
                                        @error('bayilik_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Blog Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="blog_title"
                                            placeholder="Blog Title Tag Ekle (TR)" value="{{ $seo->blog_title }}"
                                            class="form-control">
                                        @error('blog_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">Blog Detay Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="blog_detay_title"
                                            placeholder="Blog Detay Title Tag Ekle (TR)"
                                            value="{{ $seo->blog_detay_title }}" class="form-control">
                                        @error('blog_detay_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">İnsan Kaynakları Title Tag
                                            (TR)</label>
                                        <input id="inputTitle" type="text" name="insan_kaynaklari_title"
                                            placeholder="İnsan Kaynakları Title Tag Ekle (TR)"
                                            value="{{ $seo->insan_kaynaklari_title }}" class="form-control">
                                        @error('insan_kaynaklari_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputTitle" class="col-form-label">İletişim Title Tag (TR)</label>
                                        <input id="inputTitle" type="text" name="iletisim_title"
                                            placeholder="İletişim Title Tag Ekle (TR)" value="{{ $seo->iletisim_title }}"
                                            class="form-control">
                                        @error('iletisim_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- ? Title Tag Sonu --}}

                        {{-- ! Description Tag --}}
                        <h5 class="card-header bg-gradient-warning text-white ">Description Tag Ekle (TR)</h5>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">Ana Sayfa Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="anasayfa_description"
                                            placeholder="Ana Sayfa Description Tag Ekle (TR)"
                                            value="{{ $seo->anasayfa_description }}" class="form-control">
                                        @error('anasayfa_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">Kurumsal Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="kurumsal_description"
                                            placeholder="Kurumsal Description Tag Ekle (TR)"
                                            value="{{ $seo->kurumsal_description }}" class="form-control">
                                        @error('kurumsal_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">Ürünler Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="urunler_description"
                                            placeholder="Ürünler Description Tag Ekle (TR)"
                                            value="{{ $seo->urunler_description }}" class="form-control">
                                        @error('urunler_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">Ürün Detay Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="urun_detay_description"
                                            placeholder="Ürün Detay Description Tag Ekle (TR)"
                                            value="{{ $seo->urun_detay_description }}" class="form-control">
                                        @error('urun_detay_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">Bayilik Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="bayilik_description"
                                            placeholder="Bayilik Description Tag Ekle (TR)"
                                            value="{{ $seo->bayilik_description }}" class="form-control">
                                        @error('bayilik_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">Blog Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="blog_description"
                                            placeholder="Blog Description Tag Ekle (TR)"
                                            value="{{ $seo->blog_description }}" class="form-control">
                                        @error('blog_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">Blog Detay Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="blog_detay_description"
                                            placeholder="Blog Detay Description Tag Ekle (TR)"
                                            value="{{ $seo->blog_detay_description }}" class="form-control">
                                        @error('blog_detay_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">İnsan Kaynakları Description
                                            Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="insan_kaynaklari_description"
                                            placeholder="İnsan Kaynakları Description Tag Ekle (TR)"
                                            value="{{ $seo->insan_kaynaklari_description }}" class="form-control">
                                        @error('insan_kaynaklari_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputdescription" class="col-form-label">İletişim Description Tag
                                            (TR)</label>
                                        <input id="inputdescription" type="text" name="iletisim_description"
                                            placeholder="İletişim Description Tag Ekle (TR)"
                                            value="{{ $seo->iletisim_description }}" class="form-control">
                                        @error('iletisim_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                        </div>
                        {{-- ! Description Tag Sonu --}}

                        {{-- TODO Keywords Tag --}}
                        <h5 class="card-header bg-gradient-danger text-white ">Keywords Tag Ekle (TR)</h5>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">Ana Sayfa Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="anasayfa_keywords"
                                            placeholder="Ana Sayfa Keywords Tag Ekle (TR)"
                                            value="{{ $seo->anasayfa_keywords }}" class="form-control">
                                        @error('anasayfa_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">Kurumsal Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="kurumsal_keywords"
                                            placeholder="Kurumsal Keywords Tag Ekle (TR)"
                                            value="{{ $seo->kurumsal_keywords }}" class="form-control">
                                        @error('kurumsal_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">Ürünler Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="urunler_keywords"
                                            placeholder="Ürünler Keywords Tag Ekle (TR)"
                                            value="{{ $seo->urunler_keywords }}" class="form-control">
                                        @error('urunler_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">Ürün Detay Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="urun_detay_keywords"
                                            placeholder="Ürün Detay Keywords Tag Ekle (TR)"
                                            value="{{ $seo->urun_detay_keywords }}" class="form-control">
                                        @error('urun_detay_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">Bayilik Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="bayilik_keywords"
                                            placeholder="Bayilik Keywords Tag Ekle (TR)"
                                            value="{{ $seo->bayilik_keywords }}" class="form-control">
                                        @error('bayilik_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">Blog Keywords Tag (TR)</label>
                                        <input id="inputkeywords" type="text" name="blog_keywords"
                                            placeholder="Blog Keywords Tag Ekle (TR)" value="{{ $seo->blog_keywords }}"
                                            class="form-control">
                                        @error('blog_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">Blog Detay Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="blog_detay_keywords"
                                            placeholder="Blog Detay Keywords Tag Ekle (TR)"
                                            value="{{ $seo->blog_detay_keywords }}" class="form-control">
                                        @error('blog_detay_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">İnsan Kaynakları Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="insan_kaynaklari_keywords"
                                            placeholder="İnsan Kaynakları Keywords Tag Ekle (TR)"
                                            value="{{ $seo->insan_kaynaklari_keywords }}" class="form-control">
                                        @error('insan_kaynaklari_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="inputkeywords" class="col-form-label">İletişim Keywords Tag
                                            (TR)</label>
                                        <input id="inputkeywords" type="text" name="iletisim_keywords"
                                            placeholder="İletişim Keywords Tag Ekle (TR)"
                                            value="{{ $seo->iletisim_keywords }}" class="form-control">
                                        @error('iletisim_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <button type="reset" class="btn btn-warning">Sıfırla</button>
                                        <button class="btn btn-success" type="submit">Gönder</button>
                                    </div>
                                </div>


                            </div>
                        </div>
                        {{-- TODO Keywords Tag Sonu --}}
                    </form>
                </article>
            </article>

            <!---------------------- İNGİLİZCE ---------------------->
            <div class='accordion-tab tab2'></div>
            <article id='tab2-content' class='tab-content hidden'>
                <article class='tab-text'>
                    @php
                        $seo_en = DB::table('seo_en')
                            ->limit(1)
                            ->get();
                    @endphp

                    @foreach ($seo_en as $item)
                        <form method="post" action="{{ route('seo.update_en', $item->id) }}">
                            @csrf
                            @method('PATCH')

                            {{-- ?Title Tag --}}
                            <h5 class="card-header bg-gradient-light text-dark">Title Tag Ekle (EN)</h5>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ana Sayfa Title Tag
                                                (EN)</label>
                                            <input id="inputTitle" type="text" name="anasayfa_title_en"
                                                placeholder="Ana Sayfa Title Tag Ekle (EN)"
                                                value="{{ $item->anasayfa_title_en }}" class="form-control">
                                            @error('anasayfa_title_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Kurumsal Title Tag (EN)</label>
                                            <input id="inputTitle" type="text" name="kurumsal_title_en"
                                                placeholder="Kurumsal Title Tag Ekle (EN)"
                                                value="{{ $item->kurumsal_title_en }}" class="form-control">
                                            @error('kurumsal_title_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ürünler Title Tag (EN)</label>
                                            <input id="inputTitle" type="text" name="urunler_title_en"
                                                placeholder="Ürünler Title Tag Ekle (EN)"
                                                value="{{ $item->urunler_title_en }}" class="form-control">
                                            @error('urunler_title_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ürün Detay Title Tag
                                                (EN)</label>
                                            <input id="inputTitle" type="text" name="urun_detay_title_en"
                                                placeholder="Ürün Detay Title Tag Ekle (EN)"
                                                value="{{ $item->urun_detay_title_en }}" class="form-control">
                                            @error('urun_detay_title_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Bayilik Title Tag (EN)</label>
                                            <input id="inputTitle" type="text" name="bayilik_title_en"
                                                placeholder="Bayilik Title Tag Ekle (EN)"
                                                value="{{ $item->bayilik_title_en }}" class="form-control">
                                            @error('bayilik_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Blog Title Tag (EN)</label>
                                            <input id="inputTitle" type="text" name="blog_title_en"
                                                placeholder="Blog Title Tag Ekle (EN)" value="{{ $item->blog_title_en }}"
                                                class="form-control">
                                            @error('blog_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Blog Detay Title Tag
                                                (EN)</label>
                                            <input id="inputTitle" type="text" name="blog_detay_title_en"
                                                placeholder="Blog Detay Title Tag Ekle (EN)"
                                                value="{{ $item->blog_detay_title_en }}" class="form-control">
                                            @error('blog_detay_title_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">İnsan Kaynakları Title Tag
                                                (EN)
                                            </label>
                                            <input id="inputTitle" type="text" name="insan_kaynaklari_title_en"
                                                placeholder="İnsan Kaynakları Title Tag Ekle (EN)"
                                                value="{{ $item->insan_kaynaklari_title_en }}" class="form-control">
                                            @error('insan_kaynaklari_title_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">İletişim Title Tag (EN)</label>
                                            <input id="inputTitle" type="text" name="iletisim_title_en"
                                                placeholder="İletişim Title Tag Ekle (EN)"
                                                value="{{ $item->iletisim_title_en }}" class="form-control">
                                            @error('iletisim_title_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>


                            {{-- ? Title Tag Sonu --}}

                            {{-- ! Description Tag --}}
                            <h5 class="card-header bg-gradient-warning text-white ">Description Tag Ekle (EN)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ana Sayfa Description Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="anasayfa_description_en"
                                                placeholder="Ana Sayfa Description Tag Ekle (EN)"
                                                value="{{ $item->anasayfa_description_en }}" class="form-control">
                                            @error('anasayfa_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Kurumsal Description Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="kurumsal_description_en"
                                                placeholder="Kurumsal Description Tag Ekle (EN)"
                                                value="{{ $item->kurumsal_description_en }}" class="form-control">
                                            @error('kurumsal_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ürünler Description Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="urunler_description_en"
                                                placeholder="Ürünler Description Tag Ekle (EN)"
                                                value="{{ $item->urunler_description_en }}" class="form-control">
                                            @error('urunler_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ürün Detay Description
                                                Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="urun_detay_description_en"
                                                placeholder="Ürün Detay Description Tag Ekle (EN)"
                                                value="{{ $item->urun_detay_description_en }}" class="form-control">
                                            @error('urun_detay_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Bayilik Description Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="bayilik_description_en"
                                                placeholder="Bayilik Description Tag Ekle (EN)"
                                                value="{{ $item->bayilik_description_en }}" class="form-control">
                                            @error('bayilik_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Blog Description Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="blog_description_en"
                                                placeholder="Blog Description Tag Ekle (EN)"
                                                value="{{ $item->blog_description_en }}" class="form-control">
                                            @error('blog_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Blog Detay Description
                                                Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="blog_detay_description_en"
                                                placeholder="Blog Detay Description Tag Ekle (EN)"
                                                value="{{ $item->blog_detay_description_en }}" class="form-control">
                                            @error('blog_detay_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">İnsan Kaynakları
                                                Description
                                                Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text"
                                                name="insan_kaynaklari_description_en"
                                                placeholder="İnsan Kaynakları Description Tag Ekle (EN)"
                                                value="{{ $item->insan_kaynaklari_description_en }}"
                                                class="form-control">
                                            @error('insan_kaynaklari_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">İletişim Description Tag
                                                (EN)</label>
                                            <input id="inputdescription" type="text" name="iletisim_description_en"
                                                placeholder="İletişim Description Tag Ekle (EN)"
                                                value="{{ $item->iletisim_description_en }}" class="form-control">
                                            @error('iletisim_description_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- ! Description Tag Sonu --}}

                            {{-- TODO Keywords Tag --}}
                            <h5 class="card-header bg-gradient-danger text-white ">Keywords Tag Ekle (EN)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ana Sayfa Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="anasayfa_keywords_en"
                                                placeholder="Ana Sayfa Keywords Tag Ekle (EN)"
                                                value="{{ $item->anasayfa_keywords_en }}" class="form-control">
                                            @error('anasayfa_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Kurumsal Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="kurumsal_keywords_en"
                                                placeholder="Kurumsal Keywords Tag Ekle (EN)"
                                                value="{{ $item->kurumsal_keywords_en }}" class="form-control">
                                            @error('kurumsal_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ürünler Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="urunler_keywords_en"
                                                placeholder="Ürünler Keywords Tag Ekle (EN)"
                                                value="{{ $item->urunler_keywords_en }}" class="form-control">
                                            @error('urunler_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ürün Detay Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="urun_detay_keywords_en"
                                                placeholder="Ürün Detay Keywords Tag Ekle (EN)"
                                                value="{{ $item->urun_detay_keywords_en }}" class="form-control">
                                            @error('urun_detay_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Bayilik Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="bayilik_keywords_en"
                                                placeholder="Bayilik Keywords Tag Ekle (EN)"
                                                value="{{ $item->bayilik_keywords_en }}" class="form-control">
                                            @error('bayilik_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Blog Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="blog_keywords_en"
                                                placeholder="Blog Keywords Tag Ekle (EN)"
                                                value="{{ $item->blog_keywords_en }}" class="form-control">
                                            @error('blog_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Blog Detay Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="blog_detay_keywords_en"
                                                placeholder="Blog Detay Keywords Tag Ekle (EN)"
                                                value="{{ $item->blog_detay_keywords_en }}" class="form-control">
                                            @error('blog_detay_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">İnsan Kaynakları Keywords
                                                Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="insan_kaynaklari_keywords_en"
                                                placeholder="İnsan Kaynakları Keywords Tag Ekle (EN)"
                                                value="{{ $item->insan_kaynaklari_keywords_en }}" class="form-control">
                                            @error('insan_kaynaklari_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">İletişim Keywords Tag
                                                (EN)</label>
                                            <input id="inputkeywords" type="text" name="iletisim_keywords_en"
                                                placeholder="İletişim Keywords Tag Ekle (EN)"
                                                value="{{ $item->iletisim_keywords_en }}" class="form-control">
                                            @error('iletisim_keywords_en')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <button type="reset" class="btn btn-warning">Sıfırla</button>
                                            <button class="btn btn-success" type="submit">Gönder</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- TODO Keywords Tag Sonu --}}
                        </form>
                    @endforeach
                </article>
            </article>

            <!---------------------- RUSÇA ---------------------->
            <div class='accordion-tab tab3'></div>
            <article id='tab3-content' class='tab-content hidden'>
                <article class='tab-text'>
                    @php
                        $seo_ru = DB::table('seo_ru')
                            ->limit(1)
                            ->get();
                    @endphp

                    @foreach ($seo_ru as $item)
                        <form method="post" action="{{ route('seo.update_ru', $item->id) }}">
                            @csrf
                            @method('PATCH')
                            {{-- ?Title Tag --}}
                            <h5 class="card-header bg-gradient-light text-dark">Title Tag Ekle (RU)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ana Sayfa Title Tag
                                                (RU)</label>
                                            <input id="inputTitle" type="text" name="anasayfa_title_ru"
                                                placeholder="Ana Sayfa Title Tag Ekle (RU)"
                                                value="{{ $item->anasayfa_title_ru }}" class="form-control">
                                            @error('anasayfa_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Kurumsal Title Tag (RU)</label>
                                            <input id="inputTitle" type="text" name="kurumsal_title_ru"
                                                placeholder="Kurumsal Title Tag Ekle (RU)"
                                                value="{{ $item->kurumsal_title_ru }}" class="form-control">
                                            @error('kurumsal_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ürünler Title Tag (RU)</label>
                                            <input id="inputTitle" type="text" name="urunler_title_ru"
                                                placeholder="Ürünler Title Tag Ekle (RU)"
                                                value="{{ $item->urunler_title_ru }}" class="form-control">
                                            @error('urunler_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ürün Detay Title Tag
                                                (RU)</label>
                                            <input id="inputTitle" type="text" name="urun_detay_title_ru"
                                                placeholder="Ürün Detay Title Tag Ekle (RU)"
                                                value="{{ $item->urun_detay_title_ru }}" class="form-control">
                                            @error('urun_detay_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Bayilik Title Tag (RU)</label>
                                            <input id="inputTitle" type="text" name="bayilik_title_ru"
                                                placeholder="Bayilik Title Tag Ekle (RU)"
                                                value="{{ $item->bayilik_title_ru }}" class="form-control">
                                            @error('bayilik_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Blog Title Tag (RU)</label>
                                            <input id="inputTitle" type="text" name="blog_title_ru"
                                                placeholder="Blog Title Tag Ekle (RU)"
                                                value="{{ $item->blog_title_ru }}" class="form-control">
                                            @error('blog_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Blog Detay Title Tag
                                                (RU)</label>
                                            <input id="inputTitle" type="text" name="blog_detay_title_ru"
                                                placeholder="Blog Detay Title Tag Ekle (RU)"
                                                value="{{ $item->blog_detay_title_ru }}" class="form-control">
                                            @error('blog_detay_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">İnsan Kaynakları Title Tag
                                                (RU)
                                            </label>
                                            <input id="inputTitle" type="text" name="insan_kaynaklari_title_ru"
                                                placeholder="İnsan Kaynakları Title Tag Ekle (RU)"
                                                value="{{ $item->insan_kaynaklari_title_ru }}" class="form-control">
                                            @error('insan_kaynaklari_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">İletişim Title Tag (RU)</label>
                                            <input id="inputTitle" type="text" name="iletisim_title_ru"
                                                placeholder="İletişim Title Tag Ekle (RU)"
                                                value="{{ $item->iletisim_title_ru }}" class="form-control">
                                            @error('iletisim_title_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- ? Title Tag Sonu --}}

                            {{-- ! Description Tag --}}
                            <h5 class="card-header bg-gradient-warning text-white ">Description Tag Ekle (RU)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ana Sayfa Description Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="anasayfa_description_ru"
                                                placeholder="Ana Sayfa Description Tag Ekle (RU)"
                                                value="{{ $item->anasayfa_description_ru }}" class="form-control">
                                            @error('anasayfa_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Kurumsal Description Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="kurumsal_description_ru"
                                                placeholder="Kurumsal Description Tag Ekle (RU)"
                                                value="{{ $item->kurumsal_description_ru }}" class="form-control">
                                            @error('kurumsal_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ürünler Description Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="urunler_description_ru"
                                                placeholder="Ürünler Description Tag Ekle (RU)"
                                                value="{{ $item->urunler_description_ru }}" class="form-control">
                                            @error('urunler_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ürün Detay Description
                                                Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="urun_detay_description_ru"
                                                placeholder="Ürün Detay Description Tag Ekle (RU)"
                                                value="{{ $item->urun_detay_description_ru }}" class="form-control">
                                            @error('urun_detay_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Bayilik Description Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="bayilik_description_ru"
                                                placeholder="Bayilik Description Tag Ekle (RU)"
                                                value="{{ $item->bayilik_description_ru }}" class="form-control">
                                            @error('bayilik_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Blog Description Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="blog_description_ru"
                                                placeholder="Blog Description Tag Ekle (RU)"
                                                value="{{ $item->blog_description_ru }}" class="form-control">
                                            @error('blog_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Blog Detay Description
                                                Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="blog_detay_description_ru"
                                                placeholder="Blog Detay Description Tag Ekle (RU)"
                                                value="{{ $item->blog_detay_description_ru }}" class="form-control">
                                            @error('blog_detay_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">İnsan Kaynakları
                                                Description
                                                Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text"
                                                name="insan_kaynaklari_description_ru"
                                                placeholder="İnsan Kaynakları Description Tag Ekle (RU)"
                                                value="{{ $item->insan_kaynaklari_description_ru }}"
                                                class="form-control">
                                            @error('insan_kaynaklari_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">İletişim Description Tag
                                                (RU)</label>
                                            <input id="inputdescription" type="text" name="iletisim_description_ru"
                                                placeholder="İletişim Description Tag Ekle (RU)"
                                                value="{{ $item->iletisim_description_ru }}" class="form-control">
                                            @error('iletisim_description_ru')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- ! Description Tag Sonu --}}

                            {{-- TODO Keywords Tag --}}
                            <h5 class="card-header bg-gradient-danger text-white ">Keywords Tag Ekle (RU)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ana Sayfa Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="anasayfa_keywords_ru"
                                                placeholder="Ana Sayfa Keywords Tag Ekle (RU)"
                                                value="{{ $item->anasayfa_keywords_ru }}" class="form-control">
                                            @error('anasayfa_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Kurumsal Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="kurumsal_keywords_ru"
                                                placeholder="Kurumsal Keywords Tag Ekle (RU)"
                                                value="{{ $item->kurumsal_keywords_ru }}" class="form-control">
                                            @error('kurumsal_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ürünler Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="urunler_keywords_ru"
                                                placeholder="Ürünler Keywords Tag Ekle (RU)"
                                                value="{{ $item->urunler_keywords_ru }}" class="form-control">
                                            @error('urunler_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ürün Detay Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="urun_detay_keywords_ru"
                                                placeholder="Ürün Detay Keywords Tag Ekle (RU)"
                                                value="{{ $item->urun_detay_keywords_ru }}" class="form-control">
                                            @error('urun_detay_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Bayilik Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="bayilik_keywords_ru"
                                                placeholder="Bayilik Keywords Tag Ekle (RU)"
                                                value="{{ $item->bayilik_keywords_ru }}" class="form-control">
                                            @error('bayilik_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Blog Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="blog_keywords_ru"
                                                placeholder="Blog Keywords Tag Ekle (RU)"
                                                value="{{ $item->blog_keywords_ru }}" class="form-control">
                                            @error('blog_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Blog Detay Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="blog_detay_keywords_ru"
                                                placeholder="Blog Detay Keywords Tag Ekle (RU)"
                                                value="{{ $item->blog_detay_keywords_ru }}" class="form-control">
                                            @error('blog_detay_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">İnsan Kaynakları Keywords
                                                Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="insan_kaynaklari_keywords_ru"
                                                placeholder="İnsan Kaynakları Keywords Tag Ekle (RU)"
                                                value="{{ $item->insan_kaynaklari_keywords_ru }}" class="form-control">
                                            @error('insan_kaynaklari_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">İletişim Keywords Tag
                                                (RU)</label>
                                            <input id="inputkeywords" type="text" name="iletisim_keywords_ru"
                                                placeholder="İletişim Keywords Tag Ekle (RU)"
                                                value="{{ $item->iletisim_keywords_ru }}" class="form-control">
                                            @error('iletisim_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <button type="reset" class="btn btn-warning">Sıfırla</button>
                                            <button class="btn btn-success" type="submit">Gönder</button>
                                        </div>
                                    </div>


                                </div>
                            </div>
                            {{-- TODO Keywords Tag Sonu --}}
                        </form>
                    @endforeach
                </article>
            </article>

            <!---------------------- ARAPÇA ---------------------->
            <div class='accordion-tab tab4'></div>
            <article id='tab4-content' class='tab-content hidden'>
                <article class='tab-text'>
                    @php
                        $seo_ar = DB::table('seo_ar')
                            ->limit(1)
                            ->get();
                    @endphp

                    @foreach ($seo_ar as $item)
                    <form method="post" action="{{ route('seo.update_ar', $item->id) }}">
                            @csrf
                            @method('PATCH')
                            {{-- ?Title Tag --}}
                            <h5 class="card-header bg-gradient-light text-dark">Title Tag Ekle (AR)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ana Sayfa Title Tag
                                                (AR)</label>
                                            <input id="inputTitle" type="text" name="anasayfa_title_ar"
                                                placeholder="Ana Sayfa Title Tag Ekle (AR)"
                                                value="{{ $item->anasayfa_title_ar }}" class="form-control">
                                            @error('anasayfa_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Kurumsal Title Tag (AR)</label>
                                            <input id="inputTitle" type="text" name="kurumsal_title_ar"
                                                placeholder="Kurumsal Title Tag Ekle (AR)"
                                                value="{{ $item->kurumsal_title_ar }}" class="form-control">
                                            @error('kurumsal_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ürünler Title Tag
                                                (AR)</label>
                                            <input id="inputTitle" type="text" name="urunler_title_ar"
                                                placeholder="Ürünler Title Tag Ekle (AR)"
                                                value="{{ $item->urunler_title_ar }}" class="form-control">
                                            @error('urunler_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Ürün Detay Title Tag
                                                (AR)</label>
                                            <input id="inputTitle" type="text" name="urun_detay_title_ar"
                                                placeholder="Ürün Detay Title Tag Ekle (AR)"
                                                value="{{ $item->urun_detay_title_ar }}" class="form-control">
                                            @error('urun_detay_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Bayilik Title Tag
                                                (AR)</label>
                                            <input id="inputTitle" type="text" name="bayilik_title_ar"
                                                placeholder="Bayilik Title Tag Ekle (AR)"
                                                value="{{ $item->bayilik_title_ar }}" class="form-control">
                                            @error('bayilik_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Blog Title Tag (AR)</label>
                                            <input id="inputTitle" type="text" name="blog_title_ar"
                                                placeholder="Blog Title Tag Ekle (AR)"
                                                value="{{ $item->blog_title_ar }}" class="form-control">
                                            @error('blog_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">Blog Detay Title Tag
                                                (AR)</label>
                                            <input id="inputTitle" type="text" name="blog_detay_title_ar"
                                                placeholder="Blog Detay Title Tag Ekle (AR)"
                                                value="{{ $item->blog_detay_title_ar }}" class="form-control">
                                            @error('blog_detay_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">İnsan Kaynakları Title Tag
                                                (AR)
                                            </label>
                                            <input id="inputTitle" type="text" name="insan_kaynaklari_title_ar"
                                                placeholder="İnsan Kaynakları Title Tag Ekle (AR)"
                                                value="{{ $item->insan_kaynaklari_title_ar }}" class="form-control">
                                            @error('insan_kaynaklari_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputTitle" class="col-form-label">İletişim Title Tag
                                                (AR)</label>
                                            <input id="inputTitle" type="text" name="iletisim_title_ar"
                                                placeholder="İletişim Title Tag Ekle (AR)"
                                                value="{{ $item->iletisim_title_ar }}" class="form-control">
                                            @error('iletisim_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- ? Title Tag Sonu --}}

                            {{-- ! Description Tag --}}
                            <h5 class="card-header bg-gradient-warning text-white ">Description Tag Ekle (AR)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ana Sayfa Description
                                                Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text" name="anasayfa_description_ar"
                                                placeholder="Ana Sayfa Description Tag Ekle (AR)"
                                                value="{{ $item->anasayfa_description_ar }}" class="form-control">
                                            @error('anasayfa_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Kurumsal Description
                                                Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text" name="kurumsal_description_ar"
                                                placeholder="Kurumsal Description Tag Ekle (AR)"
                                                value="{{ $item->kurumsal_description_ar }}" class="form-control">
                                            @error('kurumsal_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ürünler Description Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text" name="urunler_description_ar"
                                                placeholder="Ürünler Description Tag Ekle (AR)"
                                                value="{{ $item->urunler_description_ar }}" class="form-control">
                                            @error('urunler_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Ürün Detay Description
                                                Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text"
                                                name="urun_detay_description_ar"
                                                placeholder="Ürün Detay Description Tag Ekle (AR)"
                                                value="{{ $item->urun_detay_description_ar }}" class="form-control">
                                            @error('urun_detay_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Bayilik Description Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text" name="bayilik_description_ar"
                                                placeholder="Bayilik Description Tag Ekle (AR)"
                                                value="{{ $item->bayilik_description_ar }}" class="form-control">
                                            @error('bayilik_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Blog Description Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text" name="blog_description_ar"
                                                placeholder="Blog Description Tag Ekle (AR)"
                                                value="{{ $item->blog_description_ar }}" class="form-control">
                                            @error('blog_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">Blog Detay Description
                                                Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text"
                                                name="blog_detay_description_ar"
                                                placeholder="Blog Detay Description Tag Ekle (AR)"
                                                value="{{ $item->blog_detay_description_ar }}" class="form-control">
                                            @error('blog_detay_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">İnsan Kaynakları
                                                Description
                                                Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text"
                                                name="insan_kaynaklari_description_ar"
                                                placeholder="İnsan Kaynakları Description Tag Ekle (AR)"
                                                value="{{ $item->insan_kaynaklari_description_ar }}"
                                                class="form-control">
                                            @error('insan_kaynaklari_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputdescription" class="col-form-label">İletişim Description
                                                Tag
                                                (AR)</label>
                                            <input id="inputdescription" type="text" name="iletisim_description_ar"
                                                placeholder="İletişim Description Tag Ekle (AR)"
                                                value="{{ $item->iletisim_description_ar }}" class="form-control">
                                            @error('iletisim_description_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- ! Description Tag Sonu --}}

                            {{-- TODO Keywords Tag --}}
                            <h5 class="card-header bg-gradient-danger text-white ">Keywords Tag Ekle (AR)</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ana Sayfa Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="anasayfa_keywords_ar"
                                                placeholder="Ana Sayfa Keywords Tag Ekle (AR)"
                                                value="{{ $item->anasayfa_keywords_ar }}" class="form-control">
                                            @error('anasayfa_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Kurumsal Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="kurumsal_keywords_ar"
                                                placeholder="Kurumsal Keywords Tag Ekle (AR)"
                                                value="{{ $item->kurumsal_keywords_ar }}" class="form-control">
                                            @error('kurumsal_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ürünler Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="urunler_keywords_ar"
                                                placeholder="Ürünler Keywords Tag Ekle (AR)"
                                                value="{{ $item->urunler_keywords_ar }}" class="form-control">
                                            @error('urunler_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Ürün Detay Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="urun_detay_keywords_ar"
                                                placeholder="Ürün Detay Keywords Tag Ekle (AR)"
                                                value="{{ $item->urun_detay_keywords_ar }}" class="form-control">
                                            @error('urun_detay_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Bayilik Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="bayilik_keywords_ar"
                                                placeholder="Bayilik Keywords Tag Ekle (AR)"
                                                value="{{ $item->bayilik_keywords_ar }}" class="form-control">
                                            @error('bayilik_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Blog Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="blog_keywords_ar"
                                                placeholder="Blog Keywords Tag Ekle (AR)"
                                                value="{{ $item->blog_keywords_ar }}" class="form-control">
                                            @error('blog_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">Blog Detay Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="blog_detay_keywords_ar"
                                                placeholder="Blog Detay Keywords Tag Ekle (AR)"
                                                value="{{ $item->blog_detay_keywords_ar }}" class="form-control">
                                            @error('blog_detay_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">İnsan Kaynakları Keywords
                                                Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text"
                                                name="insan_kaynaklari_keywords_ar"
                                                placeholder="İnsan Kaynakları Keywords Tag Ekle (AR)"
                                                value="{{ $item->insan_kaynaklari_keywords_ar }}"
                                                class="form-control">
                                            @error('insan_kaynaklari_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="inputkeywords" class="col-form-label">İletişim Keywords Tag
                                                (AR)</label>
                                            <input id="inputkeywords" type="text" name="iletisim_keywords_ar"
                                                placeholder="İletişim Keywords Tag Ekle (AR)"
                                                value="{{ $item->iletisim_keywords_ar }}" class="form-control">
                                            @error('iletisim_keywords_ar')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <button type="reset" class="btn btn-warning">Sıfırla</button>
                                            <button class="btn btn-success" type="submit">Gönder</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- TODO Keywords Tag Sonu --}}
                    </form>
                    @endforeach
                </article>
            </article>

        </article>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend/css/tab.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('backend/js/tab.js') }}"></script>
@endpush
