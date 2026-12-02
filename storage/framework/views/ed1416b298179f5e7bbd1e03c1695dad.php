<?php
    // Dil görünümleri (bayrak ve etiket). Controller'dan gelen $locales dil kodlarının listesidir.
    $localeMeta = [
        'tr' => ['flag' => 'tr', 'label' => 'Türkçe'],
        'en' => ['flag' => 'gb', 'label' => 'English'],
        'ru' => ['flag' => 'ru', 'label' => 'Русский'],
        'ar' => ['flag' => 'sa', 'label' => 'العربية'],
    ];

    // İndeks sayfasındaki "Ekle" bağlantıları ?page_key=...&locale=... ile gelir
    $selectedPage = old('page_key', request('page_key'));
    $selectedLocale = old('locale', request('locale', 'tr'));
?>

<?php $__env->startSection('main-content'); ?>
    <form method="post" action="<?php echo e(route('seo.store')); ?>" class="seo-form" id="seo-form">
        <?php echo csrf_field(); ?>

        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 font-weight-bold">SEO Ayarı Ekle</h4>
                    <small class="text-muted">Seçilen sayfa ve dil için kayıt varsa güncellenir, yoksa yeni oluşturulur.</small>
                </div>
                <a href="<?php echo e(route('seo.index', ['locale' => $selectedLocale])); ?>" class="btn btn-light border">
                    <i class="fa fa-arrow-left"></i> Geri
                </a>
            </div>
            <div class="row">
                
                <div class="col-lg-8 mb-4">
                    <div class="card sf-card">
                        <div class="card-body sf-body">

                            <div class="form-group">
                                <label for="title" class="sf-label">
                                    <span>Title Tag</span>
                                    <span class="sf-count" data-for="title" data-max="60"></span>
                                </label>
                                <input id="title" type="text" name="title" value="<?php echo e(old('title')); ?>"
                                    class="form-control form-control-lg sf-counted <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="Sayfa başlığı (Title Tag)" maxlength="255">
                                <?php $__errorArgs = ['title'];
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
                                <label for="description" class="sf-label">
                                    <span>Description Tag</span>
                                    <span class="sf-count" data-for="description" data-max="160"></span>
                                </label>
                                <textarea id="description" name="description" rows="4"
                                    class="form-control sf-counted <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="Sayfa açıklaması (Description Tag)"><?php echo e(old('description')); ?></textarea>
                                <?php $__errorArgs = ['description'];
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
                                <label for="keywords" class="sf-label">
                                    <span>Keywords Tag</span>
                                    <span class="sf-hint">virgülle ayırın</span>
                                </label>
                                <input id="keywords" type="text" name="keywords" value="<?php echo e(old('keywords')); ?>"
                                    class="form-control <?php $__errorArgs = ['keywords'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="anahtar kelime 1, anahtar kelime 2">
                                <?php $__errorArgs = ['keywords'];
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

                    
                    <div class="card sf-card mt-4">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3"><i class="fab fa-google mr-1 text-primary"></i> Arama sonucu
                                önizlemesi</h6>
                            <div class="sf-serp" id="sf-serp">
                                <div class="sf-serp-url">siteniz.com › sayfa</div>
                                <div class="sf-serp-title" id="sf-prev-title">Title Tag burada görünecek</div>
                                <div class="sf-serp-desc" id="sf-prev-desc">Description Tag burada görünecek.</div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="col-lg-4 mb-4">
                    <div class="card sf-card sf-sticky">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Hedef</h6>

                            <div class="form-group">
                                <label for="page_key" class="sf-label"><span>Sayfa <span
                                            class="text-danger">*</span></span></label>
                                <select id="page_key" name="page_key"
                                    class="custom-select <?php $__errorArgs = ['page_key'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="">Sayfa seçin</option>
                                    <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pageKey => $pageVal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $pageLabel = is_array($pageVal) ? ($pageVal['label'] ?? $pageKey) : $pageVal; ?>
                                        <option value="<?php echo e($pageKey); ?>"
                                            <?php echo e((string) $selectedPage === (string) $pageKey ? 'selected' : ''); ?>>
                                            <?php echo e($pageLabel); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['page_key'];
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
                                <label class="sf-label"><span>Dil <span class="text-danger">*</span></span></label>
                                <div class="sf-locales">
                                    <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $meta = $localeMeta[$code] ?? ['flag' => $code, 'label' => strtoupper($code)]; ?>
                                        <label class="sf-locale">
                                            <input type="radio" name="locale" value="<?php echo e($code); ?>"
                                                <?php echo e($selectedLocale === $code ? 'checked' : ''); ?>>
                                            <span><span class="fi fi-<?php echo e($meta['flag']); ?>"></span> <?php echo e($meta['label']); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <?php $__errorArgs = ['locale'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <button type="submit" class="btn btn-success btn-block btn-lg mb-2">
                                <i class="fa fa-check"></i> Kaydet
                            </button>
                            <button type="reset" class="btn btn-light border btn-block">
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
    <style>
        .seo-form .sf-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
            overflow: hidden;
        }

        .seo-form .sf-body {
            padding: 24px;
        }

        .seo-form .sf-sticky {
            position: sticky;
            top: 90px;
        }

        .seo-form .sf-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: .85rem;
            color: #4a5568;
            margin-bottom: .35rem;
        }

        .seo-form .sf-hint {
            font-weight: 500;
            font-size: .72rem;
            color: #9aa3b5;
        }

        .seo-form .form-control:focus,
        .seo-form .custom-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 .2rem rgba(78, 115, 223, .15);
        }

        /* Karakter sayacı */
        .seo-form .sf-count {
            padding: 1px 8px;
            border-radius: 999px;
            background: #eef1f9;
            color: #6b7280;
            font-size: .7rem;
            font-weight: 700;
        }

        .seo-form .sf-count.is-ok {
            background: #e6f7ee;
            color: #17a05d;
        }

        .seo-form .sf-count.is-over {
            background: #fdecea;
            color: #e74a3b;
        }

        /* Dil seçici */
        .seo-form .sf-locales {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .seo-form .sf-locale {
            margin: 0;
            cursor: pointer;
        }

        .seo-form .sf-locale input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .seo-form .sf-locale>span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border: 1px solid #e8ebf3;
            border-radius: 10px;
            background: #fff;
            color: #6b7280;
            font-weight: 600;
            font-size: .88rem;
            transition: all .15s;
        }

        .seo-form .sf-locale:hover>span {
            background: #eef1f9;
        }

        .seo-form .sf-locale input:checked+span {
            border-color: #4e73df;
            background: #eaf0ff;
            color: #4e73df;
            box-shadow: 0 0 0 .15rem rgba(78, 115, 223, .12);
        }

        .seo-form .sf-locale input:focus-visible+span {
            box-shadow: 0 0 0 .2rem rgba(78, 115, 223, .3);
        }

        /* Arama sonucu önizlemesi */
        .seo-form .sf-serp {
            padding: 16px 18px;
            border: 1px solid #e8ebf3;
            border-radius: 12px;
            background: #fff;
            max-width: 640px;
        }

        .seo-form .sf-serp-url {
            font-size: .78rem;
            color: #4d5156;
            margin-bottom: 4px;
        }

        .seo-form .sf-serp-title {
            font-size: 1.15rem;
            line-height: 1.3;
            color: #1a0dab;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .seo-form .sf-serp-desc {
            font-size: .88rem;
            line-height: 1.5;
            color: #4d5156;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .seo-form .sf-serp.is-placeholder .sf-serp-title,
        .seo-form .sf-serp.is-placeholder .sf-serp-desc {
            color: #b4bac8;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function() {
            var form = document.getElementById('seo-form');
            var title = document.getElementById('title');
            var desc = document.getElementById('description');
            var kw = document.getElementById('keywords');

            var serp = document.getElementById('sf-serp');
            var prevTitle = document.getElementById('sf-prev-title');
            var prevDesc = document.getElementById('sf-prev-desc');

            function updateCounter(el) {
                var counter = form.querySelector('.sf-count[data-for="' + el.id + '"]');
                if (!counter) {
                    return;
                }
                var max = parseInt(counter.dataset.max, 10);
                var len = el.value.length;
                counter.textContent = len + '/' + max;
                counter.classList.toggle('is-over', len > max);
                counter.classList.toggle('is-ok', len > 0 && len <= max);
            }

            function updatePreview() {
                prevTitle.textContent = title.value.trim() || 'Title Tag burada görünecek';
                prevDesc.textContent = desc.value.trim() || 'Description Tag burada görünecek.';
                serp.classList.toggle('is-placeholder', !title.value.trim() && !desc.value.trim());
            }

            // Arapça seçilince alanlar sağdan sola yazılsın
            function updateDirection() {
                var checked = form.querySelector('input[name="locale"]:checked');
                var dir = checked && checked.value === 'ar' ? 'rtl' : 'ltr';
                [title, desc, kw].forEach(function(el) {
                    el.setAttribute('dir', dir);
                });
                serp.setAttribute('dir', dir);
            }

            function refreshAll() {
                updateCounter(title);
                updateCounter(desc);
                updatePreview();
                updateDirection();
            }

            [title, desc].forEach(function(el) {
                el.addEventListener('input', function() {
                    updateCounter(el);
                    updatePreview();
                });
            });
            form.querySelectorAll('input[name="locale"]').forEach(function(r) {
                r.addEventListener('change', updateDirection);
            });
            form.addEventListener('reset', function() {
                setTimeout(refreshAll, 0);
            });

            refreshAll();
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/seo/create.blade.php ENDPATH**/ ?>