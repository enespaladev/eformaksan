<?php $__env->startSection('title', 'Admin Profile'); ?>

<?php $__env->startSection('main-content'); ?>
<div class="user-profile">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card up-card mb-4">
    
    <div class="up-header">
      <div>
        <h5 class="mb-1 font-weight-bold text-dark">Kullanıcı Profili</h5>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb up-breadcrumb mb-0 p-0 bg-transparent">
            <li class="breadcrumb-item"><a href="<?php echo e(route('admin')); ?>">Yönetim Paneli</a></li>
            <li class="breadcrumb-item active" aria-current="page">Profil</li>
          </ol>
        </nav>
      </div>

      <button type="submit" form="profile-update-form" class="btn btn-success up-save-btn">
        <i class="fas fa-save mr-1"></i> Profili Güncelle
      </button>
    </div>

    <div class="card-body pt-2">
      <div class="row">
        
        <div class="col-lg-4 mb-4 mb-lg-0">
          <div class="up-profile-box">
            <div class="up-cover" style="background-image: url('<?php echo e(asset('backend/img/background.jpg')); ?>');"></div>

            <div class="up-avatar-wrap">
              <img class="up-avatar"
                   src="<?php echo e($profile->photo ?: asset('backend/img/avatar.png')); ?>"
                   alt="<?php echo e($profile->name); ?>">
            </div>

            <div class="up-profile-body text-center">
              <h5 class="font-weight-bold text-dark mb-1"><?php echo e($profile->name); ?></h5>
              <p class="text-muted small mb-3"><?php echo e($profile->email); ?></p>

              <span class="up-role-badge <?php echo e($profile->role === 'admin' ? 'is-admin' : 'is-user'); ?>">
                <i class="fas fa-hammer mr-1"></i>
                <?php echo e($profile->role === 'admin' ? 'Yönetici' : 'Pazarlama'); ?>

              </span>

              <div class="up-info-list text-left mt-4">
                <div class="up-info-item">
                  <span class="up-info-label"><i class="far fa-user mr-1"></i> Ad Soyad</span>
                  <span class="up-info-val"><?php echo e($profile->name); ?></span>
                </div>
                <div class="up-info-item">
                  <span class="up-info-label"><i class="far fa-envelope mr-1"></i> E-Posta</span>
                  <span class="up-info-val text-truncate"><?php echo e($profile->email); ?></span>
                </div>
                <?php if($profile->created_at): ?>
                  <div class="up-info-item mb-0">
                    <span class="up-info-label"><i class="far fa-calendar-alt mr-1"></i> Üyelik</span>
                    <span class="up-info-val"><?php echo e($profile->created_at->format('d.m.Y')); ?></span>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        
        <div class="col-lg-8">
          <div class="up-section h-100">
            <div class="up-section-title">
              <i class="fas fa-user-edit text-primary mr-1"></i> Profil Bilgilerini Düzenle
            </div>

            <form id="profile-update-form" method="POST" action="<?php echo e(route('profile-update', $profile->id)); ?>">
              <?php echo csrf_field(); ?>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="inputTitle" class="up-label">Ad Soyad <span class="text-danger">*</span></label>
                    <input id="inputTitle" type="text" name="name" placeholder="Ad Soyad Giriniz"
                           value="<?php echo e(old('name', $profile->name)); ?>" class="form-control up-input">
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="inputEmail" class="up-label">E-Posta Adresi</label>
                    <input id="inputEmail" disabled type="email" name="email"
                           value="<?php echo e($profile->email); ?>" class="form-control up-input bg-light">
                    <small class="text-muted">Güvenlik nedeniyle e-posta adresi değiştirilemez.</small>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="role" class="up-label">Rol <span class="text-danger">*</span></label>
                    <select id="role" name="role" class="form-control up-input">
                      <option value="">-- Rol Seçiniz --</option>
                      <option value="admin" <?php echo e(old('role', $profile->role) == 'admin' ? 'selected' : ''); ?>>Yönetici</option>
                      <option value="user" <?php echo e(old('role', $profile->role) == 'user' ? 'selected' : ''); ?>>Pazarlama</option>
                    </select>
                    <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="thumbnail" class="up-label">Profil Fotoğrafı</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary up-lfm-btn">
                          <i class="fas fa-image mr-1"></i> Seç
                        </a>
                      </div>
                      <input id="thumbnail" class="form-control up-input" type="text" name="photo"
                             value="<?php echo e(old('photo', $profile->photo)); ?>">
                    </div>
                    <div id="holder" class="up-preview-holder"></div>
                    <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>
              </div>

              <div class="up-footer mt-4">
                <button type="submit" class="btn btn-success up-save-btn">
                  <i class="fas fa-save mr-1"></i> Değişiklikleri Kaydet
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .user-profile .up-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .user-profile .up-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; border-bottom: 1px solid #f0f2f8; margin-bottom: 12px; }
    .user-profile .up-breadcrumb { font-size: .82rem; }
    .user-profile .up-breadcrumb a { color: #6b7280; text-decoration: none; }
    .user-profile .up-breadcrumb a:hover { color: #4e73df; }
    .user-profile .up-breadcrumb .active { color: #4e73df; font-weight: 600; }
    .user-profile .up-save-btn { border-radius: 10px; font-weight: 600; padding: 8px 18px; font-size: .88rem; }

    /* Sol Profil Kartı */
    .user-profile .up-profile-box { border: 1px solid #e8ebf3; border-radius: 12px; overflow: hidden; background: #fff; height: 100%; }
    .user-profile .up-cover { height: 115px; background-size: cover; background-position: center; background-color: #4e73df; }
    .user-profile .up-avatar-wrap { margin-top: -46px; text-align: center; }
    .user-profile .up-avatar { width: 92px; height: 92px; border-radius: 50%; object-fit: cover; border: 4px solid #fff; box-shadow: 0 3px 12px rgba(20, 30, 60, .14); background: #fff; }
    .user-profile .up-profile-body { padding: 14px 20px 22px; }
    .user-profile .up-role-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 999px; font-size: .78rem; font-weight: 700; }
    .user-profile .up-role-badge.is-admin { background: #eef2ff; color: #4f46e5; }
    .user-profile .up-role-badge.is-user { background: #eaf0ff; color: #3b5bc2; }

    .user-profile .up-info-list { background: #f7f8fc; border: 1px solid #e8ebf3; border-radius: 10px; padding: 12px 14px; }
    .user-profile .up-info-item { display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: .82rem; margin-bottom: 8px; }
    .user-profile .up-info-label { color: #6b7280; font-weight: 600; white-space: nowrap; }
    .user-profile .up-info-val { color: #1f2937; font-weight: 700; }

    /* Sağ Form Alanı */
    .user-profile .up-section { background: #fbfcff; border: 1px solid #e8ebf3; border-radius: 12px; padding: 18px 20px; display: flex; flex-direction: column; }
    .user-profile .up-section-title { font-size: .82rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid #eef1f8; }
    .user-profile .up-label { font-size: .84rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
    .user-profile .up-input { border-radius: 9px; border: 1px solid #dce1ee; font-size: .88rem; transition: border-color .15s, box-shadow .15s; }
    .user-profile .up-input:focus { border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }
    .user-profile .up-lfm-btn { border-radius: 9px 0 0 9px; font-weight: 600; font-size: .84rem; display: inline-flex; align-items: center; }
    .user-profile .up-preview-holder img { margin-top: 10px; max-height: 72px; border-radius: 50%; border: 2px solid #e8ebf3; }
    .user-profile .up-footer { display: flex; justify-content: flex-end; margin-top: auto; padding-top: 16px; border-top: 1px solid #eef1f8; }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
  <script>
    $('#lfm').filemanager('image');
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/users/profile.blade.php ENDPATH**/ ?>