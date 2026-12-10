<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top modern-topbar">

  
  <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-2 mt-toggle-btn" title="Menüyü Aç/Kapat">
    <i class="fa fa-bars"></i>
  </button>

  
  <div class="d-flex align-items-center">
    <a href="<?php echo e(route('home')); ?>" target="_blank" class="mt-site-btn"
       data-toggle="tooltip" data-placement="bottom" title="Web sitesini yeni sekmede aç">
      <span class="mt-site-icon">
        <i class="fas fa-globe"></i>
      </span>
      <span class="d-none d-sm-inline">Siteyi Görüntüle</span>
      <i class="fas fa-external-link-alt mt-ext-icon d-none d-sm-inline"></i>
    </a>
  </div>

  
  <ul class="navbar-nav ml-auto align-items-center">

    
    <li class="nav-item dropdown no-arrow mx-1 mt-icon-item">
      <?php echo $__env->make('backend.notification.show', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </li>

    
    <li class="nav-item dropdown no-arrow mx-1 mt-icon-item" id="messageT" data-url="<?php echo e(route('messages.five')); ?>">
      <?php echo $__env->make('backend.message.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </li>

    <li class="topbar-divider d-none d-sm-block"></li>

    
    <?php
      $currentUser = Auth()->user();
      $userAvatar  = $currentUser->photo ?: asset('backend/img/avatar.png');
    ?>
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle mt-user-trigger" href="#" id="userDropdown" role="button"
         data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <div class="d-none d-lg-flex flex-column text-right mr-2">
          <span class="mt-user-name"><?php echo e($currentUser->name); ?></span>
          <span class="mt-user-role"><?php echo e(($currentUser->role ?? '') === 'admin' ? 'Yönetici' : 'Kullanıcı'); ?></span>
        </div>
        <div class="mt-avatar-wrap">
          <img class="img-profile rounded-circle" src="<?php echo e($userAvatar); ?>" alt="<?php echo e($currentUser->name); ?>">
          <span class="mt-online-dot"></span>
        </div>
      </a>

      
      <div class="dropdown-menu dropdown-menu-right mt-user-menu animated--grow-in" aria-labelledby="userDropdown">
        <div class="mt-menu-header">
          <div class="font-weight-bold text-dark text-truncate"><?php echo e($currentUser->name); ?></div>
          <small class="text-muted d-block text-truncate"><?php echo e($currentUser->email); ?></small>
        </div>

        <div class="dropdown-divider my-1"></div>

        <a class="dropdown-item mt-menu-item" href="<?php echo e(route('admin-profile')); ?>">
          <span class="mt-menu-icon is-blue"><i class="fas fa-user"></i></span>
          <span>Profilim</span>
        </a>

        <a class="dropdown-item mt-menu-item" href="<?php echo e(route('change.password.form')); ?>">
          <span class="mt-menu-icon is-amber"><i class="fas fa-key"></i></span>
          <span>Şifre Güncelle</span>
        </a>

        <a class="dropdown-item mt-menu-item" href="<?php echo e(route('settings')); ?>">
          <span class="mt-menu-icon is-slate"><i class="fas fa-cog"></i></span>
          <span>Genel Ayarlar</span>
        </a>

        <div class="dropdown-divider my-1"></div>

        <a class="dropdown-item mt-menu-item is-danger" href="<?php echo e(route('logout')); ?>"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <span class="mt-menu-icon is-red"><i class="fas fa-sign-out-alt"></i></span>
          <span><?php echo e(__('Çıkış Yap')); ?></span>
        </a>

        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
          <?php echo csrf_field(); ?>
        </form>
      </div>
    </li>

  </ul>

</nav>

<style>
  .modern-topbar {
    height: 68px;
    padding: 0 24px;
    border-bottom: 1px solid #e8ebf3;
    box-shadow: 0 2px 12px rgba(20, 30, 60, .05) !important;
  }

  /* Mobil Sidebar Toggle */
  .modern-topbar .mt-toggle-btn {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f3f5fa;
    color: #4b5563;
    transition: background .15s, color .15s;
  }
  .modern-topbar .mt-toggle-btn:hover {
    background: #eaf0ff;
    color: #4e73df;
  }

  /* Siteyi Görüntüle Butonu */
  .modern-topbar .mt-site-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px 6px 8px;
    border-radius: 999px;
    background: #f5f7fc;
    border: 1px solid #e4e8f2;
    color: #374151;
    font-size: .83rem;
    font-weight: 600;
    text-decoration: none;
    transition: all .15s ease;
  }
  .modern-topbar .mt-site-btn:hover {
    background: #eaf0ff;
    border-color: #cfdbfa;
    color: #4e73df;
    text-decoration: none;
    transform: translateY(-1px);
  }
  .modern-topbar .mt-site-icon {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #fff;
    color: #4e73df;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: .78rem;
    box-shadow: 0 1px 4px rgba(20, 30, 60, .08);
  }
  .modern-topbar .mt-ext-icon {
    font-size: .68rem;
    opacity: .65;
  }

  /* Bildirim & Mesaj İkon Kutuları (Hem direkt hem #messages / #notifications içindeki .nav-link) */
  .modern-topbar .mt-icon-item .nav-link {
    position: relative;
    width: 40px;
    height: 40px !important;
    padding: 0 !important;
    border-radius: 11px;
    background: #f5f7fc;
    border: 1px solid #e8ebf3;
    color: #4b5563 !important;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    font-size: .95rem;
    transition: background .15s, color .15s, border-color .15s;
  }
  .modern-topbar .mt-icon-item .nav-link:hover,
  .modern-topbar .mt-icon-item.show .nav-link {
    background: #eaf0ff;
    border-color: #cfdbfa;
    color: #4e73df !important;
  }

  /* Sayaç Rozeti Düzeltmesi (SB Admin 2 margin-top sıfırlandı) */
  .modern-topbar .mt-icon-item .nav-link .badge-counter {
    position: absolute !important;
    top: -5px !important;
    right: -5px !important;
    margin: 0 !important;
    min-width: 18px;
    height: 18px;
    padding: 0 5px !important;
    border-radius: 999px !important;
    font-size: .64rem !important;
    font-weight: 700;
    line-height: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
    box-shadow: 0 2px 6px rgba(231, 74, 59, .35);
    transform: none !important;
  }

  /* Ayırıcı Çizgi */
  .modern-topbar .topbar-divider {
    width: 0;
    border-right: 1px solid #e8ebf3;
    height: 30px;
    margin: 0 14px;
  }

  /* Kullanıcı Profil Tetikleyicisi */
  .modern-topbar .mt-user-trigger {
    display: inline-flex !important;
    align-items: center;
    padding: 4px 8px 4px 12px !important;
    border-radius: 12px;
    height: auto !important;
    transition: background .15s;
  }
  .modern-topbar .mt-user-trigger:hover {
    background: #f5f7fc;
  }
  .modern-topbar .mt-user-name {
    font-size: .84rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1.2;
  }
  .modern-topbar .mt-user-role {
    font-size: .71rem;
    font-weight: 600;
    color: #6b7280;
    line-height: 1.2;
    margin-top: 1px;
  }
  .modern-topbar .mt-avatar-wrap {
    position: relative;
    display: inline-flex;
  }
  .modern-topbar .mt-avatar-wrap .img-profile {
    width: 38px;
    height: 38px;
    object-fit: cover;
    border: 2px solid #e4e8f2;
    background: #fff;
  }
  .modern-topbar .mt-online-dot {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #17a05d;
    border: 2px solid #fff;
  }

  /* Açılır Menü */
  .modern-topbar .mt-user-menu {
    min-width: 230px;
    border: 1px solid #e8ebf3;
    border-radius: 14px;
    padding: 8px;
    margin-top: 8px;
    box-shadow: 0 10px 30px rgba(20, 30, 60, .12) !important;
  }
  .modern-topbar .mt-menu-header {
    padding: 8px 12px 6px;
    font-size: .85rem;
  }
  .modern-topbar .mt-menu-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border-radius: 9px;
    font-size: .84rem;
    font-weight: 600;
    color: #374151;
    transition: background .15s, color .15s;
  }
  .modern-topbar .mt-menu-item:hover {
    background: #f5f7fc;
    color: #1f2937;
  }
  .modern-topbar .mt-menu-item.is-danger:hover {
    background: #fdecea;
    color: #e74a3b;
  }
  .modern-topbar .mt-menu-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: .78rem;
  }
  .modern-topbar .mt-menu-icon.is-blue { background: #eaf0ff; color: #4e73df; }
  .modern-topbar .mt-menu-icon.is-amber { background: #fff4e0; color: #d98200; }
  .modern-topbar .mt-menu-icon.is-slate { background: #f3f4f8; color: #4b5563; }
  .modern-topbar .mt-menu-icon.is-red { background: #fdecea; color: #e74a3b; }
</style><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/layouts/header.blade.php ENDPATH**/ ?>