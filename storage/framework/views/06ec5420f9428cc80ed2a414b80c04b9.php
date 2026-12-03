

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

            <form method="post" action="<?php echo e(route('settings.update')); ?>">
                <?php echo csrf_field(); ?>
                

                <!---------------------- TÜRKÇE ---------------------->
                <div class='accordion-tab tab1 isActive'></div>
                <article id='tab1-content' class='tab-content'>
                    <article class='tab-text'>
                        <h5 class="card-header">Ayarlar</h5>
                        <div class="card-body">

                            <div class="form-group">
                                <label for="header_ust" class="col-form-label">Ana Sayfa Slider Üst Başlık<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust" name="header_ust"><?php echo e($data->header_ust); ?></textarea>
                                <?php $__errorArgs = ['header_ust'];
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
                                <label for="header-alt" class="col-form-label">Ana Sayfa Slider Alt Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt" name="header_alt"><?php echo e($data->header_alt); ?></textarea>
                                <?php $__errorArgs = ['header_alt'];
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
                                <label for="urunler_aciklama" class="col-form-label">Ana Sayfa Ürünler Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama" name="urunler_aciklama"><?php echo e($data->urunler_aciklama); ?></textarea>
                                <?php $__errorArgs = ['urunler_aciklama'];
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
                                <label for="footer_tr" class="col-form-label">Ana Sayfa Footer<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_tr" name="footer_tr"><?php echo e($data->footer_tr); ?></textarea>
                                <?php $__errorArgs = ['footer_tr'];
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
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama" name="bayilik_aciklama"><?php echo e($data->bayilik_aciklama); ?></textarea>
                                <?php $__errorArgs = ['bayilik_aciklama'];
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
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama" name="ik_aciklama"><?php echo e($data->ik_aciklama); ?></textarea>
                                <?php $__errorArgs = ['ik_aciklama'];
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
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama" name="iletisim_aciklama"><?php echo e($data->iletisim_aciklama); ?></textarea>
                                <?php $__errorArgs = ['iletisim_aciklama'];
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
                                <label for="inputPhoto" class="col-form-label">Logo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-btn">
                                        <a id="lfm1" data-input="thumbnail1" data-preview="holder1"
                                            class="btn btn-primary">
                                            <i class="fa fa-picture-o"></i> Seç
                                        </a>
                                    </span>
                                    <input id="thumbnail1" class="form-control" type="text" name="logo" value="<?php echo e($data->logo); ?>">
                                </div>

                                <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
                                <?php $__errorArgs = ['logo'];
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
                                <label for="adres" class="col-form-label">Adres <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="adres" required
                                    value="<?php echo e($data->adres); ?>">
                                <?php $__errorArgs = ['adres'];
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
                                <label for="email" class="col-form-label">E-Posta <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" required
                                    value="<?php echo e($data->email); ?>">
                                <?php $__errorArgs = ['email'];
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
                                <label for="telefon" class="col-form-label">Telefon Numarası <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="telefon" required
                                    value="<?php echo e($data->telefon); ?>">
                                <?php $__errorArgs = ['telefon'];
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
                                <button class="btn btn-success" type="submit">Güncelle</button>
                            </div>
                        </div>
                    </article>
                </article>     

                <!---------------------- İNGİLİZCE ---------------------->
                <div class='accordion-tab tab2'></div>      
                <article id='tab2-content' class='tab-content hidden'>
                    <article class='tab-text'>      
                        <h5 class="card-header">Ayarlar(EN)</h5>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="header_ust_en" class="col-form-label">Ana Sayfa Slider Üst Başlık(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust_en" name="header_ust_en"><?php echo e($data->header_ust_en); ?></textarea>
                                <?php $__errorArgs = ['header_ust_en'];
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
                                <label for="header-alt_en" class="col-form-label">Ana Sayfa Slider Alt Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt_en" name="header_alt_en"><?php echo e($data->header_alt_en); ?></textarea>
                                <?php $__errorArgs = ['header_alt_en'];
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
                                <label for="urunler_aciklama_en" class="col-form-label">Ana Sayfa Ürünler Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama_en" name="urunler_aciklama_en"><?php echo e($data->urunler_aciklama_en); ?></textarea>
                                <?php $__errorArgs = ['urunler_aciklama_en'];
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
                                <label for="footer_en" class="col-form-label">Ana Sayfa Footer(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_en" name="footer_en"><?php echo e($data->footer_en); ?></textarea>
                                <?php $__errorArgs = ['footer_en'];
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
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama_en" name="bayilik_aciklama_en"><?php echo e($data->bayilik_aciklama_en); ?></textarea>
                                <?php $__errorArgs = ['bayilik_aciklama_en'];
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
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama_en" name="ik_aciklama_en"><?php echo e($data->ik_aciklama_en); ?></textarea>
                                <?php $__errorArgs = ['ik_aciklama_en'];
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
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama(EN)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama_en" name="iletisim_aciklama_en"><?php echo e($data->iletisim_aciklama_en); ?></textarea>
                                <?php $__errorArgs = ['iletisim_aciklama_en'];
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
                
                <!---------------------- RUSÇA ---------------------->
                <div class='accordion-tab tab3'></div>      
                <article id='tab3-content' class='tab-content hidden'>
                    <article class='tab-text'>      
                        <h5 class="card-header">Ayarlar(RU)</h5>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="header_ust_ru" class="col-form-label">Ana Sayfa Slider Üst Başlık(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust_ru" name="header_ust_ru"><?php echo e($data->header_ust_ru); ?></textarea>
                                <?php $__errorArgs = ['header_ust_ru'];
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
                                <label for="header-alt_ru" class="col-form-label">Ana Sayfa Slider Alt Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt_ru" name="header_alt_ru"><?php echo e($data->header_alt_ru); ?></textarea>
                                <?php $__errorArgs = ['header_alt_ru'];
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
                                <label for="urunler_aciklama_ru" class="col-form-label">Ana Sayfa Ürünler Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama_ru" name="urunler_aciklama_ru"><?php echo e($data->urunler_aciklama_ru); ?></textarea>
                                <?php $__errorArgs = ['urunler_aciklama_ru'];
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
                                <label for="footer_ru" class="col-form-label">Ana Sayfa Footer(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_ru" name="footer_ru"><?php echo e($data->footer_ru); ?></textarea>
                                <?php $__errorArgs = ['footer_ru'];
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
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama_ru" name="bayilik_aciklama_ru"><?php echo e($data->bayilik_aciklama_ru); ?></textarea>
                                <?php $__errorArgs = ['bayilik_aciklama_ru'];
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
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama_ru" name="ik_aciklama_ru"><?php echo e($data->ik_aciklama_ru); ?></textarea>
                                <?php $__errorArgs = ['ik_aciklama_ru'];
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
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama(RU)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama_ru" name="iletisim_aciklama_ru"><?php echo e($data->iletisim_aciklama_ru); ?></textarea>
                                <?php $__errorArgs = ['iletisim_aciklama_ru'];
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
                
                <!---------------------- ARAPÇA ---------------------->
                <div class='accordion-tab tab4'></div>      
                <article id='tab4-content' class='tab-content hidden'>
                    <article class='tab-text'>      
                        <h5 class="card-header">Ayarlar(AR)</h5>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="header_ust_ar" class="col-form-label">Ana Sayfa Slider Üst Başlık(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_ust_ar" name="header_ust_ar"><?php echo e($data->header_ust_ar); ?></textarea>
                                <?php $__errorArgs = ['header_ust_ar'];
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
                                <label for="header-alt_ar" class="col-form-label">Ana Sayfa Slider Alt Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="header_alt_ar" name="header_alt_ar"><?php echo e($data->header_alt_ar); ?></textarea>
                                <?php $__errorArgs = ['header_alt_ar'];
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
                                <label for="urunler_aciklama_ar" class="col-form-label">Ana Sayfa Ürünler Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="urunler_aciklama_ar" name="urunler_aciklama_ar"><?php echo e($data->urunler_aciklama_ar); ?></textarea>
                                <?php $__errorArgs = ['urunler_aciklama_ar'];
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
                                <label for="footer_ar" class="col-form-label">Ana Sayfa Footer(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="footer_ar" name="footer_ar"><?php echo e($data->footer_ar); ?></textarea>
                                <?php $__errorArgs = ['footer_ar'];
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
                                <label for="header-alt" class="col-form-label">Bayilik Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="bayilik_aciklama_ar" name="bayilik_aciklama_ar"><?php echo e($data->bayilik_aciklama_ar); ?></textarea>
                                <?php $__errorArgs = ['bayilik_aciklama_ar'];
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
                                <label for="ik_aciklama" class="col-form-label">İnsan Kaynakları Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="ik_aciklama_ar" name="ik_aciklama_ar"><?php echo e($data->ik_aciklama_ar); ?></textarea>
                                <?php $__errorArgs = ['ik_aciklama_ar'];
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
                                <label for="iletisim_aciklama" class="col-form-label">İletişim Açıklama(AR)<span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="iletisim_aciklama_ar" name="iletisim_aciklama_ar"><?php echo e($data->iletisim_aciklama_ar); ?></textarea>
                                <?php $__errorArgs = ['iletisim_aciklama_ar'];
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
    <link rel="stylesheet" href="<?php echo e(asset('backend/css/tab.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('backend/summernote/summernote.min.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('backend/js/tab.js')); ?>"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="<?php echo e(asset('backend/summernote/summernote.min.js')); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

    <script>
        $('#lfm').filemanager('image');
        $('#lfm1').filemanager('image');

        // $(document).ready(function() {
        //   $('#summary').summernote({
        //   placeholder: "Write short description.....",
        //     tabsize: 2,
        //     height: 150
        //   });
        // });

        // $(document).ready(function() {
        //   $('#quote').summernote({
        //     placeholder: "Write short Quote.....",
        //       tabsize: 2,
        //       height: 100
        //   });
        // });

        // $(document).ready(function() {
        //   $('#description').summernote({
        //     placeholder: "Write detail description.....",
        //       tabsize: 2,
        //       height: 150
        //   });
        // });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/setting.blade.php ENDPATH**/ ?>