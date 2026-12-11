<?php
    $locale = App::getLocale();
    $settings = DB::table('settings')->first();

    $routes = [
        'tr' => ['corp' => 'kurumsal', 'prod' => 'urunler', 'blog' => 'blog', 'hr' => 'insan-kaynaklari', 'contact' => 'iletisim', 'cat' => 'E-Katalog'],
        'en' => ['corp' => 'corporate', 'prod' => 'product-lists', 'blog' => 'blog', 'hr' => 'human-resource', 'contact' => 'contact', 'cat' => 'E-Catalog'],
        'ru' => ['corp' => 'corporate-ru', 'prod' => 'product-lists-ru', 'blog' => 'blog-ru', 'hr' => 'human-resource-ru', 'contact' => 'contact-ru', 'cat' => 'электронный каталог'],
        'ar' => ['corp' => 'corporate-ar', 'prod' => 'product-lists-ar', 'blog' => 'blog-ar', 'hr' => 'human-resource-ar', 'contact' => 'contact-ar', 'cat' => 'الكتالوج الإلكتروني'],
    ];

    $r = $routes[$locale] ?? $routes['tr'];

    $menuItems = [
        ['label' => __('anasayfa.anasayfa'), 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => __('anasayfa.kurumsal'), 'url' => route($r['corp']), 'active' => request()->routeIs($r['corp'])],
        ['label' => __('anasayfa.urunler'), 'url' => route($r['prod']), 'active' => request()->routeIs($r['prod'])],
        ['label' => __('anasayfa.bayilik'), 'url' => route('bayilik'), 'active' => request()->routeIs('bayilik')],
        ['label' => __('anasayfa.blog'), 'url' => route($r['blog']), 'active' => request()->routeIs($r['blog'])],
        ['label' => $r['cat'], 'url' => 'https://e-katalog.eformaksan.com', 'external' => true, 'active' => false],
        ['label' => __('anasayfa.insankaynaklari'), 'url' => route($r['hr']), 'active' => request()->routeIs($r['hr'])],
        ['label' => __('anasayfa.iletisim'), 'url' => route($r['contact']), 'active' => request()->routeIs($r['contact'])],
    ];
?>

