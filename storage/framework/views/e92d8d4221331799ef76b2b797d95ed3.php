<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <button id="sidebarToggleTop" class="btn btn-link  rounded-circle mr-3">
      <i class="fa fa-bars"></i>
    </button>

    <ul class="navbar-nav ml-auto">

      
      <li class="nav-item dropdown no-arrow mx-1">
        <a class="nav-link dropdown-toggle" href="<?php echo e(route('home')); ?>" target="_blank" data-toggle="tooltip" data-placement="bottom" title="home"  role="button">
          <i class="fas fa-home fa-fw"></i>
        </a>
      </li>

      <!-- Bildirimler -->
      <li class="nav-item dropdown no-arrow mx-1">
       <?php echo $__env->make('backend.notification.show', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </li>

      <!-- Mesajlar -->
      <li class="nav-item dropdown no-arrow mx-1" id="messageT" data-url="<?php echo e(route('messages.five')); ?>">
        <?php echo $__env->make('backend.message.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </li>

      <div class="topbar-divider d-none d-sm-block"></div>

      <!-- Kullanıcı Bilgileri -->
      <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo e(Auth()->user()->name); ?></span>
          <?php if(Auth()->user()->photo): ?>
            <img class="img-profile rounded-circle" src="<?php echo e(Auth()->user()->photo); ?>">
          <?php else: ?>
            <img class="img-profile rounded-circle" src="<?php echo e(asset('backend/img/avatar.png')); ?>">
          <?php endif; ?>
        </a>
        <!-- Kullanıcı Bilgileri - Açılır -->
        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
          <a class="dropdown-item" href="<?php echo e(route('admin-profile')); ?>">
            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
            Profil
          </a>
          <a class="dropdown-item" href="<?php echo e(route('change.password.form')); ?>">
            <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
            Şifre Güncelle
          </a>
          <a class="dropdown-item" href="<?php echo e(route('settings')); ?>">
            <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
            Ayarlar
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
                onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();">
                 <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> <?php echo e(__('Çıkış Yap')); ?>

            </a>

            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
        </div>
      </li>

    </ul>

  </nav>
<?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/layouts/header.blade.php ENDPATH**/ ?>