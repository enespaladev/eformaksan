<header class="header-fixed">
    <div class="wrap-menu-header gradient1 trans-0-4">
        <div class="header_container h-full">
            <div class="wrap_header trans-0-3">
                 <!-- Logo -->
                <div class="logo">
                    <?php
                        $settings=DB::table('settings')->get();
                    ?> 
                    <a href="<?php echo e(route('home')); ?>"><img src="<?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo e($data->logo); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>" alt="logo" width="146" height="90" ></a>
                </div>
					
                <!-- Menu -->
                <div class="wrap_menu p-l-0-xl">
                    <nav class="menu">
                        <ul class="main_menu">
                        <?php if(App::getLocale()=="tr"): ?>
                            <li><a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
							<li><a href="<?php echo e(route('kurumsal')); ?>"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
                            <li><a href="<?php echo e(route('urunler')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
                            <li><a href="<?php echo e(route('bayilik')); ?>"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
                            <li><a href="<?php echo e(route('blog')); ?>"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
                            <li><a href="https://e-katalog.eformaksan.com">E-Katalog</a></li>
                            <li><a href="<?php echo e(route('iletisim')); ?>"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
                        <?php elseif(App::getLocale()=="en"): ?>
                            <li><a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
                            <li><a href="<?php echo e(route('corporate')); ?>"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
                            <li><a href="<?php echo e(route('product-lists')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
                            <li><a href="<?php echo e(route('bayilik')); ?>"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
                            <li><a href="<?php echo e(route('blog')); ?>"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
                            <li><a href="https://e-katalog.eformaksan.com">E-Catalog</a></li>
                            <li><a href="<?php echo e(route('contact')); ?>"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
                        <?php elseif(App::getLocale()=="ru"): ?>
                            <li><a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
                            <li><a href="<?php echo e(route('corporate-ru')); ?>"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
                            <li><a href="<?php echo e(route('product-lists-ru')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
                            <li><a href="<?php echo e(route('bayilik')); ?>"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
                            <li><a href="<?php echo e(route('blog-ru')); ?>"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
                            <li><a href="https://e-katalog.eformaksan.com">электронный каталог</a></li>
                            <li><a href="<?php echo e(route('contact-ru')); ?>"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
                        <?php elseif(App::getLocale()=="ar"): ?> 
                            <li><a href="<?php echo e(route('home')); ?>"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
                            <li><a href="<?php echo e(route('corporate-ar')); ?>"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
                            <li><a href="<?php echo e(route('product-lists-ar')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
                            <li><a href="<?php echo e(route('bayilik')); ?>"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
                            <li><a href="<?php echo e(route('blog-ar')); ?>"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
                            <li><a href="https://e-katalog.eformaksan.com">الكتالوج الإ</a></li>
                            <li><a href="<?php echo e(route('contact-ar')); ?>"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
                        <?php endif; ?>
                        </ul>
					</nav>
				</div>
				
				<div class="header-iletisim">
                    <?php if(App::getLocale()=="tr"): ?>
                        <i class="fa-solid fa-cubes"></i>
                        <a href="<?php echo e(route('urunler')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a>
                    <?php elseif(App::getLocale()=="en"): ?>
                        <i class="fa-solid fa-cubes"></i>
                        <a href="<?php echo e(route('product-lists')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a>
                    <?php elseif(App::getLocale()=="ru"): ?>
                        <i class="fa-solid fa-cubes"></i>
                        <a href="<?php echo e(route('product-lists-ru')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a>
                    <?php elseif(App::getLocale()=="ar"): ?>
                        <i class="fa-solid fa-cubes"></i>
                        <a href="<?php echo e(route('product-lists-ar')); ?>"><?php echo app('translator')->get('anasayfa.urunler'); ?></a>
                    <?php endif; ?>
                </div>
				
				<?php echo $__env->make('frontend.partials.language-switcher', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                
                <div class="social flex-w flex-l-m p-r-20">
                    <button type="button" name="btn-show-sidebar" role="button" aria-label="show-sidebar" class="btn-show-sidebar m-l-33 trans-0-4"></button>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Sidebar Başlangıç -->
<aside class="sidebar trans-0-4">
    <button type="button" name="btn-hide-sidebar" role="button" aria-label="hide-sidebar" class="btn-hide-sidebar fa-solid fa-square-xmark color0-hov trans-0-4"></button>
    <ul class="menu-sidebar p-t-70 p-b-40">
        <?php if(App::getLocale()=="tr"): ?>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('home')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('kurumsal')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('urunler')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('bayilik')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('blog')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('insan-kaynaklari')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="<?php echo e(route('iletisim')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">E-Katalog</a></li>
        <?php elseif(App::getLocale()=="en"): ?>    
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('home')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('corporate')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('product-lists')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('bayilik')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('blog')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('human-resource')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="<?php echo e(route('contact')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">E-Catalog</a></li>
        <?php elseif(App::getLocale()=="ru"): ?>    
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('home')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('corporate-ru')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('product-lists-ru')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('bayilik')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('blog-ru')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('human-resource-ru')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="<?php echo e(route('contact-ru')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">электронный каталог</a></li>
        <?php elseif(App::getLocale()=="ar"): ?>    
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('home')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.anasayfa'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('corporate-ar')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.kurumsal'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('product-lists-ar')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.urunler'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('bayilik')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.bayilik'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('blog-ar')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.blog'); ?></a></li>
            <li class="side-item t-center m-b-13"><a href="<?php echo e(route('human-resource-ar')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.insankaynaklari'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="<?php echo e(route('contact-ar')); ?>" class="c-black txt19"><?php echo app('translator')->get('anasayfa.iletisim'); ?></a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">الكتالوج الإلكتروني</a></li>
        <?php endif; ?>
	</ul>	
</aside>

<?php /**PATH /home/dhf_it/eformaksan/resources/views/frontend/layouts/header.blade.php ENDPATH**/ ?>