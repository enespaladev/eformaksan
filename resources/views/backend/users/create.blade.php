@extends('backend.layouts.master')

@section('main-content')
<div class="user-form">

  @include('backend.layouts.notification')

  <div class="card uf-card mb-4">
    {{-- Üst Başlık --}}
    <div class="uf-header">
      <div class="d-flex align-items-center" style="gap: 12px;">
        <a href="{{ route('users.index') }}" class="uf-back-btn" title="Kullanıcı listesine dön">
          <i class="fas fa-arrow-left mr-1"></i> Geri
        </a>
        <div>
          <h5 class="mb-0 font-weight-bold text-dark">Yeni Kullanıcı Ekle</h5>
          <small class="text-muted">Yönetim paneli için yeni kullanıcı hesabı ve yetkilerini tanımlayın</small>
        </div>
      </div>

      <div class="d-flex align-items-center" style="gap: 8px;">
        <button type="reset" form="user-create-form" class="btn btn-light uf-reset-btn">
          <i class="fas fa-undo mr-1"></i> Sıfırla
        </button>
        <button type="submit" form="user-create-form" class="btn btn-primary uf-save-btn">
          <i class="fas fa-check mr-1"></i> Kullanıcıyı Kaydet
        </button>
      </div>
    </div>

    <div class="card-body pt-2">
      <form id="user-create-form" method="post" action="{{ route('users.store') }}">
        @csrf

        <div class="row">
          {{-- Sol Sütun: Hesap ve Yetki Bilgileri --}}
          <div class="col-lg-8 mb-3 mb-lg-0">
            <div class="uf-section h-100">
              <div class="uf-section-title">
                <i class="far fa-user text-primary mr-1"></i> Hesap Bilgileri
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="inputTitle" class="uf-label">Ad Soyad <span class="text-danger">*</span></label>
                    <input id="inputTitle" type="text" name="name" placeholder="Örn: Ahmet Yılmaz"
                           value="{{ old('name') }}" class="form-control uf-input">
                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="inputEmail" class="uf-label">E-Posta Adresi <span class="text-danger">*</span></label>
                    <input id="inputEmail" type="email" name="email" placeholder="ornek@domain.com"
                           value="{{ old('email') }}" class="form-control uf-input">
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="inputPassword" class="uf-label">Şifre <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <input id="inputPassword" type="password" name="password" placeholder="••••••••"
                             class="form-control uf-input uf-pass-input">
                      <div class="input-group-append">
                        <button type="button" class="btn uf-eye-btn" id="toggleUserPass" title="Şifreyi Göster/Gizle">
                          <i class="far fa-eye"></i>
                        </button>
                      </div>
                    </div>
                    @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="role" class="uf-label">Kullanıcı Rolü <span class="text-danger">*</span></label>
                    <select id="role" name="role" class="form-control uf-input">
                      <option value="">-- Rol Seçiniz --</option>
                      <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Yönetici (Admin)</option>
                      <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Kullanıcı (User)</option>
                    </select>
                    @error('role') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-0">
                    <label for="status" class="uf-label">Hesap Durumu <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-control uf-input">
                      <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                      <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Pasif</option>
                    </select>
                    @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- Sağ Sütun: Profil Fotoğrafı --}}
          <div class="col-lg-4">
            <div class="uf-section h-100">
              <div class="uf-section-title">
                <i class="far fa-image text-success mr-1"></i> Profil Fotoğrafı
              </div>

              <div class="text-center mb-3">
                <div id="holder" class="uf-avatar-preview">
                  <img src="{{ old('photo') ?: asset('backend/img/avatar.png') }}" alt="Profil Önizleme">
                </div>
              </div>

              <div class="form-group mb-0">
                <label for="thumbnail" class="uf-label">Görsel Seçimi</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary uf-lfm-btn">
                      <i class="fas fa-image mr-1"></i> Seç
                    </a>
                  </div>
                  <input id="thumbnail" class="form-control uf-input" type="text" name="photo"
                         value="{{ old('photo') }}" placeholder="Dosya yolu...">
                </div>
                @error('photo') <span class="text-danger small">{{ $message }}</span> @enderror
              </div>
            </div>
          </div>
        </div>

        {{-- Alt Kaydet Çubuğu --}}
        <div class="uf-footer mt-4">
          <button type="reset" class="btn btn-light uf-reset-btn">
            <i class="fas fa-undo mr-1"></i> Sıfırla
          </button>
          <button type="submit" class="btn btn-primary uf-save-btn">
            <i class="fas fa-check mr-1"></i> Kullanıcıyı Kaydet
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('styles')
  <style>
    .user-form .uf-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .user-form .uf-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; border-bottom: 1px solid #f0f2f8; margin-bottom: 10px; }
    .user-form .uf-back-btn { display: inline-flex; align-items: center; padding: 7px 13px; border-radius: 10px; background: #f3f5fa; color: #4b5563; font-size: .84rem; font-weight: 600; text-decoration: none; transition: all .15s; }
    .user-form .uf-back-btn:hover { background: #e5e9f4; color: #1f2937; text-decoration: none; }
    .user-form .uf-save-btn,
    .user-form .uf-reset-btn { border-radius: 10px; font-weight: 600; padding: 8px 18px; font-size: .88rem; }

    .user-form .uf-section { background: #fbfcff; border: 1px solid #e8ebf3; border-radius: 12px; padding: 18px 20px; }
    .user-form .uf-section-title { font-size: .82rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #eef1f8; }
    .user-form .uf-label { font-size: .84rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
    .user-form .uf-input { border-radius: 9px; border: 1px solid #dce1ee; font-size: .88rem; transition: border-color .15s, box-shadow .15s; }
    .user-form .uf-input:focus { border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }
    .user-form .uf-pass-input { border-radius: 9px 0 0 9px; }
    .user-form .uf-eye-btn { border: 1px solid #dce1ee; border-left: 0; border-radius: 0 9px 9px 0; background: #f3f5fa; color: #6b7280; padding: 0 12px; }
    .user-form .uf-lfm-btn { border-radius: 9px 0 0 9px; font-weight: 600; font-size: .84rem; display: inline-flex; align-items: center; }

    .user-form .uf-avatar-preview img { width: 92px; height: 92px; border-radius: 50%; object-fit: cover; border: 3px solid #fff; box-shadow: 0 2px 10px rgba(20, 30, 60, .12); }
    .user-form .uf-footer { display: flex; justify-content: flex-end; gap: 10px; padding-top: 16px; border-top: 1px solid #eef1f8; }
  </style>
@endpush

@push('scripts')
  <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
  <script>
    $('#lfm').filemanager('image');

    document.addEventListener('DOMContentLoaded', function () {
      var toggleBtn = document.getElementById('toggleUserPass');
      var passInput = document.getElementById('inputPassword');
      if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', function () {
          var isPassword = passInput.type === 'password';
          passInput.type = isPassword ? 'text' : 'password';
          this.innerHTML = isPassword ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
        });
      }
    });
  </script>
@endpush
