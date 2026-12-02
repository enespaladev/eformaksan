<?php
  $totalMessages  = $messages->count();
  $unreadMessages = $messages->whereNull('read_at')->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="message-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card mi-card mb-4">
    
    <div class="mi-header">
      <div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          <h5 class="mb-0 font-weight-bold text-dark">Gelen Mesajlar</h5>
          <span class="mi-badge-count"><?php echo e($totalMessages); ?> Mesaj</span>
          <?php if($unreadMessages > 0): ?>
            <span class="mi-badge-unread"><?php echo e($unreadMessages); ?> Okunmamış</span>
          <?php endif; ?>
        </div>
        <small class="text-muted">İletişim formu üzerinden gönderilen ziyaretçi mesajları</small>
      </div>

      <?php if($totalMessages > 0): ?>
        <div class="mi-search-box">
          <i class="fas fa-search mi-search-icon"></i>
          <input type="text" id="messageSearchInput" class="form-control mi-search-input"
                 placeholder="Ad, e-posta, telefon veya mesaj ara...">
        </div>
      <?php endif; ?>
    </div>

    
    <?php if($totalMessages > 0): ?>
      <div class="mi-tabs" role="tablist">
        <button type="button" class="mi-tab is-active" data-filter="all">
          <span>Tümü</span>
          <span class="mi-tab-pill"><?php echo e($totalMessages); ?></span>
        </button>
        <button type="button" class="mi-tab" data-filter="unread">
          <span>Okunmamış</span>
          <span class="mi-tab-pill is-warn"><?php echo e($unreadMessages); ?></span>
        </button>
        <button type="button" class="mi-tab" data-filter="read">
          <span>Okunmuş</span>
          <span class="mi-tab-pill"><?php echo e($totalMessages - $unreadMessages); ?></span>
        </button>
      </div>
    <?php endif; ?>

    <div class="card-body">
      <div class="mi-record">
        <div class="table-responsive">
          <table class="table mi-table mb-0" id="messageTable">
            <thead>
              <tr>
                <th style="width: 55px;">#</th>
                <th style="width: 125px;">Durum</th>
                <th style="width: 24%;">Gönderen Bilgileri</th>
                <th>Mesaj İçeriği</th>
                <th style="width: 145px;">Tarih</th>
                <th style="width: 100px;" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $isRead = !is_null($message->read_at); ?>
                <tr class="<?php echo e($isRead ? '' : 'mi-row-unread'); ?>" data-status="<?php echo e($isRead ? 'read' : 'unread'); ?>">
                  <td class="font-weight-bold text-muted">
                    <?php echo e($loop->iteration); ?>

                  </td>

                  
                  <td>
                    <?php if($isRead): ?>
                      <span class="mi-status is-read">
                        <i class="fas fa-check-double mr-1"></i>Okundu
                      </span>
                    <?php else: ?>
                      <span class="mi-status is-unread">
                        <span class="mi-dot"></span>Yeni
                      </span>
                    <?php endif; ?>
                  </td>

                  
                  <td>
                    <div class="mi-sender-name"><?php echo e($message->ad_soyad); ?></div>
                    <div class="mi-contact-list">
                      <?php if($message->e_posta): ?>
                        <a href="mailto:<?php echo e($message->e_posta); ?>" class="mi-contact-link" title="E-posta gönder">
                          <i class="far fa-envelope mr-1"></i><?php echo e($message->e_posta); ?>

                        </a>
                      <?php endif; ?>
                      <?php if($message->telefon): ?>
                        <a href="tel:<?php echo e($message->telefon); ?>" class="mi-contact-link" title="Ara">
                          <i class="fas fa-phone-alt mr-1"></i><?php echo e($message->telefon); ?>

                        </a>
                      <?php endif; ?>
                    </div>
                  </td>

                  
                  <td>
                    <?php if($message->message): ?>
                      <a href="<?php echo e(route('message.show', $message->id)); ?>" class="mi-msg-link" title="Mesajı aç">
                        <div class="mi-text mi-clamp"><?php echo e($message->message); ?></div>
                      </a>
                    <?php else: ?>
                      <span class="mi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  
                  <td>
                    <?php if($message->created_at): ?>
                      <div class="mi-date">
                        <i class="far fa-calendar-alt mr-1 text-muted"></i><?php echo e($message->created_at->format('d.m.Y')); ?>

                      </div>
                      <small class="text-muted"><?php echo e($message->created_at->format('H:i')); ?></small>
                    <?php else: ?>
                      <span class="mi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  
                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <a href="<?php echo e(route('message.show', $message->id)); ?>"
                         class="mi-action mi-view mr-1"
                         data-toggle="tooltip"
                         data-placement="bottom"
                         title="Mesajı Oku">
                        <i class="fas fa-eye"></i>
                      </a>

                      <form method="POST" action="<?php echo e(route('message.destroy', [$message->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit"
                                class="mi-action mi-delete dltBtn"
                                data-id="<?php echo e($message->id); ?>"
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
                    <div class="mi-empty-state">
                      <i class="far fa-envelope-open fa-2x mb-2 text-muted"></i>
                      <p class="mb-0 font-weight-bold text-dark">Henüz gelen mesaj bulunmuyor</p>
                      <small class="text-muted">İletişim formu üzerinden gönderilen mesajlar burada listelenecektir.</small>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      
      <?php if(method_exists($messages, 'links')): ?>
        <div class="mt-3 d-flex justify-content-center">
          <?php echo e($messages->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .message-index .mi-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
      overflow: hidden;
    }
    .message-index .mi-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 20px 24px 16px;
      flex-wrap: wrap;
    }
    .message-index .mi-badge-count {
      padding: 3px 10px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #4e73df;
      font-size: .75rem;
      font-weight: 700;
    }
    .message-index .mi-badge-unread {
      padding: 3px 10px;
      border-radius: 999px;
      background: #fff4e0;
      color: #d98200;
      font-size: .75rem;
      font-weight: 700;
    }

    /* Arama Kutusu */
    .message-index .mi-search-box {
      position: relative;
      min-width: 280px;
      max-width: 340px;
      width: 100%;
    }
    .message-index .mi-search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: .85rem;
    }
    .message-index .mi-search-input {
      padding-left: 36px;
      border-radius: 10px;
      border: 1px solid #e2e6f0;
      background: #f8f9fc;
      font-size: .88rem;
      height: 38px;
      transition: all .15s;
    }
    .message-index .mi-search-input:focus {
      background: #fff;
      border-color: #4e73df;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, .12);
    }

    /* Filtre Sekmeleri (SEO sayfasındaki sekme stiliyle uyumlu) */
    .message-index .mi-tabs {
      display: flex;
      gap: 4px;
      padding: 10px 16px 0;
      background: #f7f8fc;
      border-top: 1px solid #e8ebf3;
      border-bottom: 1px solid #e8ebf3;
      overflow-x: auto;
    }
    .message-index .mi-tab {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      background: transparent;
      border: 0;
      color: #6b7280;
      font-weight: 600;
      font-size: .88rem;
      border-radius: 10px 10px 0 0;
      cursor: pointer;
      transition: color .15s, background .15s;
      white-space: nowrap;
    }
    .message-index .mi-tab:hover {
      color: #1f2937;
      background: #eef1f9;
    }
    .message-index .mi-tab:focus {
      outline: none;
    }
    .message-index .mi-tab.is-active {
      background: #fff;
      color: #4e73df;
      box-shadow: 0 -2px 0 #4e73df inset;
    }
    .message-index .mi-tab-pill {
      padding: 1px 7px;
      border-radius: 999px;
      background: #e8ebf3;
      color: #4b5563;
      font-size: .72rem;
      font-weight: 700;
    }
    .message-index .mi-tab.is-active .mi-tab-pill {
      background: #eaf0ff;
      color: #4e73df;
    }
    .message-index .mi-tab-pill.is-warn {
      background: #fff4e0;
      color: #d98200;
    }

    /* Tablo Kutusu */
    .message-index .mi-record {
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      overflow: hidden;
    }
    .message-index .mi-table {
      border: 0;
    }
    .message-index .mi-table thead th {
      border: 0;
      border-bottom: 1px solid #e8ebf3;
      color: #6b7280;
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .04em;
      padding: 12px 16px;
      background: #f7f8fc;
      white-space: nowrap;
    }
    .message-index .mi-table tbody td {
      border: 0;
      border-bottom: 1px solid #f0f2f8;
      vertical-align: middle;
      padding: 14px 16px;
    }
    .message-index .mi-table tbody tr:last-child td {
      border-bottom: 0;
    }
    .message-index .mi-table tbody tr:hover {
      background: #fafbff;
    }

    /* Okunmamış Satır Vurgusu */
    .message-index .mi-row-unread {
      background: #fffdf7;
      box-shadow: 3px 0 0 #f6c23e inset;
    }
    .message-index .mi-row-unread .mi-sender-name,
    .message-index .mi-row-unread .mi-text {
      font-weight: 700;
      color: #111827;
    }

    /* Durum Rozetleri */
    .message-index .mi-status {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: .74rem;
      font-weight: 700;
      white-space: nowrap;
    }
    .message-index .mi-status.is-unread {
      background: #fff4e0;
      color: #d98200;
    }
    .message-index .mi-status.is-read {
      background: #e6f7ee;
      color: #17a05d;
    }
    .message-index .mi-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #f59e0b;
      display: inline-block;
    }

    /* Gönderen ve İletişim */
    .message-index .mi-sender-name {
      font-weight: 600;
      color: #1f2937;
      font-size: .92rem;
      margin-bottom: 4px;
    }
    .message-index .mi-contact-list {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .message-index .mi-contact-link {
      font-size: .8rem;
      color: #6b7280;
      text-decoration: none;
      transition: color .15s;
    }
    .message-index .mi-contact-link:hover {
      color: #4e73df;
    }

    /* Mesaj ve Tarih */
    .message-index .mi-msg-link {
      text-decoration: none;
      display: block;
    }
    .message-index .mi-msg-link:hover .mi-text {
      color: #4e73df;
    }
    .message-index .mi-text {
      color: #374151;
      font-size: .88rem;
      line-height: 1.45;
      word-break: break-word;
      transition: color .15s;
    }
    .message-index .mi-clamp {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .message-index .mi-date {
      font-size: .85rem;
      font-weight: 600;
      color: #374151;
      white-space: nowrap;
    }
    .message-index .mi-empty {
      color: #c0c6d4;
    }

    /* Eylem Butonları */
    .message-index .mi-action {
      width: 34px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 0;
      border-radius: 10px;
      cursor: pointer;
      transition: transform .15s, background .15s, color .15s;
    }
    .message-index .mi-action:hover {
      transform: translateY(-1px);
    }
    .message-index .mi-action:focus {
      outline: none;
    }
    .message-index .mi-view {
      background: #eaf0ff;
      color: #4e73df;
    }
    .message-index .mi-view:hover {
      background: #4e73df;
      color: #fff;
      text-decoration: none;
    }
    .message-index .mi-delete {
      background: #fdecea;
      color: #e74a3b;
    }
    .message-index .mi-delete:hover {
      background: #e74a3b;
      color: #fff;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var activeFilter = 'all';
      var searchInput = document.getElementById('messageSearchInput');
      var rows = document.querySelectorAll('#messageTable tbody tr');

      function applyFilters() {
        var query = searchInput ? searchInput.value.toLocaleLowerCase('tr-TR').trim() : '';

        rows.forEach(function (row) {
          if (row.querySelector('.mi-empty-state')) return;

          var status = row.dataset.status;
          var matchesTab = (activeFilter === 'all') || (status === activeFilter);
          var matchesSearch = row.textContent.toLocaleLowerCase('tr-TR').indexOf(query) > -1;

          row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
        });
      }

      // Sekme Filtreleme
      document.querySelectorAll('.message-index .mi-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.message-index .mi-tab').forEach(function (t) {
            t.classList.remove('is-active');
          });
          this.classList.add('is-active');
          activeFilter = this.dataset.filter;
          applyFilters();
        });
      });

      // Canlı Arama
      if (searchInput) {
        searchInput.addEventListener('keyup', applyFilters);
      }

      // Silme Onayı
      document.querySelectorAll('.message-index .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen veriler geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen mesaj kalıcı olarak kaldırılacaktır!',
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

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/message/index.blade.php ENDPATH**/ ?>