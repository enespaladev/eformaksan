<?php
  $isActive = ($mail->status ?? 'inactive') === 'active';
?>

<?php $__env->startSection('main-content'); ?>
<div class="mail-settings">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card ms-card mb-4">
    
    <div class="ms-header">
      <div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          <h5 class="mb-0 font-weight-bold text-dark">Mail Ayarları</h5>
          <?php if($isActive): ?>
            <span class="ms-status is-active">
              <span class="ms-dot is-green"></span>Sistem Aktif
            </span>
          <?php else: ?>
            <span class="ms-status is-inactive">
              <span class="ms-dot is-amber"></span>Sistem Pasif
            </span>
          <?php endif; ?>
        </div>
        <small class="text-muted">Form bildirimleri ve sistem e-postaları için SMTP / sürücü yapılandırması</small>
      </div>

      <button type="submit" form="mail-settings-form" class="btn btn-primary ms-save-btn">
        <i class="fas fa-check mr-1"></i> Ayarları Kaydet
      </button>
    </div>

    <div class="card-body pt-2">
      <form id="mail-settings-form" action="<?php echo e(route('mailsettings.update')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        
        <div class="ms-section mb-4">
          <div class="ms-section-title">
            <i class="fas fa-sliders-h text-primary mr-1"></i> Genel Sürücü ve Durum
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-md-0">
                <label for="mail_transport" class="ms-label">Mail Sürücüsü (Transport)</label>
                <select id="mail_transport" class="form-control ms-input aiz-selectpicker"
                        name="mail_transport" onchange="checkMailDriver()">
                  <option value="smtp" <?php echo e($mail->mail_transport == 'smtp' ? 'selected' : ''); ?>>SMTP (Önerilen)</option>
                  <option value="sendmail" <?php echo e($mail->mail_transport == 'sendmail' ? 'selected' : ''); ?>>SendMail</option>
                  <option value="mailgun" <?php echo e($mail->mail_transport == 'mailgun' ? 'selected' : ''); ?>>Mailgun</option>
                </select>
                <?php $__errorArgs = ['mail_transport'];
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
              <div class="form-group mb-0">
                <label for="mail_status" class="ms-label">Mail Sunucu Durumu</label>
                <select id="mail_status" name="status" class="form-control ms-input">
                  <option value="active" <?php echo e($mail->status == 'active' ? 'selected' : ''); ?>>Aktif (Mail Gönderimi Açık)</option>
                  <option value="inactive" <?php echo e($mail->status == 'inactive' ? 'selected' : ''); ?>>Pasif (Mail Gönderimi Kapalı)</option>
                </select>
                <?php $__errorArgs = ['status'];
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
        </div>

        
        <div id="smtp">
          <div class="ms-section mb-4">
            <div class="ms-section-title">
              <i class="fas fa-server text-info mr-1"></i> Sunucu ve Kimlik Doğrulama Bilgileri
            </div>
            <div class="row">
              <div class="col-md-5">
                <div class="form-group">
                  <label for="mail_host" class="ms-label">Mail Sunucu Adresi (Host)</label>
                  <input id="mail_host" type="text" class="form-control ms-input" name="mail_host"
                         value="<?php echo e(old('mail_host', $mail->mail_host)); ?>" placeholder="Örn: mail.siteadiniz.com">
                  <?php $__errorArgs = ['mail_host'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>

              <div class="col-md-3 col-sm-6">
                <div class="form-group">
                  <label for="mail_port" class="ms-label">Mail Port</label>
                  <input id="mail_port" type="text" class="form-control ms-input" name="mail_port"
                         value="<?php echo e(old('mail_port', $mail->mail_port)); ?>" placeholder="587 veya 465">
                  <?php $__errorArgs = ['mail_port'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>

              <div class="col-md-4 col-sm-6">
                <div class="form-group">
                  <label for="mail_encryption" class="ms-label">Şifreleme Tipi</label>
                  <select id="mail_encryption" name="mail_encryption" class="form-control ms-input select2 form-select">
                    <option value="tls" <?php echo e($mail->mail_encryption == 'tls' ? 'selected' : ''); ?>>TLS (Genellikle Port 587)</option>
                    <option value="ssl" <?php echo e($mail->mail_encryption == 'ssl' ? 'selected' : ''); ?>>SSL (Genellikle Port 465)</option>
                  </select>
                  <?php $__errorArgs = ['mail_encryption'];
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
                <div class="form-group mb-md-0">
                  <label for="mail_username" class="ms-label">Mail Kullanıcı Adı</label>
                  <input id="mail_username" type="text" class="form-control ms-input" name="mail_username"
                         value="<?php echo e(old('mail_username', $mail->mail_username)); ?>" placeholder="Örn: info@siteadiniz.com">
                  <?php $__errorArgs = ['mail_username'];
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
                <div class="form-group mb-0">
                  <label for="mail_password" class="ms-label">Mail Şifre</label>
                  <div class="input-group">
                    <input id="mail_password" type="password" class="form-control ms-input ms-pass-input"
                           name="mail_password" value="<?php echo e(old('mail_password', $mail->mail_password)); ?>"
                           placeholder="••••••••••••">
                    <div class="input-group-append">
                      <button type="button" class="btn ms-eye-btn" id="toggleMailPass" title="Şifreyi Göster/Gizle">
                        <i class="far fa-eye"></i>
                      </button>
                    </div>
                  </div>
                  <?php $__errorArgs = ['mail_password'];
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
          </div>

          
          <div class="ms-section">
            <div class="ms-section-title">
              <i class="far fa-paper-plane text-success mr-1"></i> Gönderici Kimlik Bilgileri
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group mb-md-0">
                  <label for="mail_from" class="ms-label">Gönderici E-Posta Adresi (From Address)</label>
                  <input id="mail_from" type="email" class="form-control ms-input" name="mail_from"
                         value="<?php echo e(old('mail_from', $mail->mail_from)); ?>" placeholder="Örn: noreply@siteadiniz.com">
                  <?php $__errorArgs = ['mail_from'];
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
                <div class="form-group mb-0">
                  <label for="mail_name" class="ms-label">Gönderici Görünen Adı (From Name)</label>
                  <input id="mail_name" type="text" class="form-control ms-input" name="mail_name"
                         value="<?php echo e(old('mail_name', $mail->mail_name)); ?>" placeholder="Örn: Firma Adı">
                  <?php $__errorArgs = ['mail_name'];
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
          </div>
        </div>

        
        <div class="ms-footer mt-4">
          <button type="submit" class="btn btn-primary ms-save-btn">
            <i class="fas fa-check mr-1"></i> Ayarları Kaydet
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .mail-settings .ms-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
      overflow: hidden;
    }
    .mail-settings .ms-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 20px 24px 16px;
      flex-wrap: wrap;
      border-bottom: 1px solid #f0f2f8;
      margin-bottom: 10px;
    }
    .mail-settings .ms-save-btn {
      border-radius: 10px;
      font-weight: 600;
      padding: 8px 18px;
      font-size: .88rem;
    }

    /* Durum Rozeti */
    .mail-settings .ms-status {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: .75rem;
      font-weight: 700;
    }
    .mail-settings .ms-status.is-active {
      background: #e6f7ee;
      color: #17a05d;
    }
    .mail-settings .ms-status.is-inactive {
      background: #fff4e0;
      color: #d98200;
    }
    .mail-settings .ms-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
    }
    .mail-settings .ms-dot.is-green {
      background: #17a05d;
    }
    .mail-settings .ms-dot.is-amber {
      background: #f59e0b;
    }

    /* Bölüm Kutuları */
    .mail-settings .ms-section {
      background: #fbfcff;
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      padding: 18px 20px;
    }
    .mail-settings .ms-section-title {
      font-size: .82rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
      color: #4b5563;
      margin-bottom: 14px;
      padding-bottom: 10px;
      border-bottom: 1px solid #eef1f8;
    }

    /* Input ve Butonlar */
    .mail-settings .ms-label {
      font-size: .84rem;
      font-weight: 600;
      color: #374151;
      margin-bottom: 5px;
    }
    .mail-settings .ms-input {
      border-radius: 9px;
      border: 1px solid #dce1ee;
      font-size: .88rem;
      transition: border-color .15s, box-shadow .15s;
    }
    .mail-settings .ms-input:focus {
      border-color: #4e73df;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, .12);
    }
    .mail-settings .ms-pass-input {
      border-radius: 9px 0 0 9px;
    }
    .mail-settings .ms-eye-btn {
      border: 1px solid #dce1ee;
      border-left: 0;
      border-radius: 0 9px 9px 0;
      background: #f3f5fa;
      color: #6b7280;
      padding: 0 12px;
      transition: color .15s, background .15s;
    }
    .mail-settings .ms-eye-btn:hover {
      background: #e5e9f4;
      color: #1f2937;
    }
    .mail-settings .ms-eye-btn:focus {
      box-shadow: none;
    }
    .mail-settings .ms-footer {
      display: flex;
      justify-content: flex-end;
      padding-top: 16px;
      border-top: 1px solid #eef1f8;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script>
    function checkMailDriver() {
      var driver = document.getElementById('mail_transport').value;
      var smtpSection = document.getElementById('smtp');
      if (smtpSection) {
        smtpSection.style.display = (driver === 'sendmail') ? 'none' : 'block';
      }
    }

    document.addEventListener('DOMContentLoaded', function () {
      checkMailDriver();

      var toggleBtn = document.getElementById('toggleMailPass');
      var passInput = document.getElementById('mail_password');
      if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', function () {
          var isPassword = passInput.type === 'password';
          passInput.type = isPassword ? 'text' : 'password';
          this.innerHTML = isPassword ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
        });
      }
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/mailsettings.blade.php ENDPATH**/ ?>