@extends('backend.layouts.master')

@php
  $langs = [
    'tab1' => ['code' => 'tr', 'name' => 'Türkçe (TR)', 'dir' => 'ltr', 'required' => true],
    'tab2' => ['code' => 'en', 'name' => 'English (EN)', 'dir' => 'ltr', 'required' => false],
    'tab3' => ['code' => 'ru', 'name' => 'Русский (RU)', 'dir' => 'ltr', 'required' => false],
    'tab4' => ['code' => 'ar', 'name' => 'العربية (AR)', 'dir' => 'rtl', 'required' => false],
  ];
@endphp

@section('main-content')
<div class="post-tag-form">

  @include('backend.layouts.notification')

  <div class="card ptf-card mb-4">
    {{-- Üst Başlık --}}
    <div class="ptf-header">
      <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
        <a href="{{ route('post-tag.index') }}" class="ptf-back-btn" title="Etiket listesine dön">
          <i class="fas fa-arrow-left mr-1"></i> Geri
        </a>
        <div>
          <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <h5 class="mb-0 font-weight-bold text-dark">Etiketi Düzenle</h5>
            <span class="ptf-id-pill">#{{ $postTag->id }}</span>
          </div>
          <small class="text-muted">#{{ $postTag->title_tr }}</small>
        </div>
      </div>

      <button type="submit" form="post-tag-edit-form" class="btn btn-success ptf-save-btn">
        <i class="fas fa-save mr-1"></i> Değişiklikleri Kaydet
      </button>
    </div>

    {{-- Dil Sekmeleri (tab.js ile tam uyumlu) --}}
    <div class="ptf-tabs tabs" role="tablist">
      <button type="button" id="tab1" class="ptf-tab tab1 tablinks isActive">
        <span class="fi fi-tr"></span>
        <span>Türkçe</span>
      </button>
      <button type="button" id="tab2" class="ptf-tab tab2 tablinks">
        <span class="fi fi-gb"></span>
        <span>English</span>
      </button>
      <button type="button" id="tab3" class="ptf-tab tab3 tablinks">
        <span class="fi fi-ru"></span>
        <span>Русский</span>
      </button>
      <button type="button" id="tab4" class="ptf-tab tab4 tablinks">
        <span class="fi fi-sa"></span>
        <span>العربية</span>
      </button>
    </div>

    <div class="card-body">
      <form id="post-tag-edit-form" method="post" action="{{ route('post-tag.update', $postTag->id) }}">
        @csrf
        @method('PATCH')

        {{-- Dil Sekme İçerikleri --}}
        @foreach($langs as $tabKey => $lang)
          @php $c = $lang['code']; @endphp
          <div id="{{ $tabKey }}-content"
               class="tab-content {{ $tabKey === 'tab1' ? '' : 'hidden' }}"
               dir="{{ $lang['dir'] }}">
            <div class="ptf-section mb-4">
              <div class="ptf-section-title">
                <i class="fas fa-tag text-primary mr-1"></i> Etiket Adı — {{ $lang['name'] }}
              </div>

              <div class="form-group mb-0">
                <label for="title_{{ $c }}" class="ptf-label">
                  Etiket ({{ strtoupper($c) }})
                  @if($lang['required']) <span class="text-danger">*</span> @endif
                </label>
                <input id="title_{{ $c }}" type="text" name="title_{{ $c }}"
                       placeholder="Etiket giriniz ({{ strtoupper($c) }})"
                       value="{{ old('title_' . $c, $postTag->{'title_' . $c}) }}"
                       class="form-control ptf-input">
                @error('title_' . $c)
                  <span class="text-danger small">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>
        @endforeach

        {{-- Ortak Yayın Durumu --}}
        <div class="ptf-section">
          <div class="ptf-section-title">
            <i class="fas fa-toggle-on text-success mr-1"></i> Yayın Ayarları
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-0">
                <label for="status" class="ptf-label">Durum <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-control ptf-input">
                  <option value="active" {{ old('status', $postTag->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                  <option value="inactive" {{ old('status', $postTag->status) == 'inactive' ? 'selected' : '' }}>Pasif</option>
                </select>
                @error('status')
                  <span class="text-danger small">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>
        </div>

        {{-- Alt Kaydet Çubuğu --}}
        <div class="ptf-footer mt-4">
          <a href="{{ route('post-tag.index') }}" class="btn btn-light ptf-reset-btn">Vazgeç</a>
          <button type="submit" class="btn btn-success ptf-save-btn">
            <i class="fas fa-save mr-1"></i> Değişiklikleri Kaydet
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('styles')
  <style>
    .post-tag-form .hidden { display: none; }
    .post-tag-form .ptf-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .post-tag-form .ptf-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .post-tag-form .ptf-back-btn { display: inline-flex; align-items: center; padding: 7px 13px; border-radius: 10px; background: #f3f5fa; color: #4b5563; font-size: .84rem; font-weight: 600; text-decoration: none; transition: all .15s; }
    .post-tag-form .ptf-back-btn:hover { background: #e5e9f4; color: #1f2937; text-decoration: none; }
    .post-tag-form .ptf-id-pill { padding: 2px 10px; border-radius: 999px; background: #eaf0ff; color: #4e73df; font-size: .75rem; font-weight: 700; }
    .post-tag-form .ptf-save-btn,
    .post-tag-form .ptf-reset-btn { border-radius: 10px; font-weight: 600; padding: 8px 18px; font-size: .88rem; }

    /* Dil Sekmeleri */
    .post-tag-form .ptf-tabs { display: flex; gap: 4px; padding: 10px 16px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .post-tag-form .ptf-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: transparent; border: 0; color: #6b7280; font-weight: 600; font-size: .9rem; border-radius: 10px 10px 0 0; cursor: pointer; transition: color .15s, background .15s; white-space: nowrap; }
    .post-tag-form .ptf-tab:hover { color: #1f2937; background: #eef1f9; }
    .post-tag-form .ptf-tab:focus { outline: none; }
    .post-tag-form .ptf-tab.isActive { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }

    /* Bölüm Kutuları */
    .post-tag-form .ptf-section { background: #fbfcff; border: 1px solid #e8ebf3; border-radius: 12px; padding: 18px 20px; }
    .post-tag-form .ptf-section-title { font-size: .82rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #eef1f8; }
    .post-tag-form .ptf-label { font-size: .84rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
    .post-tag-form .ptf-input { border-radius: 9px; border: 1px solid #dce1ee; font-size: .88rem; transition: border-color .15s, box-shadow .15s; }
    .post-tag-form .ptf-input:focus { border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }
    .post-tag-form .ptf-footer { display: flex; justify-content: flex-end; gap: 10px; padding-top: 16px; border-top: 1px solid #eef1f8; }
  </style>
@endpush

@push('scripts')
  <script src="{{ asset('backend/js/tab.js') }}"></script>
@endpush