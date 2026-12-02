@extends('backend.layouts.master')

@section('main-content')
<div class="message-show">

  @include('backend.layouts.notification')

  <div class="card ms-card mb-4">
    {{-- Üst Başlık ve Hızlı Aksiyonlar --}}
    <div class="ms-header">
      <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
        <a href="{{ route('message.index') }}" class="ms-back-btn" title="Mesaj listesine dön">
          <i class="fas fa-arrow-left mr-1"></i> Geri Dön
        </a>
        <div>
          <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <h5 class="mb-0 font-weight-bold text-dark">
              {{ $message ? $message->ad_soyad : 'Mesaj Detayı' }}
            </h5>
            @if($message)
              <span class="ms-status is-read">
                <i class="fas fa-check-double mr-1"></i>Okundu
              </span>
            @endif
          </div>
          @if($message && $message->created_at)
            <small class="text-muted">
              <i class="far fa-clock mr-1"></i>{{ $message->created_at->format('d.m.Y H:i') }}
              ({{ $message->created_at->diffForHumans() }})
            </small>
          @endif
        </div>
      </div>

      @if($message)
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          @if($message->e_posta)
            <a href="mailto:{{ $message->e_posta }}?subject=Re: İletişim Formu Mesajınız"
               class="btn btn-primary ms-reply-btn">
              <i class="fas fa-reply mr-1"></i> E-Posta ile Yanıtla
            </a>
          @endif

          <form method="POST" action="{{ route('message.destroy', [$message->id]) }}" class="m-0">
            @csrf
            @method('delete')
            <button type="submit"
                    class="ms-action ms-delete dltBtn"
                    data-id="{{ $message->id }}"
                    data-toggle="tooltip"
                    data-placement="bottom"
                    title="Mesajı Sil">
              <i class="fas fa-trash-alt"></i>
            </button>
          </form>
        </div>
      @endif
    </div>

    <div class="card-body pt-2">
      @if($message)
        {{-- Gönderen Bilgi Kartları --}}
        <div class="row ms-meta-grid mb-4">
          <div class="col-md-4 mb-2 mb-md-0">
            <div class="ms-meta-box">
              <div class="ms-meta-icon is-blue">
                <i class="far fa-user"></i>
              </div>
              <div>
                <span class="ms-meta-label">Ad Soyad</span>
                <div class="ms-meta-value">{{ $message->ad_soyad ?: '—' }}</div>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-2 mb-md-0">
            <div class="ms-meta-box">
              <div class="ms-meta-icon is-indigo">
                <i class="far fa-envelope"></i>
              </div>
              <div class="text-truncate">
                <span class="ms-meta-label">E-Posta Adresi</span>
                @if($message->e_posta)
                  <a href="mailto:{{ $message->e_posta }}" class="ms-meta-link text-truncate d-block">
                    {{ $message->e_posta }}
                  </a>
                @else
                  <div class="ms-meta-value">—</div>
                @endif
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="ms-meta-box">
              <div class="ms-meta-icon is-green">
                <i class="fas fa-phone-alt"></i>
              </div>
              <div>
                <span class="ms-meta-label">Telefon Numarası</span>
                @if($message->telefon)
                  <a href="tel:{{ $message->telefon }}" class="ms-meta-link">
                    {{ $message->telefon }}
                  </a>
                @else
                  <div class="ms-meta-value">—</div>
                @endif
              </div>
            </div>
          </div>
        </div>

        {{-- Mesaj İçerik Kutusu --}}
        <div class="ms-content-wrap">
          <div class="ms-content-header">
            <span><i class="far fa-comment-alt mr-1"></i> Mesaj İçeriği</span>
            @if($message->read_at)
              <small class="text-muted">
                Okunma: {{ \Carbon\Carbon::parse($message->read_at)->format('d.m.Y H:i') }}
              </small>
            @endif
          </div>
          <div class="ms-content-body">{{ $message->message ?: 'Mesaj içeriği bulunmuyor.' }}</div>
        </div>
      @else
        {{-- Kayıt Bulunamadı Durumu --}}
        <div class="text-center py-5">
          <i class="far fa-envelope-open fa-2x mb-2 text-muted"></i>
          <p class="mb-2 font-weight-bold text-dark">Mesaj bulunamadı</p>
          <a href="{{ route('message.index') }}" class="btn btn-sm btn-primary ms-reply-btn">
            Mesaj Listesine Dön
          </a>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('styles')
  <style>
    .message-show .ms-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
      overflow: hidden;
    }
    .message-show .ms-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 20px 24px 16px;
      flex-wrap: wrap;
      border-bottom: 1px solid #f0f2f8;
      margin-bottom: 12px;
    }
    .message-show .ms-back-btn {
      display: inline-flex;
      align-items: center;
      padding: 7px 14px;
      border-radius: 10px;
      background: #f3f5fa;
      color: #4b5563;
      font-size: .84rem;
      font-weight: 600;
      text-decoration: none;
      transition: background .15s, color .15s;
    }
    .message-show .ms-back-btn:hover {
      background: #e5e9f4;
      color: #1f2937;
      text-decoration: none;
    }
    .message-show .ms-status.is-read {
      display: inline-flex;
      align-items: center;
      padding: 3px 10px;
      border-radius: 999px;
      background: #e6f7ee;
      color: #17a05d;
      font-size: .74rem;
      font-weight: 700;
    }
    .message-show .ms-reply-btn {
      border-radius: 10px;
      font-weight: 600;
      font-size: .85rem;
      padding: 8px 16px;
    }

    /* Gönderen Bilgi Kartları */
    .message-show .ms-meta-box {
      display: flex;
      align-items: center;
      gap: 12px;
      background: #f7f8fc;
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      padding: 14px 16px;
      height: 100%;
    }
    .message-show .ms-meta-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .95rem;
      flex-shrink: 0;
    }
    .message-show .ms-meta-icon.is-blue {
      background: #eaf0ff;
      color: #4e73df;
    }
    .message-show .ms-meta-icon.is-indigo {
      background: #eef2ff;
      color: #4f46e5;
    }
    .message-show .ms-meta-icon.is-green {
      background: #e6f7ee;
      color: #17a05d;
    }
    .message-show .ms-meta-label {
      display: block;
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .04em;
      color: #6b7280;
      font-weight: 700;
      margin-bottom: 2px;
    }
    .message-show .ms-meta-value,
    .message-show .ms-meta-link {
      font-size: .92rem;
      font-weight: 700;
      color: #1f2937;
      text-decoration: none;
    }
    .message-show .ms-meta-link:hover {
      color: #4e73df;
      text-decoration: underline;
    }

    /* Mesaj İçerik Alanı */
    .message-show .ms-content-wrap {
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      overflow: hidden;
    }
    .message-show .ms-content-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 18px;
      background: #f7f8fc;
      border-bottom: 1px solid #e8ebf3;
      color: #6b7280;
      font-size: .75rem;
      text-transform: uppercase;
      letter-spacing: .04em;
      font-weight: 700;
    }
    .message-show .ms-content-body {
      padding: 22px 24px;
      background: #fff;
      color: #1f2937;
      font-size: .96rem;
      line-height: 1.7;
      white-space: pre-line;
      min-height: 160px;
    }

    /* Silme Butonu */
    .message-show .ms-action {
      width: 36px;
      height: 36px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 0;
      border-radius: 10px;
      cursor: pointer;
      transition: transform .15s, background .15s, color .15s;
    }
    .message-show .ms-action:hover {
      transform: translateY(-1px);
    }
    .message-show .ms-action:focus {
      outline: none;
    }
    .message-show .ms-delete {
      background: #fdecea;
      color: #e74a3b;
    }
    .message-show .ms-delete:hover {
      background: #e74a3b;
      color: #fff;
    }
  </style>
@endpush

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.message-show .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen mesaj geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen mesaj kalıcı olarak kaldırılacaktır!',
            icon: 'warning',
            buttons: ['Vazgeç', 'Evet, sil'],
            dangerMode: true,
          }).then(function (willDelete) {
            if (willDelete) {
              form.submit();
            }
          });
        });
      });
    });
  </script>
@endpush
