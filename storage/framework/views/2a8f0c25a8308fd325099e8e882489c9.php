<?php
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
?>

<?php $__env->startSection('main-content'); ?>
    <form method="post" action="<?php echo e(route('banner.store')); ?>" class="banner-edit">
        <?php echo csrf_field(); ?>

        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 font-weight-bold">Slider Ekle</h4>
                    <small class="text-muted">Tüm diller için başlık, açıklama ve resim girebilirsiniz.</small>
                </div>
                <a href="<?php echo e(route('banner.index')); ?>" class="btn btn-light border">
                    <i class="fa fa-arrow-left"></i> Geri
                </a>
            </div>

            <div class="row">
                
                <div class="col-lg-8 mb-4">
                    <div class="card be-card">
                        <div class="be-tabs" role="tablist">
                            <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $hasError = $errors->hasAny(['title'.$l['suffix'], 'description'.$l['suffix'], 'photo'.$l['suffix']]); ?>
                                <button type="button" class="be-tab <?php echo e($code === $activeLang ? 'is-active' : ''); ?>"
                                    data-tab="<?php echo e($code); ?>" role="tab">
                                    <span class="fi fi-<?php echo e($l['flag']); ?>"></span>
                                    <span><?php echo e($l['label']); ?></span>
                                    <?php if($hasError): ?>
                                        <span class="be-dot" title="Bu sekmede hata var"></span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="card-body">
                            <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $s = $l['suffix'];
                                    $titleKey = 'title' . $s;
                                    $descKey = 'description' . $s;
                                    $photoKey = 'photo' . $s;
                                    $isRtl = $code === 'ar';
                                ?>

                                <div class="be-pane <?php echo e($code === $activeLang ? 'is-active' : ''); ?>"
                                    data-pane="<?php echo e($code); ?>">

                                    <div class="form-group">
                                        <label for="<?php echo e($titleKey); ?>" class="be-label">
                                            Başlık (<?php echo e(strtoupper($code)); ?>) <span class="text-danger">*</span>
                                        </label>
                                        <input id="<?php echo e($titleKey); ?>" type="text" name="<?php echo e($titleKey); ?>"
                                            value="<?php echo e(old($titleKey)); ?>"
                                            class="form-control form-control-lg <?php $__errorArgs = [$titleKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="Slider başlığı" <?php if($isRtl): ?> dir="rtl" <?php endif; ?>>
                                        <?php $__errorArgs = [$titleKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="form-group">
                                        <label for="<?php echo e($descKey); ?>" class="be-label">Açıklama
                                            (<?php echo e(strtoupper($code)); ?>)
                                        </label>
                                        <textarea id="<?php echo e($descKey); ?>" name="<?php echo e($descKey); ?>" rows="5"
                                            class="form-control <?php $__errorArgs = [$descKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Kısa açıklama"
                                            <?php if($isRtl): ?> dir="rtl" <?php endif; ?>><?php echo e(old($descKey)); ?></textarea>
                                        <?php $__errorArgs = [$descKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="thumbnail<?php echo e($s); ?>" class="be-label">
                                            Resim (<?php echo e(strtoupper($code)); ?>) <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <a id="lfm<?php echo e($s); ?>" data-input="thumbnail<?php echo e($s); ?>"
                                                    data-preview="holder<?php echo e($s); ?>" class="btn btn-primary">
                                                    <i class="fa fa-picture-o"></i> Seç
                                                </a>
                                            </div>
                                            <input id="thumbnail<?php echo e($s); ?>" type="text"
                                                name="<?php echo e($photoKey); ?>" value="<?php echo e(old($photoKey)); ?>"
                                                class="form-control <?php $__errorArgs = [$photoKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                placeholder="Resim yolu">
                                        </div>
                                        <?php $__errorArgs = [$photoKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                                        <div id="holder<?php echo e($s); ?>" class="be-preview">
                                            <?php if(old($photoKey)): ?>
                                                <img src="<?php echo e(old($photoKey)); ?>" alt="Önizleme">
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                
                <div class="col-lg-4 mb-4">
                    <div class="card be-card be-sticky">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Yayın</h6>

                            <div class="form-group">
                                <label for="status" class="be-label">Durum <span class="text-danger">*</span></label>
                                <select id="status" name="status"
                                    class="custom-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="active" <?php echo e(old('status', 'active') == 'active' ? 'selected' : ''); ?>>
                                        Aktif
                                    </option>
                                    <option value="inactive" <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>Pasif
                                    </option>
                                </select>
                                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('backend/summernote/summernote.min.css')); ?>">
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="<?php echo e(asset('backend/summernote/summernote.min.js')); ?>"></script>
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
        <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            $('#lfm<?php echo e($l['suffix']); ?>').filemanager('image');
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/banner/create.blade.php ENDPATH**/ ?>