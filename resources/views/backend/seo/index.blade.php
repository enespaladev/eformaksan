@extends('backend.layouts.master')

@section('main-content')
    <div class="card shadow mb-4">
        <div class="row">
            <div class="col-md-12">
                @include('backend.layouts.notification')
            </div>
        </div>
        
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary float-left">Seo Ayarları</h6>
            <a href="{{ route('seo.create') }}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip"
                data-placement="bottom" title="Add User"><i class="fas fa-plus"></i>Seo Ayarı Ekle</a>
        </div>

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

            <div class='accordion-tab tab1 isActive'></div>
            <article id='tab1-content' class='tab-content'>
                <article>
                    <div class="card-body">
                        <div class="card-header py-3"><h5>Title Tag (TR)</h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Title Tag(TR)</th>
                                            <th>Kurumsal Title Tag(TR)</th>
                                            <th>Ürünler Title Tag(TR)</th>
                                            <th>Ürün Detay Title Tag(TR)</th>
                                            <th>Bayilik Title Tag(TR)</th>
                                            <th>Blog Title Tag(TR)</th>
                                            <th>Blog Detay Title Tag(TR)</th>
                                            <th>İnsan Kaynakları Title Tag(TR)</th>
                                            <th>İletişim Title Tag(TR)</th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($seo as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_title }}</td>
                                                <td>{{ $data->kurumsal_title }}</td>
                                                <td>{{ $data->urunler_title }}</td>
                                                <td>{{ $data->urun_detay_title }}</td>
                                                <td>{{ $data->bayilik_title }}</td>
                                                <td>{{ $data->blog_title }}</td>
                                                <td>{{ $data->blog_detay_title }}</td>
                                                <td>{{ $data->insan_kaynaklari_title }}</td>
                                                <td>{{ $data->iletisim_title }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3"><h5>Description Tag(TR)</h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Description Tag(TR)</th>
                                            <th>Kurumsal Description Tag(TR)</th>
                                            <th>Ürünler Description Tag(TR)</th>
                                            <th>Ürün Detay Description Tag(TR)</th>
                                            <th>Bayilik Description Tag(TR)</th>
                                            <th>Blog Description Tag(TR)</th>
                                            <th>Blog Detay Description Tag(TR)</th>
                                            <th>İnsan Kaynakları Description Tag(TR)</th>
                                            <th>İletişim Description Tag(TR)</th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($seo as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_description }}</td>
                                                <td>{{ $data->kurumsal_description }}</td>
                                                <td>{{ $data->urunler_description }}</td>
                                                <td>{{ $data->urun_detay_description }}</td>
                                                <td>{{ $data->bayilik_description }}</td>
                                                <td>{{ $data->blog_description }}</td>
                                                <td>{{ $data->blog_detay_description }}</td>
                                                <td>{{ $data->insan_kaynaklari_description }}</td>
                                                <td>{{ $data->iletisim_description }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3 bg-gradient"><h5 class="text-dark">Keywords Tag(TR)</h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Keywords Tag(TR)</th>
                                            <th>Kurumsal Keywords Tag(TR)</th>
                                            <th>Ürünler Keywords Tag(TR)</th>
                                            <th>Ürün Detay Keywords Tag(TR)</th>
                                            <th>Bayilik Keywords Tag(TR)</th>
                                            <th>Blog Keywords Tag(TR)</th>
                                            <th>Blog Detay Keywords Tag(TR)</th>
                                            <th>İnsan Kaynakları Keywords Tag(TR)</th>
                                            <th>İletişim Keywords Tag(TR)</th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($seo as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_keywords }}</td>
                                                <td>{{ $data->kurumsal_keywords }}</td>
                                                <td>{{ $data->urunler_keywords }}</td>
                                                <td>{{ $data->urun_detay_keywords }}</td>
                                                <td>{{ $data->bayilik_keywords }}</td>
                                                <td>{{ $data->blog_keywords }}</td>
                                                <td>{{ $data->blog_detay_keywords }}</td>
                                                <td>{{ $data->insan_kaynaklari_keywords }}</td>
                                                <td>{{ $data->iletisim_keywords }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
                    </div>
                </article>
            </article>
            
            <div class='accordion-tab tab2'></div>
            <article id='tab2-content' class='tab-content hidden'>
                <article>
                    <div class="card-body">
                        <div class="card-header py-3"><h5>Title Tag(EN)</h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Title Tag(EN)</th>
                                            <th>Kurumsal Title Tag(EN)</th>
                                            <th>Ürünler Title Tag(EN)</th>
                                            <th>Ürün Detay Title Tag(EN)</th>
                                            <th>Bayilik Title Tag(EN)</th>
                                            <th>Blog Title Tag(EN)</th>
                                            <th>Blog Detay Title Tag(EN)</th>
                                            <th>İnsan Kaynakları Title Tag(EN)</th>
                                            <th>İletişim Title Tag(EN)</th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_en = DB::table('seo_en')->limit(1)->get();
                                        @endphp
                                        
                                        @foreach ($seo_en as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_title_en }}</td>
                                                <td>{{ $data->kurumsal_title_en }}</td>
                                                <td>{{ $data->urunler_title_en }}</td>
                                                <td>{{ $data->urun_detay_title_en }}</td>
                                                <td>{{ $data->bayilik_title_en }}</td>
                                                <td>{{ $data->blog_title_en }}</td>
                                                <td>{{ $data->blog_detay_title_en }}</td>
                                                <td>{{ $data->insan_kaynaklari_title_en }}</td>
                                                <td>{{ $data->iletisim_title_en }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3"><h5>Description Tag(EN)</h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Description Tag(EN) </th>
                                            <th>Kurumsal Description Tag(EN) </th>
                                            <th>Ürünler Description Tag(EN) </th>
                                            <th>Ürün Detay Description Tag(EN) </th>
                                            <th>Bayilik Description Tag(EN) </th>
                                            <th>Blog Description Tag(EN) </th>
                                            <th>Blog Detay Description Tag(EN) </th>
                                            <th>İnsan Kaynakları Description Tag(EN) </th>
                                            <th>İletişim Description Tag(EN) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_en = DB::table('seo_en')->limit(1)->get();
                                        @endphp

                                        @foreach ($seo_en as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_description_en }}</td>
                                                <td>{{ $data->kurumsal_description_en }}</td>
                                                <td>{{ $data->urunler_description_en }}</td>
                                                <td>{{ $data->urun_detay_description_en }}</td>
                                                <td>{{ $data->bayilik_description_en }}</td>
                                                <td>{{ $data->blog_description_en }}</td>
                                                <td>{{ $data->blog_detay_description_en }}</td>
                                                <td>{{ $data->insan_kaynaklari_description_en }}</td>
                                                <td>{{ $data->iletisim_description_en }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3 bg-gradient"><h5 class="text-dark">Keywords Tag(EN) </h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Keywords Tag(EN) </th>
                                            <th>Kurumsal Keywords Tag(EN) </th>
                                            <th>Ürünler Keywords Tag(EN) </th>
                                            <th>Ürün Detay Keywords Tag(EN) </th>
                                            <th>Bayilik Keywords Tag(EN) </th>
                                            <th>Blog Keywords Tag(EN) </th>
                                            <th>Blog Detay Keywords Tag(EN) </th>
                                            <th>İnsan Kaynakları Keywords Tag(EN) </th>
                                            <th>İletişim Keywords Tag(EN) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_en = DB::table('seo_en')->limit(1)->get();
                                        @endphp

                                        @foreach ($seo_en as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_keywords_en }}</td>
                                                <td>{{ $data->kurumsal_keywords_en }}</td>
                                                <td>{{ $data->urunler_keywords_en }}</td>
                                                <td>{{ $data->urun_detay_keywords_en }}</td>
                                                <td>{{ $data->bayilik_keywords_en }}</td>
                                                <td>{{ $data->blog_keywords_en }}</td>
                                                <td>{{ $data->blog_detay_keywords_en }}</td>
                                                <td>{{ $data->insan_kaynaklari_keywords_en }}</td>
                                                <td>{{ $data->iletisim_keywords_en }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
                    </div>
                </article>
            </article>
            
            <div class='accordion-tab tab3'></div>
            <article id='tab3-content' class='tab-content hidden'>
                <article>
                    <div class="card-body">
                        <div class="card-header py-3"><h5>Title Tag(RU) </h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Title Tag(RU) </th>
                                            <th>Kurumsal Title Tag(RU) </th>
                                            <th>Ürünler Title Tag(RU) </th>
                                            <th>Ürün Detay Title Tag(RU) </th>
                                            <th>Bayilik Title Tag(RU) </th>
                                            <th>Blog Title Tag(RU) </th>
                                            <th>Blog Detay Title Tag(RU) </th>
                                            <th>İnsan Kaynakları Title Tag(RU) </th>
                                            <th>İletişim Title Tag(RU) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_ru = DB::table('seo_ru')->limit(1)->get();
                                        @endphp

                                        @foreach ($seo_ru as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_title_ru }}</td>
                                                <td>{{ $data->kurumsal_title_ru }}</td>
                                                <td>{{ $data->urunler_title_ru }}</td>
                                                <td>{{ $data->urun_detay_title_ru }}</td>
                                                <td>{{ $data->bayilik_title_ru }}</td>
                                                <td>{{ $data->blog_title_ru }}</td>
                                                <td>{{ $data->blog_detay_title_ru }}</td>
                                                <td>{{ $data->insan_kaynaklari_title_ru }}</td>
                                                <td>{{ $data->iletisim_title_ru }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3"><h5>Description Tag(RU) </h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Description Tag(RU) </th>
                                            <th>Kurumsal Description Tag(RU) </th>
                                            <th>Ürünler Description Tag(RU) </th>
                                            <th>Ürün Detay Description Tag(RU) </th>
                                            <th>Bayilik Description Tag(RU) </th>
                                            <th>Blog Description Tag(RU) </th>
                                            <th>Blog Detay Description Tag(RU) </th>
                                            <th>İnsan Kaynakları Description Tag(RU) </th>
                                            <th>İletişim Description Tag(RU) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_ru = DB::table('seo_ru')->limit(1)->get();
                                        @endphp

                                        @foreach ($seo_ru as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_description_ru }}</td>
                                                <td>{{ $data->kurumsal_description_ru }}</td>
                                                <td>{{ $data->urunler_description_ru }}</td>
                                                <td>{{ $data->urun_detay_description_ru }}</td>
                                                <td>{{ $data->bayilik_description_ru }}</td>
                                                <td>{{ $data->blog_description_ru }}</td>
                                                <td>{{ $data->blog_detay_description_ru }}</td>
                                                <td>{{ $data->insan_kaynaklari_description_ru }}</td>
                                                <td>{{ $data->iletisim_description_ru }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3 bg-gradient"><h5 class="text-dark">Keywords Tag(RU) </h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Keywords Tag(RU) </th>
                                            <th>Kurumsal Keywords Tag(RU) </th>
                                            <th>Ürünler Keywords Tag(RU) </th>
                                            <th>Ürün Detay Keywords Tag(RU) </th>
                                            <th>Bayilik Keywords Tag(RU) </th>
                                            <th>Blog Keywords Tag(RU) </th>
                                            <th>Blog Detay Keywords Tag(RU) </th>
                                            <th>İnsan Kaynakları Keywords Tag(RU) </th>
                                            <th>İletişim Keywords Tag(RU) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_ru = DB::table('seo_ru')->limit(1)->get();
                                        @endphp

                                        @foreach ($seo_ru as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_keywords_ru }}</td>
                                                <td>{{ $data->kurumsal_keywords_ru }}</td>
                                                <td>{{ $data->urunler_keywords_ru }}</td>
                                                <td>{{ $data->urun_detay_keywords_ru }}</td>
                                                <td>{{ $data->bayilik_keywords_ru }}</td>
                                                <td>{{ $data->blog_keywords_ru }}</td>
                                                <td>{{ $data->blog_detay_keywords_ru }}</td>
                                                <td>{{ $data->insan_kaynaklari_keywords_ru }}</td>
                                                <td>{{ $data->iletisim_keywords_ru }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
                    </div>
                </article>
            </article>

            <div class='accordion-tab tab4'></div>
            <article id='tab4-content' class='tab-content hidden'>
                <article>
                    <div class="card-body">
                        <div class="card-header py-3"><h5>Title Tag(AR) </h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Title Tag(AR) </th>
                                            <th>Kurumsal Title Tag(AR) </th>
                                            <th>Ürünler Title Tag(AR) </th>
                                            <th>Ürün Detay Title Tag(AR) </th>
                                            <th>Bayilik Title Tag(AR) </th>
                                            <th>Blog Title Tag(AR) </th>
                                            <th>Blog Detay Title Tag(AR) </th>
                                            <th>İnsan Kaynakları Title Tag(AR) </th>
                                            <th>İletişim Title Tag(AR) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_ar = DB::table('seo_ar')->limit(1)->get();
                                        @endphp

                                        @foreach ($seo_ar as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_title_ar }}</td>
                                                <td>{{ $data->kurumsal_title_ar }}</td>
                                                <td>{{ $data->urunler_title_ar }}</td>
                                                <td>{{ $data->urun_detay_title_ar }}</td>
                                                <td>{{ $data->bayilik_title_ar }}</td>
                                                <td>{{ $data->blog_title_ar }}</td>
                                                <td>{{ $data->blog_detay_title_ar }}</td>
                                                <td>{{ $data->insan_kaynaklari_title_ar }}</td>
                                                <td>{{ $data->iletisim_title_ar }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3"><h5>Description Tag(AR) </h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Description Tag(AR) </th>
                                            <th>Kurumsal Description Tag(AR) </th>
                                            <th>Ürünler Description Tag(AR) </th>
                                            <th>Ürün Detay Description Tag(AR) </th>
                                            <th>Bayilik Description Tag(AR) </th>
                                            <th>Blog Description Tag(AR) </th>
                                            <th>Blog Detay Description Tag(AR) </th>
                                            <th>İnsan Kaynakları Description Tag(AR) </th>
                                            <th>İletişim Description Tag(AR) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_ar = DB::table('seo_ar')->limit(1)->get();
                                        @endphp

                                        @foreach ($seo_ar as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_description_ar }}</td>
                                                <td>{{ $data->kurumsal_description_ar }}</td>
                                                <td>{{ $data->urunler_description_ar }}</td>
                                                <td>{{ $data->urun_detay_description_ar }}</td>
                                                <td>{{ $data->bayilik_description_ar }}</td>
                                                <td>{{ $data->blog_description_ar }}</td>
                                                <td>{{ $data->blog_detay_description_ar }}</td>
                                                <td>{{ $data->insan_kaynaklari_description_ar }}</td>
                                                <td>{{ $data->iletisim_description_ar }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
            
                        <div class="card-header py-3 bg-gradient"><h5 class="text-dark">Keywords Tag(AR) </h5></div>
                        <div class="table-responsive">
                            @if (count($seo) > 0)
                                <table class="table table-bordered" id="post-category-dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sıra.No</th>
                                            <th>Ana Sayfa Keywords Tag(AR) </th>
                                            <th>Kurumsal Keywords Tag(AR) </th>
                                            <th>Ürünler Keywords Tag(AR) </th>
                                            <th>Ürün Detay Keywords Tag(AR) </th>
                                            <th>Bayilik Keywords Tag(AR) </th>
                                            <th>Blog Keywords Tag(AR) </th>
                                            <th>Blog Detay Keywords Tag(AR) </th>
                                            <th>İnsan Kaynakları Keywords Tag(AR) </th>
                                            <th>İletişim Keywords Tag(AR) </th>
                                            <th>Eylem</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $seo_ar = DB::table('seo_ar')->limit(1)->get();
                                        @endphp
                                        @foreach ($seo_ar as $data)
                                            <tr>
                                                <td>{{ $data->id }}</td>
                                                <td>{{ $data->anasayfa_keywords_ar }}</td>
                                                <td>{{ $data->kurumsal_keywords_ar }}</td>
                                                <td>{{ $data->urunler_keywords_ar }}</td>
                                                <td>{{ $data->urun_detay_keywords_ar }}</td>
                                                <td>{{ $data->bayilik_keywords_ar }}</td>
                                                <td>{{ $data->blog_keywords_ar }}</td>
                                                <td>{{ $data->blog_detay_keywords_ar }}</td>
                                                <td>{{ $data->insan_kaynaklari_keywords_ar }}</td>
                                                <td>{{ $data->iletisim_keywords_ar }}</td>
                                           
                                                <td>
                                                    <a href="{{ route('seo.edit', $data->id) }}"
                                                        class="btn btn-primary btn-sm float-left mr-1"
                                                        style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                        title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                                                    <form method="POST" action="{{ route('seo.destroy', [$data->id]) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger btn-sm dltBtn" data-id={{ $data->id }}
                                                            style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip"
                                                            data-placement="bottom" title="Delete"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <span style="float:right">{{ $seo->links() }}</span>
                            @else
                                <h6 class="text-center">Hiçbir seo ayarı bulunamadı!!!</h6>
                            @endif
                        </div>
                    </div>
                </article>
            </article>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{asset('backend/css/tab.css')}}">
@endpush

@push('scripts')
    <script src="{{asset('backend/js/tab.js')}}"></script>
@endpush