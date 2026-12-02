<?php $__env->startSection('main-content'); ?>
<div class="banner-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card bi-card mb-4">
    <div class="bi-header">
      <div>
        <h5 class="mb-0 font-weight-bold">Slider Listesi</h5>
        <small class="text-muted">
          Toplam <?php echo e(method_exists($banners, 'total') ? $banners->total() : count($banners)); ?> slider
        </small>
      </div>
      <a href="<?php echo e(route('banner.create')); ?>" class="btn btn-primary bi-add" data-toggle="tooltip" data-placement="bottom" title="Yeni slider ekle">
        <i class="fas fa-plus mr-1"></i> Slider Ekle
      </a>
    </div>

    <div class="card-body pt-2">
      <?php if(count($banners) > 0): ?>
        <div class="table-responsive">
          <table class="table bi-table" id="banner-dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th style="width:70px">#</th>
                <th>Slider</th>
                <th style="width:140px">Durum</th>
                <th style="width:120px" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="text-muted font-weight-bold"><?php echo e($banner->id); ?></td>

                  <td>
                    <div class="d-flex align-items-center">
                      <img src="<?php echo e($banner->photo ? $banner->photo : asset('backend/img/thumbnail-default.jpg')); ?>"
                           class="bi-thumb mr-3" alt="<?php echo e($banner->title); ?>">
                      <div class="font-weight-bold text-dark"><?php echo e($banner->title); ?></div>
                    </div>
                  </td>

                  <td>
                    <?php if($banner->status == 'active'): ?>
                      <span class="bi-badge bi-active"><span class="bi-dot"></span> Aktif</span>
                    <?php else: ?>
                      <span class="bi-badge bi-inactive"><span class="bi-dot"></span> Pasif</span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex">
                      <a href="<?php echo e(route('banner.edit', $banner->id)); ?>"
                         class="bi-action bi-edit mr-1" data-toggle="tooltip" data-placement="bottom" title="Düzenle">
                        <i class="fas fa-edit"></i>
                      </a>
                      <form method="POST" action="<?php echo e(route('banner.destroy', [$banner->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit" class="bi-action bi-delete dltBtn" data-id="<?php echo e($banner->id); ?>"
                                data-toggle="tooltip" data-placement="bottom" title="Sil">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>

        <?php if(method_exists($banners, 'links')): ?>
          <div class="d-flex justify-content-end mt-3"><?php echo e($banners->links()); ?></div>
        <?php endif; ?>
      <?php else: ?>
        <div class="bi-empty">
          <div class="bi-empty-icon"><i class="fas fa-images"></i></div>
          <h6 class="font-weight-bold mb-1">Henüz slider yok</h6>
          <p class="text-muted mb-3">İlk sliderınızı ekleyerek başlayın.</p>
          <a href="<?php echo e(route('banner.create')); ?>" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Slider Ekle</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <link href="<?php echo e(asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')); ?>" rel="stylesheet">
  <style>
    .banner-index .bi-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .banner-index .bi-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px 12px; }
    .banner-index .bi-add { border-radius: 10px; font-weight: 600; padding: 8px 16px; }

    /* Tablo */
    .banner-index .bi-table { border: 0; margin-bottom: 0; }
    .banner-index .bi-table thead th { border: 0; border-bottom: 1px solid #e8ebf3; background: #f7f8fc; color: #6b7280; font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; padding: 12px 14px; }
    .banner-index .bi-table tbody td { border: 0; border-bottom: 1px solid #f0f2f8; vertical-align: middle; padding: 14px; }
    .banner-index .bi-table tbody tr { transition: background .15s; }
    .banner-index .bi-table tbody tr:hover { background: #fafbff; }

    /* Küçük resim */
    .banner-index .bi-thumb { width: 96px; height: 54px; object-fit: cover; border-radius: 8px; border: 1px solid #e8ebf3; transition: transform .2s, box-shadow .2s; }
    .banner-index .bi-thumb:hover { transform: scale(1.06); box-shadow: 0 6px 16px rgba(20, 30, 60, .18); }

    /* Durum rozeti */
    .banner-index .bi-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; font-size: .8rem; font-weight: 600; }
    .banner-index .bi-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .banner-index .bi-active   { background: #e6f7ee; color: #17a05d; }
    .banner-index .bi-inactive { background: #fff4e0; color: #d98200; }

    /* Eylem butonları */
    .banner-index .bi-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; cursor: pointer; transition: transform .15s, background .15s, color .15s; }
    .banner-index .bi-action:hover { transform: translateY(-1px); }
    .banner-index .bi-action:focus { outline: none; }
    .banner-index .bi-edit   { background: #eaf0ff; color: #4e73df; }
    .banner-index .bi-edit:hover   { background: #4e73df; color: #fff; text-decoration: none; }
    .banner-index .bi-delete { background: #fdecea; color: #e74a3b; }
    .banner-index .bi-delete:hover { background: #e74a3b; color: #fff; }

    /* Boş durum */
    .banner-index .bi-empty { text-align: center; padding: 56px 16px; }
    .banner-index .bi-empty-icon { width: 72px; height: 72px; margin: 0 auto 16px; border-radius: 50%; background: #eaf0ff; color: #4e73df; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }

    /* DataTables */
    .banner-index div.dataTables_wrapper div.dataTables_filter input { border-radius: 10px; }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('backend/vendor/datatables/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('backend/vendor/datatables/dataTables.bootstrap4.min.js')); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    $(document).ready(function () {
      $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
      });

      // Sayfalama Laravel tarafında yapılıyor; DataTables sadece arama ve sıralama için
      $('#banner-dataTable').DataTable({
        paging: false,
        info: false,
        columnDefs: [{ orderable: false, targets: [2, 3] }]
      });

      // Silme onayı
      $(document).on('click', '.dltBtn', function (e) {
        e.preventDefault();
        var form = $(this).closest('form');

        swal({
          title: 'Emin misiniz?',
          text: 'Silinen veriler geri getirilemez!',
          icon: 'warning',
          buttons: ['Vazgeç', 'Evet, sil'],
          dangerMode: true,
        }).then(function (willDelete) {
          if (willDelete) {
            form.submit();
          }
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/banner/index.blade.php ENDPATH**/ ?>