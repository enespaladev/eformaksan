<?php
  $unreadNotifications = Auth::user()->unreadNotifications;
  $unreadCount         = $unreadNotifications->count();
?>

<div id="notifications">
  <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
     data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Bildirim Merkezi">
    <i class="fas fa-bell fa-fw"></i>
    
    <span class="badge badge-danger badge-counter <?php echo e($unreadCount == 0 ? 'd-none' : ''); ?>">
      <span class="count" data-count="<?php echo e($unreadCount > 5 ? 5 : $unreadCount); ?>">
        <?php echo e($unreadCount > 5 ? '5+' : $unreadCount); ?>

      </span>
    </span>
  </a>

  
  <div class="dropdown-list dropdown-menu dropdown-menu-right modern-notif-dropdown animated--grow-in"
       aria-labelledby="alertsDropdown">

    <div class="mnd-header">
      <div class="d-flex align-items-center" style="gap: 8px;">
        <span class="mnd-title">Bildirim Merkezi</span>
        <span class="mnd-badge"><?php echo e($unreadCount); ?></span>
      </div>
      <span class="mnd-subtitle">Okunmamış</span>
    </div>

    <div id="notification-items" class="mnd-list">
      <?php $__empty_1 = true; $__currentLoopData = $unreadNotifications->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a class="dropdown-item mnd-item notification-item"
           target="_blank"
           href="<?php echo e(route('admin.notification', $notification->id)); ?>">
          <div class="mnd-icon-wrap">
            <div class="mnd-icon-circle">
              <i class="fas <?php echo e($notification->data['fas'] ?? 'fa-bell'); ?>"></i>
            </div>
            <?php if($notification->unread()): ?>
              <span class="mnd-unread-dot"></span>
            <?php endif; ?>
          </div>

          <div class="mnd-content">
            <div class="mnd-text <?php echo e($notification->unread() ? 'is-unread' : ''); ?>">
              <?php echo e($notification->data['title'] ?? 'Yeni Bildirim'); ?>

            </div>
            <div class="mnd-time">
              <i class="far fa-clock mr-1"></i><?php echo e($notification->created_at->diffForHumans()); ?>

              <span class="mx-1">·</span>
              <?php echo e($notification->created_at->format('d.m.Y H:i')); ?>

            </div>
          </div>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="mnd-empty">
          <div class="mnd-empty-icon">
            <i class="far fa-bell-slash"></i>
          </div>
          <div class="font-weight-bold text-dark small">Okunmamış bildirim yok</div>
          <small class="text-muted">Sistem ve başvuru bildirimleri burada görünür</small>
        </div>
      <?php endif; ?>
    </div>

    <a class="mnd-footer" href="<?php echo e(route('all.notification')); ?>">
      <span>Tüm Bildirimleri Gör</span>
      <i class="fas fa-arrow-right ml-1"></i>
    </a>
  </div>
</div>

<style>
  .modern-notif-dropdown {
    width: 340px !important;
    border: 1px solid #e8ebf3 !important;
    border-radius: 14px !important;
    padding: 0 !important;
    margin-top: 8px !important;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(20, 30, 60, .14) !important;
  }

  /* Başlık */
  .modern-notif-dropdown .mnd-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 13px 16px;
    background: #f7f8fc;
    border-bottom: 1px solid #e8ebf3;
  }
  .modern-notif-dropdown .mnd-title {
    font-size: .85rem;
    font-weight: 700;
    color: #1f2937;
    text-transform: none;
    letter-spacing: 0;
  }
  .modern-notif-dropdown .mnd-badge {
    padding: 1px 8px;
    border-radius: 999px;
    background: #eaf0ff;
    color: #4e73df;
    font-size: .72rem;
    font-weight: 700;
  }
  .modern-notif-dropdown .mnd-subtitle {
    font-size: .72rem;
    font-weight: 600;
    color: #9ca3af;
  }

  /* Bildirim Öğeleri */
  .modern-notif-dropdown .mnd-list {
    max-height: 310px;
    overflow-y: auto;
  }
  .modern-notif-dropdown .mnd-item {
    display: flex !important;
    align-items: center;
    gap: 12px;
    padding: 11px 16px !important;
    border-bottom: 1px solid #f1f3f9 !important;
    white-space: normal !important;
    transition: background .15s ease;
  }
  .modern-notif-dropdown .mnd-item:last-child {
    border-bottom: 0 !important;
  }
  .modern-notif-dropdown .mnd-item:hover {
    background: #f6f8fe !important;
  }
  .modern-notif-dropdown .mnd-icon-wrap {
    position: relative;
    flex-shrink: 0;
  }
  .modern-notif-dropdown .mnd-icon-circle {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #eaf0ff;
    color: #4e73df;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .95rem;
    transition: background .15s, color .15s;
  }
  .modern-notif-dropdown .mnd-item:hover .mnd-icon-circle {
    background: #4e73df;
    color: #fff;
  }
  .modern-notif-dropdown .mnd-unread-dot {
    position: absolute;
    top: -2px;
    right: -2px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #e74a3b;
    border: 2px solid #fff;
  }
  .modern-notif-dropdown .mnd-content {
    flex: 1;
    min-width: 0;
  }
  .modern-notif-dropdown .mnd-text {
    font-size: .83rem;
    color: #4b5563;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .modern-notif-dropdown .mnd-text.is-unread {
    font-weight: 700;
    color: #1f2937;
  }
  .modern-notif-dropdown .mnd-time {
    font-size: .72rem;
    color: #9ca3af;
    margin-top: 3px;
  }
  .modern-notif-dropdown .mnd-time i {
    font-size: .68rem;
  }

  /* Boş Durum */
  .modern-notif-dropdown .mnd-empty {
    padding: 28px 16px;
    text-align: center;
  }
  .modern-notif-dropdown .mnd-empty-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #f3f5fa;
    color: #9ca3af;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    margin-bottom: 8px;
  }

  /* Alt Bağlantı */
  .modern-notif-dropdown .mnd-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 11px 16px;
    background: #fafbfe;
    border-top: 1px solid #e8ebf3;
    font-size: .8rem;
    font-weight: 700;
    color: #4e73df;
    text-decoration: none;
    transition: background .15s, color .15s;
  }
  .modern-notif-dropdown .mnd-footer:hover {
    background: #eaf0ff;
    color: #3656b8;
    text-decoration: none;
  }
</style><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/notification/show.blade.php ENDPATH**/ ?>