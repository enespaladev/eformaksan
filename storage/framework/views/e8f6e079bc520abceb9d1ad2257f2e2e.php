<?php
    // Dil tanımları: alan adı soneki, bayrak ikonu ve etiket
    $langs = [
        'tr' => ['suffix' => '_tr', 'flag' => 'tr', 'label' => 'Türkçe'],
        'en' => ['suffix' => '_en', 'flag' => 'gb', 'label' => 'English'],
        'ru' => ['suffix' => '_ru', 'flag' => 'ru', 'label' => 'Русский'],
        'ar' => ['suffix' => '_ar', 'flag' => 'sa', 'label' => 'العربية'],
    ];

    // Bir dile ait tüm alan adları (TR resmi soneksiz "photo", diğerleri photo_en/ru/ar)
    $fieldKeys = function ($code, $suffix) {
        return [
            'title' . $suffix,
            'summary' . $suffix,
            'seo_title' . $suffix,
            'seo_keywords' . $suffix,
            'seo_desc' . $suffix,
            $code === 'tr' ? 'photo' : 'photo' . $suffix,
        ];
    };

    // Hata varsa ilk hatalı sekme açık gelsin
    $activeLang = 'tr';
    foreach ($langs as $code => $l) {
        if ($errors->hasAny($fieldKeys($code, $l['suffix']))) {
            $activeLang = $code;
            break;
        }
    }
?>

