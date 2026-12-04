<?php
  $totalUsers  = $users->count();
  $activeUsers = $users->where('status', 'active')->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="user-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card ui-card mb-4">
    
    <div class="ui-header">
      <div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          <h5 class="mb-0 font-weight-bold text-dark">Kullanıcı Listesi</h5>
          <span class="ui-badge-count"><?php echo e(method_exists($users, 'total') ? $users->total() : $totalUsers); ?> Kullanıcı</span>
        </div>
        <small class="text-muted">Yönetim paneline erişim yetkisi olan sistem kullanıcıları</small>
      </div>

      <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
        <?php if($totalUsers > 0): ?>
          <div class="ui-search-box">
            <i class="fas fa-search ui-search-icon"></i>
            <input type="text" id="userSearchInput" class="form-control ui-search-input"
                   placeholder="Ad soyad, e-posta veya rol ara...">
          </div>
        <?php endif; ?>

        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary ui-add-btn"
           data-toggle="tooltip" data-placement="bottom" title="Yeni kullanıcı ekle">
          <i class="fas fa-plus mr-1"></i> Kullanıcı Ekle
        </a>
      </div>
    </div>

    
    <?php if($totalUsers > 0): ?>
      <div class="ui-tabs" role="tablist">
        <button type="button" class="ui-tab is-active" data-filter="all">
          <span>Tümü</span>
          <span class="ui-tab-pill"><?php echo e($totalUsers); ?></span>
        </button>
        <button type="button" class="ui-tab" data-filter="active">
          <span>Aktif</span>
          <span class="ui-tab-pill is-success"><?php echo e($activeUsers); ?></span>
        </button>
        <button type="button" class="ui-tab" data-filter="inactive">
          <span>Pasif</span>
          <span class="ui-tab-pill is-warn"><?php echo e($totalUsers - $activeUsers); ?></span>
        </button>
      </div>
    <?php endif; ?>

    <div class="card-body">
      <div class="ui-record">
        <div class="table-responsive">
          <table class="table ui-table mb-0" id="userTable">
            <thead>
              <tr>
                <th style="width: 70px;">#</th>
                <th style="width: 34%;">Kullanıcı</th>
                <th style="width: 16%;">Rolü</th>
                <th style="width: 14%;">Durum</th>
                <th style="width: 16%;">Kayıt Tarihi</th>
                <th style="width: 100px;" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                  $avatar = $user->photo ?: asset('backend/img/avatar.png');
                  $isAdmin = $user->role === 'admin';
                ?>
                <tr data-status="<?php echo e($user->status); ?>">
                  <td>
                    <span class="ui-id-badge">#<?php echo e($user->id); ?></span>
                  </td>

                  <td>
                    <div class="d-flex align-items-center" style="gap: 12px;">
                      <img src="<?php echo e($avatar); ?>" class="ui-avatar" alt="<?php echo e($user->name); ?>">
                      <div>
                        <div class="ui-name"><?php echo e($user->name); ?></div>
                        <a href="mailto:<?php echo e($user->email); ?>" class="ui-email">
                          <i class="far fa-envelope mr-1"></i><?php echo e($user->email); ?>

                        </a>
                      </div>
                    </div>
                  </td>

                  <td>
                    <?php if($isAdmin): ?>
                      <span class="ui-role is-admin">
                        <i class="fas fa-shield-alt mr-1"></i>Yönetici
                      </span>
                    <?php else: ?>
                      <span class="ui-role is-user">
                        <i class="fas fa-user mr-1"></i>Kullanıcı
                      </span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($user->status === 'active'): ?>
                      <span class="ui-status is-active">
                        <span class="ui-dot is-green"></span>Aktif
                      </span>
                    <?php else: ?>
                      <span class="ui-status is-inactive">
                        <span class="ui-dot is-amber"></span>Pasif
                      </span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($user->created_at): ?>
                      <div class="ui-date">
                        <i class="far fa-calendar-alt mr-1 text-muted"></i><?php echo e($user->created_at->format('d.m.Y')); ?>

                      </div>
                      <small class="text-muted"><?php echo e($user->created_at->format('H:i')); ?></small>
                    <?php else: ?>
                      <span class="ui-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <a href="<?php echo e(route('users.edit', $user->id)); ?>"
                         class="ui-action ui-edit mr-1"
                         data-toggle="tooltip"
                         data-placement="bottom"
                         title="Düzenle">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form method="POST" action="<?php echo e(route('users.destroy', [$user->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit"
                                class="ui-action ui-delete dltBtn"
                                data-id="<?php echo e($user->id); ?>"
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
                  <td colspan="6" class="text-center py-5">
                    <div class="ui-empty-state">
                      <i class="fas fa-users fa-2x mb-2 text-muted"></i>
                      <p class="mb-2 font-weight-bold text-dark">Henüz kullanıcı bulunmuyor</p>
                      <a href="<?php echo e(route('users.create')); ?>" class="btn btn-sm btn-primary ui-add-btn">
                        <i class="fas fa-plus mr-1"></i> İlk Kullanıcıyı Ekle
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if(method_exists($users, 'links')): ?>
        <div class="mt-3 d-flex justify-content-end">
          <?php echo e($users->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .user-index .ui-card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(20, 30, 60, .07); overflow: hidden; }
    .user-index .ui-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 20px 24px 16px; flex-wrap: wrap; }
    .user-index .ui-badge-count { padding: 3px 10px; border-radius: 999px; background: #eaf0ff; color: #4e73df; font-size: .75rem; font-weight: 700; }
    .user-index .ui-add-btn { border-radius: 10px; font-weight: 600; padding: 8px 16px; white-space: nowrap; }

    /* Arama Kutusu */
    .user-index .ui-search-box { position: relative; min-width: 260px; max-width: 320px; }
    .user-index .ui-search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: .85rem; }
    .user-index .ui-search-input { padding-left: 36px; border-radius: 10px; border: 1px solid #e2e6f0; background: #f8f9fc; font-size: .88rem; height: 38px; transition: all .15s; }
    .user-index .ui-search-input:focus { background: #fff; border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78, 115, 223, .12); }

    /* Sekmeler */
    .user-index .ui-tabs { display: flex; gap: 4px; padding: 10px 16px 0; background: #f7f8fc; border-top: 1px solid #e8ebf3; border-bottom: 1px solid #e8ebf3; overflow-x: auto; }
    .user-index .ui-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background: transparent; border: 0; color: #6b7280; font-weight: 600; font-size: .88rem; border-radius: 10px 10px 0 0; cursor: pointer; transition: color .15s, background .15s; white-space: nowrap; }
    .user-index .ui-tab:hover { color: #1f2937; background: #eef1f9; }
    .user-index .ui-tab:focus { outline: none; }
    .user-index .ui-tab.is-active { background: #fff; color: #4e73df; box-shadow: 0 -2px 0 #4e73df inset; }
    .user-index .ui-tab-pill { padding: 1px 7px; border-radius: 999px; background: #e8ebf3; color: #4b5563; font-size: .72rem; font-weight: 700; }
    .user-index .ui-tab.is-active .ui-tab-pill { background: #eaf0ff; color: #4e73df; }
    .user-index .ui-tab-pill.is-success { background: #e6f7ee; color: #17a05d; }
    .user-index .ui-tab-pill.is-warn { background: #fff4e0; color: #d98200; }

    /* Tablo */
    .user-index .ui-record { border: 1px solid #e8ebf3; border-radius: 12px; overflow: hidden; }
    .user-index .ui-table { border: 0; }
    .user-index .ui-table thead th { border: 0; border-bottom: 1px solid #e8ebf3; color: #6b7280; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; padding: 12px 16px; background: #f7f8fc; white-space: nowrap; }
    .user-index .ui-table tbody td { border: 0; border-bottom: 1px solid #f0f2f8; vertical-align: middle; padding: 12px 16px; }
    .user-index .ui-table tbody tr:last-child td { border-bottom: 0; }
    .user-index .ui-table tbody tr:hover { background: #fafbff; }

    /* Hücre Detayları */
    .user-index .ui-id-badge { display: inline-block; padding: 3px 9px; border-radius: 8px; background: #f3f4f8; color: #4b5563; font-size: .78rem; font-weight: 700; }
    .user-index .ui-avatar { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid #e8ebf3; background: #fff; flex-shrink: 0; }
    .user-index .ui-name { font-weight: 700; color: #1f2937; font-size: .92rem; }
    .user-index .ui-email { font-size: .8rem; color: #6b7280; text-decoration: none; }
    .user-index .ui-email:hover { color: #4e73df; }

    .user-index .ui-role { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 999px; font-size: .76rem; font-weight: 600; }
    .user-index .ui-role.is-admin { background: #eef2ff; color: #4f46e5; }
    .user-index .ui-role.is-user { background: #f3f4f6; color: #4b5563; }

    .user-index .ui-status { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: .75rem; font-weight: 700; }
    .user-index .ui-status.is-active { background: #e6f7ee; color: #17a05d; }
    .user-index .ui-status.is-inactive { background: #fff4e0; color: #d98200; }
    .user-index .ui-dot { width: 7px; height: 7px; border-radius: 50%; }
    .user-index .ui-dot.is-green { background: #17a05d; }
    .user-index .ui-dot.is-amber { background: #f59e0b; }
    .user-index .ui-date { font-size: .84rem; font-weight: 600; color: #374151; white-space: nowrap; }
    .user-index .ui-empty { color: #c0c6d4; }

    /* Eylem Butonları */
    .user-index .ui-action { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 10px; cursor: pointer; transition: transform .15s, background .15s, color .15s; }
    .user-index .ui-action:hover { transform: translateY(-1px); }
    .user-index .ui-action:focus { outline: none; }
    .user-index .ui-edit { background: #eaf0ff; color: #4e73df; }
    .user-index .ui-edit:hover { background: #4e73df; color: #fff; text-decoration: none; }
    .user-index .ui-delete { background: #fdecea; color: #e74a3b; }
    .user-index .ui-delete:hover { background: #e74a3b; color: #fff; }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var activeFilter = 'all';
      var searchInput = document.getElementById('userSearchInput');
      var rows = document.querySelectorAll('#userTable tbody tr');

      function applyFilters() {
        var query = searchInput ? searchInput.value.toLocaleLowerCase('tr-TR').trim() : '';

        rows.forEach(function (row) {
          if (row.querySelector('.ui-empty-state')) return;
          var status = row.dataset.status;
          var matchesTab = (activeFilter === 'all') || (status === activeFilter);
          var matchesSearch = row.textContent.toLocaleLowerCase('tr-TR').indexOf(query) > -1;
          row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
        });
      }

      document.querySelectorAll('.user-index .ui-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.user-index .ui-tab').forEach(function (t) {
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

      document.querySelectorAll('.user-index .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen kullanıcı geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen kullanıcı hesabı kalıcı olarak silinecektir!',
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

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/users/index.blade.php ENDPATH**/ ?>