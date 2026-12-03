<?php $__env->startSection('main-content'); ?>
<div class="category-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card ci-card mb-4">
    <div class="ci-header">
      <div>
        <h5 class="mb-0 font-weight-bold">Kategori Listesi</h5>
        <small class="text-muted">
          Toplam <?php echo e(method_exists($categories, 'total') ? $categories->total() : count($categories)); ?> kategori
        </small>
      </div>
      <a href="<?php echo e(route('category.create')); ?>" class="btn btn-primary ci-add" data-toggle="tooltip" data-placement="bottom" title="Yeni kategori ekle">
        <i class="fas fa-plus mr-1"></i> Kategori Ekle
      </a>
    </div>

    <div class="card-body pt-2">
      <?php if(count($categories) > 0): ?>
        <div class="table-responsive">
          <table class="table ci-table" id="category-dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th style="width:70px">#</th>
                <th>Kategori</th>
                <th style="width:140px">Tür</th>
                <th>Üst Kategori</th>
                <th style="width:130px">Durum</th>
                <th style="width:120px" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="text-muted font-weight-bold"><?php echo e($category->id); ?></td>

                  <td>
                    <div class="d-flex align-items-center">
                      <img src="<?php echo e($category->photo ? $category->photo : asset('backend/img/thumbnail-default.jpg')); ?>"
                           class="ci-thumb mr-3" alt="<?php echo e($category->title_tr); ?>">
                      <div>
                        <div class="font-weight-bold text-dark"><?php echo e($category->title_tr); ?></div>
                        <?php if($category->slug_tr): ?>
                          <small class="ci-slug"><?php echo e($category->slug_tr); ?></small>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>

                  <td data-order="<?php echo e($category->is_parent == 1 ? 0 : 1); ?>">
                    <?php if($category->is_parent == 1): ?>
                      <span class="ci-type ci-main"><i class="fas fa-folder"></i> Ana kategori</span>
                    <?php else: ?>
                      <span class="ci-type ci-sub"><i class="fas fa-level-up-alt fa-rotate-90"></i> Alt kategori</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if(optional($category->parent_info)->title_tr): ?>
                      <span class="font-weight-bold text-dark"><?php echo e($category->parent_info->title_tr); ?></span>
                    <?php else: ?>
                      <span class="text-muted">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($category->status == 'active'): ?>
                      <span class="ci-badge ci-active"><span class="ci-dot"></span> Aktif</span>
                    <?php else: ?>
                      <span class="ci-badge ci-inactive"><span class="ci-dot"></span> Pasif</span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex">
                      <a href="<?php echo e(route('category.edit', $category->id)); ?>"
                         class="ci-action ci-edit mr-1" data-toggle="tooltip" data-placement="bottom" title="Düzenle">
                        <i class="fas fa-edit"></i>
                      </a>
                      <form method="POST" action="<?php echo e(route('category.destroy', [$category->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit" class="ci-action ci-delete dltBtn" data-id="<?php echo e($category->id); ?>"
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

        <?php if(method_exists($categories, 'links')): ?>
          <div class="d-flex justify-content-end mt-3"><?php echo e($categories->links()); ?></div>
        <?php endif; ?>
      <?php else: ?>
        <div class="ci-empty">
          <div class="ci-empty-icon"><i class="fas fa-sitemap"></i></div>
          <h6 class="font-weight-bold mb-1">Henüz kategori yok</h6>
          <p class="text-muted mb-3">İlk kategorinizi ekleyerek başlayın.</p>
          <a href="<?php echo e(route('category.create')); ?>" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Kategori Ekle</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <link href="<?php echo e(asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')); ?>" rel="stylesheet">
  <style>
    .category-index .ci-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .category-index .ci-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px 12px; }
    .category-index .ci-add { border-radius: 10px; font-weight: 600; padding: 8px 16px; }

    /* Tablo */
    .category-index .ci-table { border: 0; margin-bottom: 0; }
    .category-index .ci-table thead th { border: 0; border-bottom: 1px solid #e8ebf3; background: #f7f8fc; color: #6b7280; font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; padding: 12px 14px; }
    .category-index .ci-table tbody td { border: 0; border-bottom: 1px solid #f0f2f8; vertical-align: middle; padding: 14px; }
    .category-index .ci-table tbody tr { transition: background .15s; }
    .category-index .ci-table tbody tr:hover { background: #fafbff; }

    /* Küçük resim ve uzantı */
    .category-index .ci-thumb { width: 54px; height: 54px; object-fit: cover; border-radius: 10px; border: 1px solid #e8ebf3; transition: transform .2s, box-shadow .2s; }
    .category-index .ci-thumb:hover { transform: scale(1.06); box-shadow: 0 6px 16px rgba(20, 30, 60, .18); }
    .category-index .ci-slug { color: #9aa3b5; font-family: SFMono-Regular, Menlo, Consolas, monospace; font-size: .75rem; }

    /* Tür */
    .category-index .ci-type { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 8px; font-size: .78rem; font-weight: 600; }
    .category-index .ci-main { background: #eaf0ff; color: #3b5bc2; }
    .category-index .ci-sub  { background: #f1f3f8; color: #6b7280; }

    /* Durum rozeti */
    .category-index .ci-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; font-size: .8rem; font-weight: 600; }
    .category-index .ci-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .category-index .ci-active   { background: #e6f7ee; color: #17a05d; }
    .category-index .ci-inactive { background: #fff4e0; color: #d98200; }

    /* Eylem butonları */
    .category-index .ci-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; cursor: pointer; transition: transform .15s, background .15s, color .15s; }
    .category-index .ci-action:hover { transform: translateY(-1px); }
    .category-index .ci-action:focus { outline: none; }
    .category-index .ci-edit   { background: #eaf0ff; color: #4e73df; }
    .category-index .ci-edit:hover   { background: #4e73df; color: #fff; text-decoration: none; }
    .category-index .ci-delete { background: #fdecea; color: #e74a3b; }
    .category-index .ci-delete:hover { background: #e74a3b; color: #fff; }

    /* Boş durum */
    .category-index .ci-empty { text-align: center; padding: 56px 16px; }
    .category-index .ci-empty-icon { width: 72px; height: 72px; margin: 0 auto 16px; border-radius: 50%; background: #eaf0ff; color: #4e73df; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }

    /* DataTables */
    .category-index div.dataTables_wrapper div.dataTables_filter input { border-radius: 10px; }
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
      if ($('#category-dataTable').length) {
        $('#category-dataTable').DataTable({
          paging: false,
          info: false,
          columnDefs: [{ orderable: false, targets: [5] }],
          language: { search: 'Ara:', zeroRecords: 'Eşleşen kayıt bulunamadı' }
        });
      }

      // Silme onayı
      $(document).on('click', '.dltBtn', function (e) {
        e.preventDefault();
        var form = $(this).closest('form');

        if (typeof swal === 'undefined') {
          if (confirm('Silinen veriler geri getirilemez! Emin misiniz?')) { form.submit(); }
          return;
        }

        swal({
          title: 'Emin misiniz?',
          text: 'Silmek üzeresiniz, silinen veriler tekrar geri getirilemez!',
          icon: 'warning',
          buttons: ['Vazgeç', 'Evet, sil'],
          dangerMode: true,
        }).then(function (willDelete) {
          if (willDelete) { form.submit(); }
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/category/index.blade.php ENDPATH**/ ?>