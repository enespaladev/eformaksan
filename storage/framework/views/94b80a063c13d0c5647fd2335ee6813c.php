

<?php $__env->startSection('main-content'); ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
           <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
    <h5 class="card-header">Mail Ayarları</h5>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?php echo e(route('mailsettings.update')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <div class="col-md-12">
                                <select class="form-control aiz-selectpicker mb-2 mb-md-0" name="mail_transport" onchange="checkMailDriver()">
                                    <option value="sendmail" <?php if($mail->mail_transport == "sendmail"): ?> selected <?php endif; ?>>SendMail</option>
                                    <option value="smtp" <?php if($mail->mail_transport == "smtp"): ?> selected <?php endif; ?>>SMTP</option>
                                    <option value="mailgun" <?php if($mail->mail_transport == "mailgun"): ?> selected <?php endif; ?>>Mailgun</option>
                                </select>
                            </div>
                        </div>
                        <div id="smtp">
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Sunucu Adresi</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_host"value="<?php echo e($mail->mail_host); ?>" placeholder="MAIL_HOST">
                                </div>
                            </div>
    
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Port</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_port" value="<?php echo e($mail->mail_port); ?>" placeholder="MAIL PORT">
                                </div>
                            </div>
    
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Kullanıcı Adı</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_username" value="<?php echo e($mail->mail_username); ?>" placeholder="MAIL USERNAME">
                                </div>
                            </div>
    
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Şifre</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_password" value="<?php echo e($mail->mail_password); ?>" placeholder="MAIL PASSWORD">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Şifreleme Tipi</label>
                                </div>
                                <div class="col-md-12">
                                    <select name="mail_encryption" class="form-control select2 form-select" data-placeholder="Choose one">
                                        <option value="tls" <?php echo e($mail->mail_encryption == 'tls' ? 'selected' : ''); ?>>TLS</option>
                                        <option value="ssl" <?php echo e($mail->mail_encryption == 'ssl' ? 'selected' : ''); ?>>SSL </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Gönderilecek Adres</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_from" value="<?php echo e($mail->mail_from); ?>" placeholder="MAIL FROM ADDRESS">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Gönderilirken Kullanılacak İsim</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_name"  value="<?php echo e($mail->mail_name); ?>" placeholder="MAIL_FROM_NAME">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label class="col-from-label">Mail Sunucu Durumu</label>
                            </div>
                            <div class="col-md-12">
                                <select name="status" class="form-control">
                                    <option value="active" <?php echo e((($mail->status=='active')? 'selected' : '')); ?>>Aktif</option>
                                    <option value="inactive" <?php echo e((($mail->status=='inactive')? 'selected' : '')); ?>>Pasif</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-12 mb-0">
                            <button type="submit" class="btn btn-info create-btn">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        .card{
            border-radius: 20px !important;
            padding: 10px;
        }
        .card-header{
            border-bottom: 0 !important;
        }
        .btn-info{
            color: #fff;
            background-color: #36b9cc !important;
            border-color: #36b9cc !important;
        }
        .btn-info:hover{
            color: #36b9cc;
            background-color: #fff !important;
            border-color: #36b9cc !important;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/mailsettings.blade.php ENDPATH**/ ?>