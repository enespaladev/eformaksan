<?php
  // Tek sorguda tüm dolu sıra numaralarını çek (N+1 sorgu engellendi)
  $existingProducts = DB::table('products')->pluck('summary', 'id');

  $idRanges = [
    'id1' => [1, 29],
    'id2' => [30, 38],
    'id3' => [40, 58],
    'id4' => [60, 78],
    'id5' => [80, 98],
    'id6' => [100, 118],
    'id7' => [120, 138],
    'id8' => [140, 199],
  ];

  $energyTypes = [
    'motorin'   => 'Motorin',
    'elektrik'  => 'Elektrik',
    'lpg'       => 'LPG',
    'dogal-gaz' => 'Doğal Gaz',
  ];
?>

<?php $__env->startSection('main-content'); ?>
<div class="product-form">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card pf-card mb-4">
    
    <div class="pf-header">
      <div class="d-flex align-items-center" style="gap: 12px;">
        <a href="<?php echo e(route('product.index')); ?>" class="pf-back-btn" title="Ürün listesine dön">
          <i class="fas fa-arrow-left mr-1"></i> Geri
        </a>
        <div>
          <h5 class="mb-0 font-weight-bold text-dark">Yeni Ürün Ekle</h5>
          <small class="text-muted">Tüm dillerde ürün teknik bilgilerini, kapasitelerini ve görsellerini tanımlayın</small>
        </div>
      </div>

      <div class="d-flex align-items-center" style="gap: 8px;">
        <button type="reset" form="product-create-form" class="btn btn-light pf-reset-btn">
          <i class="fas fa-undo mr-1"></i> Sıfırla
        </button>
        <button type="submit" form="product-create-form" class="btn btn-primary pf-save-btn">
          <i class="fas fa-check mr-1"></i> Ürünü Kaydet
        </button>
      </div>
    </div>

    
    <div class="pf-tabs tabs" role="tablist">
      <button type="button" id="tab1" class="pf-tab tab1 tablinks isActive">
        <span class="fi fi-tr"></span>
        <span>Türkçe</span>
      </button>
      <button type="button" id="tab2" class="pf-tab tab2 tablinks">
        <span class="fi fi-gb"></span>
        <span>English</span>
      </button>
      <button type="button" id="tab3" class="pf-tab tab3 tablinks">
        <span class="fi fi-ru"></span>
        <span>Русский</span>
      </button>
      <button type="button" id="tab4" class="pf-tab tab4 tablinks">
        <span class="fi fi-sa"></span>
        <span>العربية</span>
      </button>
    </div>

    <div class="card-body">
      <form id="product-create-form" method="post" action="<?php echo e(route('product.store')); ?>">
        <?php echo csrf_field(); ?>

        
        <div id="tab1-content" class="tab-content">
          
          <div class="pf-section mb-4">
            <div class="pf-section-title">
              <i class="fas fa-info-circle text-primary mr-1"></i> Temel Ürün Bilgileri (TR)
            </div>
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="inputTitle" class="pf-label">Başlık <span class="text-danger">*</span></label>
                  <input id="inputTitle" type="text" name="title" placeholder="Başlık Giriniz"
                         value="<?php echo e(old('title')); ?>" class="form-control pf-input">
                  <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="summary" class="pf-label">Alt Başlık <span class="text-danger">*</span></label>
                  <input id="summary" type="text" name="summary" placeholder="Alt Başlık Giriniz"
                         value="<?php echo e(old('summary')); ?>" class="form-control pf-input">
                  <?php $__errorArgs = ['summary'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="slug_code" class="pf-label">Uzantı Kodu <span class="text-danger">*</span></label>
                  <input id="slug_code" type="text" name="slug_code" placeholder="Örn: kvr-100"
                         value="<?php echo e(old('slug_code')); ?>" class="form-control pf-input">
                  <?php $__errorArgs = ['slug_code'];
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
                  <label for="cat_id" class="pf-label">Kategori <span class="text-danger">*</span></label>
                  <select name="cat_id" id="cat_id" class="form-control pf-input">
                    <option value="">-- Kategori Seçiniz --</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($cat_data->id); ?>" <?php echo e(old('cat_id') == $cat_data->id ? 'selected' : ''); ?>>
                        <?php echo e($cat_data->title_tr); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <?php $__errorArgs = ['cat_id'];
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
                  <label class="pf-label">Sıra Numarası <span class="text-danger">*</span></label>
                  <?php $__currentLoopData = $idRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $selectId => [$start, $end]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <select name="<?php echo e($selectId); ?>" id="<?php echo e($selectId); ?>" class="form-control pf-input d-none">
                      <option value="">-- Sıra Numarası Seçiniz --</option>
                      <?php for($i = $start; $i <= $end; $i++): ?>
                        <?php if($existingProducts->has($i)): ?>
                          <option disabled value="<?php echo e($i); ?>"><?php echo e($i); ?> - <?php echo e($existingProducts[$i]); ?> (Dolu)</option>
                        <?php else: ?>
                          <option value="<?php echo e($i); ?>"><?php echo e($i); ?></option>
                        <?php endif; ?>
                      <?php endfor; ?>
                    </select>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <small class="text-muted d-block mt-1">Kategori seçildiğinde ilgili sıra aralığı otomatik açılır.</small>
                </div>
              </div>

              <div class="col-md-12">
                <div class="form-group">
                  <label for="description" class="pf-label">Detaylı Açıklama</label>
                  <textarea class="form-control pf-input" id="description" name="description" rows="4"><?php echo e(old('description')); ?></textarea>
                  <?php $__errorArgs = ['description'];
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
                  <label for="short_description" class="pf-label">Ürünler Sayfası Kısa Açıklama</label>
                  <textarea class="form-control pf-input" id="short_description" name="short_description" rows="3"><?php echo e(old('short_description')); ?></textarea>
                  <?php $__errorArgs = ['short_description'];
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
                  <label for="video_link" class="pf-label">YouTube Video Linki</label>
                  <textarea class="form-control pf-input" id="video_link" name="video_link" rows="3"
                            placeholder="https://www.youtube.com/watch?v=..."><?php echo e(old('video_link')); ?></textarea>
                  <?php $__errorArgs = ['video_link'];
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

          
          <div class="pf-section mb-4">
            <div class="pf-section-title">
              <i class="fas fa-bolt text-warning mr-1"></i> Enerji Özellikleri ve Tüketim Değerleri
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="enerji" class="pf-label">Enerji Kaynakları</label>
                  <select name="enerji[]" class="form-control selectpicker" id="enerji"
                          multiple data-live-search="true" title="-- Enerji Özellikleri Seçiniz --">
                    <?php $__currentLoopData = $energyTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eKey => $eLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($eKey); ?>" <?php echo e(in_array($eKey, old('enerji', [])) ? 'selected' : ''); ?>>
                        <?php echo e($eLabel); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
              </div>

              <?php $__currentLoopData = $energyTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eKey => $eLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $dbPrefix = str_replace('-', '_', $eKey); ?>
                <div class="col-md-4 d-none" id="<?php echo e($eKey); ?>-min">
                  <div class="form-group">
                    <label for="<?php echo e($dbPrefix); ?>_min" class="pf-mini-label"><?php echo e($eLabel); ?> Minimum Tüketim</label>
                    <input id="<?php echo e($dbPrefix); ?>_min" type="text" name="<?php echo e($dbPrefix); ?>_min"
                           placeholder="Min. değer" value="<?php echo e(old($dbPrefix . '_min')); ?>" class="form-control pf-input">
                    <?php $__errorArgs = [$dbPrefix . '_min'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>

                <div class="col-md-4 d-none" id="<?php echo e($eKey); ?>-max">
                  <div class="form-group">
                    <label for="<?php echo e($dbPrefix); ?>_max" class="pf-mini-label"><?php echo e($eLabel); ?> Maximum Tüketim</label>
                    <input id="<?php echo e($dbPrefix); ?>_max" type="text" name="<?php echo e($dbPrefix); ?>_max"
                           placeholder="Max. değer" value="<?php echo e(old($dbPrefix . '_max')); ?>" class="form-control pf-input">
                    <?php $__errorArgs = [$dbPrefix . '_max'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>

                <div class="col-md-4 d-none" id="<?php echo e($eKey); ?>-ort">
                  <div class="form-group">
                    <label for="<?php echo e($dbPrefix); ?>_ort" class="pf-mini-label"><?php echo e($eLabel); ?> Ortalama Tüketim</label>
                    <input id="<?php echo e($dbPrefix); ?>_ort" type="text" name="<?php echo e($dbPrefix); ?>_ort"
                           placeholder="Ort. değer" value="<?php echo e(old($dbPrefix . '_ort')); ?>" class="form-control pf-input">
                    <?php $__errorArgs = [$dbPrefix . '_ort'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>

          
          <div class="pf-section mb-4">
            <div class="pf-section-title">
              <i class="fas fa-ruler-combined text-info mr-1"></i> Fiziksel Boyutlar & Ağırlık
            </div>
            <div class="row">
              <div class="col-md-3 col-sm-6">
                <div class="form-group mb-md-0">
                  <label for="uzunluk" class="pf-label">Uzunluk <span class="text-danger">*</span></label>
                  <input id="uzunluk" type="text" name="length" placeholder="Örn: 2500 mm"
                         value="<?php echo e(old('length')); ?>" class="form-control pf-input">
                  <?php $__errorArgs = ['length'];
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
                <div class="form-group mb-md-0">
                  <label for="genislik" class="pf-label">Genişlik <span class="text-danger">*</span></label>
                  <input id="genislik" type="text" name="width" placeholder="Örn: 1200 mm"
                         value="<?php echo e(old('width')); ?>" class="form-control pf-input">
                  <?php $__errorArgs = ['width'];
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
                <div class="form-group mb-sm-0">
                  <label for="yukseklik" class="pf-label">Yükseklik <span class="text-danger">*</span></label>
                  <input id="yukseklik" type="text" name="height" placeholder="Örn: 1800 mm"
                         value="<?php echo e(old('height')); ?>" class="form-control pf-input">
                  <?php $__errorArgs = ['height'];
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
                <div class="form-group mb-0">
                  <label for="agirlik" class="pf-label">Ağırlık <span class="text-danger">*</span></label>
                  <input id="agirlik" type="text" name="weight" placeholder="Örn: 850 kg"
                         value="<?php echo e(old('weight')); ?>" class="form-control pf-input">
                  <?php $__errorArgs = ['weight'];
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

          
          <div class="row">
            <?php echo $__env->make('backend.product.urun_tipi', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </div>

          
          <div class="pf-section">
            <div class="pf-section-title">
              <i class="fas fa-photo-video text-success mr-1"></i> Görseller, 3D Model & Yayın Durumu
            </div>
            <div class="row">
              <div class="col-md-5">
                <div class="form-group mb-md-0">
                  <label for="thumbnail" class="pf-label">Fotoğraflar (TR) <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <a id="lfm" data-input="thumbnail" data-preview="holder_tr" class="btn btn-primary pf-lfm-btn">
                        <i class="fas fa-image mr-1"></i> Seç
                      </a>
                    </div>
                    <input id="thumbnail" class="form-control pf-input" type="text" name="photo" value="<?php echo e(old('photo')); ?>">
                  </div>
                  <div id="holder_tr" class="pf-preview-holder"></div>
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

              <div class="col-md-4">
                <div class="form-group mb-md-0">
                  <label for="model_link" class="pf-label">3D Model Link <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <a id="lfm2" data-input="model_link" data-preview="holder_model" class="btn btn-primary pf-lfm-btn">
                        <i class="fas fa-cube mr-1"></i> Seç
                      </a>
                    </div>
                    <input id="model_link" class="form-control pf-input" type="text" name="model_link" value="<?php echo e(old('model_link')); ?>">
                  </div>
                  <div id="holder_model" class="pf-preview-holder"></div>
                  <?php $__errorArgs = ['model_link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group mb-0">
                  <label for="status" class="pf-label">Durum <span class="text-danger">*</span></label>
                  <select name="status" id="status" class="form-control pf-input">
                    <option value="active" <?php echo e(old('status', 'active') == 'active' ? 'selected' : ''); ?>>Aktif</option>
                    <option value="inactive" <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>Pasif</option>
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
        </div>

        
        <?php
          $extraLangs = [
            'tab2' => ['code' => 'en', 'name' => 'English (EN)', 'lfm' => 'lfm_en', 'dir' => 'ltr'],
            'tab3' => ['code' => 'ru', 'name' => 'Русский (RU)', 'lfm' => 'lfm_ru', 'dir' => 'ltr'],
            'tab4' => ['code' => 'ar', 'name' => 'العربية (AR)', 'lfm' => 'lfm_ar', 'dir' => 'rtl'],
          ];
        ?>

        <?php $__currentLoopData = $extraLangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tabKey => $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $c = $lang['code']; ?>
          <div id="<?php echo e($tabKey); ?>-content" class="tab-content hidden" dir="<?php echo e($lang['dir']); ?>">
            <div class="pf-section">
              <div class="pf-section-title">
                <i class="fas fa-language text-primary mr-1"></i> Ürün İçeriği — <?php echo e($lang['name']); ?>

              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="title_<?php echo e($c); ?>" class="pf-label">Başlık (<?php echo e(strtoupper($c)); ?>) <span class="text-danger">*</span></label>
                    <input id="title_<?php echo e($c); ?>" type="text" name="title_<?php echo e($c); ?>"
                           placeholder="Başlık Giriniz (<?php echo e(strtoupper($c)); ?>)"
                           value="<?php echo e(old('title_' . $c)); ?>" class="form-control pf-input">
                    <?php $__errorArgs = ['title_' . $c];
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
                    <label for="summary_<?php echo e($c); ?>" class="pf-label">Alt Başlık (<?php echo e(strtoupper($c)); ?>) <span class="text-danger">*</span></label>
                    <input id="summary_<?php echo e($c); ?>" type="text" name="summary_<?php echo e($c); ?>"
                           placeholder="Alt Başlık Giriniz (<?php echo e(strtoupper($c)); ?>)"
                           value="<?php echo e(old('summary_' . $c)); ?>" class="form-control pf-input">
                    <?php $__errorArgs = ['summary_' . $c];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label for="description_<?php echo e($c); ?>" class="pf-label">Açıklama (<?php echo e(strtoupper($c)); ?>)</label>
                    <textarea class="form-control pf-input" id="description_<?php echo e($c); ?>"
                              name="description_<?php echo e($c); ?>" rows="5"><?php echo e(old('description_' . $c)); ?></textarea>
                    <?php $__errorArgs = ['description_' . $c];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group mb-0">
                    <label for="thumbnail_<?php echo e($c); ?>" class="pf-label">Fotoğraflar (<?php echo e(strtoupper($c)); ?>) <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <a id="<?php echo e($lang['lfm']); ?>" data-input="thumbnail_<?php echo e($c); ?>" data-preview="holder_<?php echo e($c); ?>"
                           class="btn btn-primary pf-lfm-btn">
                          <i class="fas fa-image mr-1"></i> Seç
                        </a>
                      </div>
                      <input id="thumbnail_<?php echo e($c); ?>" class="form-control pf-input" type="text"
                             name="photo_<?php echo e($c); ?>" value="<?php echo e(old('photo_' . $c)); ?>">
                    </div>
                    <div id="holder_<?php echo e($c); ?>" class="pf-preview-holder"></div>
                    <?php $__errorArgs = ['photo_' . $c];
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <div class="pf-footer mt-4">
          <button type="reset" class="btn btn-light pf-reset-btn">
            <i class="fas fa-undo mr-1"></i> Formu Sıfırla
          </button>
          <button type="submit" class="btn btn-primary pf-save-btn">
            <i class="fas fa-check mr-1"></i> Ürünü Kaydet
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('backend/summernote/summernote.min.css')); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
  <style>
    .product-form .hidden { display: none; }
    .product-form .pf-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .product-form .pf-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .product-form .pf-back-btn { display: inline-flex; align-items: center; padding: 7px 13px; border-radius: 10px; background: #f3f5fa; color: #4b5563; font-size: .84rem; font-weight: 600; text-decoration: none; transition: all .15s; }
    .product-form .pf-back-btn:hover { background: #e5e9f4; color: #1f2937; text-decoration: none; }
    .product-form .pf-save-btn,
    .product-form .pf-reset-btn { border-radius: 10px; font-weight: 600; padding: 8px 18px; font-size: .88rem; }

    /* Dil Sekmeleri */
    .product-form .pf-tabs { display: flex; gap: 4px; padding: 10px 16px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .product-form .pf-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: transparent; border: 0; color: #6b7280; font-weight: 600; font-size: .9rem; border-radius: 10px 10px 0 0; cursor: pointer; transition: color .15s, background .15s; white-space: nowrap; }
    .product-form .pf-tab:hover { color: #1f2937; background: #eef1f9; }
    .product-form .pf-tab:focus { outline: none; }
    .product-form .pf-tab.isActive { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }

    /* Bölüm Kutuları */
    .product-form .pf-section { background: #fbfcff; border: 1px solid #e8ebf3; border-radius: 12px; padding: 18px 20px; }
    .product-form .pf-section-title { font-size: .82rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #eef1f8; }
    .product-form .pf-sub-card { background: #fbfcff; border: 1px solid #e8ebf3; border-radius: 12px; overflow: hidden; }
    .product-form .pf-sub-header { padding: 12px 20px; background: #f7f8fc; border-bottom: 1px solid #e8ebf3; font-size: .82rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; }
    .product-form .pf-sub-body { padding: 18px 20px; }

    /* Form Elemanları */
    .product-form .pf-label { font-size: .84rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
    .product-form .pf-mini-label { font-size: .78rem; font-weight: 600; color: #4b5563; margin-bottom: 4px; }
    .product-form .pf-input { border-radius: 9px; border: 1px solid #dce1ee; font-size: .88rem; transition: border-color .15s, box-shadow .15s; }
    .product-form .pf-input:focus { border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }
    .product-form .pf-unit { background: #f3f5fa; border-color: #dce1ee; color: #6b7280; font-weight: 600; font-size: .75rem; }
    .product-form .pf-lfm-btn { border-radius: 9px 0 0 9px; font-weight: 600; font-size: .84rem; display: inline-flex; align-items: center; }
    .product-form .pf-preview-holder img { margin-top: 10px; max-height: 85px; border-radius: 8px; border: 1px solid #e8ebf3; padding: 2px; background: #fff; }
    .product-form .pf-footer { display: flex; justify-content: flex-end; gap: 10px; padding-top: 16px; border-top: 1px solid #eef1f8; }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('backend/js/tab.js')); ?>"></script>
  <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
  <script src="<?php echo e(asset('backend/summernote/summernote.min.js')); ?>"></script>
  <script src="<?php echo e(asset('backend/js/product.js')); ?>"></script>
  <script src="<?php echo e(asset('backend/js/urun-kategori.js')); ?>"></script>
  <script src="<?php echo e(asset('backend/js/id-selector.js')); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
  <script>
    $('#lfm').filemanager('image');
    $('#lfm_en').filemanager('image');
    $('#lfm_ru').filemanager('image');
    $('#lfm_ar').filemanager('image');
    $('#lfm2').filemanager('files');
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/product/create.blade.php ENDPATH**/ ?>