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

    <form method="post" action="{{route('category.store')}}">
      {{csrf_field()}}

      <!---------------------- TÜRKÇE ---------------------->
      <div class='accordion-tab tab1 isActive'></div>
      <article id='tab1-content' class='tab-content'>
        <article class='tab-text'> 
          <h5 class="card-header">Kategori Ekle</h5>
          <div class="card-body"> 
            
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_tr" placeholder="Kategori başlığı giriniz"  value="{{old('title_tr')}}" class="form-control">
              @error('title_tr')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            
             <div class="form-group">
              <label for="description" class="col-form-label">Açıklama(TR)</label>
              <textarea class="form-control" id="summary_tr" name="summary_tr">{{ old('summary_tr') }}</textarea>
              @error('summary_tr')
                  <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>

            <!--
            <div class="form-group">
              <label for="is_parent">Alt Kategori Mi ?</label><br>
              <input type="checkbox" name='is_parent' id='is_parent' value='0'> Evet                        
            </div>
            {{-- {{$parent_cats}} --}}

            <div class="form-group d-none" id='parent_cat_div'>
              <label for="parent_id">Üst Kategorisi</label>
              <select name="parent_id" class="form-control">
                <option value="">--Kategori Seçiniz--</option>
                @foreach($parent_cats as $key=>$parent_cat)
                  <option value='{{$parent_cat->id}}'>{{$parent_cat->title_tr}}</option>
                @endforeach
              </select>
            </div>
            -->
            
            <div class="form-group">
              <label for="inputPhoto" class="col-form-label">Fotoğraflar<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i>Seç
                  </a>
                </span>
                <input id="thumbnail" class="form-control" type="text" name="photo" value="{{old('photo')}}">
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
              <button type="reset" class="btn btn-warning">Sıfırla</button>
              <button class="btn btn-success" type="submit">Gönder</button>
            </div>
          </div>
        </article>
      </article>

      <!---------------------- İNGİLİZCE ---------------------->
      <div class='accordion-tab tab2'></div>
      <article id='tab2-content' class='tab-content hidden'>
        <article class='tab-text'>      
          <h5 class="card-header">Kategori Ekle (EN)</h5>
          <div class="card-body"> 
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık (EN) <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_en" placeholder="Başlık Giriniz (EN)"  value="{{old('title_en')}}" class="form-control">
              @error('title_en')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            <div class="form-group">
              <label for="description" class="col-form-label">Açıklama(EN)</label>
              <textarea class="form-control" id="summary_en" name="summary_en">{{ old('summary_en') }}</textarea>
              @error('summary_en')
                  <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
            
            <div class="form-group">
              <label for="photo_en" class="col-form-label">Fotoğraflar(EN)<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm_en" data-input="thumbnail_en" data-preview="holder" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i>Seç
                  </a>
                </span>
                <input id="thumbnail_en" class="form-control" type="text" name="photo_en" value="{{old('photo_en')}}">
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
          <h5 class="card-header">Kategori Ekle (RU)</h5>
          <div class="card-body"> 
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık (RU) <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ru" placeholder="Başlık Giriniz (RU)"  value="{{old('title_ru')}}" class="form-control">
              @error('title_ru')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            <div class="form-group">
              <label for="description" class="col-form-label">Açıklama(RU)</label>
              <textarea class="form-control" id="summary_ru" name="summary_ru">{{ old('summary_ru') }}</textarea>
              @error('summary_ru')
                  <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
            <div class="form-group">
              <label for="photo_ru" class="col-form-label">Fotoğraflar(RU)<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm_ru" data-input="thumbnail_ru" data-preview="holder" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i>Seç
                  </a>
                </span>
                <input id="thumbnail_ru" class="form-control" type="text" name="photo_ru" value="{{old('photo_ru')}}">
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
          <h5 class="card-header">Kategori Ekle (AR)</h5>
          <div class="card-body"> 
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık (AR) <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ar" placeholder="Başlık Giriniz (AR)"  value="{{old('title_ar')}}" class="form-control">
              @error('title_ar')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
            <div class="form-group">
              <label for="description" class="col-form-label">Açıklama(AR)</label>
              <textarea class="form-control" id="summary_ar" name="summary_ar">{{ old('summary_ar') }}</textarea>
              @error('summary_ar')
                  <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
            <div class="form-group">
              <label for="photo_ar" class="col-form-label">Fotoğraflar(AR)<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm_ar" data-input="thumbnail_ar" data-preview="holder" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i>Seç
                  </a>
                </span>
                <input id="thumbnail_ar" class="form-control" type="text" name="photo_ar" value="{{old('photo_ar')}}">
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