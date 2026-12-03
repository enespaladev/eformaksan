<?php
  $productGroups = [
    'FISTIK KATEGORİSİ' => [
      'fistik'           => 'Fıstık',
      'tuzlu_fistik'     => 'Tuzlu Fıstık',
      'kabuklu_fistik'   => 'Kabuklu Fıstık',
      'antep_fistigi'    => 'Antep Fıstığı',
      'soslu_fistik'     => 'Soslu Fıstık',
      'kaplamali_fistik' => 'Kaplamalı Fıstık',
      'tofy_fistik'      => 'Tofy Fıstık',
      'amigo_fistik'     => 'Amigo Fıstık',
    ],
    'LEBLEBİ KATEGORİSİ' => [
      'leblebi'           => 'Leblebi',
      'beyaz_leblebi'     => 'Beyaz Leblebi',
      'sari_leblebi'      => 'Sarı Leblebi',
      'citir_leblebi'     => 'Çıtır Leblebi',
      'kaplamali_leblebi' => 'Kaplamalı Leblebi',
      'tofy_leblebi'      => 'Tofy Leblebi',
      'soslu_leblebi'     => 'Soslu Leblebi',
      'ham_leblebi'       => 'Ham Leblebi',
      'tuzlu_leblebi'     => 'Tuzlu Leblebi',
      'leblebi_sekeri'    => 'Leblebi Şekeri',
    ],
    'ÇEKİRDEK KATEGORİSİ' => [
      'ay_cekirdegi'    => 'Ay Çekirdeği',
      'kabak_cekirdegi' => 'Kabak Çekirdeği',
    ],
    'BADEM KATEGORİSİ' => [
      'badem'         => 'Badem',
      'kabuklu_badem' => 'Kabuklu Badem',
      'badem_sekeri'  => 'Badem Şekeri',
    ],
    'FINDIK KATEGORİSİ' => [
      'findik'         => 'Fındık',
      'kabuklu_findik' => 'Kabuklu Fındık',
    ],
    'DİĞER ÜRÜNLER KATEGORİSİ' => [
      'kaju'  => 'Kaju',
      'misir' => 'Mısır',
      'cips'  => 'Cips',
      'kahve' => 'Kahve',
    ],
  ];

  $selectedTypes = old('product_type', isset($product) && $product->product_type
      ? explode(',', $product->product_type)
      : []);
?>

<div class="col-md-12">
  <div class="pf-sub-card mb-3">
    <div class="pf-sub-header">
      <i class="fas fa-tachometer-alt mr-1 text-primary"></i>
      <span>Ürün Tipleri & Saatlik Kapasiteler (KG/H)</span>
    </div>
    <div class="pf-sub-body">
      <div class="form-group mb-2">
        <label for="product_type" class="pf-label">İşlenebilen Ürünleri Seçiniz</label>
        <select name="product_type[]" class="form-control selectpicker" id="product_type"
                multiple data-live-search="true" data-selected-text-format="count > 4"
                title="--İşlenebilen Ürünleri Seçiniz--">
          <?php $__currentLoopData = $productGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupLabel => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <optgroup label="<?php echo e($groupLabel); ?>">
              <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php echo e(in_array($key, $selectedTypes) ? 'selected' : ''); ?>>
                  <?php echo e($label); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      <div class="row mt-3">
        <?php $__currentLoopData = $productGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $fieldName = $key . '_kg';
              $fieldVal  = old($fieldName, isset($product) ? ($product->{$fieldName} ?? '') : '');
              $isVisible = in_array($key, $selectedTypes) || filled($fieldVal);
            ?>
            <div class="col-md-3 col-sm-6 <?php echo e($isVisible ? '' : 'd-none'); ?>" id="<?php echo e($fieldName); ?>">
              <div class="form-group mb-2">
                <label for="input_<?php echo e($fieldName); ?>" class="pf-mini-label"><?php echo e($label); ?> (KG/H)</label>
                <div class="input-group input-group-sm">
                  <input id="input_<?php echo e($fieldName); ?>"
                         type="text"
                         name="<?php echo e($fieldName); ?>"
                         placeholder="0"
                         value="<?php echo e($fieldVal); ?>"
                         class="form-control pf-input">
                  <div class="input-group-append">
                    <span class="input-group-text pf-unit">kg/h</span>
                  </div>
                </div>
                <?php $__errorArgs = [$fieldName];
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
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</div>
<?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/product/urun_tipi.blade.php ENDPATH**/ ?>