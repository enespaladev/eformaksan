<?php
    $langs = [
        'tr' => ['flag' => 'tr', 'label' => 'Türkçe'],
        'en' => ['flag' => 'gb', 'label' => 'English'],
        'ru' => ['flag' => 'ru', 'label' => 'Русский'],
        'ar' => ['flag' => 'sa', 'label' => 'العربية'],
    ];

    // Bölüm => alanlar [temel ad => [etiket, satır sayısı]]
    $sections = [
        'Ana Sayfa' => [
            'icon' => 'fa-home',
            'fields' => [
                'header_ust' => ['Slider Üst Başlık', 3],
                'header_alt' => ['Slider Alt Açıklama', 3],
                'urunler_aciklama' => ['Ürünler Açıklama', 4],
                'footer' => ['Footer', 3],
            ],
        ],
        'Sayfa Açıklamaları' => [
            'icon' => 'fa-file-alt',
            'fields' => [
                'bayilik_aciklama' => ['Bayilik Açıklama', 4],
                'ik_aciklama' => ['İnsan Kaynakları Açıklama', 4],
                'iletisim_aciklama' => ['İletişim Açıklama', 4],
            ],
        ],
    ];

    // Alan adı: Türkçe'de soneksiz (yalnızca footer "footer_tr"), diğer dillerde _en / _ru / _ar
    $fname = function ($base, $code) {
        if ($code === 'tr') {
            return $base === 'footer' ? 'footer_tr' : $base;
        }
        return $base . '_' . $code;
    };

    // Hatalı alanların dilini bul (logo, adres, e-posta, telefon dillerden bağımsızdır)
    $errorLangs = [];
    foreach ($errors->keys() as $errKey) {
        if (in_array($errKey, ['logo', 'adres', 'email', 'telefon'])) {
            continue;
        }
        $errorLangs[preg_match('/_(en|ru|ar)$/', $errKey, $m) ? $m[1] : 'tr'] = true;
    }
    $activeLang = 'tr';
    foreach ($langs as $code => $l) {
        if (isset($errorLangs[$code])) {
            $activeLang = $code;
            break;
        }
    }

    $logoVal = old('logo', $data->logo);
?>

