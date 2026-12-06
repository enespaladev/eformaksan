<?php
  $totalTags  = $postTags->count();
  $activeTags = $postTags->where('status', 'active')->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="post-tag-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card pti-card mb-4">
    
    <div class="pti-header">
      <div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          <h5 class="mb-0 font-weight-bold text-dark">Etiket Listesi</h5>
          <span class="pti-badge-count"><?php echo e(method_exists($postTags, 'total') ? $postTags->total() : $totalTags); ?> Etiket</span>
        </div>
        <small class="text-muted">Blog yazılarında kullanılan çok dilli etiket tanımları</small>
      </div>

      <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
        <?php if($totalTags > 0): ?>
          <div class="pti-search-box">
            <i class="fas fa-search pti-search-icon"></i>
            <input type="text" id="postTagSearchInput" class="form-control pti-search-input"
                   placeholder="ID, etiket adı veya uzantı (slug) ara...">
          </div>
        <?php endif; ?>

        <a href="<?php echo e(route('post-tag.create')); ?>" class="btn btn-primary pti-add-btn"
           data-toggle="tooltip" data-placement="bottom" title="Yeni etiket ekle">
          <i class="fas fa-plus mr-1"></i> Etiket Ekle
        </a>
      </div>
    </div>

    
    <?php if($totalTags > 0): ?>
      <div class="pti-tabs" role="tablist">
        <button type="button" class="pti-tab is-active" data-filter="all">
          <span>Tümü</span>
          <span class="pti-tab-pill"><?php echo e($totalTags); ?></span>
        </button>
        <button type="button" class="pti-tab" data-filter="active">
          <span>Aktif</span>
          <span class="pti-tab-pill is-success"><?php echo e($activeTags); ?></span>
        </button>
        <button type="button" class="pti-tab" data-filter="inactive">
          <span>Pasif</span>
          <span class="pti-tab-pill is-warn"><?php echo e($totalTags - $activeTags); ?></span>
        </button>
      </div>
    <?php endif; ?>

    <div class="card-body">
      <div class="pti-record">
        <div class="table-responsive">
          <table class="table pti-table mb-0" id="postTagTable">
            <thead>
              <tr>
                <th style="width: 80px;">Sıra No</th>
                <th style="width: 34%;">Etiket Başlığı</th>
                <th style="width: 30%;">URL Uzantısı (Slug)</th>
                <th style="width: 120px;">Durum</th>
                <th style="width: 110px;" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $postTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr data-status="<?php echo e($data->status); ?>">
                  <td>
                    <span class="pti-id-badge">#<?php echo e($data->id); ?></span>
                  </td>

                  <td>
                    <div class="pti-title">
                      <span class="pti-hash">#</span><?php echo e($data->title_tr ?: '—'); ?>

                    </div>
                    <?php if($data->title_en): ?>
                      <div class="pti-sub">EN: <?php echo e($data->title_en); ?></div>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($data->slug_tr): ?>
                      <code class="pti-slug">/<?php echo e($data->slug_tr); ?></code>
                    <?php else: ?>
                      <span class="pti-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($data->status === 'active'): ?>
                      <span class="pti-status is-active">
                        <span class="pti-dot is-green"></span>Aktif
                      </span>
                    <?php else: ?>
                      <span class="pti-status is-inactive">
                        <span class="pti-dot is-amber"></span>Pasif
                      </span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <a href="<?php echo e(route('post-tag.edit', $data->id)); ?>"
                         class="pti-action pti-edit mr-1"
                         data-toggle="tooltip"
                         data-placement="bottom"
                         title="Düzenle">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form method="POST" action="<?php echo e(route('post-tag.destroy', [$data->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit"
                                class="pti-action pti-delete dltBtn"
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
                    <div class="pti-empty-state">
                      <i class="fas fa-tags fa-2x mb-2 text-muted"></i>
                      <p class="mb-2 font-weight-bold text-dark">Henüz etiket eklenmemiş</p>
                      <a href="<?php echo e(route('post-tag.create')); ?>" class="btn btn-sm btn-primary pti-add-btn">
                        <i class="fas fa-plus mr-1"></i> İlk Etiketi Ekle
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if(method_exists($postTags, 'links')): ?>
        <div class="mt-3 d-flex justify-content-end">
          <?php echo e($postTags->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .post-tag-index .pti-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .post-tag-index .pti-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .post-tag-index .pti-badge-count { padding: 3px 10px; border-radius: 999px; background: #eaf0ff; color: #4e73df; font-size: .75rem; font-weight: 700; }
    .post-tag-index .pti-add-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; white-space: nowrap; }

    /* Arama Kutusu */
    .post-tag-index .pti-search-box { position: relative; min-width: 260px; max-width: 320px; }
    .post-tag-index .pti-search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: .85rem; }
    .post-tag-index .pti-search-input { padding-left: 36px; border-radius: 10px; border: 1px solid #e2e6f0; background: #f8f9fc; font-size: .88rem; height: 38px; transition: all .15s; }
    .post-tag-index .pti-search-input:focus { background: #fff; border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }

    /* Sekmeler */
    .post-tag-index .pti-tabs { display: flex; gap: 4px; padding: 10px 16px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .post-tag-index .pti-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background: transparent; border: 0; color: #6b7280; font-weight: 600; font-size: .88rem; border-radius: 10px 10px 0 0; cursor: pointer; transition: color .15s, background .15s; white-space: nowrap; }
    .post-tag-index .pti-tab:hover { color: #1f2937; background: #eef1f9; }
    .post-tag-index .pti-tab:focus { outline: none; }
    .post-tag-index .pti-tab.is-active { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }
    .post-tag-index .pti-tab-pill { padding: 1px 7px; border-radius: 999px; background: #e8ebf3; color: #4b5563; font-size: .72rem; font-weight: 700; }
    .post-tag-index .pti-tab.is-active .pti-tab-pill { background: #eaf0ff; color: #4e73df; }
    .post-tag-index .pti-tab-pill.is-success { background: #e6f7ee; color: #17a05d; }
    .post-tag-index .pti-tab-pill.is-warn { background: #fff4e0; color: #d98200; }

    /* Tablo */
    .post-tag-index .pti-record { border: 1px solid #e8ebf3; border-radius: 12px; overflow: hidden; }
    .post-tag-index .pti-table { border: 0; }
    .post-tag-index .pti-table thead th { border: 0; border-bottom: 1px solid #e8ebf3; color: #6b7280; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; padding: 12px 16px; background: #f7f8fc; white-space: nowrap; }
    .post-tag-index .pti-table tbody td { border: 0; border-bottom: 1px solid #f0f2f8; vertical-align: middle; padding: 12px 16px; }
    .post-tag-index .pti-table tbody tr:last-child td { border-bottom: 0; }
    .post-tag-index .pti-table tbody tr:hover { background: #fafbff; }

    /* Hücre Detayları */
    .post-tag-index .pti-id-badge { display: inline-block; padding: 3px 9px; border-radius: 8px; background: #f3f4f8; color: #4b5563; font-size: .78rem; font-weight: 700; }
    .post-tag-index .pti-title { font-weight: 700; color: #1f2937; font-size: .92rem; }
    .post-tag-index .pti-hash { color: #4e73df; font-weight: 800; margin-right: 2px; }
    .post-tag-index .pti-sub { font-size: .78rem; color: #6b7280; margin-top: 2px; }
    .post-tag-index .pti-slug { display: inline-block; padding: 3px 9px; border-radius: 6px; background: #f3f5fa; color: #3b5bc2; font-size: .8rem; font-weight: 600; }
    .post-tag-index .pti-empty { color: #c0c6d4; }

    .post-tag-index .pti-status { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 700; }
    .post-tag-index .pti-status.is-active { background: #e6f7ee; color: #17a05d; }
    .post-tag-index .pti-status.is-inactive { background: #fff4e0; color: #d98200; }
    .post-tag-index .pti-dot { width: 7px; height: 7px; border-radius: 50%; }
    .post-tag-index .pti-dot.is-green { background: #17a05d; }
    .post-tag-index .pti-dot.is-amber { background: #f59e0b; }

    /* Eylem Butonları */
    .post-tag-index .pti-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; cursor: pointer; transition: transform .15s, background .15s, color .15s; }
    .post-tag-index .pti-action:hover { transform: translateY(-1px); }
    .post-tag-index .pti-action:focus { outline: none; }
    .post-tag-index .pti-edit { background: #eaf0ff; color: #4e73df; }
    .post-tag-index .pti-edit:hover { background: #4e73df; color: #fff; text-decoration: none; }
    .post-tag-index .pti-delete { background: #fdecea; color: #e74a3b; }
    .post-tag-index .pti-delete:hover { background: #e74a3b; color: #fff; }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var activeFilter = 'all';
      var searchInput = document.getElementById('postTagSearchInput');
      var rows = document.querySelectorAll('#postTagTable tbody tr');

      function applyFilters() {
        var query = searchInput ? searchInput.value.toLocaleLowerCase('tr-TR').trim() : '';

        rows.forEach(function (row) {
          if (row.querySelector('.pti-empty-state')) return;
          var status = row.dataset.status;
          var matchesTab = (activeFilter === 'all') || (status === activeFilter);
          var matchesSearch = row.textContent.toLocaleLowerCase('tr-TR').indexOf(query) > -1;
          row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
        });
      }

      document.querySelectorAll('.post-tag-index .pti-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.post-tag-index .pti-tab').forEach(function (t) {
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

      document.querySelectorAll('.post-tag-index .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen etiket geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen etiket geri getirilemez!',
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
<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/enes/eformaksan/resources/views/backend/posttag/index.blade.php ENDPATH**/ ?>