@extends('backend.layouts.master')

@php
  $postTags = $post->tags ? array_map('trim', explode(',', $post->tags)) : [];
@endphp

@section('main-content')
<div class="post-form">

  @include('backend.layouts.notification')

  <div class="card bf-card mb-4">
    {{-- Üst Başlık --}}
    <div class="bf-header">
      <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
        <a href="{{ route('post.index') }}" class="bf-back-btn" title="Blog listesine dön">
          <i class="fas fa-arrow-left mr-1"></i> Geri
        </a>
        <div>
          <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <h5 class="mb-0 font-weight-bold text-dark">Blog Gönderisini Düzenle</h5>
            <span class="bf-id-pill">#{{ $post->id }}</span>
          </div>
          <small class="text-muted">{{ $post->title_tr }}</small>
        </div>
      </div>

      <button type="submit" form="post-edit-form" class="btn btn-success bf-save-btn">
        <i class="fas fa-save mr-1"></i> Değişiklikleri Kaydet
      </button>
    </div>

    {{-- Dil Sekmeleri --}}
    <div class="bf-tabs tabs" role="tablist">
      <button type="button" id="tab1" class="bf-tab tab1 tablinks isActive">
        <span class="fi fi-tr"></span>
        <span>Türkçe</span>
      </button>
      <button type="button" id="tab2" class="bf-tab tab2 tablinks">
        <span class="fi fi-gb"></span>
        <span>English</span>
      </button>
      <button type="button" id="tab3" class="bf-tab tab3 tablinks">
        <span class="fi fi-ru"></span>
        <span>Русский</span>
      </button>
      <button type="button" id="tab4" class="bf-tab tab4 tablinks">
        <span class="fi fi-sa"></span>
        <span>العربية</span>
      </button>
    </div>

    <div class="card-body">
      <form id="post-edit-form" method="post" action="{{ route('post.update', $post->id) }}">
        @csrf
        @method('PATCH')

        {{-- ==================== TÜRKÇE ==================== --}}
        <div id="tab1-content" class="tab-content">
          {{-- Yazı İçeriği --}}
          <div class="bf-section mb-4">
            <div class="bf-section-title">
              <i class="fas fa-pen-nib text-primary mr-1"></i> Gönderi İçeriği (TR)
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="title_tr" class="bf-label">Başlık <span class="text-danger">*</span></label>
                  <input id="title_tr" type="text" name="title_tr" placeholder="Başlık giriniz (TR)"
                         value="{{ old('title_tr', $post->title_tr) }}" class="form-control bf-input">
                  @error('title_tr') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="quote_tr" class="bf-label">Ana Sayfa Kısa Açıklama</label>
                  <textarea class="form-control bf-input summernote-sm" id="quote_tr" name="quote_tr">{{ old('quote_tr', $post->quote_tr) }}</textarea>
                  @error('quote_tr') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="summary_tr" class="bf-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
                  <textarea class="form-control bf-input summernote-sm" id="summary_tr" name="summary_tr">{{ old('summary_tr', $post->summary_tr) }}</textarea>
                  @error('summary_tr') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="col-md-12">
                <div class="form-group mb-0">
                  <label for="description_tr" class="bf-label">Detaylı İçerik / Açıklama</label>
                  <textarea class="form-control bf-input summernote-lg" id="description_tr" name="description_tr">{{ old('description_tr', $post->description_tr) }}</textarea>
                  @error('description_tr') <span class="text-danger small">{{ $message }}</span> @enderror
                  @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>
            </div>
          </div>

          {{-- Sınıflandırma & Yayın Bilgileri --}}
          <div class="bf-section mb-4">
            <div class="bf-section-title">
              <i class="fas fa-folder-open text-info mr-1"></i> Kategori, Etiket & Yayın Ayarları
            </div>
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="post_cat_id" class="bf-label">Kategori <span class="text-danger">*</span></label>
                  <select id="post_cat_id" name="post_cat_id" class="form-control bf-input">
                    <option value="">-- Kategori Seçiniz --</option>
                    @foreach($categories as $data)
                      <option value="{{ $data->id }}" {{ old('post_cat_id', $post->post_cat_id) == $data->id ? 'selected' : '' }}>
                        {{ $data->title_tr }}
                      </option>
                    @endforeach
                  </select>
                  @error('post_cat_id') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="added_by" class="bf-label">Yazar</label>
                  <select id="added_by" name="added_by" class="form-control bf-input">
                    <option value="">-- Yazar Seçiniz --</option>
                    @foreach($users as $data)
                      <option value="{{ $data->id }}" {{ old('added_by', $post->added_by) == $data->id ? 'selected' : '' }}>
                        {{ $data->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="status" class="bf-label">Yayın Durumu <span class="text-danger">*</span></label>
                  <select id="status" name="status" class="form-control bf-input">
                    <option value="active" {{ old('status', $post->status) == 'active' ? 'selected' : '' }}>Aktif (Yayında)</option>
                    <option value="inactive" {{ old('status', $post->status) == 'inactive' ? 'selected' : '' }}>Pasif (Taslak)</option>
                  </select>
                  @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="col-md-12">
                <div class="form-group mb-0">
                  <label for="tags" class="bf-label">Etiketler</label>
                  @php $selectedTags = old('tags', $postTags); @endphp
                  <select id="tags" name="tags[]" multiple data-live-search="true"
                          data-selected-text-format="count > 5" title="-- Etiketleri Seçiniz --"
                          class="form-control selectpicker">
                    @foreach($tags as $data)
                      @if($data->title_tr)
                        <option value="{{ $data->title_tr }}" {{ in_array($data->title_tr, $selectedTags) ? 'selected' : '' }}>
                          {{ $data->title_tr }} (TR)
                        </option>
                      @endif
                      @if($data->title_en)
                        <option value="{{ $data->title_en }}" {{ in_array($data->title_en, $selectedTags) ? 'selected' : '' }}>
                          {{ $data->title_en }} (EN)
                        </option>
                      @endif
                      @if($data->title_ru)
                        <option value="{{ $data->title_ru }}" {{ in_array($data->title_ru, $selectedTags) ? 'selected' : '' }}>
                          {{ $data->title_ru }} (RU)
                        </option>
                      @endif
                      @if($data->title_ar)
                        <option value="{{ $data->title_ar }}" {{ in_array($data->title_ar, $selectedTags) ? 'selected' : '' }}>
                          {{ $data->title_ar }} (AR)
                        </option>
                      @endif
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
          </div>

          {{-- Görseller --}}
          <div class="bf-section">
            <div class="bf-section-title">
              <i class="far fa-images text-success mr-1"></i> Blog Görselleri
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group mb-md-0">
                  <label for="thumbnail" class="bf-label">Ana Sayfa Görseli <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary bf-lfm-btn">
                        <i class="fas fa-image mr-1"></i> Seç
                      </a>
                    </div>
                    <input id="thumbnail" class="form-control bf-input" type="text" name="photo" value="{{ old('photo', $post->photo) }}">
                  </div>
                  <div id="holder" class="bf-preview-holder">
                    @if($post->photo)
                      <img src="{{ $post->photo }}" alt="Ana Sayfa Görseli">
                    @endif
                  </div>
                  @error('photo') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group mb-0">
                  <label for="thumbnail2" class="bf-label">Blog Sayfa Görseli <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <a id="lfm2" data-input="thumbnail2" data-preview="holder2" class="btn btn-primary bf-lfm-btn">
                        <i class="fas fa-image mr-1"></i> Seç
                      </a>
                    </div>
                    <input id="thumbnail2" class="form-control bf-input" type="text" name="photo2" value="{{ old('photo2', $post->photo2) }}">
                  </div>
                  <div id="holder2" class="bf-preview-holder">
                    @if($post->photo2)
                      <img src="{{ $post->photo2 }}" alt="Blog Sayfa Görseli">
                    @endif
                  </div>
                  @error('photo2') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- ==================== İNGİLİZCE / RUSÇA / ARAPÇA SEKMELERİ ==================== --}}
        @php
          $extraLangs = [
            'tab2' => ['code' => 'en', 'name' => 'English (EN)', 'dir' => 'ltr'],
            'tab3' => ['code' => 'ru', 'name' => 'Русский (RU)', 'dir' => 'ltr'],
            'tab4' => ['code' => 'ar', 'name' => 'العربية (AR)', 'dir' => 'rtl'],
          ];
        @endphp

        @foreach($extraLangs as $tabKey => $lang)
          @php $c = $lang['code']; @endphp
          <div id="{{ $tabKey }}-content" class="tab-content hidden" dir="{{ $lang['dir'] }}">
            <div class="bf-section">
              <div class="bf-section-title">
                <i class="fas fa-language text-primary mr-1"></i> Gönderi İçeriği — {{ $lang['name'] }}
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="title_{{ $c }}" class="bf-label">Başlık ({{ strtoupper($c) }}) <span class="text-danger">*</span></label>
                    <input id="title_{{ $c }}" type="text" name="title_{{ $c }}"
                           placeholder="Başlık giriniz ({{ strtoupper($c) }})"
                           value="{{ old('title_' . $c, $post->{'title_' . $c}) }}" class="form-control bf-input">
                    @error('title_' . $c) <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="quote_{{ $c }}" class="bf-label">Ana Sayfa Kısa Açıklama ({{ strtoupper($c) }})</label>
                    <textarea class="form-control bf-input summernote-sm" id="quote_{{ $c }}"
                              name="quote_{{ $c }}">{{ old('quote_' . $c, $post->{'quote_' . $c}) }}</textarea>
                    @error('quote_' . $c) <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="summary_{{ $c }}" class="bf-label">Blog Sayfası Kısa Açıklama ({{ strtoupper($c) }}) <span class="text-danger">*</span></label>
                    <textarea class="form-control bf-input summernote-sm" id="summary_{{ $c }}"
                              name="summary_{{ $c }}">{{ old('summary_' . $c, $post->{'summary_' . $c}) }}</textarea>
                    @error('summary_' . $c) <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group mb-0">
                    <label for="description_{{ $c }}" class="bf-label">Detaylı İçerik / Açıklama ({{ strtoupper($c) }})</label>
                    <textarea class="form-control bf-input summernote-lg" id="description_{{ $c }}"
                              name="description_{{ $c }}">{{ old('description_' . $c, $post->{'description_' . $c}) }}</textarea>
                    @error('description_' . $c) <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach

        {{-- Alt Kaydet Çubuğu --}}
        <div class="bf-footer mt-4">
          <a href="{{ route('post.index') }}" class="btn btn-light bf-reset-btn">Vazgeç</a>
          <button type="submit" class="btn btn-success bf-save-btn">
            <i class="fas fa-save mr-1"></i> Değişiklikleri Kaydet
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('styles')
  <link rel="stylesheet" href="{{ asset('backend/summernote/summernote.min.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
  <style>
    .post-form .hidden { display: none; }
    .post-form .bf-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .post-form .bf-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .post-form .bf-back-btn { display: inline-flex; align-items: center; padding: 7px 13px; border-radius: 10px; background: #f3f5fa; color: #4b5563; font-size: .84rem; font-weight: 600; text-decoration: none; transition: all .15s; }
    .post-form .bf-back-btn:hover { background: #e5e9f4; color: #1f2937; text-decoration: none; }
    .post-form .bf-id-pill { padding: 2px 10px; border-radius: 999px; background: #eaf0ff; color: #4e73df; font-size: .75rem; font-weight: 700; }
    .post-form .bf-save-btn,
    .post-form .bf-reset-btn { border-radius: 10px; font-weight: 600; padding: 8px 18px; font-size: .88rem; }

    /* Dil Sekmeleri */
    .post-form .bf-tabs { display: flex; gap: 4px; padding: 10px 16px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .post-form .bf-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: transparent; border: 0; color: #6b7280; font-weight: 600; font-size: .9rem; border-radius: 10px 10px 0 0; cursor: pointer; transition: color .15s, background .15s; white-space: nowrap; }
    .post-form .bf-tab:hover { color: #1f2937; background: #eef1f9; }
    .post-form .bf-tab:focus { outline: none; }
    .post-form .bf-tab.isActive { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }

    /* Bölüm Kutuları */
    .post-form .bf-section { background: #fbfcff; border: 1px solid #e8ebf3; border-radius: 12px; padding: 18px 20px; }
    .post-form .bf-section-title { font-size: .82rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #eef1f8; }
    .post-form .bf-label { font-size: .84rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
    .post-form .bf-input { border-radius: 9px; border: 1px solid #dce1ee; font-size: .88rem; transition: border-color .15s, box-shadow .15s; }
    .post-form .bf-input:focus { border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }
    .post-form .bf-lfm-btn { border-radius: 9px 0 0 9px; font-weight: 600; font-size: .84rem; display: inline-flex; align-items: center; }
    .post-form .bf-preview-holder img { margin-top: 10px; max-height: 85px; border-radius: 8px; border: 1px solid #e8ebf3; padding: 2px; background: #fff; }
    .post-form .bf-footer { display: flex; justify-content: flex-end; gap: 10px; padding-top: 16px; border-top: 1px solid #eef1f8; }
  </style>
@endpush

@push('scripts')
  <script src="{{ asset('backend/js/tab.js') }}"></script>
  <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
  <script src="{{ asset('backend/summernote/summernote.min.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

  <script>
    $('#lfm').filemanager('image');
    $('#lfm2').filemanager('image');

    $(document).ready(function () {
      $('.summernote-sm').summernote({
        placeholder: 'Kısa açıklama yazınız...',
        tabsize: 2,
        height: 110
      });

      $('.summernote-lg').summernote({
        placeholder: 'Detaylı blog içeriğini yazınız...',
        tabsize: 2,
        height: 200
      });
    });
  </script>
@endpush