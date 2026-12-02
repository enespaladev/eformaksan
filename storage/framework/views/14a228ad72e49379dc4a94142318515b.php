<?php
  /*
   * Menü tek yerden yönetilir. Yeni bir menü eklemek için diziye bir satır eklemen yeterli.
   *  type: link | group | heading | divider
   *  active: routeIs() desenleri; eşleşirse öğe aktif olur, gruplar otomatik açılır.
   */
  $menu = [
    ['type' => 'link', 'label' => 'Yönetim Paneli', 'icon' => 'fa-tachometer-alt', 'route' => 'admin', 'active' => ['admin']],
    ['type' => 'link', 'label' => 'Medya Yöneticisi', 'icon' => 'fa-folder-open', 'route' => 'file-manager', 'active' => ['file-manager*']],

    ['type' => 'group', 'label' => 'Slider Yönetimi', 'icon' => 'fa-image', 'header' => 'Slider Seçenekleri:', 'active' => ['banner.*'], 'items' => [
      ['Aktif Sliderlar', 'banner.index'],
      ['Slider Ekle', 'banner.create'],
    ]],
    ['type' => 'group', 'label' => 'SEO Ayarları', 'icon' => 'fa-search', 'header' => 'Seo Seçenekleri:', 'active' => ['seo.*'], 'items' => [
      ['Seo Ayarları', 'seo.index'],
      ['Seo Ayarı Ekle', 'seo.create'],
    ]],

    ['type' => 'divider'],

    ['type' => 'group', 'label' => 'Kategoriler', 'icon' => 'fa-sitemap', 'header' => 'Kategori Seçenekleri:', 'active' => ['category.*'], 'items' => [
      ['Tüm Kategoriler', 'category.index'],
      ['Kategori Ekle', 'category.create'],
    ]],
    ['type' => 'group', 'label' => 'Ürünler', 'icon' => 'fa-cubes', 'header' => 'Seçenekler:', 'active' => ['product.*'], 'items' => [
      ['Tüm Ürünler', 'product.index'],
      ['Ürün Ekle', 'product.create'],
    ]],
    ['type' => 'link', 'label' => 'Teklifler', 'icon' => 'fa-file', 'route' => 'teklif-yonetim.index', 'active' => ['teklif-yonetim.*']],

    ['type' => 'divider'],

    ['type' => 'link', 'label' => 'İş Başvuruları', 'icon' => 'fa-hand-paper', 'route' => 'insan-kaynaklari', 'active' => ['insan-kaynaklari*']],
    ['type' => 'link', 'label' => 'Bayilik Başvuruları', 'icon' => 'fa-link', 'route' => 'bayilik-yonetim', 'active' => ['bayilik-yonetim*']],
    ['type' => 'link', 'label' => 'İletişim', 'icon' => 'fa-phone', 'route' => 'message.index', 'active' => ['message.*']],

    ['type' => 'divider'],
    ['type' => 'heading', 'label' => 'Blog'],

    ['type' => 'group', 'label' => 'Blog', 'icon' => 'fa-folder', 'header' => 'Gönderi Seçenekleri:', 'active' => ['post.*'], 'items' => [
      ['Tüm Gönderiler', 'post.index'],
      ['Gönderi Oluştur', 'post.create'],
    ]],
    ['type' => 'group', 'label' => 'Blog Kategori', 'icon' => 'fa-sitemap', 'header' => 'Blog Kategori Seçenekleri:', 'active' => ['post-category.*'], 'items' => [
      ['Tüm Blog Kategorileri', 'post-category.index'],
      ['Blog Kategori Ekle', 'post-category.create'],
    ]],
    ['type' => 'group', 'label' => 'Etiketler', 'icon' => 'fa-tags', 'header' => 'Etiket Seçenekleri:', 'active' => ['post-tag.*'], 'items' => [
      ['Tüm Etiketler', 'post-tag.index'],
      ['Etiket Ekle', 'post-tag.create'],
    ]],

    ['type' => 'divider', 'class' => 'd-none d-md-block'],
    ['type' => 'heading', 'label' => 'Genel Ayarlar'],

    ['type' => 'link', 'label' => 'Kullanıcılar', 'icon' => 'fa-users', 'route' => 'users.index', 'active' => ['users.*']],
    ['type' => 'link', 'label' => 'Mail Ayarları', 'icon' => 'fa-envelope', 'route' => 'mailsettings', 'active' => ['mailsettings*']],
    ['type' => 'link', 'label' => 'Ayarlar', 'icon' => 'fa-cog', 'route' => 'settings', 'active' => ['settings*']],
  ];
?>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo e(route('admin')); ?>" style="padding-top: 1.5rem; padding-bottom: 1.5rem">
        <span class="sidebar-logo-badge">
            <img src="<?php echo e(asset('frontend/images/logo/logo-beyaz.png')); ?>" alt="Efor Makina">
        </span>
    </a>

    <hr class="sidebar-divider my-0">

    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $isActive = isset($m['active']) && request()->routeIs(...$m['active']); ?>

        <?php if($m['type'] === 'divider'): ?>
            <hr class="sidebar-divider <?php echo e($m['class'] ?? ''); ?>">

        <?php elseif($m['type'] === 'heading'): ?>
            <div class="sidebar-heading"><?php echo e($m['label']); ?></div>

        <?php elseif($m['type'] === 'link'): ?>
            <li class="nav-item <?php echo e($isActive ? 'active' : ''); ?>">
                <a class="nav-link" href="<?php echo e(route($m['route'])); ?>">
                    <i class="fas fa-fw <?php echo e($m['icon']); ?>"></i>
                    <span><?php echo e($m['label']); ?></span>
                </a>
            </li>

        <?php elseif($m['type'] === 'group'): ?>
            <?php $cid = 'menuCollapse' . $i; ?>
            <li class="nav-item <?php echo e($isActive ? 'active' : ''); ?>">
                <a class="nav-link <?php echo e($isActive ? '' : 'collapsed'); ?>" href="#" data-toggle="collapse"
                   data-target="#<?php echo e($cid); ?>" aria-expanded="<?php echo e($isActive ? 'true' : 'false'); ?>" aria-controls="<?php echo e($cid); ?>">
                    <i class="fas fa-fw <?php echo e($m['icon']); ?>"></i>
                    <span><?php echo e($m['label']); ?></span>
                </a>
                <div id="<?php echo e($cid); ?>" class="collapse <?php echo e($isActive ? 'show' : ''); ?>" data-parent="#accordionSidebar">
                    <div class=" collapse-inner rounded">
                        <h6 class="collapse-header"><?php echo e($m['header']); ?></h6>
                        <?php $__currentLoopData = $m['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$itemLabel, $itemRoute]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a class="collapse-item <?php echo e(request()->routeIs($itemRoute) ? 'active' : ''); ?>" href="<?php echo e(route($itemRoute)); ?>"><?php echo e($itemLabel); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </li>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline mt-2 mb-3">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/layouts/sidebar.blade.php ENDPATH**/ ?>