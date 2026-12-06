<?php
  $langs = [
    'tab1' => ['code' => 'tr', 'name' => 'Türkçe (TR)', 'dir' => 'ltr', 'required' => true],
    'tab2' => ['code' => 'en', 'name' => 'English (EN)', 'dir' => 'ltr', 'required' => false],
    'tab3' => ['code' => 'ru', 'name' => 'Русский (RU)', 'dir' => 'ltr', 'required' => false],
    'tab4' => ['code' => 'ar', 'name' => 'العربية (AR)', 'dir' => 'rtl', 'required' => false],
  ];
?>

<?php $__env->startSection('main-content'); ?>
<div class="post-tag-form">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card ptf-card mb-4">
    
    <div class="ptf-header">
      <div class="d-flex align-items-center" style="gap: 12px;">
        <a href="<?php echo e(route('post-tag.index')); ?>" class="ptf-back-btn" title="Etiket listesine dön">
          <i class="fas fa-arrow-left mr-1"></i> Geri
        </a>
        <div>
          <h5 class="mb-0 font-weight-bold text-dark">Etiket Ekle</h5>
          <small class="text-muted">Tüm dillerde blog etiket adını ve yayın durumunu tanımlayın</small>
        </div>
      </div>

      <div class="d-flex align-items-center" style="gap: 8px;">
        <button type="reset" form="post-tag-create-form" class="btn btn-light ptf-reset-btn">
          <i class="fas fa-undo mr-1"></i> Sıfırla
        </button>
        <button type="submit" form="post-tag-create-form" class="btn btn-primary ptf-save-btn">
          <i class="fas fa-check mr-1"></i> Etiketi Kaydet
        </button>
      </div>
    </div>

    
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
      <form id="post-tag-create-form" method="post" action="<?php echo e(route('post-tag.store')); ?>">
        <?php echo csrf_field(); ?>

        
        <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tabKey => $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $c = $lang['code']; ?>
          <div id="<?php echo e($tabKey); ?>-content"
               class="tab-content <?php echo e($tabKey === 'tab1' ? '' : 'hidden'); ?>"
               dir="<?php echo e($lang['dir']); ?>">
            <div class="ptf-section mb-4">
              <div class="ptf-section-title">
                <i class="fas fa-tag text-primary mr-1"></i> Etiket Adı — <?php echo e($lang['name']); ?>

              </div>

              <div class="form-group mb-0">
                <label for="title_<?php echo e($c); ?>" class="ptf-label">
                  Etiket (<?php echo e(strtoupper($c)); ?>)
                  <?php if($lang['required']): ?> <span class="text-danger">*</span> <?php endif; ?>
                </label>
                <input id="title_<?php echo e($c); ?>" type="text" name="title_<?php echo e($c); ?>"
                       placeholder="Etiket giriniz (<?php echo e(strtoupper($c)); ?>)"
                       value="<?php echo e(old('title_' . $c)); ?>" class="form-control ptf-input">
                <?php $__errorArgs = ['title_' . $c];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <span class="text-danger small"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <div class="ptf-section">
          <div class="ptf-section-title">
            <i class="fas fa-toggle-on text-success mr-1"></i> Yayın Ayarları
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-0">
                <label for="status" class="ptf-label">Durum <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-control ptf-input">
                  <option value="active" <?php echo e(old('status', 'active') == 'active' ? 'selected' : ''); ?>>Aktif</option>
                  <option value="inactive" <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>Pasif</option>
                </select>
                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <span class="text-danger small"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>
        </div>

        
        <div class="ptf-footer mt-4">
          <button type="reset" class="btn btn-light ptf-reset-btn">
            <i class="fas fa-undo mr-1"></i> Sıfırla
          </button>
          <button type="submit" class="btn btn-primary ptf-save-btn">
            <i class="fas fa-check mr-1"></i> Etiketi Kaydet
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .post-tag-form .hidden { display: none; }
    .post-tag-form .ptf-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .post-tag-form .ptf-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .post-tag-form .ptf-back-btn { display: inline-flex; align-items: center; padding: 7px 13px; border-radius: 10px; background: #f3f5fa; color: #4b5563; font-size: .84rem; font-weight: 600; text-decoration: none; transition: all .15s; }
    .post-tag-form .ptf-back-btn:hover { background: #e5e9f4; color: #1f2937; text-decoration: none; }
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('backend/js/tab.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/enes/eformaksan/resources/views/backend/posttag/create.blade.php ENDPATH**/ ?>