<?php $__env->startSection('main-content'); ?>
    <form method="post" action="<?php echo e(route('settings.update')); ?>" class="settings-form">
        <?php echo csrf_field(); ?>

        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 font-weight-bold">Ayarlar</h4>
                    <small class="text-muted">Site metinlerini, logoyu ve iletişim bilgilerini buradan
                        yönetebilirsiniz.</small>
                </div>
            </div>

            <div class="row">
                
                <div class="col-lg-8 mb-4">
                    
                    <div class="card st-card mb-4">
                        <div class="st-tabs" role="tablist">
                            <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button" class="st-tab <?php echo e($code === $activeLang ? 'is-active' : ''); ?>"
                                    data-tab="<?php echo e($code); ?>" role="tab">
                                    <span class="fi fi-<?php echo e($l['flag']); ?>"></span>
                                    <span><?php echo e($l['label']); ?></span>
                                    <?php if(isset($errorLangs[$code])): ?>
                                        <span class="st-dot" title="Bu sekmede hata var"></span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="card-body">
                            <?php $__currentLoopData = $langs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $lang = strtoupper($code);
                                    $isRtl = $code === 'ar';
                                ?>

                                <div class="st-pane <?php echo e($code === $activeLang ? 'is-active' : ''); ?>"
                                    data-pane="<?php echo e($code); ?>">
                                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectionLabel => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <section class="st-section">
                                            <div class="st-section-head"><i class="fas <?php echo e($section['icon']); ?>"></i>
                                                <?php echo e($sectionLabel); ?></div>
                                            <div class="st-section-body">
                                                <?php $__currentLoopData = $section['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $base => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php $key = $fname($base, $code); ?>
                                                    <div class="form-group <?php echo e($loop->last ? 'mb-0' : ''); ?>">
                                                        <label for="<?php echo e($key); ?>" class="st-label">
                                                            <?php echo e($sectionLabel === 'Ana Sayfa' ? 'Ana Sayfa ' : ''); ?><?php echo e($meta[0]); ?>

                                                            (<?php echo e($lang); ?>)
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                        <textarea id="<?php echo e($key); ?>" name="<?php echo e($key); ?>" rows="<?php echo e($meta[1]); ?>"
                                                            class="form-control <?php $__errorArgs = [$key];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" <?php if($isRtl): ?> dir="rtl" <?php endif; ?>><?php echo e(old($key, $data->$key)); ?></textarea>
                                                        <?php $__errorArgs = [$key];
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
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </section>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    
                    <div class="card st-card">
                        <div class="st-section-head st-card-head"><i class="fas fa-building"></i> Logo ve İletişim Bilgileri
                        </div>
                        <div class="card-body">

                            <div class="form-group">
                                <label for="thumbnail1" class="st-label">Logo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <a id="lfm1" data-input="thumbnail1" data-preview="holder1"
                                            class="btn btn-primary">
                                            <i class="fa fa-picture-o"></i> Seç
                                        </a>
                                    </div>
                                    <input id="thumbnail1" type="text" name="logo" value="<?php echo e($logoVal); ?>"
                                        class="form-control <?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Logo yolu">
                                </div>
                                <?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <div id="holder1" class="st-preview">
                                    <?php if($logoVal): ?>
                                        <img src="<?php echo e($logoVal); ?>" alt="Logo önizleme">
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="adres" class="st-label">Adres <span class="text-danger">*</span></label>
                                <input id="adres" type="text" name="adres"
                                    value="<?php echo e(old('adres', $data->adres)); ?>"
                                    class="form-control <?php $__errorArgs = ['adres'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['adres'];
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

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="email" class="st-label">E-Posta <span
                                                class="text-danger">*</span></label>
                                        <input id="email" type="email" name="email"
                                            value="<?php echo e(old('email', $data->email)); ?>"
                                            class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <?php $__errorArgs = ['email'];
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
                                    <div class="form-group mb-0">
                                        <label for="telefon" class="st-label">Telefon Numarası <span
                                                class="text-danger">*</span></label>
                                        <input id="telefon" type="text" name="telefon"
                                            value="<?php echo e(old('telefon', $data->telefon)); ?>"
                                            class="form-control <?php $__errorArgs = ['telefon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                        <?php $__errorArgs = ['telefon'];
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
                    </div>
                </div>

                
                <div class="col-lg-4 mb-4">
                    <div class="card st-card st-sticky">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-2">Kaydet</h6>
                            <p class="text-muted small mb-3">Tüm dillerdeki metinler, logo ve iletişim bilgileri tek seferde
                                güncellenir.</p>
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
        .settings-form .st-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
            overflow: hidden;
        }

        .settings-form .st-sticky {
            position: sticky;
            top: 90px;
        }

        .settings-form .st-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: .85rem;
            color: #4a5568;
            margin-bottom: .35rem;
        }

        /* Sekmeler */
        .settings-form .st-tabs {
            display: flex;
            gap: 4px;
            padding: 10px 12px 0;
            background: #f7f8fc;
            border-bottom: 1px solid #e8ebf3;
            overflow-x: auto;
        }

        .settings-form .st-tab {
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

        .settings-form .st-tab:hover {
            color: #1f2937;
            background: #eef1f9;
        }

        .settings-form .st-tab.is-active {
            background: #fff;
            color: #4e73df;
            box-shadow: 0 -2px 0 #4e73df inset;
        }

        .settings-form .st-tab:focus {
            outline: none;
        }

        .settings-form .st-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e74a3b;
        }

        /* Paneller */
        .settings-form .st-pane {
            display: none;
            animation: stFade .2s ease;
        }

        .settings-form .st-pane.is-active {
            display: block;
        }

        @keyframes stFade {
            from {
                opacity: 0;
                transform: translateY(4px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* Bölüm kartları */
        .settings-form .st-section {
            border: 1px solid #e8ebf3;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .settings-form .st-section:last-child {
            margin-bottom: 0;
        }

        .settings-form .st-section-head {
            padding: 12px 16px;
            background: #f7f8fc;
            border-bottom: 1px solid #e8ebf3;
            font-weight: 700;
            color: #1f2937;
        }

        .settings-form .st-section-head i {
            color: #4e73df;
            margin-right: 6px;
        }

        .settings-form .st-section-body {
            padding: 16px;
        }

        /* Logo önizleme */
        .settings-form .st-preview {
            margin-top: 14px;
        }

        .settings-form .st-preview img {
            max-height: 90px;
            max-width: 100%;
            border-radius: 10px;
            border: 1px solid #e8ebf3;
            padding: 8px;
            background: #fff;
        }

        .settings-form .form-control:focus {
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
        document.querySelectorAll('.settings-form .st-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                var code = this.dataset.tab;
                document.querySelectorAll('.settings-form .st-tab').forEach(function(t) {
                    t.classList.toggle('is-active', t === tab);
                });
                document.querySelectorAll('.settings-form .st-pane').forEach(function(p) {
                    p.classList.toggle('is-active', p.dataset.pane === code);
                });
            });
        });

        // Dosya yöneticisi (logo)
        $('#lfm1').filemanager('image');
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/setting.blade.php ENDPATH**/ ?>