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

    <form method="post" action="{{route('post.update',$post->id)}}">
      @csrf 
      @method('PATCH')

      <!---------------------- TÜRKÇE ---------------------->
      <div class='accordion-tab tab1 isActive'></div>
      <article id='tab1-content' class='tab-content'>
        <article class='tab-text'> 
          <h5 class="card-header">Blog Gönderi Düzenle (TR)</h5>
          <div class="card-body">
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_tr" placeholder="Başlık giriniz (TR)"  value="{{$post->title_tr}}" class="form-control">
              @error('title_tr')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="quote" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_tr" name="quote_tr">{{$post->quote_tr}}</textarea>
              @error('quote_tr')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="summary" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_tr" name="summary_tr">{{$post->summary_tr}}</textarea>
              @error('summary_tr')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="description" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description_tr" name="description_tr">{{$post->description_tr}}</textarea>
              @error('description')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="post_cat_id">Kategori<span class="text-danger">*</span></label>
              <select name="post_cat_id" class="form-control">
                  <option value="">--Bir kategori seçiniz--</option>
                  @foreach($categories as $key=>$data)
                      <option value='{{$data->id}}' {{(($data->id==$post->post_cat_id)? 'selected' : '')}}>{{$data->title_tr}}</option>
                  @endforeach
              </select>
            </div>

            {{-- {{$post->tags}} --}}
            @php 
              $post_tags=explode(',',$post->tags);
            @endphp

            <div class="form-group">
              <label for="tags">Etiket</label>
              <select name="tags[]" multiple  data-live-search="true" class="form-control selectpicker">
                  <option value="">--Etiketleri Seçiniz--</option>
                  @foreach($tags as $key=>$data)
                    <option value="{{$data->title_tr}}"  {{(( in_array( "$data->title_tr",$post_tags ) ) ? 'selected' : '')}}>{{$data->title_tr}}</option>
                    <option value="{{$data->title_en}}"  {{(( in_array( "$data->title_en",$post_tags ) ) ? 'selected' : '')}}>{{$data->title_en}}</option>
                    <option value="{{$data->title_ru}}"  {{(( in_array( "$data->title_ru",$post_tags ) ) ? 'selected' : '')}}>{{$data->title_ru}}</option>
                    <option value="{{$data->title_ar}}"  {{(( in_array( "$data->title_ar",$post_tags ) ) ? 'selected' : '')}}>{{$data->title_ar}}</option>
                  @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="added_by">Yazan</label>
              <select name="added_by" class="form-control">
                  <option value="">--Yazanı seçiniz--</option>
                  @foreach($users as $key=>$data)
                    <option value='{{$data->id}}' {{(($post->added_by==$data->id)? 'selected' : '')}}>{{$data->name}}</option>
                  @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="inputPhoto" class="col-form-label">Ana Sayfa Görseli<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail" class="form-control" type="text" name="photo" value="{{$post->photo}}">
              </div>
              
              <div id="holder" style="margin-top:15px;max-height:100px;"></div>

              @error('photo')
              <span class="text-danger">{{$message}}</span>
              @enderror

            </div>

            <div class="form-group">
              <label for="inputPhoto2" class="col-form-label">Blog Sayfa Görseli <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm2" data-input="thumbnail2" data-preview="holder2" class="btn btn-primary">
                  <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail2" class="form-control" type="text" name="photo2" value="{{$post->photo2}}">
              </div>
              <div id="holder2" style="margin-top:15px;max-height:100px;"></div>
              @error('photo2')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            
            <div class="form-group">
              <label for="status" class="col-form-label">Durum <span class="text-danger">*</span></label>
              <select name="status" class="form-control">
                <option value="active" {{(($post->status=='active')? 'selected' : '')}}>Aktif</option>
                <option value="inactive" {{(($post->status=='inactive')? 'selected' : '')}}>Pasif</option>
              </select>
              @error('status')
              <span class="text-danger">{{$message}}</span>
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
          <h5 class="card-header">Blog Post Edit</h5>
          <div class="card-body">

            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_en" placeholder="Başlık giriniz"  value="{{$post->title_en}}" class="form-control">
              @error('title_en')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="quote" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_en" name="quote_en">{{$post->quote_en}}</textarea>
              @error('quote_en')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="summary" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_en" name="summary_en">{{$post->summary_en}}</textarea>
              @error('summary_en')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="description" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description_en" name="description_en">{{$post->description_en}}</textarea>
              @error('description_en')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

          </div>
        </article>
      </article>

      <!---------------------- RUSÇA ----------------------> 
      <div class='accordion-tab tab3'></div>
      <article id='tab3-content' class='tab-content hidden'>
        <article class='tab-text'>
          <h5 class="card-header">Добавить категорию Октябрям</h5>
          <div class="card-body">

            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Title Ru <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ru" placeholder="Başlık giriniz"  value="{{$post->title_ru}}" class="form-control">
              @error('title_ru')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="quote" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_ru" name="quote_ru">{{$post->quote_ru}}</textarea>
              @error('quote_ru')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="summary" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_ru" name="summary_ru">{{$post->summary_ru}}</textarea>
              @error('summary_ru')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
               <label for="description" class="col-form-label">Açıklama</label>
               <textarea class="form-control" id="description_ru" name="description_ru">{{$post->description_ru}}</textarea>
               @error('description_ru')
               <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
          </div>  
        </article>
      </article>

      <!---------------------- ARAPÇA ----------------------> 
      <div class='accordion-tab tab4'></div>
      <article id='tab4-content' class='tab-content hidden'>
        <article class='tab-text'>
          <h5 class="card-header">أضف فئة أكتوبر</h5>
          <div class="card-body"> 
            
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Title Ar <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ar" placeholder="Başlık giriniz"  value="{{$post->title_ar}}" class="form-control">
              @error('title_ar')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="quote" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_ar" name="quote_ar">{{$post->quote_ar}}</textarea>
              @error('quote_ar')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="summary" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_ar" name="summary_ar">{{$post->summary_ar}}</textarea>
              @error('summary_ar')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="description" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description_ar" name="description_ar">{{$post->description_ar}}</textarea>
              @error('description_ar')
              <span class="text-danger">{{$message}}</span>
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
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
<link rel="stylesheet" href="{{asset('backend/css/tab.css')}}">

@endpush
@push('scripts')
<script src="{{asset('backend/js/tab.js')}}"></script>
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<script>
    $('#lfm').filemanager('image');
    $('#lfm2').filemanager('image');

    $(document).ready(function() {
    $('#summary').summernote({
      placeholder: "Blog sayfası kısa açıklama yazınız.....",
        tabsize: 2,
        height: 150
    });
    });

    $(document).ready(function() {
      $('#quote').summernote({
        placeholder: "Ana sayfa kısa açıklama yazınız.....",
          tabsize: 2,
          height: 100
      });
    });
    $(document).ready(function() {
      $('#description').summernote({
        placeholder: "Açıklama yazınız.....",
          tabsize: 2,
          height: 150
      });
    });
</script>
@endpush