<?php $__env->startSection('main-content'); ?>
    <form method="post" action="<?php echo e(route('category.update', $category->id)); ?>" class="cat-form">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>

        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 font-weight-bold">Kategori Düzenle</h4>
                    <small class="text-muted"><?php echo e($category->title_tr); ?></small>
                </div>
                <a href="<?php echo e(route('category.index')); ?>" class="btn btn-light border">
                    <i class="fa fa-arrow-left"></i> Geri
                </a>
            </div>
            <div class="row">
                
                <div class="col-lg-8 mb-4">
                    <div class="card cf-card">
                        <div class="cf-tabs" role="tablist">
                            <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $hasError = $errors->hasAny($fieldKeys($code, $l['suffix'])); ?>
                                <button type="button" class="cf-tab <?php echo e($code === $activeLang ? 'is-active' : ''); ?>"
                                    data-tab="<?php echo e($code); ?>" role="tab">
                                    <span class="fi fi-<?php echo e($l['flag']); ?>"></span>
                                    <span><?php echo e($l['label']); ?></span>
                                    <?php if($hasError): ?>
                                        <span class="cf-dot" title="Bu sekmede hata var"></span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="card-body">
                            <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $s = $l['suffix'];
                                    $lang = strtoupper($code);
                                    $isRtl = $code === 'ar';
                                    $titleKey = 'title' . $s;
                                    $sumKey = 'summary' . $s;
                                    $seoTKey = 'seo_title' . $s;
                                    $seoKKey = 'seo_keywords' . $s;
                                    $seoDKey = 'seo_desc' . $s;
                                    $photoKey = $code === 'tr' ? 'photo' : 'photo' . $s;
                                    $photoVal = old($photoKey, $category->$photoKey);
                                ?>

                                <div class="cf-pane <?php echo e($code === $activeLang ? 'is-active' : ''); ?>"
                                    data-pane="<?php echo e($code); ?>">

                                    <div class="form-group">
                                        <label for="<?php echo e($titleKey); ?>" class="cf-label">Başlık (<?php echo e($lang); ?>)
                                            <span class="text-danger">*</span></label>
                                        <input id="<?php echo e($titleKey); ?>" type="text" name="<?php echo e($titleKey); ?>"
                                            value="<?php echo e(old($titleKey, $category->$titleKey)); ?>"
                                            class="form-control form-control-lg <?php $__errorArgs = [$titleKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="Kategori başlığı"
                                            <?php if($isRtl): ?> dir="rtl" <?php endif; ?>>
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
                                        <label for="<?php echo e($sumKey); ?>" class="cf-label">Açıklama
                                            (<?php echo e($lang); ?>)
                                        </label>
                                        <textarea id="<?php echo e($sumKey); ?>" name="<?php echo e($sumKey); ?>" rows="4"
                                            class="form-control <?php $__errorArgs = [$sumKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Kısa açıklama"
                                            <?php if($isRtl): ?> dir="rtl" <?php endif; ?>><?php echo e(old($sumKey, $category->$sumKey)); ?></textarea>
                                        <?php $__errorArgs = [$sumKey];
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
                                        <label for="thumbnail_<?php echo e($code); ?>" class="cf-label">Fotoğraf
                                            (<?php echo e($lang); ?>) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <a id="lfm_<?php echo e($code); ?>" data-input="thumbnail_<?php echo e($code); ?>"
                                                    data-preview="holder_<?php echo e($code); ?>" class="btn btn-primary">
                                                    <i class="fa fa-picture-o"></i> Seç
                                                </a>
                                            </div>
                                            <input id="thumbnail_<?php echo e($code); ?>" type="text"
                                                name="<?php echo e($photoKey); ?>" value="<?php echo e($photoVal); ?>"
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

                                        <div id="holder_<?php echo e($code); ?>" class="cf-preview">
                                            <?php if($photoVal): ?>
                                                <img src="<?php echo e($photoVal); ?>" alt="Önizleme">
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    
                                    <div class="cf-seo">
                                        <div class="cf-seo-head"><i class="fas fa-search"></i> SEO Ayarları
                                            (<?php echo e($lang); ?>)</div>
                                        <div class="cf-seo-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="<?php echo e($seoTKey); ?>" class="cf-label">
                                                            <span>SEO Title (<?php echo e($lang); ?>)</span>
                                                            <span class="cf-count" data-for="<?php echo e($seoTKey); ?>"
                                                                data-max="60"></span>
                                                        </label>
                                                        <input id="<?php echo e($seoTKey); ?>" type="text"
                                                            name="<?php echo e($seoTKey); ?>"
                                                            value="<?php echo e(old($seoTKey, $category->$seoTKey)); ?>"
                                                            class="form-control cf-counted <?php $__errorArgs = [$seoTKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            <?php if($isRtl): ?> dir="rtl" <?php endif; ?>>
                                                        <?php $__errorArgs = [$seoTKey];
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
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="<?php echo e($seoKKey); ?>" class="cf-label">
                                                            <span>SEO Keywords (<?php echo e($lang); ?>)</span>
                                                            <span class="cf-hint">virgülle ayırın</span>
                                                        </label>
                                                        <input id="<?php echo e($seoKKey); ?>" type="text"
                                                            name="<?php echo e($seoKKey); ?>"
                                                            value="<?php echo e(old($seoKKey, $category->$seoKKey)); ?>"
                                                            class="form-control <?php $__errorArgs = [$seoKKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                            <?php if($isRtl): ?> dir="rtl" <?php endif; ?>>
                                                        <?php $__errorArgs = [$seoKKey];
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
                                                </div>
                                            </div>

                                            <div class="form-group mb-0">
                                                <label for="<?php echo e($seoDKey); ?>" class="cf-label">
                                                    <span>SEO Açıklama (<?php echo e($lang); ?>)</span>
                                                    <span class="cf-count" data-for="<?php echo e($seoDKey); ?>"
                                                        data-max="160"></span>
                                                </label>
                                                <textarea id="<?php echo e($seoDKey); ?>" name="<?php echo e($seoDKey); ?>" rows="3"
                                                    class="form-control cf-counted <?php $__errorArgs = [$seoDKey];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    <?php if($isRtl): ?> dir="rtl" <?php endif; ?>><?php echo e(old($seoDKey, $category->$seoDKey)); ?></textarea>
                                                <?php $__errorArgs = [$seoDKey];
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
                                        </div>
                                    </div>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                
                <div class="col-lg-4 mb-4">
                    <div class="card cf-card cf-sticky">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Yayın</h6>

                            <div class="form-group">
                                <label for="status" class="cf-label">Durum <span class="text-danger">*</span></label>
                                <select id="status" name="status"
                                    class="custom-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="active"
                                        <?php echo e(old('status', $category->status) == 'active' ? 'selected' : ''); ?>>Aktif</option>
                                    <option value="inactive"
                                        <?php echo e(old('status', $category->status) == 'inactive' ? 'selected' : ''); ?>>Pasif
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

                            <button type="submit" class="btn btn-success btn-block btn-lg">
                                <i class="fa fa-check"></i> Güncelle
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
        .cat-form .cf-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
            overflow: hidden;
        }

        .cat-form .cf-sticky {
            position: sticky;
            top: 90px;
        }

        .cat-form .cf-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: .85rem;
            color: #4a5568;
            margin-bottom: .35rem;
        }

        .cat-form .cf-hint {
            font-weight: 500;
            font-size: .72rem;
            color: #9aa3b5;
        }

        /* Sekmeler */
        .cat-form .cf-tabs {
            display: flex;
            gap: 4px;
            padding: 10px 12px 0;
            background: #f7f8fc;
            border-bottom: 1px solid #e8ebf3;
            overflow-x: auto;
        }

        .cat-form .cf-tab {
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

        .cat-form .cf-tab:hover {
            color: #1f2937;
            background: #eef1f9;
        }

        .cat-form .cf-tab.is-active {
            background: #fff;
            color: #4e73df;
            box-shadow: 0 -2px 0 #4e73df inset;
        }

        .cat-form .cf-tab:focus {
            outline: none;
        }

        .cat-form .cf-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e74a3b;
        }

        /* Paneller */
        .cat-form .cf-pane {
            display: none;
            animation: cfFade .2s ease;
        }

        .cat-form .cf-pane.is-active {
            display: block;
        }

        @keyframes cfFade {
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
        .cat-form .cf-preview {
            margin-top: 14px;
        }

        .cat-form .cf-preview img {
            max-height: 140px;
            max-width: 100%;
            border-radius: 10px;
            border: 1px solid #e8ebf3;
            padding: 4px;
            background: #fff;
        }

        /* SEO bölümü */
        .cat-form .cf-seo {
            border: 1px solid #e8ebf3;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 8px;
        }

        .cat-form .cf-seo-head {
            padding: 12px 16px;
            background: #f7f8fc;
            border-bottom: 1px solid #e8ebf3;
            font-weight: 700;
            color: #1f2937;
        }

        .cat-form .cf-seo-head i {
            color: #4e73df;
            margin-right: 6px;
        }

        .cat-form .cf-seo-body {
            padding: 16px;
        }

        /* Karakter sayacı */
        .cat-form .cf-count {
            padding: 1px 8px;
            border-radius: 999px;
            background: #eef1f9;
            color: #6b7280;
            font-size: .7rem;
            font-weight: 700;
        }

        .cat-form .cf-count.is-ok {
            background: #e6f7ee;
            color: #17a05d;
        }

        .cat-form .cf-count.is-over {
            background: #fdecea;
            color: #e74a3b;
        }

        .cat-form .form-control:focus,
        .cat-form .custom-select:focus {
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
        document.querySelectorAll('.cat-form .cf-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                var code = this.dataset.tab;
                document.querySelectorAll('.cat-form .cf-tab').forEach(function(t) {
                    t.classList.toggle('is-active', t === tab);
                });
                document.querySelectorAll('.cat-form .cf-pane').forEach(function(p) {
                    p.classList.toggle('is-active', p.dataset.pane === code);
                });
            });
        });

        // Karakter sayaçları (SEO title: 60, SEO açıklama: 160)
        function updateCounter(el) {
            var counter = document.querySelector('.cat-form .cf-count[data-for="' + el.id + '"]');
            if (!counter) {
                return;
            }
            var max = parseInt(counter.dataset.max, 10);
            var len = el.value.length;
            counter.textContent = len + '/' + max;
            counter.classList.toggle('is-over', len > max);
            counter.classList.toggle('is-ok', len > 0 && len <= max);
        }
        document.querySelectorAll('.cat-form .cf-counted').forEach(function(el) {
            updateCounter(el);
            el.addEventListener('input', function() {
                updateCounter(el);
            });
        });

        // Dosya yöneticisi
        <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            $('#lfm_<?php echo e($code); ?>').filemanager('image');
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/category/edit.blade.php ENDPATH**/ ?>