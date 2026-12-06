<?php
  $totalCategories  = $postCategories->count();
  $activeCategories = $postCategories->where('status', 'active')->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="post-cat-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card pci-card mb-4">
    
    <div class="pci-header">
      <div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          <h5 class="mb-0 font-weight-bold text-dark">Blog Kategori Listesi</h5>
          <span class="pci-badge-count"><?php echo e(method_exists($postCategories, 'total') ? $postCategories->total() : $totalCategories); ?> Kategori</span>
        </div>
        <small class="text-muted">Blog yazılarının sınıflandırıldığı çok dilli kategori tanımları</small>
      </div>

      <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
        <?php if($totalCategories > 0): ?>
          <div class="pci-search-box">
            <i class="fas fa-search pci-search-icon"></i>
            <input type="text" id="postCatSearchInput" class="form-control pci-search-input"
                   placeholder="ID, kategori adı veya uzantı (slug) ara...">
          </div>
        <?php endif; ?>

        <a href="<?php echo e(route('post-category.create')); ?>" class="btn btn-primary pci-add-btn"
           data-toggle="tooltip" data-placement="bottom" title="Yeni blog kategorisi ekle">
          <i class="fas fa-plus mr-1"></i> Blog Kategori Ekle
        </a>
      </div>
    </div>

    
    <?php if($totalCategories > 0): ?>
      <div class="pci-tabs" role="tablist">
        <button type="button" class="pci-tab is-active" data-filter="all">
          <span>Tümü</span>
          <span class="pci-tab-pill"><?php echo e($totalCategories); ?></span>
        </button>
        <button type="button" class="pci-tab" data-filter="active">
          <span>Aktif</span>
          <span class="pci-tab-pill is-success"><?php echo e($activeCategories); ?></span>
        </button>
        <button type="button" class="pci-tab" data-filter="inactive">
          <span>Pasif</span>
          <span class="pci-tab-pill is-warn"><?php echo e($totalCategories - $activeCategories); ?></span>
        </button>
      </div>
    <?php endif; ?>

    <div class="card-body">
      <div class="pci-record">
        <div class="table-responsive">
          <table class="table pci-table mb-0" id="postCatTable">
            <thead>
              <tr>
                <th style="width: 80px;">Sıra No</th>
                <th style="width: 34%;">Kategori Başlığı</th>
                <th style="width: 30%;">URL Uzantısı (Slug)</th>
                <th style="width: 120px;">Durum</th>
                <th style="width: 110px;" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $postCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr data-status="<?php echo e($data->status); ?>">
                  <td>
                    <span class="pci-id-badge">#<?php echo e($data->id); ?></span>
                  </td>

                  <td>
                    <div class="pci-title"><?php echo e($data->title_tr ?: '—'); ?></div>
                    <?php if($data->title_en): ?>
                      <div class="pci-sub">EN: <?php echo e($data->title_en); ?></div>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($data->slug_tr): ?>
                      <code class="pci-slug">/<?php echo e($data->slug_tr); ?></code>
                    <?php else: ?>
                      <span class="pci-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($data->status === 'active'): ?>
                      <span class="pci-status is-active">
                        <span class="pci-dot is-green"></span>Aktif
                      </span>
                    <?php else: ?>
                      <span class="pci-status is-inactive">
                        <span class="pci-dot is-amber"></span>Pasif
                      </span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <a href="<?php echo e(route('post-category.edit', $data->id)); ?>"
                         class="pci-action pci-edit mr-1"
                         data-toggle="tooltip"
                         data-placement="bottom"
                         title="Düzenle">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form method="POST" action="<?php echo e(route('post-category.destroy', [$data->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit"
                                class="pci-action pci-delete dltBtn"
                                data-id="<?php echo e($data->id); ?>"
                                data-toggle="tooltip"
                                data-placement="bottom"
                                title="Sil">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="text-center py-5">
                    <div class="pci-empty-state">
                      <i class="fas fa-folder-open fa-2x mb-2 text-muted"></i>
                      <p class="mb-2 font-weight-bold text-dark">Henüz blog kategorisi eklenmemiş</p>
                      <a href="<?php echo e(route('post-category.create')); ?>" class="btn btn-sm btn-primary pci-add-btn">
                        <i class="fas fa-plus mr-1"></i> İlk Kategoriyi Ekle
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if(method_exists($postCategories, 'links')): ?>
        <div class="mt-3 d-flex justify-content-end">
          <?php echo e($postCategories->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .post-cat-index .pci-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .post-cat-index .pci-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .post-cat-index .pci-badge-count { padding: 3px 10px; border-radius: 999px; background: #eaf0ff; color: #4e73df; font-size: .75rem; font-weight: 700; }
    .post-cat-index .pci-add-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; white-space: nowrap; }

    /* Arama Kutusu */
    .post-cat-index .pci-search-box { position: relative; min-width: 260px; max-width: 320px; }
    .post-cat-index .pci-search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: .85rem; }
    .post-cat-index .pci-search-input { padding-left: 36px; border-radius: 10px; border: 1px solid #e2e6f0; background: #f8f9fc; font-size: .88rem; height: 38px; transition: all .15s; }
    .post-cat-index .pci-search-input:focus { background: #fff; border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }

    /* Sekmeler */
    .post-cat-index .pci-tabs { display: flex; gap: 4px; padding: 10px 16px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .post-cat-index .pci-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background: transparent; border: 0; color: #6b7280; font-weight: 600; font-size: .88rem; border-radius: 10px 10px 0 0; cursor: pointer; transition: color .15s, background .15s; white-space: nowrap; }
    .post-cat-index .pci-tab:hover { color: #1f2937; background: #eef1f9; }
    .post-cat-index .pci-tab:focus { outline: none; }
    .post-cat-index .pci-tab.is-active { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }
    .post-cat-index .pci-tab-pill { padding: 1px 7px; border-radius: 999px; background: #e8ebf3; color: #4b5563; font-size: .72rem; font-weight: 700; }
    .post-cat-index .pci-tab.is-active .pci-tab-pill { background: #eaf0ff; color: #4e73df; }
    .post-cat-index .pci-tab-pill.is-success { background: #e6f7ee; color: #17a05d; }
    .post-cat-index .pci-tab-pill.is-warn { background: #fff4e0; color: #d98200; }

    /* Tablo */
    .post-cat-index .pci-record { border: 1px solid #e8ebf3; border-radius: 12px; overflow: hidden; }
    .post-cat-index .pci-table { border: 0; }
    .post-cat-index .pci-table thead th { border: 0; border-bottom: 1px solid #e8ebf3; color: #6b7280; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; padding: 12px 16px; background: #f7f8fc; white-space: nowrap; }
    .post-cat-index .pci-table tbody td { border: 0; border-bottom: 1px solid #f0f2f8; vertical-align: middle; padding: 12px 16px; }
    .post-cat-index .pci-table tbody tr:last-child td { border-bottom: 0; }
    .post-cat-index .pci-table tbody tr:hover { background: #fafbff; }

    /* Hücre Detayları */
    .post-cat-index .pci-id-badge { display: inline-block; padding: 3px 9px; border-radius: 8px; background: #f3f4f8; color: #4b5563; font-size: .78rem; font-weight: 700; }
    .post-cat-index .pci-title { font-weight: 700; color: #1f2937; font-size: .92rem; }
    .post-cat-index .pci-sub { font-size: .78rem; color: #6b7280; margin-top: 2px; }
    .post-cat-index .pci-slug { display: inline-block; padding: 3px 9px; border-radius: 6px; background: #f3f5fa; color: #3b5bc2; font-size: .8rem; font-weight: 600; }
    .post-cat-index .pci-empty { color: #c0c6d4; }

    .post-cat-index .pci-status { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 700; }
    .post-cat-index .pci-status.is-active { background: #e6f7ee; color: #17a05d; }
    .post-cat-index .pci-status.is-inactive { background: #fff4e0; color: #d98200; }
    .post-cat-index .pci-dot { width: 7px; height: 7px; border-radius: 50%; }
    .post-cat-index .pci-dot.is-green { background: #17a05d; }
    .post-cat-index .pci-dot.is-amber { background: #f59e0b; }

    /* Eylem Butonları */
    .post-cat-index .pci-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; cursor: pointer; transition: transform .15s, background .15s, color .15s; }
    .post-cat-index .pci-action:hover { transform: translateY(-1px); }
    .post-cat-index .pci-action:focus { outline: none; }
    .post-cat-index .pci-edit { background: #eaf0ff; color: #4e73df; }
    .post-cat-index .pci-edit:hover { background: #4e73df; color: #fff; text-decoration: none; }
    .post-cat-index .pci-delete { background: #fdecea; color: #e74a3b; }
    .post-cat-index .pci-delete:hover { background: #e74a3b; color: #fff; }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var activeFilter = 'all';
      var searchInput = document.getElementById('postCatSearchInput');
      var rows = document.querySelectorAll('#postCatTable tbody tr');

      function applyFilters() {
        var query = searchInput ? searchInput.value.toLocaleLowerCase('tr-TR').trim() : '';

        rows.forEach(function (row) {
          if (row.querySelector('.pci-empty-state')) return;
          var status = row.dataset.status;
          var matchesTab = (activeFilter === 'all') || (status === activeFilter);
          var matchesSearch = row.textContent.toLocaleLowerCase('tr-TR').indexOf(query) > -1;
          row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
        });
      }

      document.querySelectorAll('.post-cat-index .pci-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.post-cat-index .pci-tab').forEach(function (t) {
            t.classList.remove('is-active');
          });
          this.classList.add('is-active');
          activeFilter = this.dataset.filter;
          applyFilters();
        });
      });

      if (searchInput) {
        searchInput.addEventListener('keyup', applyFilters);
      }

      document.querySelectorAll('.post-cat-index .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen kategori geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen blog kategorisi geri getirilemez!',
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
    });
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/enes/eformaksan/resources/views/backend/postcategory/index.blade.php ENDPATH**/ ?>