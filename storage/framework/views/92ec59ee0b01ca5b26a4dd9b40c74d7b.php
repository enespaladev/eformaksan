<?php
  $totalPosts  = $posts->count();
  $activePosts = $posts->where('status', 'active')->count();
  $authorsMap  = DB::table('users')->pluck('name', 'id');
?>

<?php $__env->startSection('main-content'); ?>
<div class="post-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card bi-card mb-4">
    
    <div class="bi-header">
      <div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          <h5 class="mb-0 font-weight-bold text-dark">Blog Listesi</h5>
          <span class="bi-badge-count"><?php echo e(method_exists($posts, 'total') ? $posts->total() : $totalPosts); ?> Gönderi</span>
        </div>
        <small class="text-muted">Web sitesinde yayınlanan tüm çok dilli blog yazıları ve duyurular</small>
      </div>

      <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
        <?php if($totalPosts > 0): ?>
          <div class="bi-search-box">
            <i class="fas fa-search bi-search-icon"></i>
            <input type="text" id="postSearchInput" class="form-control bi-search-input"
                   placeholder="ID, başlık, kategori, etiket veya yazar ara...">
          </div>
        <?php endif; ?>

        <a href="<?php echo e(route('post.create')); ?>" class="btn btn-primary bi-add-btn"
           data-toggle="tooltip" data-placement="bottom" title="Yeni blog gönderisi ekle">
          <i class="fas fa-plus mr-1"></i> Blog Gönderisi Ekle
        </a>
      </div>
    </div>

    
    <?php if($totalPosts > 0): ?>
      <div class="bi-tabs" role="tablist">
        <button type="button" class="bi-tab is-active" data-filter="all">
          <span>Bu Sayfadakiler</span>
          <span class="bi-tab-pill"><?php echo e($totalPosts); ?></span>
        </button>
        <button type="button" class="bi-tab" data-filter="active">
          <span>Aktif</span>
          <span class="bi-tab-pill is-success"><?php echo e($activePosts); ?></span>
        </button>
        <button type="button" class="bi-tab" data-filter="inactive">
          <span>Pasif</span>
          <span class="bi-tab-pill is-warn"><?php echo e($totalPosts - $activePosts); ?></span>
        </button>
      </div>
    <?php endif; ?>

    <div class="card-body">
      <div class="bi-record">
        <div class="table-responsive">
          <table class="table bi-table mb-0" id="postTable">
            <thead>
              <tr>
                <th style="width: 72px;">Sıra No</th>
                <th style="width: 82px;">Görsel</th>
                <th style="width: 28%;">Başlık</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 18%;">Etiketler</th>
                <th style="width: 13%;">Yazar</th>
                <th style="width: 105px;">Durum</th>
                <th style="width: 100px;" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                  $thumb   = $post->photo ?: asset('backend/img/thumbnail-default.jpg');
                  $tagList = $post->tags ? array_filter(array_map('trim', explode(',', $post->tags))) : [];
                  $author  = $authorsMap[$post->added_by] ?? null;
                ?>
                <tr data-status="<?php echo e($post->status); ?>">
                  <td>
                    <span class="bi-id-badge">#<?php echo e($post->id); ?></span>
                  </td>

                  <td>
                    <div class="bi-thumb-wrap">
                      <img src="<?php echo e($thumb); ?>" class="bi-thumb" alt="<?php echo e($post->title_tr); ?>">
                    </div>
                  </td>

                  <td>
                    <div class="bi-title"><?php echo e($post->title_tr ?: '—'); ?></div>
                    <?php if($post->summary_tr): ?>
                      <div class="bi-summary" title="<?php echo e(strip_tags($post->summary_tr)); ?>">
                        <?php echo e(strip_tags($post->summary_tr)); ?>

                      </div>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if(!empty($post->cat_info->title_tr)): ?>
                      <span class="bi-chip"><?php echo e($post->cat_info->title_tr); ?></span>
                    <?php else: ?>
                      <span class="bi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if(count($tagList) > 0): ?>
                      <div class="d-flex flex-wrap" style="gap: 4px;">
                        <?php $__currentLoopData = array_slice($tagList, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <span class="bi-tag">#<?php echo e($tag); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if(count($tagList) > 3): ?>
                          <span class="bi-tag is-more">+<?php echo e(count($tagList) - 3); ?></span>
                        <?php endif; ?>
                      </div>
                    <?php else: ?>
                      <span class="bi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($author): ?>
                      <div class="bi-author">
                        <i class="far fa-user-circle mr-1 text-muted"></i><?php echo e($author); ?>

                      </div>
                    <?php else: ?>
                      <span class="bi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($post->status === 'active'): ?>
                      <span class="bi-status is-active">
                        <span class="bi-dot is-green"></span>Aktif
                      </span>
                    <?php else: ?>
                      <span class="bi-status is-inactive">
                        <span class="bi-dot is-amber"></span>Pasif
                      </span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <a href="<?php echo e(route('post.edit', $post->id)); ?>"
                         class="bi-action bi-edit mr-1"
                         data-toggle="tooltip"
                         data-placement="bottom"
                         title="Düzenle">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form method="POST" action="<?php echo e(route('post.destroy', [$post->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit"
                                class="bi-action bi-delete dltBtn"
                                data-id="<?php echo e($post->id); ?>"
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
                  <td colspan="8" class="text-center py-5">
                    <div class="bi-empty-state">
                      <i class="far fa-newspaper fa-2x mb-2 text-muted"></i>
                      <p class="mb-2 font-weight-bold text-dark">Henüz blog gönderisi bulunmuyor</p>
                      <a href="<?php echo e(route('post.create')); ?>" class="btn btn-sm btn-primary bi-add-btn">
                        <i class="fas fa-plus mr-1"></i> İlk Gönderiyi Ekle
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if(method_exists($posts, 'links')): ?>
        <div class="mt-3 d-flex justify-content-end">
          <?php echo e($posts->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .post-index .bi-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .post-index .bi-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .post-index .bi-badge-count { padding: 3px 10px; border-radius: 999px; background: #eaf0ff; color: #4e73df; font-size: .75rem; font-weight: 700; }
    .post-index .bi-add-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; white-space: nowrap; }

    /* Arama Kutusu */
    .post-index .bi-search-box { position: relative; min-width: 260px; max-width: 320px; }
    .post-index .bi-search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: .85rem; }
    .post-index .bi-search-input { padding-left: 36px; border-radius: 10px; border: 1px solid #e2e6f0; background: #f8f9fc; font-size: .88rem; height: 38px; transition: all .15s; }
    .post-index .bi-search-input:focus { background: #fff; border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }

    /* Sekmeler */
    .post-index .bi-tabs { display: flex; gap: 4px; padding: 10px 16px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .post-index .bi-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background: transparent; border: 0; color: #6b7280; font-weight: 600; font-size: .88rem; border-radius: 10px 10px 0 0; cursor: pointer; transition: color .15s, background .15s; white-space: nowrap; }
    .post-index .bi-tab:hover { color: #1f2937; background: #eef1f9; }
    .post-index .bi-tab:focus { outline: none; }
    .post-index .bi-tab.is-active { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }
    .post-index .bi-tab-pill { padding: 1px 7px; border-radius: 999px; background: #e8ebf3; color: #4b5563; font-size: .72rem; font-weight: 700; }
    .post-index .bi-tab.is-active .bi-tab-pill { background: #eaf0ff; color: #4e73df; }
    .post-index .bi-tab-pill.is-success { background: #e6f7ee; color: #17a05d; }
    .post-index .bi-tab-pill.is-warn { background: #fff4e0; color: #d98200; }

    /* Tablo */
    .post-index .bi-record { border: 1px solid #e8ebf3; border-radius: 12px; overflow: hidden; }
    .post-index .bi-table { border: 0; }
    .post-index .bi-table thead th { border: 0; border-bottom: 1px solid #e8ebf3; color: #6b7280; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; padding: 12px 16px; background: #f7f8fc; white-space: nowrap; }
    .post-index .bi-table tbody td { border: 0; border-bottom: 1px solid #f0f2f8; vertical-align: middle; padding: 12px 16px; }
    .post-index .bi-table tbody tr:last-child td { border-bottom: 0; }
    .post-index .bi-table tbody tr:hover { background: #fafbff; }

    /* Hücre Detayları */
    .post-index .bi-id-badge { display: inline-block; padding: 3px 9px; border-radius: 8px; background: #f3f4f8; color: #4b5563; font-size: .78rem; font-weight: 700; }
    .post-index .bi-thumb-wrap { width: 54px; height: 42px; border-radius: 8px; border: 1px solid #e8ebf3; background: #fff; overflow: hidden; }
    .post-index .bi-thumb { width: 100%; height: 100%; object-fit: cover; transition: transform .2s; }
    .post-index .bi-thumb-wrap:hover .bi-thumb { transform: scale(1.15); }
    .post-index .bi-title { font-weight: 700; color: #1f2937; font-size: .9rem; }
    .post-index .bi-summary { color: #6b7280; font-size: .8rem; margin-top: 2px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .post-index .bi-chip { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #eaf0ff; color: #3b5bc2; font-size: .76rem; font-weight: 600; }
    .post-index .bi-tag { display: inline-block; padding: 2px 7px; border-radius: 6px; background: #f3f4f6; color: #4b5563; font-size: .72rem; font-weight: 600; }
    .post-index .bi-tag.is-more { background: #e8ebf3; color: #374151; }
    .post-index .bi-author { font-size: .82rem; font-weight: 600; color: #374151; white-space: nowrap; }

    .post-index .bi-status { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 700; }
    .post-index .bi-status.is-active { background: #e6f7ee; color: #17a05d; }
    .post-index .bi-status.is-inactive { background: #fff4e0; color: #d98200; }
    .post-index .bi-dot { width: 7px; height: 7px; border-radius: 50%; }
    .post-index .bi-dot.is-green { background: #17a05d; }
    .post-index .bi-dot.is-amber { background: #f59e0b; }
    .post-index .bi-empty { color: #c0c6d4; }

    /* Eylem Butonları */
    .post-index .bi-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; cursor: pointer; transition: transform .15s, background .15s, color .15s; }
    .post-index .bi-action:hover { transform: translateY(-1px); }
    .post-index .bi-action:focus { outline: none; }
    .post-index .bi-edit { background: #eaf0ff; color: #4e73df; }
    .post-index .bi-edit:hover { background: #4e73df; color: #fff; text-decoration: none; }
    .post-index .bi-delete { background: #fdecea; color: #e74a3b; }
    .post-index .bi-delete:hover { background: #e74a3b; color: #fff; }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var activeFilter = 'all';
      var searchInput = document.getElementById('postSearchInput');
      var rows = document.querySelectorAll('#postTable tbody tr');

      function applyFilters() {
        var query = searchInput ? searchInput.value.toLocaleLowerCase('tr-TR').trim() : '';

        rows.forEach(function (row) {
          if (row.querySelector('.bi-empty-state')) return;
          var status = row.dataset.status;
          var matchesTab = (activeFilter === 'all') || (status === activeFilter);
          var matchesSearch = row.textContent.toLocaleLowerCase('tr-TR').indexOf(query) > -1;
          row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
        });
      }

      document.querySelectorAll('.post-index .bi-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.post-index .bi-tab').forEach(function (t) {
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

      document.querySelectorAll('.post-index .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen blog gönderisi geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen blog gönderisi geri getirilemez!',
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
<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/enes/eformaksan/resources/views/backend/post/index.blade.php ENDPATH**/ ?>