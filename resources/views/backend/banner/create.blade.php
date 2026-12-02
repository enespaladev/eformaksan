@extends('backend.layouts.master')

@php
    // Dil tanımları: alan adı soneki, bayrak ikonu ve etiket
    $langs = [
        'tr' => ['suffix' => '', 'flag' => 'tr', 'label' => 'Türkçe'],
        'en' => ['suffix' => '_en', 'flag' => 'gb', 'label' => 'English'],
        'ru' => ['suffix' => '_ru', 'flag' => 'ru', 'label' => 'Русский'],
        'ar' => ['suffix' => '_ar', 'flag' => 'sa', 'label' => 'العربية'],
    ];

    // Hata varsa ilk hatalı sekme açık gelsin
    $activeLang = 'tr';
    foreach ($langs as $code => $l) {
        if ($errors->hasAny(['title' . $l['suffix'], 'description' . $l['suffix'], 'photo' . $l['suffix']])) {
            $activeLang = $code;
            break;
        }
    }
@endphp

@section('main-content')
    <form method="post" action="{{ route('banner.store') }}" class="banner-edit">
        @csrf

        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 font-weight-bold">Slider Ekle</h4>
                    <small class="text-muted">Tüm diller için başlık, açıklama ve resim girebilirsiniz.</small>
                </div>
                <a href="{{ route('banner.index') }}" class="btn btn-light border">
                    <i class="fa fa-arrow-left"></i> Geri
                </a>
            </div>

            <div class="row">
                {{-- SOL: Dil sekmeleri --}}
                <div class="col-lg-8 mb-4">
                    <div class="card be-card">
                        <div class="be-tabs" role="tablist">
                            @foreach ($langs as $code => $l)
                                @php $hasError = $errors->hasAny(['title'.$l['suffix'], 'description'.$l['suffix'], 'photo'.$l['suffix']]); @endphp
                                <button type="button" class="be-tab {{ $code === $activeLang ? 'is-active' : '' }}"
                                    data-tab="{{ $code }}" role="tab">
                                    <span class="fi fi-{{ $l['flag'] }}"></span>
                                    <span>{{ $l['label'] }}</span>
                                    @if ($hasError)
                                        <span class="be-dot" title="Bu sekmede hata var"></span>
                                    @endif
                                </button>
                            @endforeach
                        </div>

                        <div class="card-body">
                            @foreach ($langs as $code => $l)
                                @php
                                    $s = $l['suffix'];
                                    $titleKey = 'title' . $s;
                                    $descKey = 'description' . $s;
                                    $photoKey = 'photo' . $s;
                                    $isRtl = $code === 'ar';
                                @endphp

                                <div class="be-pane {{ $code === $activeLang ? 'is-active' : '' }}"
                                    data-pane="{{ $code }}">

                                    <div class="form-group">
                                        <label for="{{ $titleKey }}" class="be-label">
                                            Başlık ({{ strtoupper($code) }}) <span class="text-danger">*</span>
                                        </label>
                                        <input id="{{ $titleKey }}" type="text" name="{{ $titleKey }}"
                                            value="{{ old($titleKey) }}"
                                            class="form-control form-control-lg @error($titleKey) is-invalid @enderror"
                                            placeholder="Slider başlığı" @if ($isRtl) dir="rtl" @endif>
                                        @error($titleKey)
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="{{ $descKey }}" class="be-label">Açıklama
                                            ({{ strtoupper($code) }})
                                        </label>
                                        <textarea id="{{ $descKey }}" name="{{ $descKey }}" rows="5"
                                            class="form-control @error($descKey) is-invalid @enderror" placeholder="Kısa açıklama"
                                            @if ($isRtl) dir="rtl" @endif>{{ old($descKey) }}</textarea>
                                        @error($descKey)
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="thumbnail{{ $s }}" class="be-label">
                                            Resim ({{ strtoupper($code) }}) <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <a id="lfm{{ $s }}" data-input="thumbnail{{ $s }}"
                                                    data-preview="holder{{ $s }}" class="btn btn-primary">
                                                    <i class="fa fa-picture-o"></i> Seç
                                                </a>
                                            </div>
                                            <input id="thumbnail{{ $s }}" type="text"
                                                name="{{ $photoKey }}" value="{{ old($photoKey) }}"
                                                class="form-control @error($photoKey) is-invalid @enderror"
                                                placeholder="Resim yolu">
                                        </div>
                                        @error($photoKey)
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror

                                        <div id="holder{{ $s }}" class="be-preview">
                                            @if (old($photoKey))
                                                <img src="{{ old($photoKey) }}" alt="Önizleme">
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- SAĞ: Yayın ayarları --}}
                <div class="col-lg-4 mb-4">
                    <div class="card be-card be-sticky">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Yayın</h6>

                            <div class="form-group">
                                <label for="status" class="be-label">Durum <span class="text-danger">*</span></label>
                                <select id="status" name="status"
                                    class="custom-select @error('status') is-invalid @enderror">
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Pasif
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success btn-block btn-lg mb-2">
                                <i class="fa fa-check"></i> Kaydet
                            </button>
                            <button type="reset" class="btn btn-light border btn-block" id="be-reset">
                                <i class="fa fa-undo"></i> Sıfırla
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend/summernote/summernote.min.css') }}">
    <style>
        .banner-edit .be-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
            overflow: hidden;
        }

        .banner-edit .be-sticky {
            position: sticky;
            top: 90px;
        }

        .banner-edit .be-label {
            font-weight: 600;
            font-size: .85rem;
            color: #4a5568;
            margin-bottom: .35rem;
        }

        /* Sekmeler */
        .banner-edit .be-tabs {
            display: flex;
            gap: 4px;
            padding: 10px 12px 0;
            background: #f7f8fc;
            border-bottom: 1px solid #e8ebf3;
            overflow-x: auto;
        }

        .banner-edit .be-tab {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: 0;
            background: transparent;
            color: #6b7280;
            font-weight: 600;
            font-size: .9rem;
            border-radius: 10px 10px 0 0;
            cursor: pointer;
            transition: color .15s, background .15s;
            white-space: nowrap;
        }

        .banner-edit .be-tab:hover {
            color: #1f2937;
            background: #eef1f9;
        }

        .banner-edit .be-tab.is-active {
            background: #fff;
            color: #4e73df;
            box-shadow: 0 -2px 0 #4e73df inset;
        }

        .banner-edit .be-tab:focus {
            outline: none;
        }

        .banner-edit .be-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e74a3b;
        }

        /* Paneller */
        .banner-edit .be-pane {
            display: none;
            animation: beFade .2s ease;
        }

        .banner-edit .be-pane.is-active {
            display: block;
        }

        @keyframes beFade {
            from {
                opacity: 0;
                transform: translateY(4px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* Resim önizleme */
        .banner-edit .be-preview {
            margin-top: 14px;
        }

        .banner-edit .be-preview img {
            max-height: 140px;
            max-width: 100%;
            border-radius: 10px;
            border: 1px solid #e8ebf3;
            padding: 4px;
            background: #fff;
        }

        .banner-edit .form-control:focus,
        .banner-edit .custom-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 .2rem rgba(78, 115, 223, .15);
        }
    </style>
@endpush

@push('scripts')
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="{{ asset('backend/summernote/summernote.min.js') }}"></script>
    <script>
        // Sekme geçişi
        document.querySelectorAll('.banner-edit .be-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                var code = this.dataset.tab;
                document.querySelectorAll('.banner-edit .be-tab').forEach(function(t) {
                    t.classList.toggle('is-active', t === tab);
                });
                document.querySelectorAll('.banner-edit .be-pane').forEach(function(p) {
                    p.classList.toggle('is-active', p.dataset.pane === code);
                });
            });
        });

        // Sıfırla: resim önizlemelerini de temizle
        document.getElementById('be-reset').addEventListener('click', function() {
            document.querySelectorAll('.banner-edit .be-preview').forEach(function(h) {
                h.innerHTML = '';
            });
        });

        // Dosya yöneticisi
        @foreach ($langs as $l)
            $('#lfm{{ $l['suffix'] }}').filemanager('image');
        @endforeach
    </script>
@endpush
