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

    <form method="post" action="{{route('banner.update',$banner->id)}}">
      @csrf 
      @method('PATCH')

      <!---------------------- TÜRKÇE ---------------------->
      <div class='accordion-tab tab1 isActive'></div>
      <article id='tab1-content' class='tab-content'>
        <article class='tab-text'>
          <h5 class="card-header">Slider Düzenle</h5>
          <div class="card-body">
    
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık<span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title" value="{{$banner->title}}" class="form-control">
              @error('title')
                <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="inputDesc" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description" name="description">{{$banner->description}}</textarea>
              @error('description')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="inputPhoto" class="col-form-label">Resim<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail" class="form-control" type="text" name="photo" value="{{$banner->photo}}">
              </div>
              <div id="holder" style="margin-top:15px;max-height:100px;"></div>
              @error('photo')
                <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="status" class="col-form-label">Durum<span class="text-danger">*</span></label>
              <select name="status" class="form-control">
                <option value="active" {{(($banner->status=='active') ? 'selected' : '')}}>Aktif</option>
                <option value="inactive" {{(($banner->status=='inactive') ? 'selected' : '')}}>Pasif</option>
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
          <h5 class="card-header">Slider Düzenle(EN)</h5>
          <div class="card-body">
            <div class="form-group">
              <label for="title_en" class="col-form-label">Başlık(EN)<span class="text-danger">*</span></label>
              <input id="title_en" type="text" name="title_en" value="{{$banner->title_en}}" class="form-control">
              @error('title_en')
                <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="description_en" class="col-form-label">Açıklama(EN)</label>
              <textarea class="form-control" id="description_en" name="description_en">{{$banner->description_en}}</textarea>
              @error('description_en')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="photo_en" class="col-form-label">Resim(EN)<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm_en" data-input="thumbnail_en" data-preview="holder_en" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail_en" class="form-control" type="text" name="photo_en" value="{{$banner->photo_en}}">
              </div>
              <div id="holder_en" style="margin-top:15px;max-height:100px;"></div>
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
          <h5 class="card-header">Slider Düzenle(RU)</h5>
          <div class="card-body">
            <div class="form-group">
              <label for="title_ru" class="col-form-label">Başlık(RU)<span class="text-danger">*</span></label>
              <input id="title_ru" type="text" name="title_ru" value="{{$banner->title_ru}}" class="form-control">
              @error('title_ru')
                <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="description_ru" class="col-form-label">Açıklama(RU)</label>
              <textarea class="form-control" id="description_ru" name="description_ru">{{$banner->description_ru}}</textarea>
              @error('description_ru')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="photo_ru" class="col-form-label">Resim(RU)<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm_ru" data-input="thumbnail_ru" data-preview="holder_ru" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail_ru" class="form-control" type="text" name="photo_ru" value="{{$banner->photo_ru}}">
              </div>
              <div id="holder_ru" style="margin-top:15px;max-height:100px;"></div>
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
          <h5 class="card-header">Slider Düzenle(AR)</h5>
          <div class="card-body">
            <div class="form-group">
              <label for="title_ar" class="col-form-label">Başlık(AR)<span class="text-danger">*</span></label>
              <input id="title_ar" type="text" name="title_ar" value="{{$banner->title_ar}}" class="form-control">
              @error('title_ar')
                <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="description_ar" class="col-form-label">Açıklama(AR)</label>
              <textarea class="form-control" id="description_ar" name="description_ar">{{$banner->description_ar}}</textarea>
              @error('description_ar')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="photo_ar" class="col-form-label">Resim(AR)<span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm_ar" data-input="thumbnail_ar" data-preview="holder_ar" class="btn btn-primary">
                    <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail_ar" class="form-control" type="text" name="photo_ar" value="{{$banner->photo_ar}}">
              </div>
              <div id="holder_ar" style="margin-top:15px;max-height:100px;"></div>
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
  <link rel="stylesheet" href="{{ asset('backend/css/tab.css') }}">
@endpush
@push('scripts')
  <script src="{{ asset('backend/js/tab.js') }}"></script>
  <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
  <script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
  <script>
      $('#lfm').filemanager('image');
      $('#lfm_en').filemanager('image');
      $('#lfm_ru').filemanager('image');
      $('#lfm_ar').filemanager('image');
  </script>
@endpush