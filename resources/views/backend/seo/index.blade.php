@extends('backend.layouts.master')

@php
  // Dil görünümleri (bayrak ve etiket). Controller'dan gelen $locales dil kodlarının listesidir.
  $localeMeta = [
    'tr' => ['flag' => 'tr', 'label' => 'Türkçe'],
    'en' => ['flag' => 'gb', 'label' => 'English'],
    'ru' => ['flag' => 'ru', 'label' => 'Русский'],
    'ar' => ['flag' => 'sa', 'label' => 'العربية'],
  ];

  $isRtl  = $locale === 'ar';
  $filled = $seos->count();
  $total  = count($pages);
  $percent = $total > 0 ? round($filled / $total * 100) : 0;
@endphp

@section('main-content')
<div class="seo-index">

  @include('backend.layouts.notification')

  <div class="card si-card mb-4">
    <div class="si-header">
      <div>
        <h5 class="mb-0 font-weight-bold">SEO Ayarları</h5>
        <small class="text-muted">Sayfa bazında title, description ve keywords etiketleri</small>
      </div>
      <a href="{{ route('seo.create', ['locale' => $locale]) }}" class="btn btn-primary si-add"
         data-toggle="tooltip" data-placement="bottom" title="Yeni SEO ayarı ekle">
        <i class="fas fa-plus mr-1"></i> SEO Ayarı Ekle
      </a>
    </div>

    {{-- Dil sekmeleri: her biri sunucuya ?locale=xx ile gider --}}
    <div class="si-tabs" role="tablist">
      @foreach($locales as $code)
        @php $meta = $localeMeta[$code] ?? ['flag' => $code, 'label' => strtoupper($code)]; @endphp
        <a href="{{ route('seo.index', ['locale' => $code]) }}"
           class="si-tab {{ $code === $locale ? 'is-active' : '' }}" role="tab">
          <span class="fi fi-{{ $meta['flag'] }}"></span>
          <span>{{ $meta['label'] }}</span>
        </a>
      @endforeach
    </div>

    <div class="card-body">

      {{-- İlerleme --}}
      <div class="si-progress-wrap">
        <div class="d-flex justify-content-between mb-1">
          <small class="font-weight-bold text-muted">Doldurulan sayfalar</small>
          <small class="font-weight-bold {{ $filled === $total ? 'text-success' : 'text-muted' }}">{{ $filled }} / {{ $total }}</small>
        </div>
        <div class="si-progress"><div class="si-progress-bar {{ $filled === $total ? 'is-done' : '' }}" style="width: {{ $percent }}%"></div></div>
      </div>

      <div class="si-record">
        <div class="table-responsive">
          <table class="table si-table mb-0">
            <thead>
              <tr>
                <th style="width:170px">Sayfa</th>
                <th style="width:24%">Title Tag</th>
                <th style="width:32%">Description Tag</th>
                <th>Keywords Tag</th>
                <th style="width:110px" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pages as $pageKey => $pageVal)
                @php
                  $pageLabel = is_array($pageVal) ? ($pageVal['label'] ?? $pageKey) : $pageVal;
                  $seo       = $seos->get($pageKey);
                  $title     = (string) ($seo->title ?? '');
                  $desc      = (string) ($seo->description ?? '');
                  $kw        = (string) ($seo->keywords ?? '');
                  $kwList    = array_filter(array_map('trim', preg_split('/[,،]/u', $kw)));
                @endphp
                <tr class="{{ $seo ? '' : 'si-row-missing' }}">
                  <td class="si-page">
                    {{ $pageLabel }}
                    @unless($seo)
                      <span class="si-missing">Girilmedi</span>
                    @endunless
                  </td>

                  <td @if($isRtl) dir="rtl" @endif>
                    @if($title !== '')
                      <div class="si-text" title="{{ $title }}">{{ $title }}</div>
                      <span class="si-count {{ mb_strlen($title) > 60 ? 'is-over' : '' }}">{{ mb_strlen($title) }}/60</span>
                    @else
                      <span class="si-empty">—</span>
                    @endif
                  </td>

                  <td @if($isRtl) dir="rtl" @endif>
                    @if($desc !== '')
                      <div class="si-text si-clamp" title="{{ $desc }}">{{ $desc }}</div>
                      <span class="si-count {{ mb_strlen($desc) > 160 ? 'is-over' : '' }}">{{ mb_strlen($desc) }}/160</span>
                    @else
                      <span class="si-empty">—</span>
                    @endif
                  </td>

                  <td @if($isRtl) dir="rtl" @endif>
                    @forelse($kwList as $keyword)
                      <span class="si-chip">{{ $keyword }}</span>
                    @empty
                      <span class="si-empty">—</span>
                    @endforelse
                  </td>

                  <td class="text-right">
                    @if($seo)
                      <div class="d-inline-flex">
                        <a href="{{ route('seo.edit', $seo->id) }}" class="si-action si-edit mr-1"
                           data-toggle="tooltip" data-placement="bottom" title="Düzenle">
                          <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('seo.destroy', $seo->id) }}" class="m-0">
                          @csrf
                          @method('delete')
                          <button type="submit" class="si-action si-delete dltBtn"
                                  data-toggle="tooltip" data-placement="bottom" title="Sil">
                            <i class="fas fa-trash-alt"></i>
                          </button>
                        </form>
                      </div>
                    @else
                      <a href="{{ route('seo.create', ['page_key' => $pageKey, 'locale' => $locale]) }}"
                         class="btn btn-sm si-quick-add">
                        <i class="fas fa-plus mr-1"></i> Ekle
                      </a>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('styles')
  <style>
    .seo-index .si-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .seo-index .si-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 20px 24px 14px; flex-wrap: wrap; }
    .seo-index .si-add { border-radius: 10px; font-weight: 600; padding: 8px 16px; }

    /* Sekmeler */
    .seo-index .si-tabs { display: flex; gap: 4px; padding: 10px 12px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .seo-index .si-tab {
      display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: transparent;
      color: #6b7280; font-weight: 600; font-size: .9rem; border-radius: 10px 10px 0 0;
      transition: color .15s, background .15s; white-space: nowrap; text-decoration: none;
    }
    .seo-index .si-tab:hover { color: #1f2937; background: #eef1f9; text-decoration: none; }
    .seo-index .si-tab.is-active { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }

    /* İlerleme */
    .seo-index .si-progress-wrap { margin-bottom: 18px; max-width: 360px; }
    .seo-index .si-progress { height: 8px; border-radius: 999px; background: #eef1f9; overflow: hidden; }
    .seo-index .si-progress-bar { height: 100%; border-radius: 999px; background: #4e73df; transition: width .3s; }
    .seo-index .si-progress-bar.is-done { background: #17a05d; }

    /* Tablo kutusu */
    .seo-index .si-record { border: 1px solid #e8ebf3; border-radius: 12px; overflow: hidden; }
    .seo-index .si-table { border: 0; }
    .seo-index .si-table thead th { border: 0; border-bottom: 1px solid #e8ebf3; color: #6b7280; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; padding: 12px 16px; background: #f7f8fc; }
    .seo-index .si-table tbody td { border: 0; border-bottom: 1px solid #f0f2f8; vertical-align: top; padding: 14px 16px; }
    .seo-index .si-table tbody tr:last-child td { border-bottom: 0; }
    .seo-index .si-table tbody tr:hover { background: #fafbff; }
    .seo-index .si-row-missing { background: #fffdf7; }
    .seo-index .si-page { font-weight: 700; color: #1f2937; white-space: nowrap; }
    .seo-index .si-missing { display: inline-block; margin-left: 6px; padding: 1px 8px; border-radius: 999px; background: #fff4e0; color: #d98200; font-size: .68rem; font-weight: 700; }
    .seo-index .si-text { color: #374151; font-size: .9rem; line-height: 1.45; word-break: break-word; }
    .seo-index .si-clamp { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .seo-index .si-empty { color: #c0c6d4; }

    /* Karakter sayacı */
    .seo-index .si-count { display: inline-block; margin-top: 6px; padding: 1px 8px; border-radius: 999px; background: #e6f7ee; color: #17a05d; font-size: .7rem; font-weight: 700; }
    .seo-index .si-count.is-over { background: #fdecea; color: #e74a3b; }

    /* Keywords */
    .seo-index .si-chip { display: inline-block; margin: 0 4px 4px 0; padding: 3px 10px; border-radius: 999px; background: #eaf0ff; color: #3b5bc2; font-size: .78rem; font-weight: 600; }

    /* Eylem butonları */
    .seo-index .si-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; cursor: pointer; transition: transform .15s, background .15s, color .15s; }
    .seo-index .si-action:hover { transform: translateY(-1px); }
    .seo-index .si-action:focus { outline: none; }
    .seo-index .si-edit   { background: #eaf0ff; color: #4e73df; }
    .seo-index .si-edit:hover   { background: #4e73df; color: #fff; text-decoration: none; }
    .seo-index .si-delete { background: #fdecea; color: #e74a3b; }
    .seo-index .si-delete:hover { background: #e74a3b; color: #fff; }
    .seo-index .si-quick-add { background: #eaf0ff; color: #4e73df; border-radius: 10px; font-weight: 600; }
    .seo-index .si-quick-add:hover { background: #4e73df; color: #fff; }
  </style>
@endpush

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    // Silme onayı
    document.querySelectorAll('.seo-index .dltBtn').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var form = this.closest('form');

        if (typeof swal === 'undefined') {
          if (confirm('Silinen veriler geri getirilemez! Emin misiniz?')) { form.submit(); }
          return;
        }

        swal({
          title: 'Emin misiniz?',
          text: 'Silinen veriler geri getirilemez!',
          icon: 'warning',
          buttons: ['Vazgeç', 'Evet, sil'],
          dangerMode: true,
        }).then(function (willDelete) {
          if (willDelete) { form.submit(); }
        });
      });
    });
  </script>
@endpush
