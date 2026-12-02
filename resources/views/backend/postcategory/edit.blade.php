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

    <form method="post" action="{{route('post-category.update',$postCategory->id)}}">
      @csrf 
      @method('PATCH')

      <!---------------------- TÜRKÇE ---------------------->
      <div class='accordion-tab tab1 isActive'></div>
      <article id='tab1-content' class='tab-content'>
        <article class='tab-text'> 

          <h5 class="card-header">Blog Kategori Düzenle (TR)</h5>
          <div class="card-body">
          
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Türkçe Başlık</label>
              <input id="inputTitle" type="text" name="title_tr" placeholder="Türkçe Başlık giriniz"  value="{{$postCategory->title_tr}}" class="form-control">
              @error('title_tr')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>

          </div>
        </article>
      </article>

      <!---------------------- İngilizce ---------------------->
      <div class='accordion-tab tab2'></div>

      <article id='tab2-content' class='tab-content hidden'>
        <article class='tab-text'> 
          <h5 class="card-header">Blog Kategori Düzenle (EN)</h5>
          <div class="card-body">          
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">İngilizce Başlık</label>
              <input id="inputTitle" type="text" name="title_en" placeholder="İngilizce Başlık giriniz"  value="{{$postCategory->title_en}}" class="form-control">
              @error('title_en')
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
          <h5 class="card-header">Blog Kategori Düzenle (RU)</h5>
          <div class="card-body">          
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Rusça Başlık</label>
              <input id="inputTitle" type="text" name="title_ru" placeholder="Rusça Başlık giriniz"  value="{{$postCategory->title_ru}}" class="form-control">
              @error('title_ru')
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
          <h5 class="card-header">Blog Kategori Düzenle (AR)</h5>
          <div class="card-body">          
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Arapça Başlık</label>
              <input id="inputTitle" type="text" name="title_ar" placeholder="Arapça Başlık giriniz"  value="{{$postCategory->title_ar}}" class="form-control">
              @error('title_ar')
              <span class="text-danger">{{$message}}</span>
              @enderror
            </div>
          </div>
        </article>
      </article>

      <div class="card-body">
        <div class="form-group">
          <label for="status" class="col-form-label">Durum</label>
          <select name="status" class="form-control">
            <option value="active" {{(($postCategory->status=='active') ? 'selected' : '')}}>Aktif</option>
            <option value="inactive" {{(($postCategory->status=='inactive') ? 'selected' : '')}}>Pasif</option>
            </select>
            @error('status')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

            <div class="form-group mb-3">
              <button class="btn btn-success" type="submit">Güncelle</button>
        </div>
      </div>

    </form>
  </article>
</div>

@endsection

@push('styles')
  <link rel="stylesheet" href="{{asset('backend/css/tab.css')}}">
@endpush

@push('scripts')
  <script src="{{asset('backend/js/tab.js')}}"></script>
@endpush
