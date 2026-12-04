@extends('backend.layouts.master')

@section('main-content')
<div class="user-form">

  @include('backend.layouts.notification')

  <div class="card uf-card mb-4">
    {{-- Üst Başlık --}}
    <div class="uf-header">
      <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
        <a href="{{ route('users.index') }}" class="uf-back-btn" title="Kullanıcı listesine dön">
          <i class="fas fa-arrow-left mr-1"></i> Geri
        </a>
        <div>
          <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <h5 class="mb-0 font-weight-bold text-dark">Kullanıcıyı Düzenle</h5>
            <span class="uf-id-pill">#{{ $user->id }}</span>
          </div>
          <small class="text-muted">{{ $user->name }} ({{ $user->email }})</small>
        </div>
      </div>

      <button type="submit" form="user-edit-form" class="btn btn-success uf-save-btn">
        <i class="fas fa-save mr-1"></i> Değişiklikleri Kaydet
      </button>
    </div>

    <div class="card-body pt-2">
      <form id="user-edit-form" method="post" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PATCH')

        <div class="row">
          {{-- Sol Sütun: Hesap ve Yetki Bilgileri --}}
          <div class="col-lg-8 mb-3 mb-lg-0">
            <div class="uf-section h-100">
              <div class="uf-section-title">
                <i class="far fa-user text-primary mr-1"></i> Hesap & Yetki Bilgileri
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="inputTitle" class="uf-label">Ad Soyad <span class="text-danger">*</span></label>
                    <input id="inputTitle" type="text" name="name" placeholder="Ad Soyad Giriniz"
                           value="{{ old('name', $user->name) }}" class="form-control uf-input">
                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="inputEmail" class="uf-label">E-Posta Adresi <span class="text-danger">*</span></label>
                    <input id="inputEmail" type="email" name="email" placeholder="E-Posta Giriniz"
                           value="{{ old('email', $user->email) }}" class="form-control uf-input">
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-md-0">
                    <label for="role" class="uf-label">Kullanıcı Rolü <span class="text-danger">*</span></label>
                    <select id="role" name="role" class="form-control uf-input">
                      <option value="">-- Rol Seçiniz --</option>
                      <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Yönetici (Admin)</option>
                      <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Kullanıcı (User)</option>
                    </select>
                    @error('role') <span class="text-danger small">{{ $message }}</span> @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group mb-0">
                    <label for="status" class="uf-label">Hesap Durumu <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-control uf-input">
                      <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                      <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Pasif</option>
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
                  <img src="{{ old('photo', $user->photo) ?: asset('backend/img/avatar.png') }}" alt="{{ $user->name }}">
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
                         value="{{ old('photo', $user->photo) }}">
                </div>
                @error('photo') <span class="text-danger small">{{ $message }}</span> @enderror
              </div>
            </div>
          </div>
        </div>

        {{-- Alt Kaydet Çubuğu --}}
        <div class="uf-footer mt-4">
          <a href="{{ route('users.index') }}" class="btn btn-light uf-reset-btn">Vazgeç</a>
          <button type="submit" class="btn btn-success uf-save-btn">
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
    .user-form .uf-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .user-form .uf-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; border-bottom: 1px solid #f0f2f8; margin-bottom: 10px; }
    .user-form .uf-back-btn { display: inline-flex; align-items: center; padding: 7px 13px; border-radius: 10px; background: #f3f5fa; color: #4b5563; font-size: .84rem; font-weight: 600; text-decoration: none; transition: all .15s; }
    .user-form .uf-back-btn:hover { background: #e5e9f4; color: #1f2937; text-decoration: none; }
    .user-form .uf-id-pill { padding: 2px 10px; border-radius: 999px; background: #eaf0ff; color: #4e73df; font-size: .75rem; font-weight: 700; }
    .user-form .uf-save-btn,
    .user-form .uf-reset-btn { border-radius: 10px; font-weight: 600; padding: 8px 18px; font-size: .88rem; }

    .user-form .uf-section { background: #fbfcff; border: 1px solid #e8ebf3; border-radius: 12px; padding: 18px 20px; }
    .user-form .uf-section-title { font-size: .82rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #eef1f8; }
    .user-form .uf-label { font-size: .84rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
    .user-form .uf-input { border-radius: 9px; border: 1px solid #dce1ee; font-size: .88rem; transition: border-color .15s, box-shadow .15s; }
    .user-form .uf-input:focus { border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }
    .user-form .uf-lfm-btn { border-radius: 9px 0 0 9px; font-weight: 600; font-size: .84rem; display: inline-flex; align-items: center; }

    .user-form .uf-avatar-preview img { width: 92px; height: 92px; border-radius: 50%; object-fit: cover; border: 3px solid #fff; box-shadow: 0 2px 10px rgba(20, 30, 60, .12); }
    .user-form .uf-footer { display: flex; justify-content: flex-end; gap: 10px; padding-top: 16px; border-top: 1px solid #eef1f8; }
  </style>
@endpush

@push('scripts')
  <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
  <script>
    $('#lfm').filemanager('image');
  </script>
@endpush