<div class="ef-wrapper" dir="<?php echo e($locale === 'ar' ? 'rtl' : 'ltr'); ?>">
    <!-- Fixed Header -->
    <header id="efHeader" class="ef-header">
        <div class="ef-container">
            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="ef-logo">
                <img src="<?php echo e($settings->logo ?? ''); ?>" alt="Logo">
            </a>

            <!-- Masaüstü Menü -->
            <nav class="ef-nav">
                <?php $__currentLoopData = $menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($item['url']); ?>"
                       <?php if(!empty($item['external'])): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?>
                       class="ef-nav-link <?php echo e($item['active'] ? 'is-active' : ''); ?>">
                        <span><?php echo e($item['label']); ?></span>
                        <?php if(!empty($item['external'])): ?>
                            <i class="fa-solid fa-arrow-up-right-from-square ef-ext-icon"></i>
                        <?php endif; ?>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            <!-- Sağ Aksiyonlar -->
            <div class="ef-actions">
                <!-- Masaüstü Ürünler CTA -->
                <a href="<?php echo e(route($r['prod'])); ?>" class="ef-cta-btn ef-desktop-only">
                    <i class="fa-solid fa-cubes"></i>
                    <span><?php echo app('translator')->get('anasayfa.urunler'); ?></span>
                </a>

                <!-- Dil Seçici -->
                <div class="ef-lang">
                    <?php echo $__env->make('frontend.partials.language-switcher', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <!-- Mobil Hamburger Butonu -->
                <button type="button" id="efOpenSidebar" aria-label="Menüyü Aç" class="ef-burger-btn">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Arka Plan Karartma -->
    <div id="efBackdrop" class="ef-backdrop"></div>

    <!-- Mobil Yan Menü (Sidebar) -->
    <aside id="efSidebar" class="ef-sidebar" aria-hidden="true">
        <div class="ef-sidebar-inner">
            <!-- Üst Bar -->
            <div class="ef-sidebar-top">
                <img src="<?php echo e($settings->logo ?? ''); ?>" alt="Logo">
                <button type="button" id="efCloseSidebar" aria-label="Menüyü Kapat" class="ef-close-btn">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Mobil Üst Hızlı Buton -->
            <div class="ef-sidebar-cta-wrap">
                <a href="<?php echo e(route($r['prod'])); ?>" class="ef-cta-btn ef-w-full">
                    <i class="fa-solid fa-cubes"></i>
                    <span><?php echo app('translator')->get('anasayfa.urunler'); ?></span>
                </a>
            </div>

            <!-- Menü Linkleri -->
            <nav class="ef-sidebar-nav">
                <?php $__currentLoopData = $menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($item['url']); ?>"
                       <?php if(!empty($item['external'])): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?>
                       class="ef-sidebar-link <?php echo e($item['active'] ? 'is-active' : ''); ?>">
                        <span><?php echo e($item['label']); ?></span>
                        <i class="fa-solid <?php echo e(!empty($item['external']) ? 'fa-arrow-up-right-from-square' : ($locale === 'ar' ? 'fa-chevron-left' : 'fa-chevron-right')); ?>"></i>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>
    </aside>
</div>

<style>
    :root {
        --ef-primary: #d97706;       /* Marka ana vurgu rengi */
        --ef-primary-soft: #fffbeb;
        --ef-dark: #0f172a;
        --ef-text: #334155;
        --ef-border: #e2e8f0;
    }

    .ef-wrapper * {
        box-sizing: border-box;
    }

    /* Header Ana Yapı */
    .ef-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 9990;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--ef-border);
        padding: 12px 0;
        transition: padding 0.25s ease, box-shadow 0.25s ease;
    }
    .ef-header.is-scrolled {
        padding: 8px 0;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
    }

    .ef-container {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    /* Logo */
    .ef-logo {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    .ef-logo img {
        height: 44px;
        width: auto;
        max-width: 140px;
        object-fit: contain;
    }

    /* Masaüstü Menü */
    .ef-nav {
        display: none;
        align-items: center;
        gap: 2px;
    }
    .ef-nav-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 11px;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--ef-text);
        text-decoration: none;
        border-radius: 8px;
        white-space: nowrap;
        transition: color 0.2s, background 0.2s;
    }
    .ef-nav-link:hover {
        color: var(--ef-primary);
        background: #f8fafc;
    }
    .ef-nav-link.is-active {
        color: var(--ef-primary);
        background: var(--ef-primary-soft);
        font-weight: 600;
    }
    .ef-ext-icon {
        font-size: 10px;
        opacity: 0.65;
    }

    /* Sağ Aksiyonlar */
    .ef-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .ef-lang {
        margin-right: 10px;
    }

    .ef-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        background: var(--ef-dark);
        color: #ffffff !important;
        font-size: 13.5px;
        font-weight: 600;
        border-radius: 10px;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.2s;
    }
    .ef-cta-btn i {
        color: #fbbf24;
    }
    .ef-cta-btn:hover {
        background: var(--ef-primary);
    }
    .ef-cta-btn:hover i {
        color: #ffffff;
    }
    .ef-desktop-only {
        display: none;
    }

    /* Mobil Burger Butonu */
    .ef-burger-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border: 1px solid var(--ef-border);
        background: #ffffff;
        color: var(--ef-dark);
        font-size: 18px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .ef-burger-btn:hover,
    .ef-burger-btn:active {
        background: #f8fafc;
        color: var(--ef-primary);
        border-color: var(--ef-primary);
    }

    /* Masaüstü Breakpoint (1140px ve üzeri) */
    @media (min-width: 1140px) {
        .ef-container { padding: 0 24px; }
        .ef-logo img { height: 52px; max-width: 160px; }
        .ef-nav { display: flex; }
        .ef-desktop-only { display: inline-flex; }
        .ef-burger-btn { display: none; }
    }

    /* Backdrop (Karartma) */
    .ef-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(2px);
        z-index: 9995;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
    }
    .ef-backdrop.is-visible {
        opacity: 1;
        visibility: visible;
    }

    /* Mobil Yan Menü (Sidebar) */
    .ef-sidebar {
        position: fixed;
        top: 0;
        right: 0;
        width: 85%;
        max-width: 340px;
        height: 100dvh;
        background: #ffffff;
        z-index: 9999;
        box-shadow: -8px 0 30px rgba(0, 0, 0, 0.15);
        transform: translateX(100%);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow-y: auto;
    }
    [dir="rtl"] .ef-sidebar {
        right: auto;
        left: 0;
        transform: translateX(-100%);
        box-shadow: 8px 0 30px rgba(0, 0, 0, 0.15);
    }
    .ef-sidebar.is-open {
        transform: translateX(0) !important;
    }

    .ef-sidebar-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--ef-border);
    }
    .ef-sidebar-top img {
        height: 40px;
        width: auto;
    }
    .ef-close-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border: 1px solid var(--ef-border);
        background: #f8fafc;
        color: var(--ef-dark);
        font-size: 18px;
        border-radius: 10px;
        cursor: pointer;
    }
    .ef-close-btn:hover {
        background: #fee2e2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .ef-sidebar-cta-wrap {
        padding: 16px 16px 4px 16px;
    }
    .ef-w-full {
        width: 100%;
    }

    .ef-sidebar-nav {
        padding: 12px 16px 32px 16px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .ef-sidebar-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 16px;
        border-radius: 10px;
        color: var(--ef-text);
        font-size: 15px;
        font-weight: 500;
        text-decoration: none;
        border-bottom: 1px solid #f8fafc;
        transition: background 0.2s, color 0.2s;
    }
    .ef-sidebar-link i {
        font-size: 12px;
        opacity: 0.45;
    }
    .ef-sidebar-link:hover {
        background: #f8fafc;
        color: var(--ef-primary);
    }
    .ef-sidebar-link.is-active {
        background: var(--ef-primary-soft);
        color: var(--ef-primary);
        font-weight: 600;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const header = document.getElementById('efHeader');
    const sidebar = document.getElementById('efSidebar');
    const backdrop = document.getElementById('efBackdrop');
    const openBtn = document.getElementById('efOpenSidebar');
    const closeBtn = document.getElementById('efCloseSidebar');

    function openMenu() {
        sidebar.classList.add('is-open');
        backdrop.classList.add('is-visible');
        sidebar.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden'; // Arka plan kaydırmasını kilitle
    }

    function closeMenu() {
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-visible');
        sidebar.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = ''; // Kaydırmayı geri aç
    }

    if (openBtn) openBtn.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (backdrop) backdrop.addEventListener('click', closeMenu);

    // ESC tuşuna basınca kapat
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
            closeMenu();
        }
    });

    // Sayfa aşağı kaydırıldığında gölge ekle
    window.addEventListener('scroll', function () {
        if (window.scrollY > 20) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    });
});
</script>
<?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/layouts/header.blade.php ENDPATH**/ ?>