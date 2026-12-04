<?php $__env->startSection('main-content'); ?>

<div class="card">
  <article class='tab-area'>
    <div class="row">
      <article class='tabs'>
        <div class="col-md-3">
          <button id='tab1' class='tab1 tablinks isActive'><i class="fi fi-tr"></i></button>
        </div>
        <div class="col-md-3">
          <button id='tab2' class='tab2 tablinks'><i class="fi fi-gb"></i></button>
        </div>
        <div class="col-md-3">
          <button id='tab3' class='tab3 tablinks'><i class="fi fi-ru"></i></button>
        </div>
        <div class="col-md-3">
          <button id='tab4' class='tab4 tablinks'><i class="fi fi-sa"></i></button>
        </div>
      </article>
    </div>

    <form method="post" action="<?php echo e(route('post.store')); ?>">
      <?php echo e(csrf_field()); ?>


      <!---------------------- TÜRKÇE ---------------------->
      <div class='accordion-tab tab1 isActive'></div>
      <article id='tab1-content' class='tab-content'>
        <article class='tab-text'> 
          <h5 class="card-header">Gönderi Ekle</h5>
          <div class="card-body">
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Başlık <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_tr" placeholder="Başlık giriniz"  value="<?php echo e(old('title_tr')); ?>" class="form-control">
              <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="quote_tr" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_tr" name="quote_tr"><?php echo e(old('quote_tr')); ?></textarea>
              <?php $__errorArgs = ['quote_tr'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="summary_tr" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_tr" name="summary_tr"><?php echo e(old('summary_tr')); ?></textarea>
              <?php $__errorArgs = ['summary_tr'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="description_tr" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description_tr" name="description_tr"><?php echo e(old('description_tr')); ?></textarea>
              <?php $__errorArgs = ['description_tr'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="post_cat_id">Kategori <span class="text-danger">*</span></label>
              <select name="post_cat_id" class="form-control">
                  <option value="">--Bir kategori seçiniz--</option>
                  <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value='<?php echo e($data->id); ?>'><?php echo e($data->title_tr); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
    
            

            <div class="form-group">
              <label for="tags">Etiketler</label>
              <select name="tags[]" multiple  data-live-search="true" class="form-control selectpicker">
                  <option value="">-- Etiket seçimi yapınız --</option>
                  <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value='<?php echo e($data->title_tr); ?>'><?php echo e($data->title_tr); ?></option>
                      <option value='<?php echo e($data->title_en); ?>'><?php echo e($data->title_en); ?></option>
                      <option value='<?php echo e($data->title_ru); ?>'><?php echo e($data->title_ru); ?></option>
                      <option value='<?php echo e($data->title_ar); ?>'><?php echo e($data->title_ar); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
              
            <div class="form-group">
              <label for="added_by">Yazan</label>
              <select name="added_by" class="form-control">
                  <option value="">-- Yazan kişiyi seçiniz --</option>
                  <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value='<?php echo e($data->id); ?>' <?php echo e(($key==0) ? 'selected' : ''); ?>><?php echo e($data->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>

            <div class="form-group">
              <label for="inputPhoto" class="col-form-label"> Ana Sayfa Görseli <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                  <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail" class="form-control" type="text" name="photo" value="<?php echo e(old('photo')); ?>">
              </div>

              <div id="holder" style="margin-top:15px;max-height:100px;"></div>
              <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="inputPhoto2" class="col-form-label"> Blog Sayfa Görseli <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-btn">
                  <a id="lfm2" data-input="thumbnail2" data-preview="holder2" class="btn btn-primary">
                  <i class="fa fa-picture-o"></i> Seç
                  </a>
                </span>
                <input id="thumbnail2" class="form-control" type="text" name="photo2" value="<?php echo e(old('photo2')); ?>">
              </div>

              <div id="holder2" style="margin-top:15px;max-height:100px;"></div>
              <?php $__errorArgs = ['photo2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
          
            <div class="form-group">
              <label for="status" class="col-form-label">Durum <span class="text-danger">*</span></label>
              <select name="status" class="form-control">
                <option value="active">Aktif</option>
                <option value="inactive">Pasif</option>
              </select>
              <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group mb-3">
              <button type="reset" class="btn btn-warning">Sıfırla</button>
              <button class="btn btn-success" type="submit">Gönder</button>
            </div>
          </div>
        </article>
      </article>

      <!---------------------- İngilizce ---------------------->
      <div class='accordion-tab tab2'></div>
      
      <article id='tab2-content' class='tab-content'>
        <article class='tab-text'> 
          <h5 class="card-header">Add Blog Post</h5>
          <div class="card-body">
        
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_en" placeholder="Başlık giriniz"  value="<?php echo e(old('title_en')); ?>" class="form-control">
              <?php $__errorArgs = ['title_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="quote_en" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_en" name="quote_en"><?php echo e(old('quote_en')); ?></textarea>
              <?php $__errorArgs = ['quote_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="summary_en" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_en" name="summary_en"><?php echo e(old('summary_en')); ?></textarea>
              <?php $__errorArgs = ['summary_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="description_en" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description_en" name="description_en"><?php echo e(old('description_en')); ?></textarea>
              <?php $__errorArgs = ['description_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
          </div>
        </article>
      </article>

      <!---------------------- Rusça ---------------------->
      <div class='accordion-tab tab3'></div>
      
      <article id='tab3-content' class='tab-content'>
        <article class='tab-text'> 
          <h5 class="card-header">Add Blog Post</h5>
          <div class="card-body">
        
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Title Ru <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ru" placeholder="Başlık giriniz"  value="<?php echo e(old('title_ru')); ?>" class="form-control">
              <?php $__errorArgs = ['title_ru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="quote_ru" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_ru" name="quote_ru"><?php echo e(old('quote_ru')); ?></textarea>
              <?php $__errorArgs = ['quote_ru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="summary_ru" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_ru" name="summary_ru"><?php echo e(old('summary_ru')); ?></textarea>
              <?php $__errorArgs = ['summary_ru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="description_en" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description_ru" name="description_ru"><?php echo e(old('description_ru')); ?></textarea>
              <?php $__errorArgs = ['description_ru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
          </div>
        </article>
      </article>

      <!---------------------- Arapça ---------------------->
      <div class='accordion-tab tab4'></div>
      
      <article id='tab4-content' class='tab-content'>
        <article class='tab-text'> 
          <h5 class="card-header">Add Blog Post</h5>
          <div class="card-body">
        
            <div class="form-group">
              <label for="inputTitle" class="col-form-label">Title AR <span class="text-danger">*</span></label>
              <input id="inputTitle" type="text" name="title_ar" placeholder="Başlık giriniz"  value="<?php echo e(old('title_ar')); ?>" class="form-control">
              <?php $__errorArgs = ['title_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="quote_ar" class="col-form-label">Ana Sayfa Kısa Açıklama</label>
              <textarea class="form-control" id="quote_ar" name="quote_ar"><?php echo e(old('quote_ar')); ?></textarea>
              <?php $__errorArgs = ['quote_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="summary_ar" class="col-form-label">Blog Sayfası Kısa Açıklama <span class="text-danger">*</span></label>
              <textarea class="form-control" id="summary_ar" name="summary_ar"><?php echo e(old('summary_ar')); ?></textarea>
              <?php $__errorArgs = ['summary_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
              <label for="description_ar" class="col-form-label">Açıklama</label>
              <textarea class="form-control" id="description_ar" name="description_ar"><?php echo e(old('description_ar')); ?></textarea>
              <?php $__errorArgs = ['description_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <span class="text-danger"><?php echo e($message); ?></span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
          </div>
        </article>
      </article>

    </form>   
  </article>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('backend/summernote/summernote.min.css')); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
<link rel="stylesheet" href="<?php echo e(asset('backend/css/tab.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('backend/js/tab.js')); ?>"></script>
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="<?php echo e(asset('backend/summernote/summernote.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<script>
    $('#lfm').filemanager('image');
    $('#lfm2').filemanager('image');

    $(document).ready(function() {
    $('#summary').summernote({
      placeholder: "Blog sayfası kısa açıklama yazınız.....",
        tabsize: 2,
        height: 150
    });
    });

    $(document).ready(function() {
      $('#quote').summernote({
        placeholder: "Ana sayfa kısa açıklama yazınız.....",
          tabsize: 2,
          height: 100
      });
    });
    $(document).ready(function() {
      $('#description').summernote({
        placeholder: "Açıklama yazınız.....",
          tabsize: 2,
          height: 150
      });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/post/create.blade.php ENDPATH**/ ?>