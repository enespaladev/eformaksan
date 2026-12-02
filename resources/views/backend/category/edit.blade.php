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

    <form method="post" action="{{route('category.update',$category->id)}}">
      @csrf 
      @method('PATCH')

      <!---------------------- TÜRKÇE ---------------------->
      <div class='accordion-tab tab1 isActive'></div>
      <article id='tab1-content' class='tab-content'>
        <article class='tab-text'> 
          <h5 class="card-header">Kategori Düzenle</h5>
          <div class="card-body">
      
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_tr" placeholder="Enter title"  value="{{$category->title_tr}}" class="form-control">
              @error('title')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            
            <div class="form-group">
                <label for="description" class="col-form-label">Açıklama(TR)</label>
                <textarea class="form-control" id="summary_tr" name="summary_tr">{{ $category->summary_tr }}</textarea>
                @error('summary_tr')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_tr" name="seo_title_tr" class="col-form-label">Seo Title TR</label>
                        <input id="seo_title_tr" name="seo_title_tr" value="{{$category->seo_title_tr}}" class="form-control" type="text" >
                    </div>        
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_tr" name="seo_keywords_tr" class="col-form-label">Seo Keywords TR</label>
                        <input id="seo_title_tr" name="seo_keywords_tr" value="{{$category->seo_keywords_tr}}" class="form-control" type="text" >
                    </div>        
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="seo_desc_tr" class="col-form-label">Seo Açıklama(TR)</label>
                        <textarea class="form-control" id="seo_desc_tr" name="seo_desc_tr">{{ $category->seo_desc_tr }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="inputPhoto" class="col-form-label">Fotoğraflar<span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                        <i class="fa fa-picture-o"></i>Seç
                        </a>
                    </span>
                    <input id="thumbnail" class="form-control" type="text" name="photo" value="{{$category->photo}}">
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                @error('photo')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>

            <div class="form-group">
              <label for="status" class="col-form-label">Durum<span class="text-danger">*</span></label>
              <select name="status" class="form-control">
                  <option value="active">Aktif</option>
                  <option value="inactive">Pasif</option>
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
      <article id='tab2-content' class='tab-content hidden'>
        <article class='tab-text'>      
          <h5 class="card-header">Kategori Düzenle (EN)</h5>
          <div class="card-body"> 
            
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık (EN) <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_en" placeholder="Başlık giriniz (EN)"  value="{{$category->title_en}}" class="form-control">
              @error('title_en')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            
            <div class="form-group">
                <label for="description" class="col-form-label">Açıklama(EN)</label>
                <textarea class="form-control" id="summary_en" name="summary_en">{{ $category->summary_en }}</textarea>
                @error('summary_en')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_en" name="seo_title_en" class="col-form-label">Seo Title EN</label>
                        <input id="seo_title_en" name="seo_title_en" value="{{$category->seo_title_en}}" class="form-control" type="text" >
                    </div>        
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_en" name="seo_keywords_en" class="col-form-label">Seo Keywords EN</label>
                        <input id="seo_title_en" name="seo_keywords_en" value="{{$category->seo_keywords_en}}" class="form-control" type="text" >
                    </div>        
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="seo_desc_en" class="col-form-label">Seo Açıklama(EN)</label>
                        <textarea class="form-control" id="seo_desc_en" name="seo_desc_en">{{ $category->seo_desc_en }}</textarea>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="photo_en" class="col-form-label">Fotoğraflar(EN)<span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm_en" data-input="thumbnail_en" data-preview="holder" class="btn btn-primary">
                        <i class="fa fa-picture-o"></i>Seç
                        </a>
                    </span>
                    <input id="thumbnail_en" class="form-control" type="text" name="photo_en" value="{{$category->photo_en}}">
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                @error('photo_en')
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
          <h5 class="card-header">Kategori Düzenle (RU)</h5>
          <div class="card-body"> 
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık (RU) <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ru" placeholder="Başlık Giriniz (RU)"  value="{{$category->title_ru}}" class="form-control">
              @error('title_ru')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            
            <div class="form-group">
                <label for="description" class="col-form-label">Açıklama(RU)</label>
                <textarea class="form-control" id="summary_ru" name="summary_ru">{{ $category->summary_ru }}</textarea>
                @error('summary_ru')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_ru" name="seo_title_ru" class="col-form-label">Seo Title RU</label>
                        <input id="seo_title_ru" name="seo_title_ru" value="{{$category->seo_title_ru}}" class="form-control" type="text" >
                    </div>        
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_ru" name="seo_keywords_ru" class="col-form-label">Seo Keywords RU</label>
                        <input id="seo_title_ru" name="seo_keywords_ru" value="{{$category->seo_keywords_ru}}" class="form-control" type="text" >
                    </div>        
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="seo_desc_ru" class="col-form-label">Seo Açıklama(RU)</label>
                        <textarea class="form-control" id="seo_desc_ru" name="seo_desc_ru">{{ $category->seo_desc_ru }}</textarea>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="photo_ru" class="col-form-label">Fotoğraflar(RU)<span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm_ru" data-input="thumbnail_ru" data-preview="holder" class="btn btn-primary">
                        <i class="fa fa-picture-o"></i>Seç
                        </a>
                    </span>
                    <input id="thumbnail_ru" class="form-control" type="text" name="photo_ru" value="{{$category->photo_ru}}">
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                @error('photo_ru')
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
          <h5 class="card-header">Kategori Düzenle (AR)</h5>
          <div class="card-body"> 
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık (AR) <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ar" placeholder="Başlık Giriniz (AR)"  value="{{$category->title_ar}}" class="form-control">
              @error('title_ar')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            
            <div class="form-group">
                <label for="description" class="col-form-label">Açıklama(AR)</label>
                <textarea class="form-control" id="summary_ar" name="summary_ar">{{ $category->summary_ar }}</textarea>
                @error('summary_ar')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_ar" name="seo_title_ar" class="col-form-label">Seo Title AR</label>
                        <input id="seo_title_ar" name="seo_title_ar" value="{{$category->seo_title_ar}}" class="form-control" type="text" >
                    </div>        
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="seo_title_ar" name="seo_keywords_ar" class="col-form-label">Seo Keywords AR</label>
                        <input id="seo_title_ar" name="seo_keywords_ar" value="{{$category->seo_keywords_ar}}" class="form-control" type="text" >
                    </div>        
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="seo_desc_ar" class="col-form-label">Seo Açıklama(AR)</label>
                        <textarea class="form-control" id="seo_desc_ar" name="seo_desc_ar">{{ $category->seo_desc_ar }}</textarea>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="photo_ar" class="col-form-label">Fotoğraflar(AR)<span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm_ar" data-input="thumbnail_ar" data-preview="holder" class="btn btn-primary">
                        <i class="fa fa-picture-o"></i>Seç
                        </a>
                    </span>
                    <input id="thumbnail_ar" class="form-control" type="text" name="photo_ar" value="{{$category->photo_ar}}">
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                @error('photo_ar')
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
<link rel="stylesheet" href="{{asset('backend/css/tab.css')}}">
@endpush
@push('scripts')
<script src="{{asset('backend/js/tab.js')}}"></script>
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script>
   $('#lfm').filemanager('image');
   $('#lfm_en').filemanager('image');
   $('#lfm_ru').filemanager('image');
   $('#lfm_ar').filemanager('image');
   
  $('#is_parent').change(function(){
    var is_checked=$('#is_parent').prop('checked');
    // alert(is_checked);
    if(is_checked){
      $('#parent_cat_div').removeClass('d-none');
    }
    else{
      $('#parent_cat_div').addClass('d-none');
      $('#parent_cat_div').val('');
    }
  })
</script> 
@endpush